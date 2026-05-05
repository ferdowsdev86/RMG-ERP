<?php

namespace App\Http\Controllers\Merch;

use PDF;
use App\User;
use Response;
use Exception;
use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use App\Models\Merch\Buyer;
use App\Models\Merch\Style;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Merch\BomCosting;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\TnaLibrary;
use Validator, TableActivityLog;
use Yajra\DataTables\DataTables;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\Reservation;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\OperationCost;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrOrderBooking;
use App\Models\Merch\MrOrderSizeQty;
use App\Models\Merch\StyleSizeGroup;
use App\Services\Merch\OrderService;
use App\Services\Merch\StyleService;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Merch\BomOtherCosting;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Packages\QueryExtra\QueryExtra;
use App\Models\Merch\OrderOperationNCost;
use App\Models\Merch\OrderBomOtherCosting;
use App\Exceptions\UserDisplayableException;
use App\Models\Merch\OrderBomCostingBooking;
use App\Models\StoreInventory\FabricColorRoll;
use App\Notifications\Merch\PlannerNotification;
use App\Notifications\Merch\OrderUnitApprovalNotification;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Illuminate\Support\Arr;

class OrderController extends Controller
{
    protected $orderService;
    protected $styleService;

    public function __construct(OrderService $orderService, StyleService $styleService)
    {
        ini_set("zlib.output_compression", 1);
        $this->orderService = $orderService;
        $this->styleService = $styleService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexNew()
    {
        // $d = $this->orderOrcStore('1746','3044');
        // $d = $this->orderOrcaSynUpdate();
        // dd($d);
        $unitList = unit_by_id();
        $unitList = collect($unitList)->pluck(
            "hr_unit_short_name",
            "hr_unit_id"
        );
        $buyerList = buyer_by_id();
        $buyerList = collect($buyerList)->pluck("b_shortname", "b_id");

        $brandList = brand_by_id();
        return view("merch.order.list",compact("unitList", "buyerList", "brandList"));
    }

    public function index()
    {
        // return view("merch.order.list_new");
        return view('merch.index');
    }

    public function listAttributes()
    {
        $result['type'] = 'error';
        try {
            $data['unit_select_list'] = DB::table('hr_unit')->select('hr_unit_name', 'hr_unit_short_name', 'hr_unit_id')->get();
            $data['unit_list'] = collect($data['unit_select_list'])->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['prod_unit_list'] = collect($data['unit_select_list'])->whereIn('hr_unit_id', [1,2,3,8,10,16,17])->values();
            // dd($prod_unit_list);
            $data['buyer_list'] = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $data['brand_list'] = collect(brand_by_id())->pluck('br_name', 'br_id');
            $data['season_list'] = collect(season_by_id())->pluck('se_name', 'se_id');
            $data['product_list'] = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');

            $data['edit_order'] = auth()->user()->can("Edit Order");
            $data['order_to_po'] = auth()->user()->can("Order to PO");
            $data['bom_generate'] = auth()->user()->can("BOM Generate");
            $data['order_view'] = auth()->user()->can("Order View");
            $data['costing_view'] = auth()->user()->can("Costing View");
            $data['order_copy'] = auth()->user()->can("Order Copy");
            $data['unlock_order'] = auth()->user()->can("Unlock Order");
            $data['order_quick_view'] = auth()->user()->can("Order Quick View");
            $data['order_costing'] = auth()->user()->can("Order Costing");
            $data['place_to_po'] = auth()->user()->can("Place To PO");
            $data['order_bom_view'] = auth()->user()->can("Order BOM View");
            $data['po_list'] = auth()->user()->can("PO List");
            $data['buyer_permission'] = auth()->user()->buyer_permissions();
            $data['booking_report'] = auth()->user()->can("Booking Report");
            $data['tba_access'] = auth()->user()->can("Assign Order TBA");
            $data['lc_contract_no'] = DB::table('cm_sales_contract')->pluck('lc_contract_no','id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create_old(Request $request)
    {
        return view("merch.order.create");
    }

    public function createAttributes()
    {
        $result['type'] = 'error';
        try {
            $unitList = unit_by_id();
            $data['buyer_list'] = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
            $data['brand_list'] = collect(brand_by_id())->pluck('br_name', 'br_id');
            $data['product_list'] = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
            $data['garment_list'] = collect(garment_type_by_id())->pluck('gmt_name', 'gmt_id');
            $data['season_list'] = collect(season_by_id())->pluck('se_name', 'se_id');
            $data['unit_select_list'] = collect($unitList)->whereIn('hr_unit_id', [1,2,3,16])->values();
            $data['prod_unit_list'] = collect($unitList)->whereIn('hr_unit_id', [1,2,3,16,18,19])->values();
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function create(Request $request)
    {
        if (isset($request->stl_id) && $request->stl_id != "") {
            $style = Style::getStyleIdWiseStyleInfo($request->stl_id, ["stl_id","stl_no","prd_type_id","mr_season_se_id","stl_year","mr_brand_br_id","mr_buyer_b_id","unit_id","stl_product_name","stl_smv", "gmt_id"]);

            $season = season_by_id();
            $productType = product_type_by_id();
            $garmentsType = garment_type_by_id();
            $brand = brand_by_id();
            //$unitList = unit_by_id();
            $unitList = collect(unit_by_id())
                ->whereIn('hr_unit_id', [1,2,3,16])
                ->pluck("hr_unit_name", "hr_unit_id")
                ->toArray();
            $prodUnitList = DB::table('hr_unit')
                ->whereIn('hr_unit_id', [1,2,3,16,18,19])
                ->pluck("hr_unit_name", "hr_unit_id")
                ->toArray();

            $buyerList = buyer_by_id();

            $sales_contracts = DB::table('cm_sales_contract')->select('id','lc_contract_no')->where('mr_buyer_b_id',$style->mr_buyer_b_id)->get();
            $contractId = collect($sales_contracts)->last()->id??'';


            $styleSizeGroup = DB::table('mr_stl_size_group as a')
                ->leftJoin('mr_product_size as b', 'a.mr_product_size_group_id', 'b.mr_product_size_group_id')
                ->where('a.mr_style_stl_id', $request->stl_id)
                ->select('b.*')->get();
            $styleSizeGroupFound = 'found';
            if($styleSizeGroup->count()==0){
                $styleSizeGroupFound = 'not_found';
            }
            $upPrdType = collect($productType)->where('status', 1)->pluck('prd_type_name', 'prd_type_id');
            // fabric mill
            // $getSupplier = [];
            // if(in_array($style->mr_buyer_b_id, [68, 197])) {
            $getSupplier = DB::table('mr_supplier as s')
                ->join('mr_supplier_item_type as sit', 'sit.mr_supplier_sup_id', '=', 's.sup_id')
                ->where('sit.mcat_id', 1)
                ->where('s.status', 1)
                ->distinct()
                ->pluck('s.sup_name', 's.sup_name');
            // }
            // dd($getSupplier);
            // $upGmType = collect($garmentsType)->where('status', 1);
            return view("merch.order.create_old", compact("style","season","productType","brand","unitList","buyerList","styleSizeGroup","styleSizeGroupFound","sales_contracts",'contractId', "garmentsType", "upPrdType", "prodUnitList", "getSupplier"));
        }
        return view("merch.order.create_old");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request->all();
        $input = $request->all();
        // dd($input);
        $data["type"] = "error";
        $data["stl_size_group"] = "";
        $input["created_by"] = auth()->user()->id;
        if (!isset($input["hr_unit_id"])) {
            $input["hr_unit_id"] = $input["unit_id"];
        } else {
            $input["unit_id"] = $input["hr_unit_id"];
        }

        if (!isset($input["b_id"])) {
            $input["b_id"] = $input["mr_buyer_b_id"];
        }

        // $input["mr_buyer_b_id"] = $input["b_id"];
        // check order month to pcd
        $checkPcd = date('Y-m-25', strtotime('-1 month', strtotime($input['order_year_month'].'-01')));
        /*if($checkPcd > $input['pcd']){
            $data['error_type'] = 'pcd';
            $data['message'] = 'Your PCD date must be at least or above '.$checkPcd.', based on the order month';
            return response()->json($data);
        }*/
        // check season / gender
        if(!isset($request->mr_season_se_id) || (int)$request->mr_season_se_id  == 0){
            $data['message'] = 'This style season not found';
            return response()->json($data);
        }
        // check production lead time
        if (!in_array($input['order_type'], [5,9,11])) {
            $prodLeadTime = Carbon::parse(date('Y-m-d',strtotime($input["pcd"])))->diffInDays(Carbon::parse($input["order_delivery_date"]));
            if(abs($prodLeadTime) < 21){
                $data['message'] = 'As per the policy, the production lead time is a minimum of 21 days, while the lead time is '.$prodLeadTime.' days based on your input.';
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $ordYearMonth = explode("-", $input["order_year_month"]);
            $input["order_month"] = $ordYearMonth[1];
            $input["order_year"] = $ordYearMonth[0];
            if($input["res_year_month"] == null || $input["res_year_month"] == ''){
                $input["res_year_month"] = $input['order_year_month'];
            }
            $resYearMonth = explode("-", $input["res_year_month"]);
            $input["res_month"] = $resYearMonth[1];
            $input["res_year"] = $resYearMonth[0];
            if(!is_numeric((int)$input["res_month"])){
                $input["res_month"] = $input["order_month"];
                $input["res_year"] = $input["order_year"];
            }
            if($input["res_id"] > 0) {
                $order = OrderEntry::getResIdWiseOrder($input["res_id"]);
                $orderQty = $order->sum ?? 0;
            } else {
                $orderQty = 0;
            }
            if (!in_array($input['order_type'], ['2', '11'])) {
                // $input["res_quantity"] = $input["res_quantity"] + $orderQty;
                // check reservation exists
                if(isset($request->new_prd_type_id) && $request->new_prd_type_id != ''){
                    $input['prd_type_id'] = $request->new_prd_type_id;
                }
                $getRes = Reservation::checkReservationIdWise($input);
                // dd($getRes, $input);
                if ($getRes != null) {
                    $input["res_id"] = $getRes->id;
                    $input["res_quantity"] = ($input["res_quantity"] + $orderQty);
                    $up = Reservation::findOrFail($input["res_id"]);
                    $up->update($input);
                } else {
                    $input["res_quantity"] = $input["res_quantity"];
                    // create reservation
                    $input["res_id"] = Reservation::create($input)->id;
                }
            }

            // check & create order base on mr_style_stl_id
            if (
                $input["mr_style_stl_id"] == null ||
                $input["mr_style_stl_id"] == ""
            ) {
                DB::rollback();
                $data["message"] = "Style Not Found!";
                return response()->json($data);
            } else {
                if ($input['order_type'] != '2') {
                    $styleSizeGroup = StyleSizeGroup::getSizeGroupIdStyleWise(
                        $input["mr_style_stl_id"]
                    );
                    if (!$styleSizeGroup) {
                        DB::rollback();
                        $data["stl_size_group"] = "not found";
                        $data["message"] = "Size Group Not Found!";
                        return response()->json($data);
                    }
                }
            }

            // check order qty > reservation qty
            if (!in_array($input['order_type'], ['2', '11'])) {
                if ($input["mr_buyer_b_id"] != '140' && $input["order_qty"] > $input["res_quantity"]) {
                    DB::rollback();
                    $data["message"] =
                        "Order quantity can't be larger then Reservation Quantity!";
                    return response()->json($data);
                }
            }

            $input["bom_status"] = 0;
            $input["costing_status"] = 0;
            // order entry
            $input["order_code"] = make_order_number($input, $input["order_year"]);

            if($input["mr_buyer_b_id"] == '68' || $input["mr_buyer_b_id"] == Buyer::BUYER_CENTRIC){
                $checkOrder = OrderEntry::getCheckOrderExistsLevis($input);
            }else{
                $checkOrder = OrderEntry::getCheckOrderExists($input);
            }

            // dd($checkOrder);
            if ($checkOrder == true) {
                DB::rollback();
                $data["message"] = "Order Already Exists";
                return response()->json($data);
            }
            $style = Style::find($input["mr_style_stl_id"]);
            $input["mr_team_id"] = $style->mr_team_id ?? null;
            if ($input['order_type'] == '2' || $input['order_type'] == '11') {
                $input['costing_status'] = 1;
                $input['bom_status'] = 1;
            }
            
            $order = OrderEntry::create($input);
            $orderId = $order->order_id;

            $tna_libraries = TnaLibrary::whereBetween("id", [2, 11])->get();
            $order_tna_actions = [];
            if (!$tna_libraries->isEmpty() && $orderId) {
                foreach ($tna_libraries as $value) {
                    $order_tna_actions[] = [
                        "tna_action_id" => $orderId,
                        "tna_action_type" => 2,
                        "mr_tna_library_id" => $value->id,
                        "created_by" => auth()->user()->id,
                        "created_at" => date("Y-m-d H:i:s"),
                    ];
                }
                if (count($order_tna_actions) > 0) {
                    MrTnaAction::insert($order_tna_actions);
                }
            }

            // style BOM & Costing
            $stlBomCosting = BomCosting::getStyleWiseItem(
                $input["mr_style_stl_id"],
                "all"
            );
            $order_qty = $input['order_qty'];
            // Order BOM create
            $orderBOMCosting = collect($stlBomCosting)->map(function ($q) use (
                $orderId, $order_qty, $input
            ) {
                $bomNCosting = collect($q)->toArray();
                $bomNCosting["stl_bom_id"] = $bomNCosting["id"];
                $extraPer = ($q->consumption * $bomNCosting['extra_percent'])??0;
                if($extraPer > 0){
                    $extraQty = ($extraPer/100)??0;
                    $extra_qty = number_format((float)$extraQty, 4, '.', '');
                }else{
                    $extra_qty = 0;
                }
                $unit_consumption = number_format((float)$extra_qty + $bomNCosting['consumption'], 4, '.', '');
                $bomNCosting['precost_req_qty'] = number_format((float)$unit_consumption * $order_qty, 4, '.', '');
                $bomNCosting['garments_qty'] = $order_qty;
                $bomNCosting["order_id"] = $orderId;
                $bomNCosting["created_by"] = auth()->user()->id;
                unset($bomNCosting["id"]);
                return $bomNCosting;
            });
            OrderBomCostingBooking::insert($orderBOMCosting->toArray());
            // style Special operation
            $getStlSP = OperationCost::getStyleIdWiseSpOperationInfo(
                $input["mr_style_stl_id"],
                2
            )->toArray();

            // order Special operation create
            $orderSP = collect($getStlSP)->map(function ($q) use (
                $input,
                $orderId
            ) {
                $sp = collect($q)->toArray();
                $sp["mr_order_entry_order_id"] = $orderId;
                unset($sp["style_op_id"]);
                return $sp;
            });
            OrderOperationNCost::insert($orderSP->toArray());
            // style other costing
            $styleOtherCosting = BomOtherCosting::getStyleIdWiseStyleOtherCosting(
                $input["mr_style_stl_id"]
            );
            // order other costing create
            $ordOtherCosting = collect($styleOtherCosting)->toArray();
            $ordOtherCosting["mr_order_entry_order_id"] = $orderId;
            unset($ordOtherCosting["id"]);
            OrderBomOtherCosting::insert($ordOtherCosting);
            // check/update/style product type
            if(isset($request->new_prd_type_id) && isset($request->new_gmt_id)){
                // update style
                Style::where("stl_id", $request->mr_style_stl_id)->update([
                    "stl_type" => "Bulk",
                    "prd_type_id" => $request->new_prd_type_id,
                    "gmt_id" => $request->new_gmt_id,
                ]);
                // update reservation
                $resUp = Reservation::findOrFail($input["res_id"]);
                $resUp->update(['prd_type_id'=>$request->new_prd_type_id]);
                // update oracle style
                if(config('app.env') != 'local'){
                    $this->styleService->styleOrcStore($request->mr_style_stl_id);
                }
            }else{
                Style::where("stl_id", $request->mr_style_stl_id)->update([
                    "stl_type" => "Bulk",
                ]);
            }

            // order oracle store
            // if(config('app.env') != 'local' && (float)$request->stl_sewing_smv > 0){
            //     $this->orderOrcStore($request->mr_style_stl_id, $orderId);
            // }

            if (isset($input['order_type']) && $input['order_type'] == '2') {
                $mr_order_size_qty =[];
                if(isset($input['size_qty'])){
                    foreach ($input['size_qty'] as $sKey => $sValue) {
                        if (!isset($sValue) || $sValue == '0') {
                            continue;
                        }
                        $mr_order_size_qty[]=[
                            'order_id' => $orderId,
                            'mr_product_size_id' => $sKey,
                            'quantity' => $sValue,
                        ];
                    }
                }

                if(!empty($mr_order_size_qty)){
                    DB::table('mr_order_size_qty')->insert($mr_order_size_qty);
                }
                if(!empty($input['sales_contract'])){
                    $sales_contact_amend = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$input['sales_contract'])->orderByDesc('amend_no')->first();

                    if($sales_contact_amend)
                    {
                        // $contract_qty = $sales_contact_amend->contract_qty + $input['order_qty'];
                        // DB::table('cm_sales_contract_amend')->where('id',$sales_contact_amend->id)->update(['contract_qty'=>$contract_qty]);
                        DB::table('cm_sales_contract_order')->insert([
                            'cm_sales_contract_id'=>$input['sales_contract'],
                            'mr_order_entry_order_id' => $orderId,
                            'order_qty' => $input['order_qty'],
                            'stl_no' => $style->stl_no,
                            'order_no' => $order->order_code,
                            'order_fob' => 0,
                            'additional_cost' =>0,
                            'contract_fob' => 0,
                            'contract_value' => 0,
                            'cm_sales_contract_amend_id' => $sales_contact_amend->id,
                            'destination' => '',
                            'stl_id' => $input['mr_style_stl_id'],
                            'fabric_article_id' => '',
                            'fabric_art_name' => '',
                            'fabric_supplier_id' => '',
                            'fabric_supplier' => '',
                            'order_exfactory_date' => '',
                            'po_info' => '',
                            'stl_garment_description' => '',
                            'order_type'=> 2,
                        ]);

                        // dd($sales_contact_amend,DB::table('cm_sales_contract_amend')->where('id',$sales_contact_amend->id)->first());
                    }

                }
            }
            // $this->logFileWrite("Order Data Saved", $orderId);
            // order oracle store
            // if(config('app.env') != 'local' && (float)$request->stl_sewing_smv > 0){
            //     $this->orderOrcStore($request->mr_style_stl_id, $orderId);
            // }
            DB::commit();
            $data['message'] = "Order Entry Successfully.";
            $data['type'] = 'success';
            if ($input['order_type'] == '2') {
                $data['url'] = url("/merch/order-tracking/create?order_id=$orderId&type=sample");
            }else{
                // $data['url'] = url("/merch/orders?view=$orderId");
                $data['url'] = url("/merch/order-costing/$orderId");
            }
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data["type"] = "error";
            $data["message"] = $bug;
            return response()->json($data);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function orderCopyNew(Request $request)
    {
        // dd($request->all());
        $userId = auth()->id();

        $input = $request->all();
        // dd($input);
        $input['created_by'] = $userId;

        // Normalize keys
        $input['hr_unit_id'] = $input['hr_unit_id'] ?? $input['unit_id'];
        $input['unit_id']    = $input['unit_id'] ?? $input['hr_unit_id'];
        $input['b_id']       = $input['b_id'] ?? $input['mr_buyer_b_id'];

        /* =============================
         | PRE VALIDATION (NO TX)
         ==============================*/
        if (empty($request->mr_season_se_id)) {
            return response()->json([
                'type' => 'error',
                'message' => 'This style season not found'
            ]);
        }

        if (!in_array($input['order_type'], [5, 9, 11])) {
            $leadTime = Carbon::parse($input['pcd'])
                ->diffInDays(Carbon::parse($input['order_delivery_date']), false);

            if ($leadTime < 21) {
                return response()->json([
                    'type' => 'error',
                    'message' =>
                        "As per policy, minimum production lead time is 21 days. Given {$leadTime} days."
                ]);
            }
        }

        /* =============================
         | TRANSACTION START
         ==============================*/
        DB::beginTransaction();

        try {
            /* =============================
             | RESERVATION CHECK
             ==============================*/
            if (empty($input['res_id']) || $input['res_id'] <= 0) {
                throw new \Exception('No reservation found!');
            }

            $previousOrderId = $input['order_id'];
            unset($input['order_id']);

            $reservation = Reservation::findOrFail($input['res_id']);
            $input['res_quantity'] = $reservation->res_quantity;

            if (
                !in_array($input['order_type'], ['2', '11']) &&
                $input['mr_buyer_b_id'] != 140 &&
                $input['order_qty'] > $input['res_quantity']
            ) {
                throw new \Exception("Order quantity can't exceed Reservation Quantity!");
            }

            /* =============================
             | STYLE & SIZE GROUP
             ==============================*/
            if (empty($input['mr_style_stl_id'])) {
                throw new \Exception('Style Not Found!');
            }

            if ($input['order_type'] != '2') {
                if (!StyleSizeGroup::getSizeGroupIdStyleWise($input['mr_style_stl_id'])) {
                    throw new \Exception('Size Group Not Found!');
                }
            }

            /* =============================
             | ORDER CREATE
             ==============================*/
            $style = Style::findOrFail($input['mr_style_stl_id']);

            if (!isset($input['yr_mon']) || strpos($input['yr_mon'], '-') === false) {
                throw new \Exception('Invalid Year-Month format');
            }

            list($input['order_year'], $input['order_month']) = explode('-', $input['yr_mon']);

            $input['order_code'] = make_order_number($input, $input['order_year']);
            $input['mr_team_id'] = $style->mr_team_id;

            $input['bom_status'] = 0;
            $input['costing_status'] = 0;

            if (in_array($input['order_type'], ['2', '11'])) {
                $input['bom_status'] = 1;
                $input['costing_status'] = 1;
            }

            $exists = in_array($input['mr_buyer_b_id'], [68, Buyer::BUYER_CENTRIC])
                ? OrderEntry::getCheckOrderExistsLevis($input)
                : OrderEntry::getCheckOrderExists($input);

            if ($exists) {
                throw new \Exception('Order Already Exists');
            }

            $input['created_by'] = $userId;

            $order = OrderEntry::create($input);
            $orderId = $order->order_id;

            /* =============================
             | TNA ACTION COPY
             ==============================*/
            $tnaInsert = [];
            foreach (TnaLibrary::whereBetween('id', [2, 11])->cursor() as $tna) {
                $tnaInsert[] = [
                    'tna_action_id' => $orderId,
                    'tna_action_type' => 2,
                    'mr_tna_library_id' => $tna->id,
                    'created_by' => $userId,
                    'created_at' => now(),
                ];
            }
            if (!empty($tnaInsert)) {
                MrTnaAction::insert($tnaInsert);
            }

            /* =============================
             | BOM COSTING COPY
             ==============================*/
            $oldBoms = OrderBomCostingBooking::getOrderWiseItem($previousOrderId, 'all');
            $bomInsert = [];

            foreach ($oldBoms as $bom) {
                $extra = ($bom->consumption * $bom->extra_percent) / 100;
                $unitConsumption = round($bom->consumption + $extra, 4);

                $bomData = Arr::except((array) $bom, ['id']);
                $bomData['order_id'] = $orderId;
                $bomData['booking_status'] = 0;
                $bomData['booking_ref_id'] = null;
                $bomData['issue_flag'] = 0;
                $bomData['issue_opr'] = null;
                $bomData['issue_price'] = 0;
                $bomData['pi_qty'] = 0;
                $bomData['pi_consumption'] = 0;
                $bomData['post_value'] = 0;
                $bomData['garments_qty'] = $input['order_qty'];
                $bomData['precost_req_qty'] = round($unitConsumption * $input['order_qty'], 4);
                $bomData['created_by'] = $userId;

                $bomInsert[] = $bomData;
            }

            if (!empty($bomInsert)) {
                OrderBomCostingBooking::insert($bomInsert);
            }

            /* =============================
             | SPECIAL OPERATION COPY
             ==============================*/
            $oldOps = OrderOperationNCost::getOrderIdWiseOperation($previousOrderId, 2);
            $opInsert = [];

            foreach ($oldOps as $op) {
                $opData = Arr::except((array) $op, ['order_op_id']);
                $opData['mr_order_entry_order_id'] = $orderId;
                $opData['post_price'] = null;
                $opInsert[] = $opData;
            }

            if (!empty($opInsert)) {
                OrderOperationNCost::insert($opInsert);
            }

            /* =============================
             | OTHER COSTING COPY
             ==============================*/
            $otherCost = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($previousOrderId);

            if ($otherCost) {
                $otherInsert = Arr::except((array) $otherCost, ['id']);
                $otherInsert['mr_order_entry_order_id'] = $orderId;
                $otherInsert['post_cm'] = null;
                $otherInsert['post_testing_cost'] = null;
                $otherInsert['post_commercial_cost'] = null;
                $otherInsert['post_tc_cost'] = null;
                $otherInsert['post_inspection_cost'] = null;
                $otherInsert['post_freight_cost'] = null;
                $otherInsert['post_courier_cost'] = null;
                $otherInsert['post_certificate_cost'] = null;
                $otherInsert['post_common_ho_cost'] = null;
                OrderBomOtherCosting::insert($otherInsert);
            }

            /* =============================
             | SAMPLE SIZE QTY
             ==============================*/
            if ($input['order_type'] == '2' && !empty($input['size_qty'])) {
                $sizeInsert = [];
                foreach ($input['size_qty'] as $sizeId => $qty) {
                    if ((int)$qty > 0) {
                        $sizeInsert[] = [
                            'order_id' => $orderId,
                            'mr_product_size_id' => $sizeId,
                            'quantity' => $qty,
                        ];
                    }
                }
                if (!empty($sizeInsert)) {
                    DB::table('mr_order_size_qty')->insert($sizeInsert);
                }
            }

            /* =============================
             | SALES CONTRACT LINK
             ==============================*/
            if ($input['order_type'] == '2' && !empty($input['sales_contract'])) {
                $amend = DB::table('cm_sales_contract_amend')
                    ->where('cm_sales_contract_id', $input['sales_contract'])
                    ->orderByDesc('amend_no')
                    ->first();

                if ($amend) {
                    DB::table('cm_sales_contract_order')->insert([
                        'cm_sales_contract_id' => $input['sales_contract'],
                        'mr_order_entry_order_id' => $orderId,
                        'order_qty' => $input['order_qty'],
                        'stl_no' => $style->stl_no,
                        'order_no' => $order->order_code,
                        'cm_sales_contract_amend_id' => $amend->id,
                        'order_type' => 2,
                    ]);
                }
            }

            /* =============================
             | STYLE & RESERVATION UPDATE
             ==============================*/
            if ($request->filled(['new_prd_type_id', 'new_gmt_id'])) {
                Style::where('stl_id', $request->mr_style_stl_id)->update([
                    'stl_type' => 'Bulk',
                    'prd_type_id' => $request->new_prd_type_id,
                    'gmt_id' => $request->new_gmt_id,
                ]);

                $reservation->update([
                    'prd_type_id' => $request->new_prd_type_id
                ]);

                if (config('app.env') !== 'local') {
                    $this->styleService->styleOrcStore($request->mr_style_stl_id);
                }
            }

            DB::commit();

            return response()->json([
                'type' => 'success',
                'message' => 'Order Copy Successfully',
                'url' => url("/merch/order-costing/{$orderId}")
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function ordStore(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make(collect($input)->all(), [
            'unit_id' => 'required',
            'prod_unit' => 'required',
            'yr_mon' => 'required',
            'pcd' => 'required',
            'order_delivery_date' => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }

        $data["type"] = "error";
        $data["stl_size_group"] = "";
        $input["created_by"] = auth()->user()->id;
        if (!isset($input["hr_unit_id"])) {
            $input["hr_unit_id"] = $input["unit_id"];
        } else {
            $input["unit_id"] = $input["hr_unit_id"];
        }
        $input['b_id'] = $input['mr_buyer_b_id'];
        // check season / gender
        if(!isset($request->mr_season_se_id) || (int)$request->mr_season_se_id == 0){
            $data['message'] = 'This style season not found';
            return response()->json($data);
        }
        if (!in_array($input['order_type'], [5,9])) {
            // check production lead time
            $prodLeadTime = Carbon::parse(date('Y-m-d',strtotime($input["pcd"])))->diffInDays(Carbon::parse($input["order_delivery_date"]));
            if(abs($prodLeadTime) < 21){
                $data['message'] = 'As per the policy, the production lead time is a minimum of 21 days, while the lead time is '.$prodLeadTime.' days based on your input.';
                return response()->json($data);
            }
        }

        DB::beginTransaction();
        try {
            $ordYearMonth = explode("-", $input["yr_mon"]);
            $input["order_month"] = $ordYearMonth[1];
            $input["order_year"] = $ordYearMonth[0];
            if($input["res_id"] == null || $input["res_id"] == ''){
                $resInput = collect($input)->only(['prd_type_id', 'b_id', 'res_quantity', 'res_sewing_smv'])
                    ->merge([
                        'hr_unit_id' => $input['prod_unit'],
                        'res_month' => $input["order_month"],
                        'res_year' => $input["order_year"],
                        'res_sah' => round($input["res_quantity"]*$input['res_sewing_smv'], 2),
                        'res_status' => 1,
                        'created_by' => auth()->user()->id
                    ])->toArray();
                $input["res_id"] = Reservation::create($resInput)->id;
            }else{
                if(($input['res_quantity'] - $input['res_old_qty']) != 0){
                    $upRes = Reservation::findOrFail($input["res_id"]);
                    $resQty = $upRes->res_quantity + ($input['res_quantity'] - $input['res_old_qty']);
                    $upRes->update(['res_quantity'=>$resQty]);
                }
            }

            $input["bom_status"] = 0;
            $input["costing_status"] = 0;
            // order entry
            $input["order_code"] = make_order_number($input, $input["order_year"]);
            if($input["mr_buyer_b_id"] == '68'){
                if(empty($input['lsa_status'])){
                    DB::rollback();
                    $data['message'] = 'LSA Status fields are required';
                    return response()->json($data);
                }
                $checkOrder = OrderEntry::getCheckOrderExistsLevis($input);
            }else{
                $checkOrder = OrderEntry::getCheckOrderExists($input);
            }

            if ($checkOrder == true) {
                DB::rollback();
                $data["message"] = "Order Already Exists";
                return response()->json($data);
            }

            if ($input['order_type'] == '2') {
                $input['costing_status'] = 1;
                $input['bom_status'] = 1;
            }

            $order = OrderEntry::create($input);
            $orderId = $order->order_id;

            $tna_libraries = TnaLibrary::whereBetween("id", [2, 11])->get();
            $order_tna_actions = [];
            if (!$tna_libraries->isEmpty() && $orderId) {
                foreach ($tna_libraries as $value) {
                    $order_tna_actions[] = [
                        "tna_action_id" => $orderId,
                        "tna_action_type" => 2,
                        "mr_tna_library_id" => $value->id,
                        "created_by" => auth()->user()->id,
                        "created_at" => date("Y-m-d H:i:s"),
                    ];
                }
                if (count($order_tna_actions) > 0) {
                    MrTnaAction::insert($order_tna_actions);
                }
            }

            // style BOM & Costing
            $stlBomCosting = BomCosting::getStyleWiseItem(
                $input["mr_style_stl_id"],
                "all"
            );
            $order_qty = $input['order_qty'];
            // Order BOM create
            $orderBOMCosting = collect($stlBomCosting)->map(function ($q) use (
                $orderId, $order_qty, $input
            ) {
                $bomNCosting = collect($q)->toArray();
                $bomNCosting["stl_bom_id"] = $bomNCosting["id"];
                $extraPer = ($q->consumption * $bomNCosting['extra_percent'])??0;
                if($extraPer > 0){
                    $extraQty = ($extraPer/100)??0;
                    $extra_qty = number_format((float)$extraQty, 4, '.', '');
                }else{
                    $extra_qty = 0;
                }
                $unit_consumption = number_format((float)$extra_qty + $bomNCosting['consumption'], 4, '.', '');
                $bomNCosting['precost_req_qty'] = number_format((float)$unit_consumption * $order_qty, 4, '.', '');
                $bomNCosting['garments_qty'] = $order_qty;
                $bomNCosting["order_id"] = $orderId;
                $bomNCosting["created_by"] = auth()->user()->id;
                unset($bomNCosting["id"]);
                return $bomNCosting;
            });
            OrderBomCostingBooking::insert($orderBOMCosting->toArray());
            // style Special operation
            $getStlSP = OperationCost::getStyleIdWiseSpOperationInfo(
                $input["mr_style_stl_id"],
                2
            )->toArray();

            // order Special operation create
            $orderSP = collect($getStlSP)->map(function ($q) use (
                $input,
                $orderId
            ) {
                $sp = collect($q)->toArray();
                $sp["mr_order_entry_order_id"] = $orderId;
                unset($sp["style_op_id"]);
                return $sp;
            });
            OrderOperationNCost::insert($orderSP->toArray());
            // style other costing
            $styleOtherCosting = BomOtherCosting::getStyleIdWiseStyleOtherCosting(
                $input["mr_style_stl_id"]
            );
            // order other costing create
            $ordOtherCosting = collect($styleOtherCosting)->toArray();
            $ordOtherCosting["mr_order_entry_order_id"] = $orderId;
            unset($ordOtherCosting["id"]);
            OrderBomOtherCosting::insert($ordOtherCosting);

            if (isset($input['order_type']) && $input['order_type'] == '2') {
                $mr_order_size_qty =[];
                if(isset($input['size_qty'])){
                    foreach ($input['size_qty'] as $sKey => $sValue) {
                        if (!isset($sValue) || $sValue == '0') {
                            continue;
                        }
                        $mr_order_size_qty[]=[
                            'order_id' => $orderId,
                            'mr_product_size_id' => $sKey,
                            'quantity' => $sValue,
                        ];
                    }
                }

                if(!empty($mr_order_size_qty)){
                    DB::table('mr_order_size_qty')->insert($mr_order_size_qty);
                }
                if(!empty($input['sales_contract'])){
                    $sales_contact_amend = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$input['sales_contract'])->orderByDesc('amend_no')->first();

                    if($sales_contact_amend)
                    {
                        // $contract_qty = $sales_contact_amend->contract_qty + $input['order_qty'];
                        // DB::table('cm_sales_contract_amend')->where('id',$sales_contact_amend->id)->update(['contract_qty'=>$contract_qty]);
                        DB::table('cm_sales_contract_order')->insert([
                            'cm_sales_contract_id'=>$input['sales_contract'],
                            'mr_order_entry_order_id' => $orderId,
                            'order_qty' => $input['order_qty'],
                            'stl_no' => $input['stl_no'],
                            'order_no' => $order->order_code,
                            'order_fob' => 0,
                            'additional_cost' =>0,
                            'contract_fob' => 0,
                            'contract_value' => 0,
                            'cm_sales_contract_amend_id' => $sales_contact_amend->id,
                            'destination' => '',
                            'stl_id' => $input['mr_style_stl_id'],
                            'fabric_article_id' => '',
                            'fabric_art_name' => '',
                            'fabric_supplier_id' => '',
                            'fabric_supplier' => '',
                            'order_exfactory_date' => '',
                            'po_info' => '',
                            'stl_garment_description' => '',
                            'order_type'=> 2,
                        ]);
                    }

                }
            }

            DB::commit();
            $data['message'] = "Order Entry Successfully.";
            $data['type'] = 'success';
            $data['url'] = url("/merch/order-costing/$orderId");
            /*if ($input['order_type'] == '2') {
                $data['url'] = url("/merch/order-tracking/create?order_id=$orderId&type=sample");
            }else{
                $data['url'] = url("/merch/order-costing/$orderId");
            }*/
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data["type"] = "error";
            $data["message"] = $bug;
            return response()->json($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        try {
            $view_type = $request->view_type;
            $order = OrderEntry::orderInfoWithStyle($id);
            $pagesize = "";

            // bom and costing information;
            $poBomNCosting = DB::table("mr_order_bom_costing_booking")
                ->where("order_id", $id)
                ->get();
            $materialCategory = collect(item_category_by_id());
            $catItem = collect(item_by_id());
            $supplier = collect(supplier_by_id());
            $article = collect(article_by_id());
            $materialColor = collect(material_color_by_id());

            if ($poBomNCosting != null) {
                $poBomNCosting = $poBomNCosting->map(function ($item) use (
                    $materialCategory,
                    $catItem,
                    $supplier,
                    $article,
                    $materialColor
                ) {
                    $q = collect($item)->toArray();
                    $q["mcat_id"] =
                        $materialCategory[$q["mr_material_category_mcat_id"]]
                        ->mcat_id ?? "0";
                    $q["mcat_name"] =
                        $materialCategory[$q["mr_material_category_mcat_id"]]
                        ->mcat_name ?? "";

                    $q["item_name"] =
                        $catItem[$q["mr_cat_item_id"]]->item_name ?? "";
                    $q["item_code"] =
                        $catItem[$q["mr_cat_item_id"]]->item_code ?? "";
                    $q["dependent_on"] =
                        $catItem[$q["mr_cat_item_id"]]->dependent_on ?? "";
                    $q["mr_material_sub_cat_id"] =
                        $catItem[$q["mr_cat_item_id"]]
                        ->mr_material_sub_cat_id ?? "";
                    $q["description"] =
                        $catItem[$q["mr_cat_item_id"]]->description ?? "";
                    $q["tab_index"] =
                        $catItem[$q["mr_cat_item_id"]]->tab_index ?? "";

                    $q["sup_id"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_id ?? "";
                    $q["cnt_id"] =
                        $supplier[$q["mr_supplier_sup_id"]]->cnt_id ?? "";
                    $q["sup_name"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_name ?? "";
                    $q["sup_address"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_address ?? "";
                    $q["sup_type"] =
                        $supplier[$q["mr_supplier_sup_id"]]->sup_type ?? "";
                    $q["status"] =
                        $supplier[$q["mr_supplier_sup_id"]]->status ?? "";
                    $q["unit_id"] =
                        $supplier[$q["mr_supplier_sup_id"]]->unit_id ?? "";

                    $q["art_name"] =
                        $article[$q["mr_article_id"]]->art_name ?? "";
                    $q["composition"] =
                        $article[$q["mr_article_id"]]->composition ?? "";
                    $q["construction"] =
                        $article[$q["mr_article_id"]]->construction ?? "";

                    $q["clr_name"] =
                        $materialColor[$q["clr_id"]]->clr_name ?? "";
                    $q["clr_code"] =
                        $materialColor[$q["clr_id"]]->clr_code ?? "";
                    $q["clr_description"] =
                        $materialColor[$q["clr_id"]]->clr_description ?? "";

                    return $q;
                });
            }
            $orderBomCost = collect($poBomNCosting)->groupBy("mcat_name", true);

            $poCatMcatFabs = $poBomNCosting->where(
                "mr_material_category_mcat_id",
                1
            );
            $poCatMcatSwings = $poBomNCosting->where(
                "mr_material_category_mcat_id",
                2
            );
            $poCatMcatFinishing = $poBomNCosting->where(
                "mr_material_category_mcat_id",
                3
            );

            $special_operations = DB::table("mr_order_operation_n_cost AS oc")
                ->leftJoin(
                    "mr_operation AS o",
                    "oc.mr_operation_opr_id",
                    "=",
                    "o.opr_id"
                )
                ->where("oc.mr_order_entry_order_id", $id)
                ->where("oc.opr_type", 2)
                ->get();

            $other_cost = DB::table("mr_order_bom_other_costing")
                ->where("mr_order_entry_order_id", $id)
                ->first();
            $styleImages = DB::table("mr_style_image")
                ->where("mr_stl_id", $order->mr_style_stl_id)
                ->get();
            if ($view_type == "search" || $view_type == "view") {
                return view(
                    "merch.order.order_profile_search",
                    compact(
                        "order",
                        "pagesize",
                        "poCatMcatFabs",
                        "poCatMcatSwings",
                        "poCatMcatFinishing",
                        "special_operations",
                        "other_cost",
                        "styleImages",
                        "orderBomCost"
                    )
                );
            } else {
                return view(
                    "merch.order.show",
                    compact(
                        "order",
                        "pagesize",

                        "poCatMcatFabs",
                        "poCatMcatSwings",
                        "poCatMcatFinishing",
                        "special_operations",
                        "other_cost"
                    )
                );
            }
        } catch (\Exception $e) {
            $data["type"] = "error";
            $data["message"] = $e->getMessage();
            return "error";
        }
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
            $order = OrderEntry::orderInfoWithStyle($id);
            $unitList = unit_by_id();
            $unitList = collect($unitList)->pluck("hr_unit_name", "hr_unit_id");
            $prodUnitList = DB::table('hr_unit')
                ->whereIn('hr_unit_id', [1,2,3,8,16,17])
                ->pluck("hr_unit_name", "hr_unit_id")
                ->toArray();
            $buyerList = buyer_by_id();
            $seasonList = season_by_id();
            $getRes = Reservation::getReservationIdWiseReservation(
                $order->res_id
            );
            $getOrd = OrderEntry::getResIdWiseOrder($order->res_id);
            $resQty =
                ($getRes->res_quantity ?? 0) - $getOrd->sum + $order->order_qty;
            $poQty = PurchaseOrder::getPoOrderSumQtyOrderIdWise($id);
            $poQty = $poQty ?? 0;
            $styleSizeGroup = DB::table('mr_stl_size_group as a')
            ->leftJoin(
                'mr_product_size as b',
                'a.mr_product_size_group_id',
                'b.mr_product_size_group_id'
            )->where('a.mr_style_stl_id', $order->mr_style_stl_id)
            ->select('b.*')->get();
            $mr_order_size_qty = DB::table('mr_order_size_qty')->where('order_id', $id)->get()->keyBy('mr_product_size_id')->toArray();
            collect($styleSizeGroup)->map(function ($q) use ($mr_order_size_qty) {
                $q->quantity = $mr_order_size_qty[$q->id]->quantity ?? null;
                $q->mr_order_size_qty_id = $mr_order_size_qty[$q->id]->id ?? null;
                return $q;
            });

            return view("merch.order.edit",
                compact(
                    "order",
                    "unitList",
                    "buyerList",
                    "poQty",
                    "resQty",
                    "seasonList",
                    "unitList",
                    "styleSizeGroup",
                    "prodUnitList"
                )
            );
        } catch (\Exception $e) {
            return "error";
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
        $input = $request->all();
        // return $input["lsa_status"];
        $data["type"] = "error";
        $yearMonth = explode("-", $input["ord_year_month"]);
        $input["order_month"] = $yearMonth[1];
        $input["order_year"] = $yearMonth[0];
        // return $input;
        // dd($input['product_no']);
        // dd($input);
        $checkPcd = date('Y-m-25', strtotime('-1 month', strtotime($input['ord_year_month'].'-01')));
        /*if($checkPcd > $input['pcd']){
            $data['error_type'] = 'pcd';
            $data['short_message'] = 'Your PCD date must be at least or above '.$checkPcd;
            $data['message'] = 'Your PCD date must be at least or above '.$checkPcd.', based on the order month';
            return response()->json($data);
        }*/
        // dd($data, $input);
        DB::beginTransaction();
        try {
            // get order
            $ordId = OrderEntry::where("order_id", $id)->first();
            if ($ordId == null) {
                $data["message"] = "Order Not Found!";
            }
            // check production lead time
            if (!in_array($input['order_type'], [5,9])) {
                $prodLeadTime = Carbon::parse(date('Y-m-d',strtotime($input["pcd"])))->diffInDays(Carbon::parse($input["order_delivery_date"]));
                if(abs($prodLeadTime) < 21){
                    $data['message'] = 'As per the policy, the production lead time is a minimum of 21 days, while the lead time is '.$prodLeadTime.' days based on your input.';
                    return $data;
                }
            }


            $order_qty_changed = false;
            // update order

            if ($ordId->order_qty != $request->order_qty) {
                $order_qty_changed = true;
            }
            $old_qty = $ordId->order_qty;
            $reservation = Reservation::where([
                'hr_unit_id' => $input['hr_unit_id'],
                'b_id' => $ordId->style->mr_buyer_b_id,
                'res_month' => date("m", strtotime($input['order_year'] . '-' . $input['order_month'])),
                'res_year' => $input['order_year'],
                'prd_type_id' => $ordId->style->prd_type_id,
            ])->first();
            $data['updatedData'] = [
                "order_month" => $input["order_month"],
                "res_id" => $reservation->id,
                "order_year" => $input["order_year"],
                "order_ref_no" => $input["order_ref_no"],
                "order_qty" => $input["order_qty"],
                "order_delivery_date" => $input["order_delivery_date"],
                "pcd" => $input["pcd"],
                "unit_change_status" => $input["unit_change_status"],
                "changed_unit_id" => $input["hr_unit_id"],
                "order_type" => $input["order_type"],
                "prod_unit" => $input["prod_unit"],
                "lsa_status" => $input["lsa_status"] ?? "",
                "product_no" => $input["product_no"],
                "updated_by" => auth()->user()->id,
            ];

            $updated = $ordId->update($data['updatedData']);

            if($updated){
                $data['updatedData']['id'] = $id;
                $data['updatedData']['unit_name'] = $this->unitById($input["hr_unit_id"]);
                $data['updatedData']['prod_unit_name'] = $this->unitById($input["prod_unit"]);
            }
            // dd($ordId);
            // dd($id);
            // $this->logFileWrite("Order Data Updated", $ordId->order_id);

            if ($order_qty_changed = true) {
                $order_bom_costings = DB::table('mr_order_bom_costing_booking')->where(['order_id' => $request->order_id])->get();
                if (!$order_bom_costings->isEmpty()) {
                    foreach ($order_bom_costings as $key => $costing) {
                        $bookingStatus = $costing->booking_status;
                        if($costing->booking_ref_id != null && $request->order_qty > $old_qty){
                            $bookingStatus = 2;
                        }
                        DB::table("mr_order_bom_costing_booking")
                            ->where("id", $costing->id)
                            ->update([
                                "garments_qty" => $request->order_qty,
                                "precost_req_qty" => number_format(
                                    (float) $costing->consumption *
                                        $request->order_qty,
                                    4,
                                    ".",
                                    ""
                                ),
                                "precost_value" => number_format(
                                    (float) $costing->precost_unit_price *
                                        ($costing->consumption *
                                            $request->order_qty),
                                    4,
                                    ".",
                                    ""
                                ),
                                'booking_status' => $bookingStatus
                            ]);
                    }

                    /*if ($request->order_qty > $old_qty) {
                        $mr_bookings = DB::table('mr_booking as mb')
                            ->leftJoin('mr_booking_masters as mbm', 'mb.mr_booking_id', 'mbm.mr_booking_id')
                            ->select('mb.id', 'mb.mr_booking_id')
                            ->where([['mb.order_id', $ordId->order_id], ['mb.booking_type', 'order_costing'], ['mbm.category', 'Assort']])
                            ->whereIn('mb.mr_order_bom_costing_booking_id', collect($order_bom_costings)->pluck('id')->all())
                            ->get();

                        if (!$mr_bookings->isEmpty()) {
                            $mr_booking_ids = collect($mr_bookings)->pluck('mr_booking_id')->unique()->all();
                            DB::table('mr_booking')->whereIn('mr_booking_id', $mr_booking_ids)->update(['booking_status' => 3]);
                            DB::table('mr_booking_masters')->whereIn('mr_booking_id', $mr_booking_ids)->update(['booking_status' => 3]);
                        }
                    }*/
                }
            }
            if ($ordId->unit_change_status == 1) {
                $getProcess = OrderEntry::getProcess();
                $getBuyer = buyer_by_id();
                if (
                    $getProcess != null &&
                    count($getProcess->active_process) > 0
                ) {
                    $firstStage = $getProcess->active_process[0];
                    // dd($firstStage);
                    $approval = [
                        "process_id" => $firstStage->id,
                        "approval_name" => "order_unit",
                        "description" => "Order Unit Change Approval",
                        "subject_type" => "App\Models\Merch\OrderEntry",
                        "subject_id" => $ordId->order_id,
                        "causer_type" => "App\User",
                        "position" => 1,
                        "stage_status" => $firstStage->serial,
                        "permission" => $firstStage->permission,
                        "created_by" => auth()->user()->id,
                        "created_at" => date("Y-m-d H:i:s"),
                    ];
                    $mail_notification_data = $approval;

                    $mail_notification_data["notifiable_type"] = "order_unit";
                    $mail_notification_data["order_code"] = $ordId->order_code;
                    $mail_notification_data["from_unit"] =
                        $ordId->unit->hr_unit_name;
                    $mail_notification_data["to_unit"] =
                        $ordId->changed_unit->hr_unit_name;
                    $mail_notification_data["buyer"] = isset(
                        $getBuyer[$ordId->style->mr_buyer_b_id]
                    )
                        ? $getBuyer[$ordId->style->mr_buyer_b_id]->b_name
                        : "";
                    $notified_users = [];

                    $users = User::permission($firstStage->permission)->get();
                    if (!$users->isEmpty()) {
                        foreach ($users as $user) {
                            $buyer_permissions = explode(
                                ",",
                                $user->buyer_permissions
                            );
                            if (
                                in_array(
                                    $ordId->mr_buyer_b_id,
                                    $buyer_permissions
                                )
                            ) {
                                array_push($notified_users, $user->id);
                                $mail_notification_data["btn_link"] = url(
                                    "verify-order-unit-change-approval-url?email=" .
                                        $user->email .
                                        "&&_token=" .
                                        base64_encode("order_unit")
                                );
                                $user->notify(
                                    (new OrderUnitApprovalNotification(
                                        $mail_notification_data
                                    ))->delay(now()->addSeconds(2))
                                );
                            }
                        }
                    }
                    $approval["notified_id"] = implode(",", $notified_users);
                    MrCommonApproval::insertOrIgnore($approval);

                    $planner_mail_data = [
                        "mail_subject" =>
                        "Buyer " .
                            $mail_notification_data["buyer"] .
                            " Order Unit Change Approval Notification - " .
                            $mail_notification_data["order_code"],
                        "mail_body" =>
                        'This is to inform you that Order No. <b>"' .
                            $mail_notification_data["order_code"] .
                            '"</b> of the buyer
                    <b>' .
                            $mail_notification_data["buyer"] .
                            "</b> requested to change the unit from <b>" .
                            $mail_notification_data["from_unit"] .
                            '</b> to
                    <b>' .
                            $mail_notification_data["to_unit"] .
                            "</b>.",
                    ];

                    $planning_users = User::whereIn("email", [
                        "noor.plan@aql-bd.com",
                        "sium@cuttingedgebd.com",
                    ])->get();

                    foreach ($planning_users as $user) {
                        $user->notify(
                            (new PlannerNotification(
                                $planner_mail_data
                            ))->delay(now()->addSeconds(2))
                        );
                    }
                    $data["type"] = "success";
                    $data["message"] =
                        "Order Unit Change Request Send for Approval.";
                    Cache::forget("typewise_approval_count");
                } else {
                    // $reservation = Reservation::where([
                    //     'hr_unit_id' => $input['hr_unit_id'],
                    //     'b_id' => $ordId->style->mr_buyer_b_id,
                    //     'res_month' => date("m", strtotime($input['order_year'] . '-' . $input['order_month'])),
                    //     'res_year' => $input['order_year'],
                    //     'prd_type_id' => $ordId->style->prd_type_id,
                    // ])->first();
                    $ordId->update([
                        "unit_change_status" => 2,
                        "unit_id" => $input["hr_unit_id"],
                        "lsa_status" => $input["lsa_status"]??'',
                        "prod_unit" => $input["prod_unit"],
                        "changed_unit_id" => null,
                    ]);
                    $data["type"] = "success";
                    $data["message"] = "Order Unit Changed successfully";
                }
            } else {
                $data["message"] = "Order Updated Successfully!";
            }
            // $data['message'] = "Order Updated Successfully!";

            $data["url"] = url()->previous();

            // if(config('app.env') != 'local' && (float)$ordId->style->stl_smv > 0){
            //     $this->orderOrcStore($ordId->mr_style_stl_id, $ordId->order_id);
            // }

            if (isset($input['order_type']) && $input['order_type'] == '2') {
                $mr_order_size_qty_ids = DB::table('mr_order_size_qty')->where('order_id', $ordId->order_id)->pluck('id');
                $new_mr_order_size_qty_ids = [];
                foreach ($input['size_qty'] as $sKey => $sValue) {
                    if (!isset($sValue) || $sValue == '0') {
                        continue;
                    }
                    $MrOrderSizeQty = MrOrderSizeQty::updateOrCreate(
                            ['mr_product_size_id' => $sKey, 'order_id' => $ordId->order_id],
                            [
                                'mr_product_size_id' => $sKey,
                                'quantity' => $sValue,
                            ]
                        );
                    $new_mr_order_size_qty_ids[] = $MrOrderSizeQty->id;
                }
                $removed_mr_order_size_qty_ids = array_diff($mr_order_size_qty_ids->toArray(), $new_mr_order_size_qty_ids);
                DB::table('mr_order_size_qty')->whereIn('id', $removed_mr_order_size_qty_ids)->delete();
            }else{
                DB::table('mr_order_size_qty')->where('order_id', $ordId->order_id)->delete();
            }
            // if(config('app.env') != 'local' && (float)$ordId->style->stl_smv > 0){
            //     $this->orderOrcStore($ordId->mr_style_stl_id, $ordId->order_id);
            // }
            DB::commit();
            $data["type"] = "success";
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data["message"] = $bug;
            return response()->json($data);
        }
    }

    private function unitById($id){
        $unitList = DB::table('hr_unit')->select('hr_unit_short_name')->where('hr_unit_id', $id)->first();
        return $unitList->hr_unit_short_name ?? '';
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

    public function listNew(Request $request)
    {
        $orderType = order_type_category();
        $orderTypeMap = collect($orderType)->pluck('value', 'key');
        $lc_contract_no = DB::table('cm_sales_contract')->pluck('lc_contract_no','id');
        $query = DB::table('mr_order_entry as moe')
            ->leftJoin('mr_style as ms', 'ms.stl_id', '=', 'moe.mr_style_stl_id')
            ->select(
                'moe.order_code',
                'moe.high_priority',
                'moe.unit_id',
                'moe.prod_unit',
                'moe.mr_buyer_b_id',
                'moe.mr_style_stl_id',
                'moe.mr_brand_br_id',
                'moe.mr_season_se_id',
                'ms.prd_type_id',
                'ms.stl_no',
                'moe.order_qty',
                'moe.order_month',
                'moe.order_year',
                'moe.order_delivery_date',
                'moe.pcd',
                'moe.order_id',
                'moe.order_type',
                'moe.bom_status',
                'moe.costing_status',
                'moe.lsa_status',
                'moe.sales_contract_id',
                'moe.order_ref_no',
                'moe.product_no',
                // 'moe.mill',
                DB::raw("
                    CASE
                        WHEN CHAR_LENGTH(moe.mill) > 15
                        THEN CONCAT(SUBSTRING(moe.mill, 1, 15), '...')
                        ELSE moe.mill
                    END AS mill
                "),
                DB::raw("
                    CASE
                        WHEN moe.high_priority = 'HV' THEN 'HV'
                        WHEN moe.high_priority = 'SL' THEN 'SL'
                        WHEN moe.high_priority = 'HV_SL' THEN 'HV & SL'
                        ELSE 'Regular'
                    END AS high_priority_label
                "),
                DB::raw("CONCAT(moe.order_year, '-', LPAD(moe.order_month, 2, '0')) as yr_mon"),
                'moe.is_tba'
            )
            // ->whereNoTNull('moe.order_delivery_date')
            ->whereNoTNull('ms.stl_no')
            ->whereIn('moe.mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->orderBy('order_delivery_date', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('moe.order_code', 'like', "%{$request->search}%")
                ->orWhere('ms.stl_no', 'like', "%{$request->search}%")
                ->orWhere('moe.mill', 'like', "%{$request->search}%")
                ->orWhere('moe.order_qty', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request, $lc_contract_no, $orderTypeMap) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'unit_id':
                                    $q->where('moe.unit_id', $value);
                                    break;
                                case 'order_type':
                                    $matchedOrderType = collect($orderTypeMap)->first(function ($code, $type) use ($value) {
                                        return Str::startsWith(strtolower($type), strtolower($value));
                                    });

                                    if ($matchedOrderType !== null) {
                                        $q->where('moe.order_type', $matchedOrderType);
                                    }
                                    break;
                                case 'order_code':
                                    $q->where('moe.order_code', 'like', "%{$value}%");
                                    break;
                                case 'mill':
                                    $q->where('moe.mill', 'like', "%{$value}%");
                                    break;
                                case 'high_priority_label':
                                    if($value == 'N') {
                                        $q->where('moe.high_priority', $value)
                                            ->orWhereNull('moe.high_priority');
                                    }else {
                                        $q->where('moe.high_priority', $value);
                                    }
                                    break;
                                case 'mr_buyer_b_id':
                                    $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
                                    $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('moe.mr_buyer_b_id', $filteredBuyerIds);
                                    break;
                                case 'mr_brand_br_id':
                                    $brandList = collect(brand_by_id())->pluck('br_name', 'br_id');
                                    $filteredBrandIds = $brandList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('moe.mr_brand_br_id', $filteredBrandIds);
                                    break;
                                case 'mr_season_se_id':
                                    $seasonList = collect(season_by_id())->pluck('se_name', 'se_id');
                                    $filteredSeasonIds = $seasonList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('moe.mr_season_se_id', $filteredSeasonIds);
                                    break;
                                case 'prd_type_id':
                                    $productList = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
                                    $filteredProductIds = $productList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('ms.prd_type_id', $filteredProductIds);
                                    break;
                                case 'sales_contract_id':
                                    $sales_contract_ids = $lc_contract_no->filter(function($item, $key) use ($value) {
                                        return $item == $value;
                                    })->keys();
                                    $sales_contract_ids_array = $sales_contract_ids->all();
                                    $q->whereIn('moe.sales_contract_id', $sales_contract_ids_array);
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });
        if(!empty($request->order_delivery_date_from) && !empty($request->order_delivery_date_to)) {
            $query->whereBetween('moe.order_delivery_date', [$request->order_delivery_date_from, $request->order_delivery_date_to]);
        }

        if(!empty($request->pcd_from) && !empty($request->pcd_to)) {
            $query->whereBetween('moe.pcd', [$request->pcd_from, $request->pcd_to]);
        }

        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }
        
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $ordIds = collect($results->items())->pluck('order_id')->toArray();
        $getMasterOrd = DB::table('mr_order_ref_liability as r')
            ->leftJoin('mr_order_entry as o', 'r.master_order_id', 'o.order_id')
            ->whereIn('r.order_id', $ordIds)
            ->where('r.qty', '>', 0)
            ->pluck('o.order_code', 'r.order_id');
        $getBom = DB::table('mr_order_bom_costing_booking as bom')
            ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
            ->whereIn('bom.order_id', $ordIds)
            ->where('bom.mr_material_category_mcat_id', 1)
            ->where('i.ref_item', 'fabric')
            ->pluck('bom.mr_article_id', 'bom.order_id');
        
        $getArticle = [];
        if(count($getBom) > 0) {
            $artId = array_values($getBom->toArray());
            $getArticle = collect(article_by_id())->whereIn('id', $artId)->pluck('art_name', 'id');
        }

        $orderFob = DB::table("mr_order_bom_other_costing")
            ->whereIn('mr_order_entry_order_id', $ordIds)
            ->pluck("agent_fob", "mr_order_entry_order_id");
        $orderPoQty = DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id as order_id', DB::raw('SUM(po_qty) as qty'))
            ->whereIn('mr_order_entry_order_id', $ordIds)
            ->whereNotIn('po_status', [3])
            ->groupBy('mr_order_entry_order_id')
            ->pluck('qty', 'order_id');
        $booking = DB::table('mr_booking')
            ->select('order_id')
            ->whereIn('order_id', $ordIds)
            ->get()
            ->keyBy('order_id');

        $results->getCollection()->transform(function ($q) use ($getMasterOrd, $orderFob, $orderPoQty, $booking, $getBom, $getArticle) {
            $q->master_flag = isset($getMasterOrd[$q->order_id])?1:0;
            $q->master_order = $getMasterOrd[$q->order_id] ?? '';
            $q->order_fob = $orderFob[$q->order_id] ?? 0;
            $q->po_qty = $orderPoQty[$q->order_id] ?? 0;
            $q->article_id = $getBom[$q->order_id] ?? null;
            $q->article = $q->article_id != null?($getArticle[$q->article_id]??null):null;
            return $q;
        });
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function markAsTba(OrderEntry $order)
    {
        try {
            if ($order->is_tba) {
                throw new UserDisplayableException("The order '$order->order_code' as already marked as TBA.");
            }

            $order->is_tba = true;
            $order->tba_at = Carbon::now();
            $order->tba_by = auth()->user()->id;

            $order->save();

            return response()->json(['status' => 'success', 'message' => "The order '$order->order_code' is marked as TBA successfully!"], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 400);
        }
    }

    public function unmarkAsTba(OrderEntry $order)
    {
        try {
            if (!$order->is_tba) {
                throw new UserDisplayableException("The order '$order->order_code' as already unmarked as TBA.");
            }

            $order->is_tba = false;
            $order->tba_at = Carbon::now();
            $order->tba_by = auth()->user()->id;

            $order->save();

            return response()->json(['status' => 'success', 'message' => "The order '$order->order_code' is unmarked as TBA successfully!"], 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 400);
        }
    }

    private function exportToExcel($query)
    {
        $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $brandList = collect(brand_by_id())->pluck('br_name', 'br_id');
        $seasonList = collect(season_by_id())->pluck('se_name', 'se_id');
        $productList = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
        $orderFob = DB::table("mr_order_bom_other_costing")->pluck("agent_fob", "mr_order_entry_order_id");
        $lc_contract_no = DB::table('cm_sales_contract')->pluck('lc_contract_no','id');
        $filename = 'Order-List.xlsx';

        $orderTypeMap = [
            "1" => "Bulk",
            "2" => "Sample",
            "3" => "Combine",
            "4" => "Chemical",
            "5" => "SMS"
        ];

        $costingStatusMap = [
            1 => [1 => "Costing Approved", 2 => "Costing On Process", 3 => "Costing Rejected"],
            'default' => "Costing Incomplete"
        ];

        $orderPoQty = PurchaseOrder::orderWisePoQty();

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($buyerList, $unitList, $brandList, $seasonList, $productList, $orderFob, $orderTypeMap, $costingStatusMap, $orderPoQty, $lc_contract_no) {
            $monthName = date('M', mktime(0, 0, 0, $row->order_month, 10));
            $monthYear = $monthName . ' ' . substr($row->order_year, -2);

            $costingStatus = $costingStatusMap[$row->bom_status][$row->costing_status] ?? $costingStatusMap['default'];

            $orderType = $orderTypeMap[$row->order_type] ?? 'Unknown';

            $totalPoQty = $orderPoQty[$row->order_id] ?? 0;
            if ($totalPoQty == 0) {
                $poStatus = 'PO Not Entry';
            } else if ($totalPoQty != $row->order_qty) {
                $poStatus = 'Order & PO Qty Mismatched, PO won\'t be transferred to planning!';
            } else {
                $poStatus = 'PO Completed';
            }

            return [
                'Order No' => $row->order_code,
                'Order Unit' => $unitList[$row->unit_id] ?? "",
                'Production Unit' => $unitList[$row->prod_unit] ?? "",
                'Buyer' => $buyerList[$row->mr_buyer_b_id] ?? "",
                'Brand' => $brandList[$row->mr_brand_br_id] ?? "",
                'Season' => $seasonList[$row->mr_season_se_id] ?? "",
                'Product' => $productList[$row->prd_type_id] ?? "",
                'Sales Contract' => $lc_contract_no[$row->sales_contract_id] ?? "",
                'Style No' => $row->stl_no,
                'Affiliate' => $row->lsa_status,
                'Qty' => $row->order_qty,
                'Month Year' => $monthYear,
                'ODD' => $row->order_delivery_date,
                'PCD' => $row->pcd,
                'FOB' => $orderFob[$row->order_id] ?? "",
                'Type' => $orderType,
                'Cost' => $costingStatus,
                'PO' => $poStatus,
            ];
        });

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }

    public function list()
    {
        $team = [];
        $getBuyer = buyer_by_id();
        $getUnit = unit_by_id();
        $getSeason = season_by_id();
        $getBrand = brand_by_id();
        $getProduct = product_type_by_id();
        // return $getUnit;
        $edit_order = auth()->user()->can("Edit Order");
        $order_to_po = auth()->user()->can("Order to PO");
        $bom_generate = auth()->user()->can("BOM Generate");
        $order_view = auth()->user()->can("Order View");
        $costing_view = auth()->user()->can("Costing View");
        $order_copy = auth()->user()->can("Order Copy");
        $unlock_order = auth()->user()->can("Unlock Order");
        $order_quick_view = auth()->user()->can("Order Quick View");
        $order_costing = auth()->user()->can("Order Costing");
        $place_to_po = auth()->user()->can("Place To PO");
        $order_bom_view = auth()->user()->can("Order BOM View");
        $po_list = auth()->user()->can("PO List");
        $booking_report = auth()->user()->can("Booking Report");
        $getBooking = DB::table('mr_booking')
            ->select('order_id')
            ->get()
            ->keyBy('order_id');

        $data = OrderEntry::getOrderListDelieryWithStyleResIdWise();
        /*$data = DB::table('mr_order_entry as o')
            ->select('o.*', 's.mr_brand_br_id', 's.stl_no', 's.mr_season_se_id', 's.stl_year', 's.prd_type_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->whereIn('o.mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->orderBy('o.order_delivery_date', 'DESC')
            ->get();*/
        $orderPoQty = PurchaseOrder::orderWisePoQty();

        $orderIds = collect($data)->pluck("order_id");
        $orderFOB = DB::table("mr_order_bom_other_costing")
            //->whereIn('mr_order_entry_order_id', $orderIds)
            ->pluck("agent_fob", "mr_order_entry_order_id");
        return DataTables::of($data)
            ->addIndexColumn()
            // ->addColumn('costing_status_color', ' ')
            // ->addColumn('status_color', ' ')
            ->addColumn("order_code", function ($data) {
                return '<a class="add-new" id="order-view-click-' .
                    $data->order_id .
                    '" data-orderid="' .
                    $data->order_id .
                    '" data-type="Order View" data-toggle="tooltip" data-placement="top" title="" data-original-title="Order View">' .
                    $data->order_code .
                    "</a>";
            })
            ->addColumn("b_name", function ($data) use ($getBuyer) {
                return $getBuyer[$data->mr_buyer_b_id]->b_shortname ?? "";
            })
            ->addColumn("hr_unit_name", function ($data) use ($getUnit) {
                return $getUnit[$data->unit_id]["hr_unit_short_name"] ?? "";
            })
            ->editColumn("br_name", function ($data) use ($getBrand) {
                return $getBrand[$data->style->mr_brand_br_id]->br_name ?? "";
            })
            ->addColumn("se_name", function ($data) use ($getSeason) {
                $seName =
                    $getSeason[$data->mr_season_se_id]->se_name ?? "";
                return $seName .
                    "-" .
                    date("y", strtotime($data->style->stl_year . "-01-01")) ??
                    "";
            })
            ->addColumn("prd_type_name", function ($data)use($getProduct) {
                return $getProduct[$data->style->prd_type_id]->prd_type_name??'';
            })
            ->addColumn("stl_no", function ($data) {
                // return Str::limit($data->style->stl_no ?? '', 50 , ' ...');
                return $data->style->stl_no ?? "";
            })
            ->addColumn("po_status", function ($data) use ($orderPoQty) {
                $totalPoQty = $orderPoQty[$data->order_id] ?? 0;

                if ($totalPoQty == 0) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Not Entry"><i class="las la-exclamation-triangle text-yellow f-25"></i></a>';
                } elseif ($totalPoQty != $data->order_qty) {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Order & PO Qty Mismatched, PO won\'t be transferred to planning!"><i class="lar la-times-circle text-red f-25"></i></a>';
                } else {
                    return '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO Completed"><i class="las la-check-circle text-green f-25"></i></a>';
                }
            })
            ->addColumn("order_type_name", function ($data) {

                if ($data->order_type == 1) {
                    return 'Bulk';
                } elseif ($data->order_type == 2) {
                    return 'Sample';
                } elseif ($data->order_type == 3) {
                    return 'Combine';
                } elseif ($data->order_type == 4) {
                    return 'Chemical';
                } elseif ($data->order_type == 5) {
                    return 'SMS';
                }
            })
            ->editColumn('ord_year_month', function($data){
                $monthName = date('M', mktime(0, 0, 0, $data->order_month, 10));
                return $monthName.' '.substr($data->order_year, -2);
            })
            ->editColumn("order_delivery_date", function ($data) {
                return date('Y-m-d', strtotime($data->order_delivery_date));
                // return custom_short_date_format($data->order_delivery_date);
            })
            ->editColumn("fob", function ($data) use ($orderFOB) {
                return $orderFOB[$data->order_id] ?? 0;
            })
            ->editColumn("costing_status", function ($data) {
                $costingStatus = "pending";
                $backgroundColor = "";
                if ($data->bom_status == 1 && $data->costing_status == 2) {
                    $costingStatus =
                        '<i class="las la-recycle text-yellow f-25"></i>';
                    $msg = "Costing On Process";
                } elseif (
                    $data->bom_status == 1 &&
                    $data->costing_status == 1
                ) {
                    $costingStatus =
                        '<i class="las la-check-circle text-green f-25"></i>';
                    $msg = "Costing Approved";
                } elseif (
                    $data->bom_status == 1 &&
                    $data->costing_status == 3
                ) {
                    $costingStatus =
                        '<i class="lar la-times-circle text-red f-25"></i>';
                    $msg = "Costing Rejected";
                } else {
                    $costingStatus =
                        '<i class="las la-exclamation-triangle text-yellow f-25"></i>';
                    $msg = "Costing Incomplete";
                }
                return $html =
                    '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="' .
                    $msg .
                    '" href="javascript::void(0);" style="color:white !important" onClick="showApprovalHistory(' .
                    $data->order_id .
                    ',1)">' .
                    $costingStatus .
                    "</a>";
            })
            /*->editColumn("status", function ($data) {
                if ($data->unit_change_status == 1) {
                    $changeStatus =
                        '<i class="las la-recycle text-yellow f-25"></i>';
                    $msg = "Unit Change On Process";
                } elseif ($data->unit_change_status == 2) {
                    $changeStatus =
                        '<i class="las la-check-circle text-green f-25"></i>';
                    $msg = "Unit Change Approved";
                } elseif ($data->unit_change_status == 3) {
                    $changeStatus =
                        '<i class="lar la-times-circle text-red f-25"></i>';
                    $msg = "Unit Change Rejected";
                } else {
                    $changeStatus =
                        '<i class="las la-minus text-black f-25"></i>';
                    $msg = "No Unit Change";
                }

                return $html =
                    '<a data-toggle="tooltip" data-placement="top" title="" data-original-title="' .
                    $msg .
                    '" href="javascript::void(0);" style="color:white !important" onClick="showApprovalHistory(' .
                    $data->order_id .
                    ',2)">' .
                    $changeStatus .
                    "</a>";
            })*/

            ->addColumn("action", function ($data) use (
                $orderPoQty,
                $edit_order,
                $order_to_po,
                $bom_generate,
                $order_view,
                $costing_view,
                $order_copy,
                $unlock_order,
                $order_quick_view,
                $order_costing,
                $place_to_po,
                $order_bom_view,
                $po_list,
                $booking_report
            ) {
                $totalPoQty = $orderPoQty[$data->order_id] ?? 0;
                $return = "<center>
                             <div class=\"btn-group\">
                            <a type=\"button\" class=\" dropdown-toggle\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\" title=\"Action\">
                            <i class=\"las la-cog icon-action action-icon-group\"></i>
                            </a><div class=\"dropdown-menu text-center\">";
                if (($data->unit_change_status != 1) && $edit_order) {

                    $return .= "<a href='#' class=\"dropdown-item btn-dropdown-icon btn btn-sm btn-secondary add-new\"
                        data-type=\"Order Edit\"
                        data-toggle=\"tooltip\"
                        title=\"Order Edit\"
                        data-orderid=\"$data->order_id\">
                        <center>
                        <i class=\"las ace-icon fa fa-pencil icon-color-edit \"></i>
                        </center>
                    </a>";
                }

                $bomClass =
                    $data->bom_status == 1 ? "btn-primary" : "btn-warning";
                $costingStyle =
                    $data->costing_status == 1
                    ? "color: #0ed3fe;"
                    : "color: #fda363;";

                if ($order_costing) {
                    $return .=
                        '<a href="' .
                        url("merch/order-costing/" . $data->order_id) .
                        '"
                class="dropdown-item btn btn-sm btn-dropdown-icon" data-toggle="tooltip"
                title="Order Details Costing">
                <i style="' .
                        $costingStyle .
                        '"  class="las la-dollar-sign icon-action"></i>

                </a>';
                }

                if (($data->bom_status == 1) && ($data->costing_status == 1) && $order_to_po) {
                    $return .=
                        "<a href='" .
                        url("merch/po-order?order_id=$data->order_id") .
                        "'
                               class=\"dropdown-item btn btn-sm btn-dropdown-icon btn-secondary '.$bomClass.'\"
                               data-toggle=\"tooltip\"
                               title=\"Order to PO\">
                              <center>
                              <i class=\"las la-shopping-cart icon-color-orderTOpo\"></i>
                              </center>
                              </a>";
                }

                if ($bom_generate) {
                    $return .=
                        '<a href="' .
                        url("merch/order/orderSingleview/" . $data->order_id) .
                        '"
                    class="dropdown-item btn btn-sm btn-dropdown-icon" data-toggle="tooltip"
                    title="BOM Generate">
                    <i class="las la-file-invoice icon-action"></i>

                    </a>';
                }
                if ($order_view) {
                    $return .=
                        '<a href="' .
                        url(
                            "merch/orders/" .
                                $data->order_id .
                                "?view_type=view"
                        ) .
                        '"class="dropdown-item btn btn-sm btn-dropdown-icon" data-toggle="tooltip"
                    title="View Order">
                    <i class="las la-eye icon-action"></i></a>';
                }
                if ($costing_view) {
                    $return .=
                        '<a href="' .
                        url(
                            "merch/orders/costingView/" .
                                $data->order_id .
                                "/view"
                        ) .
                        '"class="dropdown-item btn btn-sm btn-dropdown-icon" data-toggle="tooltip"
                    title="Costing View">
                    <i class="las la-eye icon-action"></i></a>';
                }
                if ((auth()->user()->hasRole("Super Admin")) && ($order_copy)) {
                    $return .= "<a class=\"dropdown-item btn btn-sm btn-dropdown-icon text-white\" data-toggle=\"tooltip\" title=\"Order Copy\" href='order_copy_search?order_no=$data->order_id'>
                    <center>
                    <i class=\"ace-icon fa fa-copy bigger-120 icon-color-edit\"></i>
                    </center>
                      </a>";
                }
                /*if (($totalPoQty == 0) && ($data->costing_status == 1) && ($unlock_order)) {
                    $return .= "<a class=\"dropdown-item btn btn-sm btn-dropdown-icon text-white\" data-toggle=\"tooltip\" title=\"Unlock Order\" onClick='showUnlockOrderModal($data->order_id)'>
                    <center>
                    <i class=\"ace-icon fa fa-unlock bigger-120 icon-color-edit\"></i>
                    </center>
                      </a>";
                }*/
                $return .= "</div>";
                $return .= "</div> </center>";
                return $return;
            })
            ->addColumn("hidden_action", function ($data) use (
                $orderPoQty,
                $edit_order,
                $order_to_po,
                $bom_generate,
                $order_view,
                $costing_view,
                $order_copy,
                $unlock_order,
                $order_quick_view,
                $order_costing,
                $place_to_po,
                $order_bom_view,
                $po_list,
                $booking_report,
                $getBooking
            ) {
                $return = '';
                $totalPoQty = $orderPoQty[$data->order_id] ?? 0;
                if ($order_quick_view) {
                    $return .=
                        '<a class="add-new dropdown-item btn btn-md iq-header popover-text" data-type="Order View" id="order-view-' .
                        $data->order_id .
                        '" data-orderid="' .
                        $data->order_id .
                        '" data-ordercode="'.$data->order_code.'" ><i class="las la-fighter-jet icon-action"></i> Order Quick View</a>';
                }
                $editClass = "disabled-color";
                $editDisble = "disabled";
                if ($data->unit_change_status != 1) {
                    $editClass = "";
                    $editDisble = "";
                }
                if ($edit_order) {
                    $return .=
                        '<a href="#" data-type="Order Edit" data-orderid="' .
                        $data->order_id .
                        '" data-ordercode="'.$data->order_code.'" class="dropdown-item btn btn-md iq-header popover-text add-new ' .
                        $editClass .
                        '"' .
                        $editDisble .
                        '><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Order Edit</a>';
                }
                if ($order_costing) {
                    $return .=
                        '<a href="' .
                        url("merch/order-costing/$data->order_id") .
                        '" data-ordercode="'.$data->order_code.'" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-dollar-sign icon-action"></i> Order Costing</a>';
                }
                $poClass = "disabled-color";
                $poDisble = "disabled";
                if ($data->bom_status == 1 && $data->costing_status == 1) {
                    $poClass = "";
                    $poDisble = "";
                }

                if ($place_to_po) {
                    $return .=
                        '<a href="' .
                        url("merch/po-order?order_id=$data->order_id") .
                        '" data-ordercode="'.$data->order_code.'" class="dropdown-item btn btn-md iq-header popover-text ' .
                        $poClass .
                        '"' .
                        $poDisble .
                        '><i class="ace-icon fa fa-cart-plus icon-color-edit bigger-120"></i>  Place To PO</a>';
                }
                if ($order_bom_view) {
                    $return .=
                        '<a href="' .
                        url("merch/order/orderSingleview/$data->order_id") .
                        '" data-ordercode="'.$data->order_code.'" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-file-invoice icon-action"></i> Order BOM View</a>';
                }
                if ($order_view) {
                    $return .=
                        '<a href="' .
                        url("merch/orders/$data->order_id?view_type=view") .
                        '" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order View</a>';
                }
                if ($costing_view) {
                    $return .=
                        '<a href="' .
                        url("merch/orders/costingView/$data->order_id/view") .
                        '" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order Costing View</a>';
                }
                $poliClass = "";
                $poliDisble = "";
                if ($totalPoQty == 0) {
                    $poliClass = "disabled-color";
                    $poliDisble = "disabled";
                }
                if ($po_list) {
                    $return .=
                        '<a href="#" data-type="PO List" data-orderid="' .
                        $data->order_id .
                        '" data-ordercode="'.$data->order_code.'" class="dropdown-item btn btn-md iq-header popover-text add-new ' .
                        $poliClass .
                        '"' .
                        $poliDisble .
                        '><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  PO List</a>';
                }
                if ($booking_report) {
                    $return .=
                        '<a href="#" data-type="Booking Report" data-orderid="' .
                        $data->order_id .
                        '" data-ordercode="'.$data->order_code.'" class="dropdown-item btn btn-md iq-header popover-text add-new"><i class="ace-icon las la-file-invoice icon-color-edit bigger-120"></i>  Booking Report</a>';
                }
                $unlClass = "disabled-color";
                $unlDisble = "disabled";
                if ($totalPoQty == 0 && $data->costing_status == 1 && !isset($getBooking[$data->order_id])) {
                    $unlClass = "";
                    $unlDisble = "";
                }
                if ($unlock_order) {
                    $return .=
                        '<a class="dropdown-item btn btn-md popover-text ' .
                        $unlClass .
                        '"' .
                        $unlDisble .
                        ' onClick="showUnlockOrderModal(' .
                        $data->order_id .
                        ')"><i class="ace-icon fa fa-lock icon-color-edit bigger-120"></i> Order Unlock</a>';
                }
                return $return;
            })

            ->rawColumns([
                "order_code",
                "po_status",
                "hr_unit_name",
                "b_name",
                "se_name",
                "prd_type_name",
                "stl_no",
                "order_qty",
                "ord_year_month",
                "order_delivery_date",
                "fob",
                "costing_status",
                "pcd",
                "action",
                "hidden_action",
                "order_type_name",
            ])
            ->make(true);
    }

    public function approvalHistory(int $order_id, int $type)
    {
        $type = $type == 1 ? "order_costing" : "order_unit";
        $approval_history = OrderEntry::approvalHistory($order_id, $type);
        $data["approval_history"] = collect($approval_history)->map(function (
            $q
        ) {
            $q->notified_users = "";
            if (!empty($q->notified_id) && $q->status == 0) {
                $notified_users = explode(",", $q->notified_id);
                $users = User::whereIn("id", $notified_users)->get();
                $users = collect($users)
                    ->pluck("name")
                    ->all();
                $q->notified_users = implode(", ", $users);
            }

            return $q;
        });
        return view("merch/orders/approval_history", $data)->render();
    }
    public function unitChangeHistory(int $order_id)
    {
        $approval_history = OrderEntry::approvalHistory(
            $order_id,
            "order_unit"
        );
        $data["approval_history"] = collect($approval_history)->map(function (
            $q
        ) {
            $q->notified_users = "";
            if (!empty($q->notified_id) && $q->status == 0) {
                $notified_users = explode(",", $q->notified_id);
                $users = User::whereIn("id", $notified_users)->get();
                $users = collect($users)
                    ->pluck("name")
                    ->all();
                $q->notified_users = implode(", ", $users);
            }

            return $q;
        });
        return view("merch/orders/approval_history", $data)->render();
    }

    public function monthReservatiionCheck(Request $request)
    {
        //   $style_info = Style::getStyleIdWiseStyleInfo($request->stl_id, ['stl_id', 'stl_no', 'prd_type_id', 'mr_season_se_id', 'stl_year', 'mr_brand_br_id', 'mr_buyer_b_id', 'unit_id', 'stl_product_name']);
        $style_info = Style::getStyleIdWiseStyleInfo($request->stl_id, [
            "stl_id",
            "stl_no",
            "prd_type_id",
            "mr_season_se_id",
            "stl_year",
            "mr_brand_br_id",
            "mr_buyer_b_id",
            "stl_product_name",
        ]);
        $style_info->mnthyr = $request->mnthyr;
        $style_info->unit_id = $request->unit;
        // dd($style_info);
        $style_info = (array) $style_info;
        $reservation = $this->getReserData($style_info, $request);
        /*$reservation = Reservation::getReservationForOrderEntry(
            (array) $style_info
        );*/
        // dd($reservation );
        if ($reservation != null) {
            $order = OrderEntry::getResIdWiseOrder($reservation->id);
            $orderQty = $order->sum ?? 0;
            // dd($reservation->id);
            $reservation->resbalance = $reservation->res_quantity - $orderQty;
            // dd($reservation);
        } else {
            $reservation = (object) [];
            $reservation->resbalance = null;
        }

        return response()->json($reservation);
    }

    public function getReserData($style_info, $request)
    {
        $reservation = Reservation::getReservationForOrderEntry($style_info);
        if ($reservation == null && isset($request->prdType) && $request->prdType != '') {
            $style_info['prd_type_id'] = $request->prdType;
            $reservation = Reservation::getReservationForOrderEntry($style_info);
        }
        return $reservation;
    }

    # Order New Copy form
    public function orderCopySearchForm(Request $request)
    {
        if (!empty($request->order_no)) {
            $id = $request->order_no;
            $order = OrderEntry::orderInfoWithStyle($request->order_no);
            $reservation = Reservation::getReservationIdWiseReservation(
                $order->res_id
            );
            $style = Style::getStyleIdWiseStyleInfo($order->mr_style_stl_id, [
                "stl_id",
                "stl_no",
                "prd_type_id",
                "mr_season_se_id",
                "stl_year",
                "mr_brand_br_id",
                "mr_buyer_b_id",
                "unit_id",
                "stl_product_name",
                "stl_smv",
            ]);
            $season = season_by_id();
            $productType = product_type_by_id();
            $brand = brand_by_id();
            $list = unit_by_id();
            $unitId = $list[$order->unit_id]["hr_unit_id"] ?? "";
            $unitList = collect($list)
                ->pluck("hr_unit_name", "hr_unit_id")
                ->toArray();
            $buyerList = buyer_by_id();
            return view(
                "merch/order/order_copy_form",
                compact(
                    "style",
                    "season",
                    "productType",
                    "brand",
                    "unitList",
                    "buyerList",
                    "reservation",
                    "unitId",
                    "order"
                )
            );
        } else {
            return view("merch.order.create");
        }
    }
    # Order New copy data
    public function orderCopy(Request $request)
    {
        $input = $request->all();
        $data["type"] = "error";
        $input["created_by"] = auth()->user()->id;
        if (!isset($input["hr_unit_id"])) {
            $input["hr_unit_id"] = $input["unit_id"];
        } else {
            $input["unit_id"] = $input["hr_unit_id"];
        }
        if (!isset($input["b_id"])) {
            $input["b_id"] = $input["mr_buyer_b_id"];
        } else {
            $input["mr_buyer_b_id"] = $input["b_id"];
        }
        DB::beginTransaction();
        try {
            $resYearMonth = explode("-", $input["res_year_month"]);
            $input["res_month"] = $resYearMonth[1];
            $input["res_year"] = $resYearMonth[0];
            $order = OrderEntry::getResIdWiseOrder($input["res_id"]);
            $orderQty = $order->sum ?? 0;
            $input["res_quantity"] = $input["res_quantity"] + $orderQty;
            // check reservation exists
            $getRes = Reservation::checkReservationExists($input);
            if ($getRes == true) {
                $up = Reservation::findOrFail($input["res_id"]);
                $up->update($input);
            } else {
                // create reservation
                $input["res_id"] = Reservation::create($input)->id;
            }

            // check & create order base on mr_style_stl_id
            if (
                $input["mr_style_stl_id"] == null &&
                $input["mr_style_stl_id"] == ""
            ) {
                DB::rollback();
                $data["message"] = "Style Not Found!";
                return response()->json($data);
            } else {
                $styleSizeGroup = StyleSizeGroup::getSizeGroupIdStyleWise(
                    $input["mr_style_stl_id"]
                );
                if (!$styleSizeGroup) {
                    DB::rollback();
                    $data["stl_size_group"] = "not found";
                    $data["message"] = "Size Group Not Found!";
                    return response()->json($data);
                }
            }
            // check order qty > reservation qty
            if ($input["order_qty"] > $input["res_quantity"]) {
                DB::rollback();
                $data["message"] =
                    "Order quantity can't be larger then Reservation Quantity!";
                return response()->json($data);
            }
            $ordYearMonth = explode("-", $input["order_year_month"]);
            $input["order_month"] = $ordYearMonth[1];
            $input["order_year"] = $ordYearMonth[0];
            $input["bom_status"] = 0;
            $input["costing_status"] = 0;
            // order entry
            $input["order_code"] = make_order_number(
                $input,
                $input["order_year"]
            );

            $checkOrder = OrderEntry::getCheckOrderExists($input);

            if ($checkOrder == true) {
                DB::rollback();
                $data["message"] = "Order Already Exists";
                return response()->json($data);
            }

            $orderId = OrderEntry::create($input)->order_id;

            // Data copy from Order Bom
            $orderBom = OrderBomCostingBooking::getOrderBomOrderIdWiseSelectItemIdName(
                $request->order_no
            );

            // Order BOM create
            $orderBOMCosting = collect($orderBom)->map(function ($q) use (
                $orderId
            ) {
                $bomNCosting = collect($q)->toArray();
                $bomNCosting["order_id"] = $orderId;
                $bomNCosting["created_by"] = auth()->user()->id;
                unset($bomNCosting["id"]);
                return $bomNCosting;
            });

            //order Bom store
            OrderBomCostingBooking::insert($orderBOMCosting->toArray());

            // data copy from order operation and cost
            $orderOperationNCost = OrderOperationNCost::getOrderIdWiseOperationNCost(
                $request->order_no
            )->toArray();

            // order Special operation create
            $orderSP = collect($orderOperationNCost)->map(function ($q) use (
                $input,
                $orderId
            ) {
                $sp = collect($q)->toArray();
                $sp["mr_order_entry_order_id"] = $orderId;
                unset($sp["order_op_id"]);
                return $sp;
            });
            OrderOperationNCost::insert($orderSP->toArray());

            // data copy from order bom and other costing
            $orderBomOtherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting(
                $request->order_no
            );

            // order other costing create
            $ordOtherCosting = collect($orderBomOtherCosting)->toArray();
            $ordOtherCosting["mr_order_entry_order_id"] = $orderId;
            unset($ordOtherCosting["id"]);

            OrderBomOtherCosting::insert($ordOtherCosting);

            Style::where("stl_id", $request->mr_style_stl_id)->update([
                // 'stl_type' => 'B',
                "stl_type" => "Bulk",
            ]);

            $data["message"] = "Order Entry Successfully.";
            $data["type"] = "success";
            $data["url"] = url("/merch/orders?view=$orderId");
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data["message"] = $bug;
            return response()->json($data);
        }
    }

    public function sizeGroupAdd(Request $request)
    {
        DB::beginTransaction();
        try {
            DB::table("mr_stl_size_group")->updateOrInsert(
                ["mr_style_stl_id" => $request->mr_style_stl_id],
                [
                    "mr_product_size_group_id" =>
                    $request->mr_product_size_group_id,
                ]
            );

            $data["message"] = "Size Group add Successfully.";
            $data["type"] = "success";
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data["message"] = $bug;
            $data["type"] = "error";
            return response()->json($data);
        }
    }

    public function checkReservtionForUnitChange(Request $request)
    {
        if ($request->ajax()) {
            $product_type_id = Style::getStyleIdWiseStyleInfo(
                $request->style_id,
                ["prd_type_id"]
            );

            $reservation = Reservation::where([
                "hr_unit_id" => $request->unit_id,
                "b_id" => $request->buyer_id,
                "prd_type_id" => $product_type_id->prd_type_id,
                "res_month" => date(
                    "m",
                    strtotime($request->year . "-" . $request->month)
                ),
                "res_year" => $request->year,
            ])->first();

            // dd($reservation);
            $data = [];
            if (!empty($reservation)) {
                // $changedQty = OrderEntry::getQuantityOfApprovalOrder($res_id); // quantiy of those order what is waitng for approval
                $data["res_id"] = $reservation["id"];
                // $getRes = Reservation::getReservationIdWiseReservation($res_id);
                $getOrd = OrderEntry::getResIdWiseOrder($data["res_id"]);
                $data["resQty"] =
                    ($reservation->res_quantity ?? 0) - $getOrd->sum;
                $data['resYarMonth'] = $reservation->res_year .'-'.$reservation->res_month;
            } else {
                $data["resQty"] = 0;
            }
            return Response::json($data);
        }
    }

    public function unitReservtion(Request $request)
    {
        $data['type'] = 'error';
        try {
            $product_type_id = Style::getStyleIdWiseStyleInfo(
                $request->style_id,
                ["prd_type_id"]
            );
            if($product_type_id == null){
                $data['message'] = 'Style Production Type Not Found!';
                return Response::json($data);
            }

            $reservation = Reservation::where([
                "hr_unit_id" => $request->unit_id,
                "b_id" => $request->buyer_id,
                "prd_type_id" => $product_type_id->prd_type_id,
                "res_month" => date(
                    "m",
                    strtotime($request->year . "-" . $request->month)
                ),
                "res_year" => $request->year,
            ])->first();
            $data = [];
            if (!empty($reservation)) {
                $data["res_id"] = $reservation["id"];
                $getOrd = OrderEntry::getResIdWiseOrder($data["res_id"]);
                $data["res_sewing_smv"] = ($reservation->res_sewing_smv ?? 0);
                $data["res_qty"] = ($reservation->res_quantity ?? 0) - $getOrd->sum;
                $data['res_yar_month'] = $reservation->res_year .'-'.$reservation->res_month;
                $data['type'] = 'success';
            } else {
                $data['message'] = 'Reservation Not Found!';
                $data["res_qty"] = 0;
                return Response::json($data);
            }
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return Response::json($data);
    }

    public function costingView($id, $view_type)
    {
        $data = $this->bomCostingProcess($id);
        // dd($data);
        if($data['type'] == 'error') {
            return $data;
        }
        $values = $data['values'];
        // dd($values);
        if ($view_type == "search" || $view_type == "view") {
            return view("merch.order.costing_view", $values);
        } elseif ($view_type == "pdf") {
            $values["poCatMcatFabs"] = $values['poBomNCosting']->where("mr_material_category_mcat_id", 1);
            $values["poCatMcatSwings"] = $values['poBomNCosting']->where("mr_material_category_mcat_id", 2);
            $values["poCatMcatFinishing"] = $values['poBomNCosting']->where("mr_material_category_mcat_id", 3);
            
            $pdf = PDF::loadView("merch.order.order_costing_pdf", $values);
            return $pdf->download("order_costing.pdf");
        } else {
            return view("merch.order.show", $values);
        }
    }

    public function bomCostingProcess($id='')
    {
        $data['type'] = 'error';
        try {
            $order = OrderEntry::with([
                'style'
            ])->find($id);
            $order->style->prd_type_name = product_type_by_id()[(int) $order->style->prd_type_id]
                ->prd_type_name ?? null;
            $order->wash_name = DB::table("mr_stl_wash_type as a")
                ->leftjoin("mr_wash_type as b", "a.mr_wash_type_id", "b.id")
                ->where("a.mr_style_stl_id", $order->style->stl_id)
                ->select("b.wash_name")
                ->get() ?? null;
            $userIds = collect([
                $order->created_by,
                $order->review_by,
                $order->approve_by,
            ])->filter()->unique()->values();
            
            $user_information = DB::table("users")
                ->leftJoin(
                    "hr_as_basic_info",
                    "users.associate_id",
                    "=",
                    "hr_as_basic_info.associate_id"
                )
                ->leftJoin(
                    "hr_designation",
                    "hr_as_basic_info.as_designation_id",
                    "=",
                    "hr_designation.hr_designation_id"
                )
                ->leftJoin(
                    "hr_department",
                    "hr_as_basic_info.as_department_id",
                    "=",
                    "hr_department.hr_department_id"
                )
                ->select(
                    "users.id as user_id",
                    "users.name as name",
                    "hr_designation.hr_designation_name as designation_name",
                    "hr_department.hr_department_name as department_name"
                )
                ->whereIn('users.id', $userIds)
                ->get()
                ->keyBy('user_id');
            $order->prepared_by = $user_information[$order->created_by]??[];
            // master order
            $masterOrder = DB::table('mr_order_ref_liability as l')
                ->select('o.order_id', 'o.order_code', DB::raw("SUM(CASE WHEN l.order_id = $id THEN l.qty ELSE 0 END) as lib_qty"))
                ->leftJoin('mr_order_entry as o', 'l.master_order_id', 'o.order_id')
                ->where('l.order_id', $id)
                ->groupBy('l.master_order_id')
                ->get();
            $order->master_order = [];
            if(count($masterOrder) > 0) {
                $order->master_order = $masterOrder;
            }

            if ($order->costing_status == 1) {
                $order->checked_by = $user_information[$order->review_by]??[];;
                $order->approved_by = $user_information[$order->approve_by]??[];
            }
            
            $pagesize = "";

            // bom and costing information;
            $poBomNCosting = DB::table("mr_order_bom_costing_booking as bom")
                // ->select('bom.*', DB::raw('(bom.precost_unit_price * ((bom.consumption*bom.extra_percent)/100 + bom.consumption)) AS total_price'))
                ->select('bom.*', 'bom.pi_qty as post_pi_qty', 'bom.pi_consumption as post_pi_consumption', DB::raw(' ((bom.consumption*bom.extra_percent)/100 + bom.consumption) AS total_consumption'))
                ->where("order_id", $id)
                ->get();
            $bomByIdData = collect($poBomNCosting)->keyBy('id');

            /*$orderSellingFob = DB::table("mbmcomm.export_child_po_info as ex")
                    ->select(
                        DB::raw('ROUND(SUM(po.selling_fob * ex.inv_qty) / SUM(ex.inv_qty), 4) AS weighted_fob'),
                        'ex.mr_order_entry_order_id AS order_id',
                    )
                    ->leftJoin("mr_purchase_order as po", "po.po_id", "ex.mr_purchase_order_id")
                    ->where('ex.export_master_id', '<>', NULL)
                    ->where('ex.mr_order_entry_order_id', $id)
                    ->groupBy('ex.mr_order_entry_order_id')
                    ->get()->first()->weighted_fob ?? 0;*/
            $purchaseOrders = DB::table('mbmcomm.export_child_po_info as a')
                ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
                ->select('a.mr_order_entry_order_id as order_id','a.inv_qty as ship_qty','a.value as ship_value', 'e.buyer_id', 'e.inspection_charge', 'e.pli_discount', 'e.spl_discount', 'e.transport_charge', 'e.total_discount_amount', 'e.invoice_value'
                )
                ->when($id, function ($q) use ($id) {
                    $q->where('a.mr_order_entry_order_id', $id);
                })
                ->get()
                ->map(function ($q) {
                    if ($q->buyer_id == 51) {
                        $q->ship_value -= ($q->inspection_charge / 100) * $q->ship_value;

                    } elseif ($q->buyer_id == 44) {
                        $discount = ($q->pli_discount ?? 0) + ($q->spl_discount ?? 0);
                        $q->ship_value = $q->ship_value - ($discount / 100 * $q->ship_value)
                            + ($q->ship_qty * ($q->transport_charge ?? 0));

                    } elseif ($q->buyer_id == 167) {
                        if ($q->invoice_value > 0) {
                            $q->ship_value -= $q->ship_value * (($q->total_discount_amount ?? 0) / $q->invoice_value);
                        }

                    } elseif ($q->buyer_id == 171) {
                        $q->ship_value -= ($q->ship_value * 0.061);
                    }

                    return $q;
                })
                ->groupBy('order_id')
                ->mapWithKeys(function($q) {
                    $totalQty = $q->sum('ship_qty');
                    $totalValue = $q->sum('ship_value');

                    return [
                        $q->first()->order_id => ($totalQty > 0 && $totalValue > 0)
                            ? round($totalValue / $totalQty, 2)
                            : 0
                    ];
                });
            $orderSellingFob = $purchaseOrders[$id]??0;

            // dd($orderSellingFob);

            // pi
            $getPiData = DB::table('cm_pi_details as pd')
                ->select('pd.id as pi_details_id', 'pd.pi_qty', 'pd.pi_value', 'pd.mr_order_bom_costing_booking_id as bom_id', 'pd.uom', 'pm.pi_no', 'pm.id', 'pm.ref_pi_id', 'pd.garments_qty',
                    DB::raw("
                        COALESCE(AVG(psd.pi_unit_consumption), pd.consumption) AS consumption
                    ")
                )
                ->leftJoin('cm_pi_master as pm', 'pd.pi_id', 'pm.id')
                ->leftJoin('cm_pi_size_details as psd', 'pd.id', 'psd.cm_pi_details_id')
                ->where('pd.order_id', $id)
                ->where('pd.pi_value', '>', 0)
                ->where('pm.cancel_status', 0)
                ->groupBy('pd.pi_id', 'pd.mr_order_bom_costing_booking_id')
                ->get();
            // dd($getPiData);
            $getConePi = collect($getPiData)->where('uom', 8)->pluck('pi_details_id')->unique(); // 8 for cone
            $getConePiDetails = [];
            if(count($getConePi) > 0){
                $pi_details = DB::table('cm_pi_size_details as cps')
                    ->join('mr_tex_count as t','cps.tex_id','t.id')
                    ->leftJoin('cm_pi_details as pd', 'cps.cm_pi_details_id', 'pd.id')
                    ->whereIn('cps.cm_pi_details_id', $getConePi)
                    ->where('cps.pi_unit_consumption','>',0)
                    ->selectRaw("cps.pi_unit_consumption,cps.pi_price,t.length,cps.cm_pi_details_id,cps.pi_qty,cps.pi_value,cps.clr_id,pd.mr_order_bom_costing_booking_id as bom_id")
                    ->orderBy('cps.id','asc')
                    ->get();
                // dd($pi_details);
                $count_color = $pi_details->pluck('clr_id')->unique()->filter()->count();
                /*if($count_color > 0)
                {
                    $first_clr_id = $pi_details->first()->clr_id;
                    $pi_details = $pi_details->filter(fn($item) => $item->clr_id == $first_clr_id || empty($item->clr_id))->map(function($q){
                        $q->per_unit_price = $q->pi_price && $q->length?(($q->pi_price/$q->length)??0):0;
                        $q->per_garment_price = $q->length?($q->pi_unit_consumption * $q->pi_price)/$q->length:0;
                        $q->per_consumption = $q->length?$q->pi_unit_consumption/$q->length:0;
                        return $q;
                    });
                }else{
                    $pi_details = $pi_details->map(function($q){
                        $q->per_unit_price = $q->pi_price && $q->length?(($q->pi_price/$q->length)??0):0;
                        $q->per_garment_price = $q->length?($q->pi_unit_consumption * $q->pi_price)/$q->length:0;
                        $q->per_consumption = $q->length?$q->pi_unit_consumption/$q->length:0;
                        return $q;
                    });
                }*/

                if ($count_color > 0) {
                    $first_clr_id = $pi_details
                                    ->groupBy('clr_id')
                                    ->map(fn($group) => $group->count())
                                    ->sortDesc()
                                    ->keys()
                                    ->first();  
                    $pi_details = $pi_details->filter(fn($item) => $item->clr_id == $first_clr_id || empty($item->clr_id));
                }
                // dd($pi_details);
                // Map to calculate prices and consumption
                $pi_details = $pi_details->map(function ($q) {
                    $q->per_unit_price = ($q->pi_price && $q->length) ? ($q->pi_price / $q->length) : 0;
                    $q->per_garment_price = ($q->pi_unit_consumption * $q->per_unit_price);
                    $q->per_consumption = $q->length ? $q->pi_unit_consumption / $q->length : 0;
                    return $q;
                });
                // dd($pi_details);
                $getConePiDetails = $pi_details->groupBy('bom_id')->map(function($q, $bomId){
                        $piCon = $q->avg('pi_unit_consumption');
                        $piPUnit = $q->sum('per_unit_price');
                        $piPGmt = $q->avg('pi_unit_consumption');
                        return [
                            'consumption'  => number_format($q->avg('pi_unit_consumption') ?? 0, 6, '.', ''),
                            'unit_price'   => number_format($piPUnit ?? 0, 6, '.', ''),
                            'qty'          => $q->sum('pi_qty') ?? 0,
                            // 'total_price'  => number_format($piPUnit*$piPGmt ?? 0, 6, '.', ''),
                            'total_price'  => number_format($q->sum('per_garment_price') ?? 0, 6, '.', ''),
                        ];
                    });
                // dd($getConePiDetails);
            }
            $getPiGmt = [];
            // $getPiGmt = $getPiData->groupBy('bom_id')->map(function($q){
            //     return [
            //         'garment_qty' => $q->sum('garments_qty')??0,
            //     ];
            // });

            $piRefId = collect($getPiData)->pluck('ref_pi_id')->unique()->filter()->values();
            if(count($piRefId) > 0){
                $getPiData = collect($getPiData)->whereNotIn('id', $piRefId)->all();
            }
            $getPI = collect($getPiData)->groupBy('bom_id', true);
            // dd($getPI);
            // sales contract and file
            $getSCF = DB::table('cm_sales_contract as sc')
                ->select('sc.lc_contract_no', 'cm.file_no')
                ->leftJoin('cm_file as cm', 'sc.file_no_id', 'cm.id')
                ->where('sc.id', $order->sales_contract_id)
                ->first()??'';
            if($getSCF != ''){
                $order->sales_contract_no = $getSCF->lc_contract_no??'';
                $order->file_no = $getSCF->file_no??'';
            }

            $actYdsExpr = DB::raw('SUM(CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END) as act_yds');

            // Fabric inventory with BOM costing ID
            $fabricInventory = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select([
                    'f.gi_order_id as order_id',
                    'f.item_id',
                    'gid.created_at',
                    'gid.mr_order_bom_costing_booking_id as obcb_id',
                    $actYdsExpr,
                ])
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gi_child_id', '=', 'gid.id')
                ->where('f.gi_order_id', $id)
                ->groupBy('gid.mr_order_bom_costing_booking_id', 'f.gi_order_id', 'f.item_id', 'gid.created_at')
                ->get()
                ->keyBy('obcb_id');

            // Fabric inventory grouped by order_id + item_id (could be merged if needed)
            $fabricOrder = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select([
                    'f.gi_order_id as order_id',
                    'f.item_id',
                    $actYdsExpr,
                ])
                ->where('f.gi_order_id', $id)
                ->groupBy('f.gi_order_id', 'f.item_id')
                ->get()
                ->keyBy(function ($item) {
                    return "{$item->order_id}-{$item->item_id}";
                });

            // Trims inventory grouped by BOM costing ID
            $trimsInventory = DB::table('mbm_store_inventory.st_accessories_details as f')
                ->select([
                    'f.order_id',
                    'gid.mr_cat_item_id as item_id',
                    'gid.created_at',
                    'gid.mr_order_bom_costing_booking_id as obcb_id',
                    DB::raw('SUM(CASE WHEN f.qty > 0 THEN f.qty ELSE f.receive_qty END) as act_yds'),
                ])
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gate_in_details_id', '=', 'gid.id')
                ->where('f.order_id', $id)
                ->groupBy('gid.mr_order_bom_costing_booking_id', 'f.order_id', 'gid.mr_cat_item_id', 'gid.created_at')
                ->get()
                ->keyBy('obcb_id');
            // issue
            $getIssuedRaw = DB::table('mbm_store_inventory.st_inventory as si')
                ->selectRaw("
                    si.item_id,
                    si.order_id,
                    o.order_code,
                    fcr.gi_order_id,
                    CONCAT_WS('-', COALESCE(fcr.gi_order_id, si.order_id), si.item_id) as gi_order_item,
                    CONCAT_WS('-', si.order_id, si.item_id) as order_item,
                    SUM(si.issued_qty) as total_issue_qty,
                    AVG(CASE WHEN si.unit_price > 0 THEN si.unit_price END) as total_issue_price
                ")
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'si.roll', '=', 'fcr.roll_no')
                ->leftJoin('mr_order_entry as o', function($join) {
                    $join->on('o.order_id', '=', DB::raw('COALESCE(fcr.gi_order_id, si.order_id)'));
                })
                ->where('si.order_id', '=', $id)
                ->groupByRaw('fcr.gi_order_id, si.order_id, si.item_id, o.order_code')
                ->get();

            $getIssued = $getIssuedRaw->groupBy('order_item', true)->map(function ($items) {
                $first = $items->first();

                return [
                    'order_item' => $first->order_item,
                    'total_issue_qty' => $items->sum('total_issue_qty') ?? 0,
                    'total_issue_price' => round($items->avg('total_issue_price') ?? 0, 2),
                    'history' => $items->map(function ($item) {
                        return [
                            'order_no' => $item->gi_order_id ? $item->order_code : 'N/A',
                            'total_issue_qty' => $item->total_issue_qty,
                            'total_issue_price' => round($item->total_issue_price, 2),
                        ];
                    })->values(),
                ];
            });
            // dd($getIssued);
            // dd($fabricInventory, $fabricOrder, $trimsInventory);
            $materialCategory = collect(item_category_by_id());
            $catItem = collect(item_by_id());
            $supplier = collect(supplier_by_id());
            $article = collect(article_by_id());
            $materialColor = collect(material_color_by_id());
            // get production data
            $prodOrd = DB::table('mr_purchase_order as a')
                ->select(
                    'a.mr_order_entry_order_id as order_id',
                    DB::raw("SUM(
                        (SELECT SUM(dp.prod_qty)
                         FROM daily_productions as dp
                         WHERE dp.po_id = a.po_id
                           AND dp.status = 'Out'
                           AND dp.mr_operation_type_id = '1')
                    ) as cutting"),
                    DB::raw("SUM(
                        (SELECT SUM(dp.prod_qty)
                         FROM daily_productions as dp
                         WHERE dp.po_id = a.po_id
                           AND dp.status = 'Out'
                           AND dp.mr_operation_type_id = '2')
                    ) as sewing"),
                    DB::raw("SUM(
                        (SELECT SUM(dp.prod_qty - dp.rewash_qty)
                         FROM daily_productions as dp
                         WHERE dp.po_id = a.po_id
                           AND dp.status = 'Out'
                           AND dp.mr_operation_type_id = '9'
                           AND dp.wash_send_unit_id NOT IN ('17', '8'))
                    ) as wash"),
                    DB::raw("SUM(
                        (SELECT SUM(dp.prod_qty)
                         FROM daily_productions as dp
                         WHERE dp.po_id = a.po_id
                           AND dp.status = 'Out'
                           AND dp.mr_operation_type_id = '3')
                    ) as finishing"),
                    DB::raw("SUM(
                        (SELECT SUM(dp.packing_qty)
                         FROM mbm_production.pr_po_packing as dp
                         WHERE dp.po_id = a.po_id
                           AND dp.lock_status = '1')
                    ) as packing"),
                    DB::raw("SUM(
                        (SELECT SUM(dp.shift_qty)
                         FROM mbm_production.pr_challan_child as dp
                         WHERE dp.po_id = a.po_id)
                    ) as ship_qty")
                )
                ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
                ->whereNotNull('a.po_no')
                ->whereNotNull('a.po_qty')
                ->where('b.order_id', $id)
                ->groupBy('a.mr_order_entry_order_id')
                ->first();
            // gsl prod
            $getGslProduction = DB::table('mbm_os.os_daily_productions')
                ->selectRaw('mr_order_id as order_id, po_id,
                    SUM(cutting_qty) as cutting_qty, 
                    SUM(sewing_qty) as sewing_qty,
                    SUM(wash_qty) as wash_qty, 
                    SUM(finish_qty) as finish_qty, 
                    SUM(packing_qty) as packing_qty, 
                    SUM(ship_qty) as ship_qty
                ')
                ->where('mr_order_id', $id)
                ->groupBy('mr_order_id')
                ->first();
            
            if ($getGslProduction ) {
                $prodOrd->cutting   += $getGslProduction->cutting_qty;
                $prodOrd->sewing    += $getGslProduction->sewing_qty;
                $prodOrd->finishing += $getGslProduction->finish_qty;
                $prodOrd->packing   += $getGslProduction->packing_qty;
            }
            

            $shipQty = DB::table('mbmcomm.export_child_po_info')->where('mr_order_entry_order_id', $id)->whereNull('hub_export_master_id')->sum('inv_qty');
     
            if($prodOrd != null) {
                $prodOrd->cut_to_ship_ratio = 0;
                if($prodOrd->cutting > 0 && $prodOrd->ship_qty > 0) {
                    $prodOrd->cut_to_ship_ratio = round(($prodOrd->ship_qty / $prodOrd->cutting) * 100, 2);
                } 
                $prodOrd->ship_qty = $shipQty;
            }else {
                $prodOrd = collect([]);
                $prodOrd->ship_qty = 0;
            }
            if ($poBomNCosting != null) {
                $poBomNCosting = $poBomNCosting->map(function ($item) use ($order, $materialCategory, $catItem, $supplier, $article, $materialColor, $getPI, $getConePiDetails, $fabricInventory, $fabricOrder, $trimsInventory, $getPiGmt, $prodOrd, $getIssued) {
                    $q = collect($item)->toArray();
                    $q["mcat_id"] = $materialCategory[$q["mr_material_category_mcat_id"]]
                        ->mcat_id ?? "0";
                    $q['garments_qty'] = $order->order_qty;
                    $q["mcat_name"] = $materialCategory[$q["mr_material_category_mcat_id"]]
                        ->mcat_name ?? "";
                    $q["item_name"] = $catItem[$q["mr_cat_item_id"]]->item_name ?? "";
                    $q["item_code"] = $catItem[$q["mr_cat_item_id"]]->item_code ?? "";
                    $q["dependent_on"] = $catItem[$q["mr_cat_item_id"]]->dependent_on ?? "";
                    $q["mr_material_sub_cat_id"] = $catItem[$q["mr_cat_item_id"]]->mr_material_sub_cat_id ?? "";
                    $q["description"] = $catItem[$q["mr_cat_item_id"]]->description ?? "";
                    $q["tab_index"] = $catItem[$q["mr_cat_item_id"]]->tab_index ?? "";

                    $q["sup_id"] = $supplier[$q["mr_supplier_sup_id"]]->sup_id ?? "";
                    $q["cnt_id"] = $supplier[$q["mr_supplier_sup_id"]]->cnt_id ?? "";
                    $q["sup_name"] = $supplier[$q["mr_supplier_sup_id"]]->sup_name ?? "";
                        if($q['sup_name'] != '') {
                        $q['sup_name'] = Str::limit($q["sup_name"], 15);
                    }
                    $q["sup_address"] = $supplier[$q["mr_supplier_sup_id"]]->sup_address ?? "";
                    $q["sup_type"] = $supplier[$q["mr_supplier_sup_id"]]->sup_type ?? "";
                    $q["status"] = $supplier[$q["mr_supplier_sup_id"]]->status ?? "";
                    $q["unit_id"] = $supplier[$q["mr_supplier_sup_id"]]->unit_id ?? "";
                    $extraQty = ($q['consumption'] * $q['extra_percent'])/100;
                    $unit_consumption = number_format((float)$extraQty + $q['consumption'], 4, '.', '');
                    // $q['total_price'] = number_format((float)($unit_consumption * $q['precost_unit_price']), 4, '.', '');
                    $q['total_price'] = (float)($unit_consumption * (float)$q['precost_unit_price']);
                    $q['precost_req_qty'] = round($unit_consumption * $order->order_qty, 2);
                    $q['precost_value'] = round($q['precost_req_qty'] * $q['precost_unit_price'], 2);
                    $q["art_name"] = $article[$q["mr_article_id"]]->art_name ?? "";
                    if($q['art_name'] != '') {
                        $q['art_name'] = Str::limit($q["art_name"], 15);
                    }
                    $q["composition"] = $article[$q["mr_article_id"]]->composition ?? "";
                    $q["construction"] = $article[$q["mr_article_id"]]->construction ?? "";

                    $q["clr_name"] = $materialColor[$q["clr_id"]]->clr_name ?? "";
                    $q["clr_code"] = $materialColor[$q["clr_id"]]->clr_code ?? "";
                    $q["clr_description"] = $materialColor[$q["clr_id"]]->clr_description ?? "";
                    $q['pi_value'] = isset($getPI[$q['id']])?$getPI[$q['id']]->sum('pi_value'):0;
                    
                    $q['pi_qty'] = isset($getPI[$q['id']])?round($getPI[$q['id']]->sum('pi_qty'),2):0;
                    $q['pi_consumption'] = 0;
                    if(isset($getPI[$q['id']])) {
                        $piItems = $getPI[$q['id']] ?? null;
                        $q['pi_consumption'] = $piItems 
                            ? (count($piItems) > 1 && $order->order_qty > 0 
                                ? $q['pi_qty'] / $order->order_qty 
                                : $piItems->avg('consumption')) 
                            : 0;
                    }

                    // $q['pi_consumption'] = isset($getPI[$q['id']])?$getPI[$q['id']]->avg('consumption'):0;

                    // $q['garments_qty'] = isset($getPiGmt[$q['id']])?($getPiGmt[$q['id']]['garment_qty']??0):0;
                    $q['pi_unit_price'] = 0;
                    $q['pi_total_price'] = 0;
                    if(isset($getPI[$q['id']])){
                        $piCount = count($getPI[$q['id']]);
                        $totalPrice = 0;
                        foreach ($getPI[$q['id']] as $key => $pi) {
                            if($pi->pi_value > 0 && $pi->pi_qty > 0){
                                $totalPrice += ($pi->pi_value/$pi->pi_qty);
                            }
                        }
                        // Store the value of the first 'uom' for comparison to avoid redundant calls
                        $pi_uom = (int)collect($getPI[$q['id']])->pluck('uom')->first();
                        if($totalPrice > 0){
                            
                            // Check if uom is 13 or 17 SET
                            if ($pi_uom == 13 || $pi_uom == 17) {
                                $totalSetPrice = 0;

                                // Iterate over the getPI array and calculate total price
                                foreach ($getPI[$q['id']] as $pi) {
                                    if ($pi->pi_value > 0 && $pi->pi_qty > 0) {
                                        // Simplified perSetPrice calculation
                                        $perSetPrice = ($pi->pi_value / $pi->pi_qty) / ($pi->garments_qty / $pi->pi_qty);
                                        $totalSetPrice += $perSetPrice;
                                    }
                                }

                                // If totalSetPrice is greater than 0, assign to totalPrice
                                if ($totalSetPrice > 0) {
                                    $totalPrice = $totalSetPrice;
                                }
                            }

                            $q['pi_unit_price'] = number_format($totalPrice/$piCount, 4, '.', '');
                            if($q['pi_consumption'] > 0){
                                $q['pi_total_price'] = number_format($q['pi_unit_price']*$q['pi_consumption'], 4, '.', '')??0;
                            }else{
                                $q['pi_total_price'] = number_format($q['pi_unit_price'], 4, '.', '')??0;
                            }
                            if((int)collect($getPI[$q['id']])->pluck('uom')->first() == 16){
                                // $q['pi_total_price'] = number_format($q['pi_unit_price']/144, 4, '.', '')??0;
                                $q['pi_total_price'] = ($q['pi_unit_price'] ?? 0) / 144;
                            }
                            if($pi_uom == 8){
                                if(isset($getConePiDetails[$q['id']])){
                                    $q['pi_unit_price'] = number_format($getConePiDetails[$q['id']]['unit_price']??0, 4, '.', '')??0;
                                    $q['pi_total_price'] = number_format($getConePiDetails[$q['id']]['total_price']??0, 4, '.', '')??0;
                                    if($q['pi_total_price'] == 0) {
                                        if ($pi->pi_value > 0 && $pi->pi_qty > 0) {
                                            $q['pi_total_price'] = number_format($pi->pi_value / $pi->pi_qty, 4, '.', '');
                                        }
                                    }
                                }
                            }
                        }
                    }
                    $q['pi_info'] = $getPI[$q['id']]??[];
                    $q['pi_bg_color'] = 'default';
                    $q['receive_qty'] = 0;
                    if(count($q['pi_info']) == 0) {
                        $q['pi_bg_color'] = 'danger';
                    }else{
                        $q['pi_bg_color'] = 'warning';
                    }

                    if(isset($trimsInventory[$q['id']])) {
                        $q['receive_qty'] = $trimsInventory[$q['id']]->act_yds??0;
                    }elseif(isset($fabricInventory[$q['id']])) {
                        $q['receive_qty'] = $fabricInventory[$q['id']]->act_yds??0;
                    }elseif(isset($fabricOrder[$q['order_id'].'-'.$q['mr_cat_item_id']])) {
                        $q['receive_qty'] = $fabricOrder[$q['order_id'].'-'.$q['mr_cat_item_id']]->act_yds??0;
                    }
                    if($q['receive_qty'] > 0) {
                        $q['pi_bg_color'] = 'success';
                    }
                    if($q['item_name'] == 'Thread' && (int)$q['size'] > 0 && $q['uom'] == 'Cone' && is_numeric($q['size'])) {
                        // $q['precost_req_qty'] = $q['precost_req_qty']/$q['size'];
                        $size = is_numeric($q['size']) ? (float)$q['size'] : 1;
                        $q['precost_req_qty'] = $q['precost_req_qty'] / $size;
                        $q['precost_value'] = round($q['precost_req_qty'] * $q['precost_unit_price'], 2);
                        $q['total_price'] = number_format((float)(($unit_consumption/$q['size']) * $q['precost_unit_price']), 4, '.', '');
                    }
                    if($order->order_status == 'Active') {
                        $q['post_price'] = $q['pi_total_price'];
                    }
                    // issued section
                    $order_item = $q['order_id'].'-'.$q['mr_cat_item_id'];
                    if(isset($getIssued[$order_item])) {
                        $q['issue_qty'] = $getIssued[$order_item]['total_issue_qty']??0;
                        $q['issue_price'] = $getIssued[$order_item]['total_issue_price']??0;
                        $q['issue_value'] = round($q['issue_qty']*$q['issue_price'], 4);
                        $q['issue_history'] = $getIssued[$order_item]['history']??null;
                    }else {
                        $q['issue_qty'] = 0;
                        $q['issue_price'] = 0;
                        $q['issue_value'] = 0;
                        $q['issue_history'] = null;
                    }
                    // $q['post_value'] = round($q['post_price'] * $order->order_qty, 4);
                    /*$q['post_unit_price'] = 0;
                    if($q['pi_consumption'] == 0) {
                        $q['pi_consumption'] = round($q['pi_qty']/$order->order_qty, 4);
                    }
                    if($q['post_price'] > 0) {
                        $q['post_unit_price'] = $q['post_price']/$q['pi_consumption'];
                    }
                    $q['post_value'] = round($q['post_unit_price'] * $q['pi_qty'], 4);*/
                    $q['ship_value'] = round($q['post_price'] * ($prodOrd->ship_qty??0), 4);
                    $q['price_diff'] = round($q['total_price'] - $q['post_price'], 4);
                    if($order->order_status == 'Active') {
                        $q['post_price'] = 0;
                    }
                    return $q;
                });
            }
            // dd($poBomNCosting);

            $special_operations = DB::table("mr_order_operation_n_cost AS oc")
                ->leftJoin(
                    "mr_operation AS o",
                    "oc.mr_operation_opr_id",
                    "=",
                    "o.opr_id"
                )
                ->where("oc.mr_order_entry_order_id", $id)
                ->where("oc.opr_type", 2)
                ->get();
            $special_operation_material = collect($special_operations)->whereIn('opr_id', [9,11,16,17]);
            $other_cost = DB::table("mr_order_bom_other_costing")
                ->where("mr_order_entry_order_id", $id)
                ->first();
            // $orderBomCost = collect($poBomNCosting)->sortBy('mcat_id')->groupBy("mcat_id", true);
            $sorted = collect($poBomNCosting)->sortBy('mcat_id')->values();

            $sl = 1;

            $withSl = $sorted->map(function ($item) use (&$sl) {
                // Convert stdClass to array (if needed)
                $item = (array) $item;

                // Add SL number
                $item['sl'] = $sl++;

                return $item;
            });

            $orderBomCost = $withSl->groupBy('mcat_id', true);
            
            $totalPricePi = collect($poBomNCosting)->sum('pi_total_price')??0;
            $summary['extra']['pre_cost']['testing_cost'] = number_format((float)($other_cost->testing_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['commercial_cost'] = number_format((float)($other_cost->commercial_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['inspection_cost'] = number_format((float)($other_cost->inspection_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['freight_cost'] = number_format((float)($other_cost->freight_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['courier_cost'] = number_format((float)($other_cost->courier_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['certificate_cost'] = number_format((float)($other_cost->certificate_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['common_ho_cost'] = number_format((float)($other_cost->common_ho_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['tc_cost'] = number_format((float)($other_cost->tc_cost??0), 4, '.', '');

            $summary['extra']['post_cost']['post_testing_cost'] = number_format((float)($other_cost->post_testing_cost??0), 4, '.', '');
            $summary['extra']['post_cost']['post_commercial_cost'] = number_format((float)($other_cost->post_commercial_cost??0), 4, '.', '');
            $summary['extra']['post_cost']['post_inspection_cost'] = number_format((float)($other_cost->post_inspection_cost??0), 4, '.', '');
            $summary['extra']['post_cost']['post_freight_cost'] = number_format((float)($other_cost->post_freight_cost??0), 4, '.', '');
            $summary['extra']['post_cost']['post_courier_cost'] = number_format((float)($other_cost->post_courier_cost??0), 4, '.', '');
            $summary['extra']['post_cost']['post_certificate_cost'] = number_format((float)($other_cost->post_certificate_cost??0), 4, '.', '');
            $summary['extra']['post_cost']['post_common_ho_cost'] = number_format((float)($other_cost->post_common_ho_cost??0), 4, '.', '');
            $summary['extra']['post_cost']['post_tc_cost'] = number_format((float)($other_cost->post_tc_cost??0), 4, '.', '');

            // $fields = ['testing', 'commercial', 'inspection', 'freight', 'courier', 'certificate', 'common_ho', 'tc'];

            // foreach ($fields as $field) {
            //     $postKey = "post_{$field}_cost";
            //     $preKey  = "{$field}_cost";

            //     $postVal = $otherCosting->$postKey ?? null;
            //     $preVal  = $summary['extra']['pre_cost'][$preKey] ?? 0;

            //     // Use pre_cost only if post_cost is null, 0, or empty string
            //     $finalVal = ($postVal === null || $postVal === '') ? $preVal : $postVal;

            //     $summary['extra']['post_cost'][$postKey] = number_format((float)$finalVal, 4, '.', '');
            // }
            // dd($summary['extra']);
            // $summary['sp_costing'] = collect($special_operations)->sum('unit_price')??0;
            $summary['sp_costing'] = collect($special_operations)
            ->sum(function ($row) {
                return is_numeric($row->unit_price) ? (float)$row->unit_price : 0;
            });
            $summary['sp_costing_material'] = collect($special_operation_material)
            ->sum(function ($row) {
                return is_numeric($row->unit_price) ? (float)$row->unit_price : 0;
            });

            $summary['extra_costing'] = collect($summary['extra']['pre_cost'])->sum()??0;
            
            $other_cost->pi_cm = round((float)$other_cost->net_fob - ($totalPricePi + $summary['sp_costing'] + $summary['extra_costing']), 4);
            $other_cost->pi_net_fob = round(($totalPricePi + $summary['sp_costing'] + $summary['extra_costing'] + $other_cost->pi_cm), 4);
            if($order->order_status == 'Active') {
                $other_cost->post_cm = round((float)$other_cost->net_fob - ($summary['sp_costing_material'] + $summary['extra_costing']), 4);
            }

            $styleImages = DB::table("mr_style_image")
                ->select('image')
                ->where("mr_stl_id", $order->mr_style_stl_id)
                ->get();
            $data['type'] = 'success';
            $data['values'] = [
                'order' => $order,
                'poBomNCosting' => $poBomNCosting,
                'special_operations' => $special_operations,
                'special_operations_material' => $special_operation_material,
                'other_cost' => $other_cost,
                'styleImages' => $styleImages,
                'prodOrd' => $prodOrd,
                'orderBomCost' => $orderBomCost,
                'summary' => $summary,
                'selling_fob' => $orderSellingFob
            ];
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function bomCostingData(Request $request)
    {
        $data['type'] = 'error';
        try {
            // $order = OrderEntry::orderInfoWithStyle($request->order_id);
            $ordId = $request->order_id;
            $ordQty = $request->order_qty;
            $pagesize = "";
            // bom and costing information;
            $poBomNCosting = DB::table("mr_order_bom_costing_booking as bom")
                ->where("order_id", $ordId)
                ->get();
            // po price
            /*$sellingFob = DB::table('mr_purchase_order')
                ->where('mr_order_entry_order_id', $ordId)
                ->selectRaw('
                    CASE 
                        WHEN SUM(po_qty) = 0 THEN 0
                        ELSE ROUND(SUM(selling_fob * po_qty) / SUM(po_qty), 2)
                    END as weighted_avg_selling_fob
                ')
                ->value('weighted_avg_selling_fob')??0;*/
            /*$sellingFob = DB::table('mbmcomm.export_child_po_info as ex')
                ->leftJoin('mr_purchase_order as po', 'po.po_id', '=', 'ex.mr_purchase_order_id')
                ->whereNotNull('ex.export_master_id')
                ->where('ex.mr_order_entry_order_id', $ordId)
                ->groupBy('ex.mr_order_entry_order_id')
                ->selectRaw('
                    CASE 
                        WHEN SUM(ex.inv_qty) = 0 THEN 0
                        ELSE ROUND(SUM(po.selling_fob * ex.inv_qty) / SUM(ex.inv_qty), 4)
                    END AS weighted_fob
                ')
                ->first()
                ->weighted_fob ?? 0;*/
            $purchaseOrders = DB::table('mbmcomm.export_child_po_info as a')
                ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
                ->select('a.mr_order_entry_order_id as order_id','a.inv_qty as ship_qty','a.value as ship_value', 'e.buyer_id', 'e.inspection_charge', 'e.pli_discount', 'e.spl_discount', 'e.transport_charge', 'e.total_discount_amount', 'e.invoice_value'
                )
                ->when($ordId, function ($q) use ($ordId) {
                    $q->where('a.mr_order_entry_order_id', $ordId);
                })
                ->get()
                ->map(function ($q) {
                    if ($q->buyer_id == 51) {
                        $q->ship_value -= ($q->inspection_charge / 100) * $q->ship_value;

                    } elseif ($q->buyer_id == 44) {
                        $discount = ($q->pli_discount ?? 0) + ($q->spl_discount ?? 0);
                        $q->ship_value = $q->ship_value - ($discount / 100 * $q->ship_value)
                            + ($q->ship_qty * ($q->transport_charge ?? 0));

                    } elseif ($q->buyer_id == 167) {
                        if ($q->invoice_value > 0) {
                            $q->ship_value -= $q->ship_value * (($q->total_discount_amount ?? 0) / $q->invoice_value);
                        }

                    } elseif ($q->buyer_id == 171) {
                        $q->ship_value -= ($q->ship_value * 0.061);
                    }

                    return $q;
                })
                ->groupBy('order_id')
                ->mapWithKeys(function($q) {
                    $totalQty = $q->sum('ship_qty');
                    $totalValue = $q->sum('ship_value');

                    return [
                        $q->first()->order_id => ($totalQty > 0 && $totalValue > 0)
                            ? round($totalValue / $totalQty, 2)
                            : 0
                    ];
                });
            $sellingFob = $purchaseOrders[$ordId]??0;

            // pi
            $getPiData = DB::table('cm_pi_details as pd')
                ->select('pd.id as pi_details_id', 'pd.pi_qty', 'pd.pi_value', 'pd.mr_order_bom_costing_booking_id as bom_id', 'pd.consumption', 'pd.uom', 'pm.pi_no', 'pm.id', 'pm.ref_pi_id', 'pd.garments_qty')
                ->leftJoin('cm_pi_master as pm', 'pd.pi_id', 'pm.id')
                ->where('pd.order_id', $ordId)
                ->where('pd.pi_value', '>', 0)
                ->get();
            $getConePi = collect($getPiData)->where('uom', 8)->pluck('pi_details_id')->unique(); // 8 for cone
            $getConePiDetails = [];
            if(count($getConePi) > 0){
                $getDetails = DB::table('cm_pi_size_details as psd')
                    ->select('psd.cm_pi_details_id', 'tc.length', 'psd.pi_price', 'pd.mr_order_bom_costing_booking_id as bom_id', 'psd.pi_unit_consumption as consumption', 'psd.pi_qty', DB::raw('psd.pi_price / tc.length as unit_price'), DB::raw('(psd.pi_price / tc.length) * psd.pi_unit_consumption as t_price'))
                    ->leftJoin('cm_pi_details as pd', 'psd.cm_pi_details_id', 'pd.id')
                    ->leftJoin('mr_tex_count as tc', 'psd.tex_id', 'tc.id')
                    ->whereIn('psd.cm_pi_details_id', $getConePi)
                    ->get();

                $getConePiDetails = collect($getDetails)->groupBy('bom_id', true)
                    ->map(function($q, $bomKey){
                        $p = (object)[];
                        return [
                            'unit_price' => collect($q)->sum('unit_price')??0,
                            'total_price' => collect($q)->sum('t_price')??0,
                        ];
                    });

            }

            $piRefId = collect($getPiData)->pluck('ref_pi_id')->unique()->filter()->values();
            if(count($piRefId) > 0){
                $getPiData = collect($getPiData)->whereNotIn('id', $piRefId)->all();
            }
            $getPI = collect($getPiData)->groupBy('bom_id', true);
            // dd($getPI);
            $materialCategory = collect(item_category_by_id());
            $catItem = collect(item_by_id());
            $supplier = collect(supplier_by_id());
            $article = collect(article_by_id());
            $materialColor = collect(material_color_by_id());
            $orderStatus = DB::table('mr_order_entry')
                ->where('order_id', $ordId)
                ->pluck('order_status')
                ->first();
            // dd($poBomNCosting);
            $poBomNCosting = collect($poBomNCosting)->map(function ($item) use ($ordQty, $materialCategory, $catItem, $supplier, $article, $materialColor, $getPI, $getConePiDetails, $orderStatus) {
                $q = collect($item)->toArray();
                $q['garments_qty'] = $ordQty;
                $q["mcat_id"] = $materialCategory[$q["mr_material_category_mcat_id"]]
                    ->mcat_id ?? "0";
                $q["mcat_name"] = $materialCategory[$q["mr_material_category_mcat_id"]]
                    ->mcat_name ?? "";
                $q["item_name"] = $catItem[$q["mr_cat_item_id"]]->item_name ?? "";
                $q["item_code"] = $catItem[$q["mr_cat_item_id"]]->item_code ?? "";
                $q["dependent_on"] = $catItem[$q["mr_cat_item_id"]]->dependent_on ?? "";
                $q["mr_material_sub_cat_id"] = $catItem[$q["mr_cat_item_id"]]->mr_material_sub_cat_id ?? "";
                $q["description"] = $catItem[$q["mr_cat_item_id"]]->description ?? "";
                $q["tab_index"] = $catItem[$q["mr_cat_item_id"]]->tab_index ?? "";

                $q["sup_id"] = $supplier[$q["mr_supplier_sup_id"]]->sup_id ?? "";
                $q["cnt_id"] = $supplier[$q["mr_supplier_sup_id"]]->cnt_id ?? "";
                $q["sup_name"] = $supplier[$q["mr_supplier_sup_id"]]->sup_name ?? "";
                if($q['sup_name'] != '') {
                    $q['sup_name'] = Str::limit($q["sup_name"], 20);
                }
                $q["sup_address"] = $supplier[$q["mr_supplier_sup_id"]]->sup_address ?? "";
                $q["sup_type"] = $supplier[$q["mr_supplier_sup_id"]]->sup_type ?? "";
                $q["status"] = $supplier[$q["mr_supplier_sup_id"]]->status ?? "";
                $q["unit_id"] = $supplier[$q["mr_supplier_sup_id"]]->unit_id ?? "";
                $extraQty = ($q['consumption'] * $q['extra_percent'])/100;
                $unit_consumption = number_format((float)$extraQty + $q['consumption'], 4, '.', '');
                $q['unit_consumption'] = $unit_consumption;
                $q['total_price'] = number_format((float)($unit_consumption * $q['precost_unit_price']), 4, '.', '');
                $q['precost_req_qty'] = round($unit_consumption * $ordQty, 2);
                $q['precost_value'] = round($q['precost_req_qty'] * $q['precost_unit_price'], 2);
                if($q["item_name"] == 'Thread'){
                    $size = $q["size"]??0;
                    if(isset($q['uom']) && $q['uom'] == 'Cone' && $size > 0){
                        $q['precost_req_qty'] = ceil(($ordQty * $unit_consumption) / (float)$size);
                        $q['precost_value'] = number_format((float)($q['precost_unit_price'] * $q['precost_req_qty']), 4, '.', '');
                    }
                    if($size > 0){
                        $q['total_price'] = number_format((float)(($unit_consumption * $q['precost_unit_price']) / (float)$size), 4, '.', '');
                    }
                }
                
                $q["art_name"] = $article[$q["mr_article_id"]]->art_name ?? "";
                if($q['art_name'] != '') {
                    $q['art_name'] = Str::limit($q["art_name"], 20);
                }
                $q["composition"] = $article[$q["mr_article_id"]]->composition ?? "";
                $q["construction"] = $article[$q["mr_article_id"]]->construction ?? "";

                $q["clr_name"] = $materialColor[$q["clr_id"]]->clr_name ?? "";
                $q["clr_code"] = $materialColor[$q["clr_id"]]->clr_code ?? "";
                $q["clr_description"] = $materialColor[$q["clr_id"]]->clr_description ?? "";
                $q['pi_value'] = isset($getPI[$q['id']])?$getPI[$q['id']]->sum('pi_value'):0;

                if($orderStatus != 'Active') {
                    $q['pi_total_price'] = $q['post_price'];
                    $q['pi_unit_price'] = ($q['post_price'] != 0 && $q['pi_consumption'] != 0)?(round($q['post_price']/$q['pi_consumption'], 4)??0):0;
                }else{
                    $q['pi_qty'] = isset($getPI[$q['id']])?round($getPI[$q['id']]->sum('pi_qty'),2):0;
                    $q['pi_consumption'] = isset($getPI[$q['id']])?$getPI[$q['id']]->avg('consumption'):0;
                    $q['pi_unit_price'] = 0;
                    $q['pi_total_price'] = 0;
                    if(isset($getPI[$q['id']])){
                        $piCount = count($getPI[$q['id']]);
                        $totalPrice = 0;
                        foreach ($getPI[$q['id']] as $key => $pi) {
                            $totalPrice += ($pi->pi_value > 0 && $pi->pi_qty > 0)?($pi->pi_value/$pi->pi_qty):0;
                        }
                        $pi_uom = (int)collect($getPI[$q['id']])->pluck('uom')->first();
                        if($totalPrice > 0){
                            // Check if uom is 13 or 17 SET
                            if ($pi_uom == 13 || $pi_uom == 17) {
                                $totalSetPrice = 0;

                                // Iterate over the getPI array and calculate total price
                                foreach ($getPI[$q['id']] as $pi) {
                                    if ($pi->pi_value > 0 && $pi->pi_qty > 0) {
                                        // Simplified perSetPrice calculation
                                        $perSetPrice = ($pi->pi_value / $pi->pi_qty) / ($pi->garments_qty / $pi->pi_qty);
                                        $totalSetPrice += $perSetPrice;
                                    }
                                }

                                // If totalSetPrice is greater than 0, assign to totalPrice
                                if ($totalSetPrice > 0) {
                                    $totalPrice = $totalSetPrice;
                                }
                            }
                            $q['pi_unit_price'] = number_format($totalPrice/$piCount, 4, '.', '');
                            if($q['pi_consumption'] > 0){
                                $q['pi_total_price'] = number_format($q['pi_unit_price']*$q['pi_consumption'], 4, '.', '')??0;
                            }else{
                                $q['pi_total_price'] = number_format($q['pi_unit_price'], 4, '.', '')??0;
                            }
                            $q['pi_consumption'] = round($q['pi_consumption'], 4);
                            if((int)collect($getPI[$q['id']])->pluck('uom')->first() == 16){
                                $q['pi_total_price'] = number_format($q['pi_unit_price']/144, 4, '.', '')??0;
                            }
                            if($pi_uom == 8){
                                if(isset($getConePiDetails[$q['id']])){
                                    $q['pi_unit_price'] = number_format($getConePiDetails[$q['id']]['unit_price']??0, 4, '.', '')??0;
                                    $q['pi_total_price'] = number_format($getConePiDetails[$q['id']]['total_price']??0, 4, '.', '')??0;
                                }
                            }
                        }
                    }
                    $q['post_price'] = $q['pi_total_price'];
                }
                if($q['post_value'] == 0 && $q['post_price'] > 0) {
                    $q['post_value'] = $q['pi_value'];
                }

                $q['price_diff'] = round($q['total_price'] - $q['post_price'], 4);
                $q['pi_info'] = $getPI[$q['id']]??[];
                return $q;
            })->sortBy('mr_material_category_mcat_id');
            $data['special_operations'] = DB::table("mr_order_operation_n_cost AS oc")
                ->select('opr_id', 'opr_name', 'uom', 'oc.unit_price', DB::raw('COALESCE(oc.post_price, oc.unit_price) AS post_price'))
                ->leftJoin(
                    "mr_operation AS o",
                    "oc.mr_operation_opr_id",
                    "=",
                    "o.opr_id"
                )
                ->where("oc.mr_order_entry_order_id", $ordId)
                ->where("oc.opr_type", 2)
                ->get();
            $data['special_operations_material'] = collect($data['special_operations'])->whereIn('opr_id', [9,11,16,17]);

            $otherCosting = DB::table("mr_order_bom_other_costing")
                ->where("mr_order_entry_order_id", $ordId)
                ->first();
            $summary = [];
            $summary['fabric_bom'] = number_format((float)collect($poBomNCosting)->where('mcat_id', 1)->sum('total_price')??0, 4, '.', '');
            $summary['trims_bom'] = number_format((float)collect($poBomNCosting)->where('mcat_id', '!=', 1)->sum('total_price')??0, 4, '.', '');

            $summary['total_value'] = round(collect($poBomNCosting)->sum('precost_value')??0, 2);
            $summary['cm'] = number_format((float)($otherCosting->cm??0), 4, '.', '');
            $summary['extra']['pre_cost']['testing_cost'] = number_format((float)($otherCosting->testing_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['commercial_cost'] = number_format((float)($otherCosting->commercial_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['inspection_cost'] = number_format((float)($otherCosting->inspection_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['freight_cost'] = number_format((float)($otherCosting->freight_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['courier_cost'] = number_format((float)($otherCosting->courier_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['certificate_cost'] = number_format((float)($otherCosting->certificate_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['common_ho_cost'] = number_format((float)($otherCosting->common_ho_cost??0), 4, '.', '');
            $summary['extra']['pre_cost']['tc_cost'] = number_format((float)($otherCosting->tc_cost??0), 4, '.', '');
            
            // $summary['extra']['post_cost']['post_testing_cost'] = number_format((float)($otherCosting->post_testing_cost??$summary['extra']['pre_cost']['testing_cost']), 4, '.', '');
            // $summary['extra']['post_cost']['post_commercial_cost'] = number_format((float)($otherCosting->post_commercial_cost??$summary['extra']['pre_cost']['commercial_cost']), 4, '.', '');
            // $summary['extra']['post_cost']['post_inspection_cost'] = number_format((float)($otherCosting->post_inspection_cost??$summary['extra']['pre_cost']['inspection_cost']), 4, '.', '');
            // $summary['extra']['post_cost']['post_freight_cost'] = number_format((float)($otherCosting->post_freight_cost??$summary['extra']['pre_cost']['freight_cost']), 4, '.', '');
            // $summary['extra']['post_cost']['post_courier_cost'] = number_format((float)($otherCosting->post_courier_cost??$summary['extra']['pre_cost']['courier_cost']), 4, '.', '');
            // $summary['extra']['post_cost']['post_certificate_cost'] = number_format((float)($otherCosting->post_certificate_cost??$summary['extra']['pre_cost']['certificate_cost']), 4, '.', '');
            // $summary['extra']['post_cost']['post_common_ho_cost'] = number_format((float)($otherCosting->post_common_ho_cost??$summary['extra']['pre_cost']['common_ho_cost']), 4, '.', '');
            // $summary['extra']['post_cost']['post_tc_cost'] = number_format((float)($otherCosting->post_tc_cost??$summary['extra']['pre_cost']['tc_cost']), 4, '.', '');

            $fields = ['testing', 'commercial', 'inspection', 'freight', 'courier', 'certificate', 'common_ho', 'tc'];

            foreach ($fields as $field) {
                $postKey = "post_{$field}_cost";
                $preKey  = "{$field}_cost";

                $postVal = $otherCosting->$postKey ?? null;
                $preVal  = $summary['extra']['pre_cost'][$preKey] ?? 0;
                if($preVal > 0) {
                    $finalVal = ($postVal === null || $postVal === '' || $postVal == 0) ? $preVal : $postVal;
                } else {
                    $finalVal = 0;
                }

                // Use pre_cost only if post_cost is null, 0, or empty string
                // $finalVal = ($postVal === null || $postVal === '' || $postVal == 0) ? $preVal : $postVal;

                $summary['extra']['post_cost'][$postKey] = number_format((float)$finalVal, 4, '.', '');
            }

            $summary['net_fob'] = number_format((float)($otherCosting->net_fob??0), 4, '.', '');
            // $summary['sp_costing'] = collect($data['special_operations'])->sum('unit_price')??0;
            $summary['sp_costing'] = collect($data['special_operations'])
            ->sum(function ($row) {
                return is_numeric($row->unit_price) ? (float)$row->unit_price : 0;
            });
            $summary['extra_costing'] = collect($summary['extra']['pre_cost'])->sum()??0;
            $summary['buyer_comission_percent'] = $otherCosting->buyer_comission_percent??0;
            $summary['agent_comission_percent'] = $otherCosting->agent_comission_percent??0;
            $summary['agent_fob'] = number_format((float)($otherCosting->agent_fob??0), 2, '.', '');
            $summary['buyer_fob'] = number_format((float)($otherCosting->buyer_fob??0), 4, '.', '');
            $summary['total_fob'] = $summary['agent_fob'];
            $summary['selling_fob'] = $sellingFob;
            $data['summary'] = $summary;
            $data["type"] = "success";
            $data['values'] = $poBomNCosting->values();
        } catch (\Exception $e) {
            $data["type"] = "error";
            $data["message"] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function bomCostingUpdate(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            foreach($request->sp_costing as $costing) {
                DB::table('mr_order_operation_n_cost')
                    ->where('mr_order_entry_order_id', $request->order_id)
                    ->where('mr_operation_opr_id', $costing['opr_id'])
                    ->update(['post_price' => $costing['post_price']]);
            }

            // create variable to save post costing data
            $bomOtherCosting = [];
            foreach($request->extra as $column => $value) {
                $bomOtherCosting[$column] = $value;
            }

            // order update
            OrderEntry::where('order_id', $request->order_id)
                ->update([
                    'order_status' => 'Completed'
                ]);

            // other bom costing
            $d = DB::table('mr_order_bom_other_costing')
                ->where('mr_order_entry_order_id', $request->order_id)
                ->update(array_merge($bomOtherCosting, [
                    'post_cm' => $request->post_cm,
                    'updated_by' => auth()->user()->id
                ]));

            // bom post unit
            $updateBom = [];
            foreach ($request->bom as $key => $bom) {
                $updateBom[] = [
                    'data' => [
                        'post_price' => $bom['post_price'],
                        'pi_consumption' => $bom['pi_consumption'],
                        'pi_qty' => $bom['pi_qty'],
                        'post_value' => $bom['post_value']
                    ],
                    'keyval' => $bom['id']
                ];
            }

            if(count($updateBom) > 0){
                $chunked = array_chunk($updateBom, 100);
                foreach ($chunked as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mr_order_bom_costing_booking')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully updated';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function unlockOrder(int $order_id)
    {
        $data["status"] = "error";
        try {
            $order = OrderEntry::findOrFail($order_id);
            $status = 0;
            /*if($order->costing_status == 0) {
                $status = 1;
            } else {
                $status = 0;
            }*/

            $order->update([
                "costing_status" => $status,
                "updated_by" => auth()->user()->id,
                "updated_at" => date("Y-m-d H:i:s"),
            ]);

            if ($order) {
                // $this->logFileWrite("Order Unlocked", $order_id);
                $data["status"] = "success";
                $data["message"] = "Order Unlocked Successfully";
            } else {
                $data["message"] = "Failed To Unlock Order!";
            }
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function activityIndex()
    {
        $unitList = unit_by_id();
        $unitList = collect($unitList)->pluck(
            "hr_unit_short_name",
            "hr_unit_id"
        );
        return view("merch.order.activity-list", compact("unitList"));
    }

    public function activityList(Request $request){
        $unitList = unit_by_id();
        $buyerList = buyer_by_id();
        $styles = style_by_id();
        $data = DB::table('activity_log as a')
                ->select(
                    'a.log_name',
                    'a.description as status',
                    'a.subject_id as order_id',
                    'a.causer_id',
                    'a.properties',
                    DB::raw("DATE_FORMAT(a.created_at, '%d %M, %Y %h:%i:%s %p') as created_at")
                )
                ->where('a.log_name', 'order')
                ->whereRaw("JSON_LENGTH(a.properties) > 0") // Optimized JSON filtering
                ->orderBy('a.id', 'desc')

                ->when($request->filled('filter'), function ($q) use ($request) {
                    $filter = json_decode($request->filter, true);
                    if ($filter) {
                        foreach ($filter as $name => $value) {
                            $value = trim($value);
                            if (!empty($value)) {
                                switch ($name) {
                                    case 'order_code':
                                        $orderInfo = DB::table('mr_order_entry')
                                                    ->where('order_code', 'like', "%{$value}%")
                                                    ->first();
                                        if(!empty($orderInfo)){
                                            $q->where('a.subject_id', $orderInfo->order_id);
                                        }
                                        break;

                                    case 'user_name':
                                        $userInfo = DB::table('users')
                                                    ->where('name', 'like', "%{$value}%")
                                                    ->first();
                                        if(!empty($userInfo)){
                                            $q->where('a.causer_id', $userInfo->id);
                                        }
                                        break;
                                    default:
                                        $q->where($name, 'like', "%{$value}%");
                                        break;
                                }
                            }
                        }
                    }
                });


            if ($request->filled('per_page') && $request->per_page === 'All') {
                $results = $data->get();
            } else {
                $perPage = $request->per_page ?? 20;
                $results = $data->paginate($perPage);
            }
            $orderIds = collect($results->items())->pluck('order_id')->filter()->values()->toArray();
            $orderData = DB::table('mr_order_entry as o')
                        ->whereIn('o.order_id',$orderIds)
                        ->select('o.order_code','o.order_id','o.mr_buyer_b_id', 'o.mr_style_stl_id','o.unit_id')
                        ->get()
                        ->keyBy('order_id');
            $userIds = collect($results->items())->pluck('causer_id')->filter()->values()->toArray();
            $users = DB::table("users")
                    ->wherein('id',$userIds)
                    ->select("id", "name")
                    ->get()
                    ->keyBy("id");

            $results->getCollection()->transform(function ($q) use ($orderData, $unitList, $buyerList, $styles, $users) {
                $q->order_code = isset($orderData[$q->order_id]) ? $orderData[$q->order_id]->order_code : '';
                $q->mr_buyer_b_id = isset($orderData[$q->order_id]) ? $orderData[$q->order_id]->mr_buyer_b_id : 'null';
                $q->buyer = isset($buyerList[$q->mr_buyer_b_id]) ? $buyerList[$q->mr_buyer_b_id]->b_name : 'N/A';
                $q->mr_style_stl_id = isset($orderData[$q->order_id]) ? $orderData[$q->order_id]->mr_style_stl_id : 'null';
                $q->unit_id = isset($orderData[$q->order_id]) ? $orderData[$q->order_id]->unit_id : 'null';
                $q->unit_name = isset($unitList[$q->unit_id]) ? $unitList[$q->unit_id]['hr_unit_short_name'] : 'N/A';
                $q->style_name = isset($styles[$q->mr_style_stl_id]) ? $styles[$q->mr_style_stl_id]['stl_no'] : 'N/A';
                $q->user_name = isset($users[$q->causer_id]) ? $users[$q->causer_id]->name : 'N/A';

                $filteredAttributes = [];
                if($q->status === 'created'){
                    $attributes = json_decode($q->properties, true);
                    $filteredAttributes = [array_intersect_key($attributes['attributes'], array_flip(['order_qty', 'unit_id', 'prod_unit','order_month','pcd','unit_change_status','costing_status','res_id','order_type','order_year']))];
                }else{
                    $filteredAttributes = json_decode($q->properties, true);
                }

                $q->properties = collect($filteredAttributes)->map(function($e) use ($unitList, $buyerList, $styles, $users) {
                    if(!empty($e['costing_status'])){
                        $costing_status_name = ($e['costing_status'] == 0) ? 'Costing Not Available' : (($e['costing_status'] == 1) ? 'Costing Approval Completed' : (($e['costing_status'] == 2) ? 'Costing On Process' : (($e['costing_status'] == 3) ? 'Costing Rejected' : 'Unknown')));
                        $e['costing_status'] = $costing_status_name;
                     }
                     if(!empty($e['order_month'])){
                        $order_month_name = date('F', mktime(0, 0, 0, $e['order_month'], 1));
                        $e['order_month'] = $order_month_name;

                     }
                     if(!empty($e['changed_unit_id'])){
                        $changed_unit_name = isset($unitList[$e['changed_unit_id']]) ? $unitList[$e['changed_unit_id']]['hr_unit_short_name'] : 'N/A';
                        $e['changed_unit_id'] = $changed_unit_name;
                     }

                     if(!empty($e['unit_id'])){
                        $unit_name = isset($unitList[$e['unit_id']]) ? $unitList[$e['unit_id']]['hr_unit_short_name'] : 'N/A';
                        $e['unit_id'] = $unit_name;
                     }
                     if(!empty($e['unit_id'])){
                        $prod_unit_name = isset($unitList[$e['prod_unit']]) ? $unitList[$e['prod_unit']]['hr_unit_short_name'] : 'N/A';
                        $e['prod_unit'] = $prod_unit_name;
                     }
                     if(!empty($e['unit_change_status'])){
                        $unit_change_status_name = ($e['unit_change_status'] == 0) ? 'No Change' : (($e['unit_change_status'] == 1) ? 'Send for Approval' : (($e['unit_change_status'] == 2) ? 'Approved' : (($e['unit_change_status'] == 3) ? 'Rejected' : 'Unknown')));
                        $e['unit_change_status'] = $unit_change_status_name;
                     }

                     if(!empty($e['order_type'])){
                        $order_type_name = ($e['order_type'] == 1) ? 'Bulk' : (($e['order_type'] == 2) ? 'Sample' : (($e['order_type'] == 3) ? 'Combine' : (($e['order_type'] == 4) ? 'Chemical' :  (($e['order_type'] == 5) ? 'SMS':  (($e['order_type'] == 6) ? 'Sample Courier':  (($e['order_type'] == 7) ? '2nd quality':  (($e['order_type'] == 8) ? 'Liability':  (($e['order_type'] == 9) ? 'Excess Quantity':'Replenishment'))))))));
                        $e['order_type'] = $order_type_name;
                     }



                    return $e;
                });

                $attr = $q->properties;
                $a = "";
                if(isset($attr['old'])){
                    $a .= '<table class="table"><tr><th></th>';

                    foreach ($attr['old'] as $key => $value) {
                        $a .= "<th>" . $key . "</th>";
                    }
                    $a .= "</tr><tr><td>Before</td>";
                    foreach ($attr['old'] as $key => $value) {
                        $a .= "<td>" . $value . "</td>";
                    }

                    $a .= "</tr><tr><td>After</td>";
                    foreach ($attr['attributes'] as $key => $value) {
                        $a .= "<td>" . $value . "</td>";
                    }

                    $a .= "</tr></table>";
                }else if($q->status === 'created'){

                    $a .= '<table class="table"><tr><th></th>';

                    $attrs = collect($attr)->first();
                    foreach ($attrs as $key => $value) {
                        $a .= "<th>" . $key . "</th>";
                    }
                    $a .= "</tr><tr><td>Created</td>";
                    foreach ($attrs as $key => $value) {
                        $a .= "<td>" . $value . "</td>";
                    }

                    $a .= "</tr></table>";

                }

                $q->properties_tabel = $a;

                return $q;
            });

        return new QueryBuilderBaseDataTableCollection($results);

    }

    function activityList1()
    {
        $getBuyer = buyer_by_id();

        $data = DB::table('activity_log as a')
            ->select('a.log_name', 'a.description as status', 'a.subject_id as order_id', 'a.causer_id', 'a.properties', 'a.created_at', 'o.order_code', 'o.mr_buyer_b_id', 'o.mr_style_stl_id')
            ->where('a.log_name', 'order')
            ->where('a.description', '!=', 'created')
            ->where('a.properties', '!=', '{"attributes":[],"old":[]}')
            ->join('mr_order_entry as o', 'o.order_id', 'a.subject_id')
            ->orderBy('a.id', 'desc')
            ->get();
        $user = DB::table("users")
            ->select("id", "name")
            ->get()
            ->keyBy("id");
        // $getOrder = DB::table('mr_order_entry')
        //         ->select('order_id', 'order_code', 'mr_buyer_b_id', 'mr_style_stl_id')
        //         ->get()
        //         ->keyBy('order_id');
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn("order_code", function ($data) {
                return '<a class="add-new" id="order-view-' .
                    $data->order_id .
                    '" data-orderid="' .
                    $data->order_id .
                    '" data-type="Order View" data-toggle="tooltip" data-placement="top" title="" data-original-title="Order View">' .
                    $data->order_code .
                    "</a>";
            })
            ->addColumn("b_name", function ($data) use ($getBuyer) {
                return $getBuyer[$data->mr_buyer_b_id]->b_shortname ?? "";
            })
            ->addColumn("attr", function ($data) {
                $attr = json_decode($data->properties);
                $a = "";
                if (isset($attr->old)) {
                    $a = '<table class="table"><tr><th></th>';
                    foreach ($attr->old as $key => $value) {
                        $a .= "<th>" . $key . "</th>";
                    }

                    $a .= "</tr><tr><td>Before</td>";
                    foreach ($attr->old as $key => $value) {
                        $a .= "<td>" . $value . "</td>";
                    }

                    $a .= "</tr><tr><td>After</td>";
                    foreach ($attr->attributes as $key => $value) {
                        $a .= "<td>" . $value . "</td>";
                    }
                    $a .= "</tr></table>";
                }

                return $a;
            })
            ->addColumn("user", function ($data) use ($user) {
                return $user[$data->causer_id]->name ?? "";
            })
            ->addColumn("action_date", function ($data) {
                return date("Y-m-d", strtotime($data->created_at));
            })
            ->rawColumns([
                "order_code",
                "b_name",
                "attr",
                "user",
                "action_date",
            ])
            ->make(true);
    }

    public function ordPoList($ordId)
    {
        $data["buyer"] = buyer_by_id();
        $data["unit"] = unit_by_id();
        $data["season"] = season_by_id();
        $data["country"] = country_by_id();
        $data["color"] = material_color_by_id();

        $getStyle = DB::table("mr_style")->pluck("stl_no", "stl_id");

        $queryOrder = DB::table("mr_order_entry")->select(
            "order_id",
            "mr_style_stl_id",
            "order_code",
            "mr_buyer_b_id",
            "unit_id",
            "created_by",
            "order_qty"
        );
        if (
            !auth()
                ->user()
                ->hasRole("Super Admin")
        ) {
            $queryOrder->whereIn(
                "mr_buyer_b_id",
                auth()
                    ->user()
                    ->buyer_permissions()
            );
        }
        $getOrder = $queryOrder->get()->keyBy("order_id");
        $getPoOtherCosting = DB::table("mr_po_bom_other_costing")->pluck(
            "agent_fob",
            "po_id"
        );

        $purchaseOrder = DB::table("mr_purchase_order")
            ->select(
                "mr_order_entry_order_id",
                "po_no",
                "po_qty",
                "remarks",
                "po_ex_fty",
                "po_delivery_country",
                "country_fob",
                "clr_id",
                "po_id",
                "sent_commercial"
            )
            ->where("mr_order_entry_order_id", $ordId)
            ->get();
        $getPurchase = collect($purchaseOrder)
            ->map(function ($q) use ($getOrder, $getStyle, $getPoOtherCosting) {
                $order = $getOrder[$q->mr_order_entry_order_id] ?? "";
                if ($order != "") {
                    $styleNo = $getStyle[$order->mr_style_stl_id] ?? "";
                    if ($styleNo != "") {
                        $p = (object) [];
                        $p = (object) array_merge((array) $q, (array) $order);
                        $p->stl_no = $styleNo;
                        $p->agent_fob = $getPoOtherCosting[$q->po_id] ?? 0;
                        $p->order_sl = $p->order_id . $p->po_id;
                        return $p;
                    }
                }
            })
            ->sortByDesc("order_sl");
        $data["getPo"] = array_filter($getPurchase->toArray());

        return view("merch.po.po_list", $data);
    }

    public function ordPoInfo($ordId)
    {
        $data["buyer"] = buyer_by_id();
        $data["unit"] = unit_by_id();
        $data["season"] = season_by_id();
        $data["country"] = country_by_id();
        $data["color"] = material_color_by_id();
        $queryOrder = DB::table("mr_order_entry")->select(
            "order_id",
            "mr_style_stl_id",
            "order_code",
            "mr_buyer_b_id",
            "unit_id",
            "created_by",
            "order_qty"
        )
        ->where('order_id', $ordId);

        $getOrder = $queryOrder->first();

        $getStyle = DB::table("mr_style")->where('stl_id', $getOrder->mr_style_stl_id)->select("stl_no", "stl_id")->first();


        $getPoOtherCosting = DB::table("mr_po_bom_other_costing")->where('mr_order_entry_order_id', $ordId)->pluck(
            "agent_fob",
            "po_id"
        );

        $purchaseOrder = DB::table("mr_purchase_order")
            ->select(
                "mr_order_entry_order_id",
                "po_no",
                "po_qty",
                "remarks",
                "po_ex_fty",
                "po_delivery_country",
                "country_fob",
                "clr_id",
                "po_id",
                "sent_commercial"
            )
            ->where("mr_order_entry_order_id", $ordId)
            ->get();
        $getPurchase = collect($purchaseOrder)
            ->map(function ($q) use ($getOrder, $getStyle, $getPoOtherCosting) {
                $p = (object) [];
                $p = (object) array_merge((array) $q, (array) $getOrder);
                $p->stl_no = $getStyle->stl_no;
                $p->agent_fob = $getPoOtherCosting[$q->po_id] ?? 0;
                $p->order_sl = $p->order_id . $p->po_id;
                return $p;
            })
            ->sortByDesc("order_sl");
        $data["getPo"] = array_filter($getPurchase->toArray());
        return view("merch.po.po_list", $data);
    }

    public function ordBookList($id)
    {
        $getSupplier = supplier_by_id();
        $getArticle = article_by_id();
        $getUom = uom_by_id();
        $getColor = material_color_by_id();
        $items = item_by_id();
        $getOrderCosting = OrderBomCostingBooking::getOrderIdWiseOrderBOM($id);
        $getOrderCosting = collect($getOrderCosting)->map(function ($q) use (
            $items,
            $getSupplier,
            $getUom,
            $getArticle,
            $getColor
        ) {
            $supplier = [];
            if ($q->mr_supplier_sup_id != null) {
                $supplier = (object) [];
                $supplier->id = $q->mr_supplier_sup_id;
                $supplier->text =
                    $getSupplier[$q->mr_supplier_sup_id]->sup_name ?? "";
            }
            $article = [];
            if ($q->mr_article_id != null) {
                $article = (object) [];
                $article->id = $q->mr_article_id;
                $article->text = $getArticle[$q->mr_article_id]->art_name ?? "";
            }
            $unitOfMeasuremant = [];
            if ($q->uom != null) {
                $unitOfMeasuremant = (object) [];
                $unitOfMeasuremant->id = collect($getUom)
                    ->where("measurement_name", $q->uom)
                    ->pluck("id")
                    ->first();
                $unitOfMeasuremant->measurement_name = $q->uom;
            }
            $color = [];
            if ($q->clr_id != null) {
                $color = (object) [];
                $color->id = $q->clr_id;
                $color->text = $getColor[$q->clr_id]->clr_name ?? "";
            }
            $q->item_name = $items[$q->mr_cat_item_id]->item_name ?? "";
            $q->supplier = $supplier;
            $q->article = $article;
            $q->color = $color;
            $q->unit_of_measurement = $unitOfMeasuremant;
            $extraQty = ($q->consumption * $q->extra_percent) / 100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            $q->required_qty = number_format((float)$q->unit_consumption * ($q->garments_qty ? $q->garments_qty : 0), 4, '.', '');
            $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
            $q->total_value = number_format((float)$q->precost_unit_price * $q->required_qty, 4, '.', '');

            return $q;
        });

        $data["fabrics"] = collect($getOrderCosting)
            ->where("mcat_id", 1)
            ->values();
        $data["trims"] = collect($getOrderCosting)
            ->whereNotIn("mcat_id", [1])
            ->values();

        $data["getBooking"] = DB::table("mr_booking as b")
            ->select(
                "b.mr_booking_id",
                "b.mr_cat_item_id",
                "b.order_id",
                "b.mr_cat_item_id",
                "b.created_at",
                "b.qty",
                "b.booking_qty",
                "b.req_qty"
            )
            ->where("b.order_id", $id)
            ->orderBy("b.id", "desc")
            ->get()
            ->keyBy("mr_cat_item_id");
        return view("merch.order_booking.list", $data);
    }

    public function orderOrcStore($stlId, $orderId)
    {
        try {
            $unit = unit_by_id();
            $getOrcSty = DB::connection("oracle")
                ->table("style_information")
                ->where("ERP_ID", $stlId)
                ->first();
            if ($getOrcSty != null) {

                $order = DB::table('mr_order_entry')
                    ->select('order_id as ERP_ID', 'order_delivery_date as GDD', 'order_qty as QTY', 'order_code as MBM_ORDER', 'order_month as MON', 'order_year as YR', 'unit_id as COMPANY', 'prod_unit as COMPANY_PROD', 'pcd as PCD', 'res_id as RES_ID')
                    ->where('order_id', $orderId)
                    ->whereIn('order_type', [1,3])
                    ->first();
                if ($order != null) {
                    $order->MON = date(
                        "M",
                        strtotime("2022-" . $order->MON . "-01")
                    );
                    $order->YR = date("y", strtotime($order->YR . "-01-01"));
                    $order->COMPANY = $unit[$order->COMPANY]["hr_unit_short_name"];
                    $order->COMPANY_PROD = $unit[$order->COMPANY_PROD]['hr_unit_short_name']??$order->COMPANY;
                    $order->BYR = $getOrcSty->byr;
                    $order->BR1 = $getOrcSty->byr_style;
                    $order->GDES = $getOrcSty->stl_dsc;
                    $order->INPUTDT = date("Y-m-d");
                    $order->AUTO_CODE = $getOrcSty->auto_code;
                    $order = (array)$order;

                    if (DB::connection('oracle')
                        ->table('mbm_order')
                        ->where('ERP_ID', $order['ERP_ID'])->exists()
                    ) {
                        $erp_data = DB::connection('oracle')
                            ->table('mbm_order')
                            ->where('ERP_ID', $order['ERP_ID'])->update($order);
                        // dd('ok',DB::connection('oracle')
                        // ->table('mbm_order')
                        // ->where('ERP_ID',$order['ERP_ID'])->first());
                    } else {
                        $erp_data = DB::connection('oracle')
                            ->table('mbm_order')->insert($order);
                    }
                } else {
                    DB::table('error_ora_syn')->insert(['msg' => 'Oracle order Create/Update issue ' . $orderId . ' ' . $e->getMessage()]);
                }
            } else {
            }

            return "success";
        } catch (\Exception $e) {
            DB::table("error")->insert([
                "msg" =>
                "Oracle order Create/Update issue " .
                    $orderId .
                    " " .
                    $e->getMessage(),
            ]);
            return "error";
        }
    }

    public function orderOrcMultiStore()
    {
        $unit = unit_by_id();
        try {

            $getOrder = DB::table('mr_order_entry')
                ->select('order_id as ERP_ID', 'mr_style_stl_id as stl_id', 'order_delivery_date as GDD', 'order_qty as QTY', 'order_code as MBM_ORDER', 'order_month as MON', 'order_year as YR', 'unit_id as COMPANY', 'pcd as PCD', 'res_id as RES_ID')
                ->whereIn('order_type', [1,3])
                // ->where('order_qty', '>', 0)
                //->whereBetween('order_id',[1,500])
                ->get();

            // dd($getOrder);

            $getOrcOrder = DB::connection('oracle')
                    ->table('mbm_order')
                    ->whereNotNull('erp_id')
                    ->whereNull('fno')
                    ->get()
                    ->keyBy('erp_id');
            // dd($getOrcOrder);
            // dd(collect($getOrcOrder)->pluck('erp_id')->all());
            $d = [];

            $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
                ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
                ->orderBy('a.amend_no', 'desc')
                ->get();
            $sales_contact_amend = collect($sales_contact_amend)
                ->groupBy('cm_sales_contract_id', true)
                ->map(function($q){
                    return $q->pluck('id')->first();
                });

            $file_info = DB::table('cm_file')->get()->pluck('file_no','id');

            $sales_contact_info = DB::table('cm_sales_contract_order as a')
                ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
                ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
                ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
                ->get();
            $sales_contact_info = collect($sales_contact_info)
                ->groupBy('mr_order_entry_order_id', true)
                ->map(function($q) use($file_info){
                    $p = $q->first();
                    $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
                    return $p;
                });

            // dd($getOrder[0], $sales_contact_info);
            $ins = 0;
            $up = 0;
            foreach ($getOrder as $key => $order) {
                if (!isset($getOrcOrder[$order->ERP_ID])) {
                    /*$stlId = $order->stl_id;
                    // $d[] = $order->ERP_ID;
                    $getOrcSty = DB::connection('oracle')
                        ->table('style_information')
                        ->where('ERP_ID', $stlId)
                        ->first();

                    if ($getOrcSty != null) {
                        // $d[] = $order->ERP_ID;
                        // $d[] = $order;
                        $order->MON = date('M', strtotime('2022-' . $order->MON . '-01'));
                        $order->YR = date('y', strtotime($order->YR . '-01-01'));
                        $order->COMPANY = $unit[$order->COMPANY]['hr_unit_short_name'];
                        $order->BYR = $getOrcSty->byr;
                        $order->BR1 = $getOrcSty->byr_style;
                        $order->GDES = $getOrcSty->stl_dsc;
                        $order->INPUTDT = date("Y-m-d");
                        $order->AUTO_CODE = $getOrcSty->auto_code;
                        unset($order->stl_id);
                        $order = (array)$order;
                        if (DB::connection('oracle')
                            ->table('mbm_order')
                            ->where('ERP_ID', $order['ERP_ID'])->exists()
                        ) {
                            $up++;
                            $erp_data = DB::connection('oracle')
                                ->table('mbm_order')
                                ->where('ERP_ID', $order['ERP_ID'])->update($order);
                        } else {
                            $ins++;
                            $erp_data = DB::connection('oracle')
                                ->table('mbm_order')->insert($order);
                        }
                    } else {
                        // $d[] = $order->ERP_ID;
                    }*/
                }elseif(isset($getOrcOrder[$order->ERP_ID])){
                    $orderId = $order->ERP_ID;
                    if(isset($sales_contact_info[$orderId]) && $sales_contact_info[$orderId]->file_no != ''){
                        // $d[] = $order->ERP_ID.'-'.$sales_contact_info[$orderId]->file_no;
                        if($sales_contact_info[$orderId]->file_no != 'DEMOFOC'){
                            $d[] = DB::connection('oracle')
                            ->table('mbm_order')
                            ->where('ERP_ID',$order->ERP_ID)->update(['fno'=>$sales_contact_info[$orderId]->file_no]);
                        }
                        // $d[] = DB::connection('oracle')
                        //     ->table('mbm_order')
                        //     ->where('ERP_ID',$order->ERP_ID)->update(['fno'=>$sales_contact_info[$orderId]->file_no]);
                    }

                }
            }
            dd($d);
            return "success";
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle order Create/Update issue '.$orderId.' '.$e->getMessage()]);
            return 'error';
        }
    }

    public function orderOrcaSynUpdate()
    {
        $unit = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
        try {
            $oracleDB = oracle_db();
            $getOrder = DB::table('mr_order_entry')
                ->select('order_id as ERP_ID', 'mr_style_stl_id as stl_id', 'order_delivery_date as GDD', 'order_qty as QTY', 'order_code as MBM_ORDER', 'order_month as MON', 'order_year as YR', 'unit_id as COMPANY', 'prod_unit as COMPANY_PROD', 'pcd as PCD', 'res_id as RES_ID')
                ->where('order_year', '>', 2022)
                ->whereIn('order_type', [1,3])
                ->get();

            $getOrcOrder = $oracleDB
                    ->table('mbm_order')
                    // ->select('erp_id')
                    ->whereNotNull('erp_id')
                    ->get()
                    ->keyBy('erp_id');

            $getSty = $oracleDB
                    ->table('style_information')
                    ->whereNotNull('erp_id')
                    ->get()
                    ->keyBy('erp_id');
            // dd($getSty);
            if(count($getOrder) > 0){
                $getStl = DB::table('mr_style')->select('stl_smv', 'stl_id')->whereIn('stl_id', array_unique(array_column($getOrder->toArray(), 'stl_id')))->where('stl_smv', '>', 0)->pluck('stl_smv', 'stl_id');
                // $getStl = DB::table('mr_style')->select('stl_smv', 'stl_id')->where('stl_smv', '>', 0)->pluck('stl_smv', 'stl_id');
            }else{
                $getStl = DB::table('mr_style')->select('stl_smv', 'stl_id')->where('stl_smv', '>', 0)->pluck('stl_smv', 'stl_id');
            }
            $update = [];
            $insert = [];
            foreach ($getOrder as $key => $order) {
                $stlId = $order->stl_id;
                $getOrcSty = $getSty[$stlId]??null;
                $getErpSty = $getStl[$stlId]??null;
                if ($getOrcSty != null && $getErpSty != null) {
                    $order->MON = date('M', strtotime('2022-' . $order->MON . '-01'));
                    $order->YR = date('y', strtotime($order->YR . '-01-01'));
                    $order->COMPANY = $unit[$order->COMPANY]['hr_unit_short_name'];
                    $order->COMPANY_PROD = $unit[$order->COMPANY_PROD]['hr_unit_short_name']??$order->COMPANY;
                    $order->BYR = $getOrcSty->byr;
                    $order->BR1 = $getOrcSty->byr_style;
                    $order->GDES = $getOrcSty->stl_dsc;
                    $order->INPUTDT = date("Y-m-d");
                    $order->AUTO_CODE = $getOrcSty->auto_code;
                    unset($order->stl_id);

                    if (!isset($getOrcOrder[$order->ERP_ID])) {
                        $insert[] = (array) $order;
                    }elseif(isset($getOrcOrder[$order->ERP_ID])){
                        $oraOrd = $getOrcOrder[$order->ERP_ID];

                        if($order->BYR != $oraOrd->byr || $order->BR1 != $oraOrd->br1 || $order->QTY != $oraOrd->qty || $order->MBM_ORDER != $oraOrd->mbm_order || $order->MON != $oraOrd->mon || $order->YR != $oraOrd->yr || $order->COMPANY != $oraOrd->company || $order->COMPANY_PROD != $oraOrd->company_prod || $order->AUTO_CODE != $oraOrd->auto_code || date('Y-m-d', strtotime($order->PCD)) != date('Y-m-d', strtotime($oraOrd->pcd)) || date('Y-m-d', strtotime($order->GDD)) != date('Y-m-d', strtotime($oraOrd->gdd))){
                            $update[] = $order;
                        }
                    }
                }
            }
            // dd($update);
            /*if(count($insert) > 0){
                $chunk = collect($insert)->chunk(50);
                foreach ($chunk as $key => $n) {
                    $oracleDB->table('mbm_order')->insert(collect($n)->toArray());
                }
            }*/
            $getUpdate = collect($update)->take(300);
            // dd($getUpdate);
            foreach ($getUpdate as $key => $value) {
                $value = (array) $value;
                $oracleDB
                ->table('mbm_order')
                ->where('erp_id', $value['ERP_ID'])
                ->update($value);
            }
            dd(count($update), count($getUpdate));
            return "success";
        } catch (\Exception $e) {
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle order Update auto issue  '.$e->getMessage()]);
            return 'error';
        }
    }

    public function bomView($id, $view_type)
    {
        try {
            $data = $this->orderService->bomGenerate($id);
            // dd($data);
            return view("merch.order.bom_view", $data);
        } catch (\Exception $e) {
            return $e->getMessage();
            $data["type"] = "error";
            $data["message"] = $e->getMessage();
            return "error";
        }
    }

    public function ordLiability(Request $request)
    {
        $data['type'] = 'error';
        try {
            $bomId = DB::table('mr_order_bom_costing_booking')
                ->where('order_id', $request->order_id)
                ->where('mr_material_category_mcat_id', 1)
                ->orderByDesc('consumption')
                ->value('id');

            // Calculate the garment quantity based on the BOM ID if it exists
            $gmtQty = $bomId
                ? DB::table('mr_booking')
                    ->where('mr_order_bom_costing_booking_id', $bomId)
                    ->sum('gmt_qty') ?? 0
                : 0;
            // other order lib
            $otherLiability = DB::table('mr_order_ref_liability')
                ->select('order_id', 'qty', 'meta_data', 'master_order_id')
                ->where('order_id', $request->order_id)
                ->get();
            $data['type'] = 'success';
            $data['liability_qty'] = (collect($otherLiability)->sum('qty')??0) + $gmtQty;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function modify(Request $request)
    {
        $data['type'] = 'error';
        try {
            // Check if a purchase order with a sent commercial exists for the given order ID
            $result['po_status'] = DB::table('mr_purchase_order')
                ->where('mr_order_entry_order_id', $request->order_id)
                ->where('sent_commercial', 1)
                ->exists();

            // Fetch the ID of the BOM with the highest consumption for the given order ID and material category
            $bomId = DB::table('mr_order_bom_costing_booking')
                ->where('order_id', $request->order_id)
                ->where('mr_material_category_mcat_id', 1)
                ->orderByDesc('consumption')
                ->value('id');

            // Calculate the garment quantity based on the BOM ID if it exists
            $gmtQty = $bomId
                ? DB::table('mr_booking')
                    ->where('mr_order_bom_costing_booking_id', $bomId)
                    ->sum('qty') ?? 0
                : 0;

            // other order lib
            $otherLiability = DB::table('mr_order_ref_liability')
                ->select('order_id', 'qty', 'meta_data', 'master_order_id')
                ->where('order_id', $request->order_id)
                ->get();
            $result['master_order_id'] = collect($otherLiability)->pluck('master_order_id')->first()??$request->order_id;
            $result['liability_qty'] = collect($otherLiability)->sum('qty')??0;
            $result['other_liability'] = $otherLiability;
            $result['garment_qty'] = $gmtQty;

            $getRes = Reservation::getReservationIdWiseReservation(
                $request->res_id
            );
            $getOrd = OrderEntry::getResIdWiseOrder($request->res_id);
            $result['res_qty'] = ($getRes->res_quantity ?? 0) - $getOrd->sum + $request->order_qty;
            $getColor = material_color_by_id();
            $getCountry = country_by_id();
            $getPo = DB::table('mr_purchase_order')
                ->select('po_id', 'po_no', 'po_qty', 'po_ex_fty', 'po_delivery_country', 'clr_id')
                ->where('mr_order_entry_order_id', $request->order_id)
                ->get()->toArray();
            $getPo = collect($getPo)->map(function($q)use($getColor, $getCountry){
                $q->country_name = $getCountry[$q->po_delivery_country]->cnt_name;
                $q->clr_name = $getColor[$q->clr_id]->clr_name;
                $q->status = 'master order';
                $q->checked = true;
                $q->position = '-1';
                return $q;
            });
            $po_ids = collect($getPo)->pluck('po_id');

            $color_ids = [];
            $getColorIds = [];
            if($gmtQty > 0){
                $getColorIds = DB::table('mr_booking_details as bd')
                    ->select(DB::raw('COALESCE(bd.crl_id, b.mr_material_color_id) as clr_id'))
                    ->leftJoin('mr_booking as b', 'bd.booking_id', 'b.id')
                    ->where('b.mr_order_bom_costing_booking_id', $bomId)
                    ->pluck('clr_id');
            }

            if(count($otherLiability) > 0){
                foreach ($otherLiability as $key => $value) {
                    $metaData = json_decode($value->meta_data);
                    $clrId = collect($metaData)->pluck('clr_id')->unique();
                    if(count($clrId) > 0){
                        $getColorIds = collect($getColorIds)->merge($clrId)->filter();
                    }
                }
            }

            if(count($getColorIds) > 0){
                foreach (collect($getColorIds)->unique()->all() as $key => $clr) {
                    $color_ids[] = [
                        'clr_id' => $clr,
                        'clr_name' => $getColor[$clr]->clr_name.'-'.$getColor[$clr]->clr_addt_name,
                        'po_qty' => 0
                    ];
                }
            }else{
                $color_ids[] = ['clr_id' => 0, 'clr_name' => 'N/A', 'po_qty' => 0];
            }

            // supplier info
            // $getSupplier = [];
            // if(isset($request->b_id) && in_array($request->b_id, [68, 197])) {
            $getSupplier = DB::table('mr_supplier as s')
                ->select('s.sup_name', 's.sup_name')
                ->join('mr_supplier_item_type as sit', 'sit.mr_supplier_sup_id', '=', 's.sup_id')
                ->where('sit.mcat_id', 1)
                ->where('s.status', 1)
                ->distinct()
                ->get();
            // }

            $result['po_list'] = $getPo;
            $result['supllier_list'] = $getSupplier;
            $result['po_qty'] = collect($getPo)->sum('po_qty')??0;
            $result['remaining_po_qty'] = $result['po_qty'];
            $result['po_ids'] = $getPo;
            $result['clr_ids'] = $color_ids;
            $data['values'] = $result;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function modifyUpdate(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        DB::beginTransaction();
        try {
            // master order update
            $masterOrder = $this->modifySingleUpdate($request->order_info);

            if($masterOrder['type'] == 'error'){
                DB::rollBack();
                return response()->json($masterOrder);
            }

            // master po assign
            if(isset($request->order_info['po_ids']) && count($request->order_info['po_ids']) > 0){
                $poIds = collect($request->order_info['po_ids'])->pluck('po_id')->unique();
                // PO Ex-Factory is PCD Variant
                // $poExFty = PurchaseOrder::whereIn('po_id', $request->order_info['po_ids'])->min('po_ex_fty');
                $minExFacPo = PurchaseOrder::whereIn('po_id', $poIds)
                    ->orderBy('po_ex_fty', 'asc')
                    ->select('po_ex_fty', 'po_no')
                    ->first();
                $poExFty = $minExFacPo->po_ex_fty;
                $poPcdSet = date('Y-m-d', strtotime('+21 days', strtotime($request->order_info['pcd'])));
                $poPcdUpdate = date('Y-m-d', strtotime('-21 days', strtotime($poExFty)));
                if($poPcdSet > $poExFty){
                    $data['message'] = "PO No - ".$minExFacPo->po_no.", PO Ex-factory date(".$poExFty."), Order No -".$request->order_info['order_code'].", Order PCD date (".$request->order_info['pcd']."), PCD should be at least 21 days(".$poPcdUpdate.") as per PO ex factory ";
                    return $data;
                }
                PurchaseOrder::whereIn('po_id', $poIds)
                    ->update(['mr_order_entry_order_id' => $request->order_info['order_id']]);
                // ovs buyer order delivery date = po delivery date
                if($request->order_info['mr_buyer_b_id'] == 51){
                    PurchaseOrder::whereIn('po_id', $poIds)
                    ->update(['po_ex_fty' => $request->order_info['order_delivery_date']]);
                }
            }

            // check remainingLiability
            if(isset($request->remaining_flag) && $request->remaining_flag){
                $remaing_info = [];
                $insertLiability = [];
                foreach ($request->remaining_bucket as $key => $bucket) {
                    if($bucket['qty'] > 0){
                        $meta = [];
                        if($bucket['category'] == 'existing'){
                            $bucket['order_qty'] = $bucket['order_qty'] + $bucket['qty'];
                            $childOrder = $this->modifySingleUpdate($bucket);
                            if($childOrder['type'] == 'error'){
                                DB::rollBack();
                                return response()->json($childOrder);
                            }
                            $ordId = $bucket['order_id'];
                        }else{
                            $bucket['order_qty'] = $bucket['qty'];
                            $bucket['mr_brand_br_id'] = $request->order_info['mr_brand_br_id'];
                            $bucket['master_order_id'] = $request->master_order_id;
                            if($bucket['mr_style_stl_id'] == $request->order_info['mr_style_stl_id']) {
                                $bucket['bom_source_point'] = 'order';
                            } else {
                                $bucket['bom_source_point'] = 'style';
                            }
                            $childOrder = $this->modifySingleInsert($bucket);
                            if($childOrder['type'] == 'error'){
                                DB::rollBack();
                                return response()->json($childOrder);
                            }
                            $ordId = $childOrder['order_id'];
                        }
                        $colorDetails = [];
                        // child po assign
                        if(isset($bucket['po_ids']) && count($bucket['po_ids']) > 0){
                            $colorDetails = $bucket['po_ids'];
                            $bucketPoIds = collect($bucket['po_ids'])->pluck('po_id')->unique();
                            $minExFacPo = PurchaseOrder::whereIn('po_id', $bucketPoIds)
                                ->orderBy('po_ex_fty', 'asc')
                                ->select('po_ex_fty', 'po_no')
                                ->first();
                            $poExFty = $minExFacPo->po_ex_fty;
                            $poPcdUpdate = date('Y-m-d', strtotime('-21 days', strtotime($poExFty)));
                            $poPcdSet = date('Y-m-d', strtotime('+21 days', strtotime($childOrder['pcd'])));

                            if($poPcdSet > $poExFty && $bucket['order_status'] != 'Sewing Completed'){
                                $data['message'] = "PO No - ".$minExFacPo->po_no.", PO Ex-factory date(".$poExFty."), Order No - ".$childOrder['order_code'].", Order PCD date (".$childOrder['pcd']."), PCD should be at least 21 days(".$poPcdUpdate.") as per PO ex factory ";
                                return $data;
                            }
                            PurchaseOrder::whereIn('po_id', $bucketPoIds)
                                ->update(['mr_order_entry_order_id' => $ordId]);

                            // ovs buyer order delivery date = po delivery date
                            if($request->order_info['mr_buyer_b_id'] == 51){
                                PurchaseOrder::whereIn('po_id', $bucketPoIds)
                                    ->update(['po_ex_fty' => $childOrder['order_delivery_date']]);
                            }
                        }else if(isset($bucket['clr_ids']) && count($bucket['clr_ids']) > 0){
                            $colorDetails = collect($bucket['clr_ids'])->where('po_qty', '>', 0);
                        }
                        foreach ($colorDetails as $key => $clr) {
                            $meta[] = [
                                'order_id' => $request->order_info['order_id'],
                                'order_code' => $request->order_info['order_code'],
                                'stl_no' => $request->order_info['stl_no'],
                                'stl_id' => $request->order_info['mr_style_stl_id'],
                                'qty' => $bucket['qty'],
                                'clr_id' => $clr['clr_id'],
                                'clr_qty' => $clr['po_qty'],
                                'po_id' => $clr['po_id']??null,
                            ];

                            $remaing_info[] = [
                                'order_id' => $childOrder['order_id'],
                                'order_code' => $childOrder['order_code'],
                                'stl_no' => $childOrder['stl_no'],
                                'qty' => $bucket['qty'],
                                'clr_id' => $clr['clr_id'],
                                'clr_qty' => $clr['po_qty'],
                                'po_id' => $clr['po_id']??null,
                            ];
                        }

                        // insert liability
                        $insertLiability[] = [
                            'order_id' => $ordId,
                            'qty' => $bucket['qty'],
                            'master_order_id' => $request->master_order_id,
                            'meta_data' => json_encode($meta),
                            'created_by' => auth()->user()->id,
                        ];

                    }
                }

                if(count($remaing_info) > 0){
                    $insertLiability[] = [
                        'order_id' => $request->order_info['order_id'],
                        'qty' => -1 * abs($request->remaining_qty),
                        'master_order_id' => $request->master_order_id,
                        'meta_data' => json_encode($remaing_info),
                        'created_by' => auth()->user()->id,
                    ];

                    DB::table('mr_order_ref_liability')->insert($insertLiability);
                }
            }
            
            $data['message'] = 'Successfully updated!';
            $data['type'] = 'success';
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function modifySingleUpdate($order)
    {
        $result['type'] = 'error';
        $validator = Validator::make(collect($order)->all(), [
            'unit_id' => 'required',
            'prod_unit' => 'required',
            'yr_mon' => 'required',
            'pcd' => 'required',
            'res_id' => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        if(!isset($order["order_type"])){
            $order["order_type"] = 1;
        }
        // dd($order);
        if (!in_array($order['order_type'], [5,9])) {
            // check production lead time
            $prodLeadTime = Carbon::parse(date('Y-m-d',strtotime($order["pcd"])))->diffInDays(Carbon::parse($order["order_delivery_date"]));
            if(abs($prodLeadTime) < 21){
                $result['message'] = 'As per the policy, the production lead time is a minimum of 21 days, while the lead time is '.$prodLeadTime.' days based on your input.';
                return $result;
            }
        }

        $yearMonth = explode("-", $order["yr_mon"]);
        $order["order_month"] = $yearMonth[1];
        $order["order_year"] = $yearMonth[0];
        $id = $order["order_id"];
        try {
            // get order
            $ordId = OrderEntry::where("order_id", $id)->first();
            if ($ordId == null) {
                $result["message"] = "Order Not Found!";
                return $result;
            }
            $order_qty_changed = false;
            // update order
            if ($ordId->order_qty != $order['order_qty']) {
                $order_qty_changed = true;
            }
            // check pcd
            if(date('Y-m-d', strtotime($ordId->created_at)) > date('Y-m-d', strtotime($order["pcd"]))){
                $result["message"] = "Order created date ".date('Y-m-d', strtotime($ordId->created_at)).' can not be greater then PCD '.date('Y-m-d', strtotime($order["pcd"]));
                return $result;
            }
            $unitChangeStatus = ($order['previous_prod_unit'] != $order['prod_unit'])?1:0;
            $old_qty = $ordId->order_qty;
            $reservation = Reservation::where([
                'hr_unit_id' => $order['prod_unit'],
                'b_id' => $order['mr_buyer_b_id'],
                'res_month' => date("m", strtotime($order['order_year'] . '-' . $order['order_month'])),
                'res_year' => $order['order_year'],
                'prd_type_id' => $order['prd_type_id'],
            ])->first();
            $data['updatedData'] = [
                "order_month" => $order['order_month'],
                "res_id" => $reservation->id,
                "order_year" => $order["order_year"],
                "order_ref_no" => $order["order_ref_no"]??null,
                "order_qty" => $order["order_qty"],
                "order_delivery_date" => $order["order_delivery_date"],
                "pcd" => $order["pcd"],
                "unit_change_status" => $unitChangeStatus,
                "changed_unit_id" => $order["prod_unit"],
                "order_type" => $order["order_type"]??1,
                "unit_id" => $order["unit_id"],
                "prod_unit" => $order["prod_unit"],
                "lsa_status" => $order["lsa_status"] ?? "",
                "product_no" => $order["product_no"]??null,
                "updated_by" => auth()->user()->id,
                "mill" => $order['mill']??null,
                "high_priority" => $order['high_priority']??'N',
            ];

            $updated = $ordId->update($data['updatedData']);

            if($updated){
                $data['updatedData']['id'] = $id;
                $data['updatedData']['unit_name'] = $this->unitById($order["unit_id"]);
                $data['updatedData']['prod_unit_name'] = $this->unitById($order["prod_unit"]);
            }

            if ($order_qty_changed = true) {
                $order_bom_costings = DB::table('mr_order_bom_costing_booking')->where(['order_id' => $id])->get();
                if (!$order_bom_costings->isEmpty()) {
                    foreach ($order_bom_costings as $key => $costing) {
                        $bookingStatus = $costing->booking_status;
                        if($costing->booking_ref_id != null && $order["order_qty"] > $old_qty){
                            $bookingStatus = 2;
                        }
                        DB::table("mr_order_bom_costing_booking")
                            ->where("id", $costing->id)
                            ->update([
                                "garments_qty" => $order["order_qty"],
                                "precost_req_qty" => number_format(
                                    (float) $costing->consumption *
                                        $order["order_qty"],
                                    4,
                                    ".",
                                    ""
                                ),
                                "precost_value" => number_format(
                                    (float) $costing->precost_unit_price *
                                        ($costing->consumption *
                                            $order["order_qty"]),
                                    4,
                                    ".",
                                    ""
                                ),
                                'booking_status' => $bookingStatus
                            ]);
                    }
                }
            }
            if ($ordId->unit_change_status == 1) {
                $getProcess = OrderEntry::getProcess();
                $getBuyer = buyer_by_id();
                if (
                    $getProcess != null &&
                    count($getProcess->active_process) > 0
                ) {
                    $firstStage = $getProcess->active_process[0];
                    // dd($firstStage);
                    $approval = [
                        "process_id" => $firstStage->id,
                        "approval_name" => "order_unit",
                        "description" => "Order Unit Change Approval",
                        "subject_type" => "App\Models\Merch\OrderEntry",
                        "subject_id" => $ordId->order_id,
                        "causer_type" => "App\User",
                        "position" => 1,
                        "stage_status" => $firstStage->serial,
                        "permission" => $firstStage->permission,
                        "created_by" => auth()->user()->id,
                        "created_at" => date("Y-m-d H:i:s"),
                    ];
                    $mail_notification_data = $approval;

                    $mail_notification_data["notifiable_type"] = "order_unit";
                    $mail_notification_data["order_code"] = $ordId->order_code;
                    $mail_notification_data["from_unit"] =
                        $ordId->unit->hr_unit_name;
                    $mail_notification_data["to_unit"] =
                        $ordId->changed_unit->hr_unit_name;
                    $mail_notification_data["buyer"] = isset(
                        $getBuyer[$ordId->style->mr_buyer_b_id]
                    )
                        ? $getBuyer[$ordId->style->mr_buyer_b_id]->b_name
                        : "";
                    $notified_users = [];

                    $users = User::permission($firstStage->permission)->get();
                    if (!$users->isEmpty()) {
                        foreach ($users as $user) {
                            $buyer_permissions = explode(
                                ",",
                                $user->buyer_permissions
                            );
                            if (
                                in_array(
                                    $ordId->mr_buyer_b_id,
                                    $buyer_permissions
                                )
                            ) {
                                array_push($notified_users, $user->id);
                                $mail_notification_data["btn_link"] = url(
                                    "verify-order-unit-change-approval-url?email=" .
                                        $user->email .
                                        "&&_token=" .
                                        base64_encode("order_unit")
                                );
                                $user->notify(
                                    (new OrderUnitApprovalNotification(
                                        $mail_notification_data
                                    ))->delay(now()->addSeconds(2))
                                );
                            }
                        }
                    }
                    $approval["notified_id"] = implode(",", $notified_users);
                    MrCommonApproval::insertOrIgnore($approval);

                    $planner_mail_data = [
                        "mail_subject" =>
                        "Buyer " .
                            $mail_notification_data["buyer"] .
                            " Order Unit Change Approval Notification - " .
                            $mail_notification_data["order_code"],
                        "mail_body" =>
                        'This is to inform you that Order No. <b>"' .
                            $mail_notification_data["order_code"] .
                            '"</b> of the buyer
                    <b>' .
                            $mail_notification_data["buyer"] .
                            "</b> requested to change the unit from <b>" .
                            $mail_notification_data["from_unit"] .
                            '</b> to
                    <b>' .
                            $mail_notification_data["to_unit"] .
                            "</b>.",
                    ];

                    $planning_users = User::whereIn("email", [
                        "noor.plan@aql-bd.com",
                        "sium@cuttingedgebd.com",
                    ])->get();

                    foreach ($planning_users as $user) {
                        $user->notify(
                            (new PlannerNotification(
                                $planner_mail_data
                            ))->delay(now()->addSeconds(2))
                        );
                    }

                    $result["message"] = "Order Unit Change Request Send for Approval.";
                    Cache::forget("typewise_approval_count");
                } else {
                    $ordId->update([
                        "unit_change_status" => 2,
                        "unit_id" => $order["unit_id"],
                        "lsa_status" => $order["lsa_status"]??'',
                        "prod_unit" => $order["prod_unit"],
                        "changed_unit_id" => null,
                    ]);

                    $result["message"] = "Order Unit Changed successfully";
                }
            } else {
                $result["message"] = "Order Updated Successfully!";
            }

            // if(config('app.env') != 'local' && (float)$ordId->style->stl_smv > 0){
            //     $this->orderOrcStore($ordId->mr_style_stl_id, $ordId->order_id);
            // }
            $result['stl_no'] = $order['stl_no'];
            $result['stl_id'] = $order["mr_style_stl_id"];
            $result['order_id'] = $ordId->order_id;
            $result['order_code'] = $ordId->order_code;
            $result['pcd'] = $ordId->pcd;
            $result["type"] = "success";
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            $result["message"] = $bug;
        }
        return $result;
    }

    public function modifySingleInsert($style)
    {
        // dd($style);
        // return $request->all();
        $input = $style;
        $data["type"] = "error";
        $input["created_by"] = auth()->user()->id;
        $input["hr_unit_id"] = $input["unit_id"];
        $input["b_id"] = $input["mr_buyer_b_id"];
        // check season / gender
        if(!isset($input['mr_season_se_id']) || (int)$input['mr_season_se_id']  == 0){
            $data['message'] = 'This style season not found';
            return $data;
        }

        if(isset($input['pcd']) && date('Y-m-d') > $input['pcd']){
            $data['message'] = 'PCD should be greater than today date';
            return $data;
        }

        try {
            $ordYearMonth = explode("-", $input["yr_mon"]);
            $input["order_month"] = $ordYearMonth[1];
            $input["order_year"] = $ordYearMonth[0];
            $input["res_year_month"] = $input['yr_mon'];
            $resYearMonth = explode("-", $input["res_year_month"]);
            $input["res_month"] = $resYearMonth[1];
            $input["res_year"] = $resYearMonth[0];
            if(!is_numeric((int)$input["res_month"])){
                $input["res_month"] = $input["order_month"];
                $input["res_year"] = $input["order_year"];
            }

            $order = OrderEntry::getResIdWiseOrder($input["res_id"]);
            $orderQty = $order->sum ?? 0;

            $input["bom_status"] = 1;
            $input["costing_status"] = 1;
            // order entry
            $input["order_code"] = make_order_number($input, $input["order_year"]);

            if($input["mr_buyer_b_id"] == '68'){
                $checkOrder = OrderEntry::getCheckOrderExistsLevis($input);
            }else{
                $checkOrder = OrderEntry::getCheckOrderExists($input);
            }

            // dd($checkOrder);
            // if ($checkOrder == true) {
            //     $data["message"] = "Order Already Exists";
            //     return $data;
            // }
            $style = Style::find($input["mr_style_stl_id"]);
            $input["mr_team_id"] = $style->mr_team_id ?? null;
            $input['order_type'] = (isset($input['order_type']) && $input['order_type'] != null)?$input['order_type']:1;
            $order = OrderEntry::create($input);
            $orderId = $order->order_id;

            // style/order BOM & Costing
            if($input['bom_source_point'] == 'order') {
                $bomCosting = OrderBomCostingBooking::getOrderBomOrderIdWiseSelectItemIdName(
                    $input['master_order_id']
                );
            } else {
                $bomCosting = BomCosting::getStyleWiseItem(
                    $input["mr_style_stl_id"],
                    "all"
                );
            }
            // dd($bomCosting);
            $order_qty = $input['order_qty'];
            // Order BOM create
            $orderBOMCosting = collect($bomCosting)->map(function ($q) use (
                $orderId, $order_qty, $input
            ) {
                $bomNCosting = collect($q)->toArray();
                if($input['bom_source_point'] != 'order') {
                    $bomNCosting["stl_bom_id"] = $bomNCosting["id"];
                }
                $extraPer = ($q->consumption * $bomNCosting['extra_percent'])??0;
                if($extraPer > 0){
                    $extraQty = ($extraPer/100)??0;
                    $extra_qty = number_format((float)$extraQty, 4, '.', '');
                }else{
                    $extra_qty = 0;
                }

                $bomNCosting['booking_status'] = 0;
                $bomNCosting['booking_ref_id'] = null;
                $bomNCosting['issue_flag'] = 0;
                $bomNCosting['issue_opr'] = null;
                $bomNCosting['issue_price'] = 0;
                $bomNCosting['pi_qty'] = 0;
                $bomNCosting['pi_consumption'] = 0;
                $bomNCosting['post_value'] = 0;

                $unit_consumption = number_format((float)$extra_qty + $bomNCosting['consumption'], 4, '.', '');
                $bomNCosting['precost_req_qty'] = number_format((float)$unit_consumption * $order_qty, 4, '.', '');
                $bomNCosting['garments_qty'] = $order_qty;
                $bomNCosting["order_id"] = $orderId;
                $bomNCosting["created_by"] = auth()->user()->id;
                unset($bomNCosting["id"]);
                return $bomNCosting;
            });

            OrderBomCostingBooking::insert($orderBOMCosting->toArray());
            // Special operation
            if($input['bom_source_point'] == 'order') {
                $getSpOperation = OrderOperationNCost::getOrderIdWiseOperationNCost(
                    $input['master_order_id']
                )->toArray();
            } else {
                $getSpOperation = OperationCost::getStyleIdWiseSpOperationInfo(
                    $input["mr_style_stl_id"],
                    2
                )->toArray();
            }

            // order Special operation create
            $orderSP = collect($getSpOperation)->map(function ($q) use (
                $input,
                $orderId
            ) {
                $sp = collect($q)->toArray();
                $sp['post_price'] = null;
                $sp["mr_order_entry_order_id"] = $orderId;
                if($input['bom_source_point'] == 'order') {
                    unset($sp["order_op_id"]);
                } else {
                    unset($sp["style_op_id"]);
                }
                return $sp;
            });

            OrderOperationNCost::insert($orderSP->toArray());
            // other costing
            if($input['bom_source_point'] == 'order') {
                $otherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($input['master_order_id']);
            } else {
                $otherCosting = BomOtherCosting::getStyleIdWiseStyleOtherCosting(
                    $input["mr_style_stl_id"]
                );
            }
            
            // order other costing create
            $ordOtherCosting = collect($otherCosting)->toArray();
            $ordOtherCosting["mr_order_entry_order_id"] = $orderId;

            $ordOtherCosting['post_cm'] = null;
            $ordOtherCosting['post_testing_cost'] = null;
            $ordOtherCosting['post_commercial_cost'] = null;
            $ordOtherCosting['post_tc_cost'] = null;
            $ordOtherCosting['post_inspection_cost'] = null;
            $ordOtherCosting['post_freight_cost'] = null;
            $ordOtherCosting['post_courier_cost'] = null;
            $ordOtherCosting['post_certificate_cost'] = null;
            $ordOtherCosting['post_common_ho_cost'] = null;
            unset($ordOtherCosting["id"]);
            OrderBomOtherCosting::insert($ordOtherCosting);

            // order oracle store
            // if(config('app.env') != 'local' && (float)$style->stl_smv > 0){
            //     $this->orderOrcStore($input["mr_style_stl_id"], $orderId);
            // }

            $data['message'] = "Order Entry Successfully.";
            $data['type'] = 'success';
            $data['stl_no'] = $style['stl_no'];
            $data['stl_id'] = $input["mr_style_stl_id"];
            $data['order_id'] = $orderId;
            $data['order_code'] = $order->order_code;
            $data['pcd'] = $order->pcd;
            $data['order_delivery_date'] = $order->order_delivery_date;
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            $data["message"] = $bug;
        }
        return $data;
    }

    public function ordRefInc(Request $request)
    {
        $result['type'] = 'error';
        try {
            $order = $request->order;

            if(!isset($order['order_id'])){
                $result['message'] = 'Choose Order Not Found!';
                return $result;
            }
            if($request->master_order_id == $order['order_id']){
                $result['message'] = 'Choose Order and selected order are same!';
                return $result;
            }
            $meta[] = [
                'order_id' => $order['order_id'],
                'order_code' => $order['order_code'],
                'stl_no' => $order['stl_no'],
                'stl_id' => $order['mr_style_stl_id'],
                'qty' => $order['order_qty'],
            ];
            // check this order
            // $check = DB::table('mr_order_ref_liability as orl')
            //     ->select('orl.order_id', 'o.order_code')
            //     ->leftJoin('mr_order_entry as o', 'orl.master_order_id', 'o.order_id')
            //     ->where('orl.order_id', $order['order_id'])
            //     ->first();
            // if($check != null){
            //     $result['message'] = 'This order already assign to '.$check->order_code;
            //     return $result;
            // }
            $insertLiability = [
                'order_id' => $order['order_id'],
                'qty' => 0, // $order['order_qty'],
                'master_order_id' => $request->master_order_id,
                'meta_data' => json_encode($meta),
                'created_by' => auth()->user()->id
            ];

            DB::table('mr_order_ref_liability')->insert($insertLiability);
            $result['message'] = 'Successfully assign';
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function ordRefAllocate(Request $request)
    {
        $result['type'] = 'error';
        // dd($request->all());
        DB::beginTransaction();
        try {
            $order = $request->order;

            if(!isset($order['order_id'])){
                $result['message'] = 'Choose Order Not Found!';
                return $result;
            }
            if($request->master_order_id == $order['order_id']){
                $result['message'] = 'Choose Order and selected order are same!';
                return $result;
            }

            // set fabric color roll
            $orderId = $request->order['order_id'];
            $clrId = $request->color['clr_id'];
            $getStockFabric = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->select('fcr.id as fcr_id', 'fcr.roll_no', 'fcr.inv_yds', 'fcr.act_yds')
                ->leftJoin('mbm_store_inventory.st_inventory as si', 'fcr.roll_no', '=', 'si.roll')
                ->whereNull('si.roll')
                ->where(function ($query) use ($orderId) {
                    $query->where('fcr.order_id', $orderId)
                        ->orWhere(function ($q) use ($orderId) {
                            $q->where('fcr.gi_order_id', $orderId)
                              ->whereNull('fcr.order_id');
                        });
                })
                ->where(function ($query) use ($clrId) {
                    $query->where('fcr.aw_clr_id', $clrId)
                        ->orWhere(function ($q) use ($clrId) {
                            $q->where('fcr.gi_clr_id', $clrId)
                              ->whereNull('fcr.aw_clr_id');
                        });
                })
                ->get();
            if(count($getStockFabric) == 0){
                $result['message'] = 'Roll wise data not found, please reload and try again!';
                return $result;
            }
            $updateRolls = $this->getRollSetQty($request->clr_qty, $getStockFabric);
            if(count($updateRolls) == 0){
                $result['message'] = 'Roll Yds data not found, please reload and try again!';
                return $result;
            }
            $fcrIds = collect($updateRolls)->pluck('fcr_id');
            $rolls = collect($updateRolls)->pluck('roll_no');
            // INITIAL FABRIC COLOR ROLL
            $initialFabricColorRolls = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select('f.*')
                ->whereIn('f.roll_no', $rolls)
                ->get()->keyBy('id');

            // update fabric color roll
            DB::table('mbm_store_inventory.fabric_color_rolls')
                ->whereIn('id', $fcrIds)
                ->update(['order_id'=> $orderId, 'aw_clr_id'=> $clrId, 'aw_clr_name' => $request->color['clr_name'], 'aw_clr_addt_name' => $request->color['addt_clr_name']]);
            // MUTATE INVENTORY
            $mutateFabricColorRolls = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select('f.*')
                ->whereIn('f.roll_no', $rolls)
                ->get()->keyBy('id');
            $operationId = Str::uuid();
            // LOG INVENTORY CHANGE
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateFabricColorRolls, $initialFabricColorRolls, 'roll_no', ['description' => 'Merchandising Order Allocation.']);

            // update/insert lib
            $meta[] = [
                'order_id' => $order['order_id'],
                'order_code' => $order['order_code'],
                'stl_no' => $order['stl_no'],
                'stl_id' => $order['mr_style_stl_id'],
                'qty' => $order['order_qty'],
            ];


            $insertLiability = [
                'order_id' => $order['order_id'],
                'qty' => 0, // $order['order_qty'],
                'master_order_id' => $request->master_order_id,
                'meta_data' => json_encode($meta),
                'created_by' => auth()->user()->id
            ];

            DB::table('mr_order_ref_liability')->insert($insertLiability);
            DB::commit();
            $result['message'] = 'Successfully assign';
            $result['type'] = 'success';
        } catch (\Exception $e) {
            DB::commit();
            $result['message'] = $e->getMessage();
        }
        dd($result);
        return response()->json($result);
    }

    public function getRollSetQty($qty, $data)
    {
        $info = [];
        foreach ($data as $key => $value) {
            if($qty > 0){
                $yds = (float)$value->act_yds > 0?(float)$value->act_yds:(float)$value->inv_yds;
                if($qty > $yds){
                    $info[] = $value;
                    $qty -= $yds;
                }else{
                    $info[] = $value;
                    $qty = 0;
                }
            }
        }
        return $info;


    }
}
