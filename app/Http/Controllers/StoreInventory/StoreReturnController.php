<?php

namespace App\Http\Controllers\StoreInventory;

use Validator;
use App\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\StStocks;
use App\Packages\QueryExtra\QueryExtra;
use App\Services\Finance\FinanceService;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StoreInventoryReturn;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class StoreReturnController extends Controller
{
    protected $commService;
    protected $financeService;
    public function __construct(CommonService $commService, FinanceService $financeService)
    {
        $this->commService = $commService;
        $this->financeService = $financeService;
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

    public function list()
    {
        //
        $getRequisition = [];
        return view('store_inventory.return.list',compact('getRequisition'));
    }


    public function dataTable(Request $request)
    {

        // $itemCat = item_category_by_id();

        $query = DB::table('mbm_store_inventory.st_return as i')
             ->leftJoin('mbm_store_inventory.st_return_details as rd','i.id', 'rd.issue_id')
             ->leftJoin('mbm_store_inventory.st_requisition as r','i.requisition_id', 'r.id')
             ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
             ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
             ->leftJoin('mr_buyer as b', 'i.buyer_id','b.b_id')
             ->leftJoin('users as u', 'i.employee_id','u.id')
             ->leftJoin('mr_material_category as mat','r.item_type','mat.mcat_id')
             ->select('r.*','mat.mcat_name as item_category','u.name','i.issue_no','b.b_shortname as buyer_name','i.issue_date','i.style_no as stl_no', 'i.order_no','i.id as i_id', DB::raw('(stock_qty+leftover_qty+inventory_qty) as total_return'))
             ->when($request->filled('issue_no'), function ($q) use ($request) {
                $q->where('i.issue_no', $request->issue_no);
            })
            ->when($request->filled('po_no'), function ($q) use ($request) {
                $q->where('i.po_no', $request->po_no);
            })
            ->when($request->filled('item_category'), function ($q) use ($request) {
                $q->where('mat.mcat_name', $request->item_category);
            })
            ->when($request->filled('stl_no'), function ($q) use ($request) {
                $q->where('s.stl_no', $request->stl_no);
            })
            ->when($request->filled('order_code'), function ($q) use ($request) {
                $q->where('o.order_code', $request->order_code);
            })
            ->when($request->filled('buyer_name'), function ($q) use ($request) {
                $q->where('b.b_shortname', $request->buyer_name);
            })
            ->when($request->filled('requisition_date'), function ($q) use ($request) {
                $q->where('r.requisition_date', $request->requisition_date);
            })
            ->when($request->filled('issue_date'), function ($q) use ($request) {
                $q->where('i.issue_date', $request->issue_date);
            })
            ->orderBy('i.id', 'desc')
            ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('i.issue_no', 'like', "%{$request->search}%")
                 ->orWhere('i.issue_date', 'like', "%{$request->search}%")
                 ->orWhere('o.order_code', 'like', "%{$request->search}%")
                 ->orWhere('r.po_no', 'like', "%{$request->search}%")
                 ->orWhere('s.stl_no', 'like', "%{$request->search}%")
                 ->orWhere('b.b_shortname', 'like', "%{$request->search}%")
                 ->orWhere('u.name', 'like', "%{$request->search}%")
                 ->orWhere('mat.mcat_name', 'like', "%{$request->search}%")
                 ->orWhere('r.requisition_date', 'like', "%{$request->search}%");
            });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
            });

        // $query = collect($getRequisition)->map(function ($q, $k) use ($itemCat) {
        //     $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
        //     return $q;
        // });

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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {   
        $data["buyerList"] = DB::table("mr_buyer")
            ->select("b_id", "b_shortname")
            ->get();
        $data["uomList"] = DB::table("uom")
            ->select("id", "measurement_name", "measurement_short_name")
            ->get();
        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->whereIn('hr_unit_id', [1,2,3,8])
            ->get();
        $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
        $data["departments"] = DB::table("hr_department")
            ->select("hr_department_id", "hr_department_name")
            ->get();
        
        $data['unit_id'] = '';
        $data['buyer_id'] = '';
        if(in_array(1, $unitIds)){
            $data['unit_id'] = '1';
            $data['buyer_id'] = '68';
            $data['floor_id'] = '112';
            $data['line_id'] = '620';
        }elseif(in_array(2, $unitIds)){
            $data['unit_id'] = '2';
            $data['floor_id'] = '85';
            $data['line_id'] = '290';
        }elseif(in_array(3, $unitIds)){
            $data['unit_id'] = '3';
            $data['floor_id'] = '67';
            $data['line_id'] = '241';
        }elseif(in_array(8, $unitIds)){
            $data['unit_id'] = '8';
            $data['floor_id'] = '85';
            $data['line_id'] = '290';
        }
        $data['current_date'] = date('Y-m-d');
        return view('store_inventory.return.create', compact("data"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'issue_date' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        $getItem = item_by_id();
        $getTex = thread_tex_by_id();
        DB::beginTransaction();
        // dd($request->all());
        try {
            $issueNo = $this->getIssueNo($request->unit_id);
            $issue = collect($request)->only([
                "unit_id", "po_no", "buyer_id", "po_id","issue_date",
            ])->merge([
                'issue_no' => $issueNo,
                'requisition_id' => $request->id,
                'type' => $request->item_type,
                'style_no' => $request->stl_no,
                'order_no' => $request->order_code,
                'created_by' => auth()->user()->id
            ])->all();
            // get issue id
            $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId($issue);
            $itemDetails = collect($request->details)->where('qty', '>', 0)->values();
            // get issue details
            $inv_details = [];
            $details = [];
            foreach ($itemDetails as $value) {
                $stock = $this->getStockRequestWise($value, $request);
                $checkQty = -1;
                $stockFlag = 0;
                if($stock == null){
                    $stockFlag = 1;
                }
                if($stockFlag == 0){
                    $checkQty = $stock->qty - $value['qty'];
                }
                if($checkQty < 0){
                    $stockFlag = 1;
                }
                if($stockFlag == 1){
                    DB::rollback();
                    $data['message'] = $value['item_name'].' - '.$value['qty'].' stock qty not found';
                    return $data;
                }
                if(count($value['qty_inv_seg']) == 0){
                    $getInv = $this->getInventoryRequestWise($value, $request);
                    if($getInv == null){
                        DB::rollback();
                        $data['message'] = $value['item_name'].' - '.$value['qty'].' stock qty not found';
                        return $data;
                    }
                    $reQty = $value['qty'];
                    $qty_inv_seg = [];
                    foreach ($getInv as $inv) {
                        if($reQty > 0){
                            $remainQty = 0;
                            if((float)$inv->remaining_qty >= (float)$reQty){
                                $remainQty = (float)$inv->remaining_qty - (float)$reQty;
                                $reQty = 0;
                                $qty_inv_seg[] = (array)$inv;
                            }else{
                                $reQty = (float)$reQty - (float)$inv->remaining_qty;
                                $remainQty = 0;
                                $qty_inv_seg[] = (array)$inv;
                            }
                            DB::table('mbm_store_inventory.st_inventory')
                            ->where('id', $inv->id)
                            ->update(['remaining_qty' => $remainQty]);
                            if($reQty == 0){
                                break;
                            }
                        }
                    }
                }else{
                    $qty_inv_seg = $value['qty_inv_seg'];
                    foreach ($value['qty_inv_seg'] as $key => $inv) {
                        $stInv = StInventory::findOrFail($inv['id']);
                        $stInv->update(['remaining_qty' => 0]); // remaining 0
                    }
                }

                $inv_segment = $qty_inv_seg;
                $piDetailsIds = array_column($inv_segment, 'pi_details_id');
                $singleInv = array_values($inv_segment)[0];
                $grn_price = 0;
                $grn_per_price = 0;
                $item_per_price = 0;
                if(count($piDetailsIds)>0){
                    $grnFlag = 0;
                    $grnInfo = DB::table('mbm_store_inventory.gate_in_grn')->select(DB::raw('SUM(amount_bdt) as a'), DB::raw('SUM(qty) as q'))->whereIn('cm_pi_details_id', $piDetailsIds)->groupBy('cm_pi_details_id')->get()->first();
                    // dd($piDetailsIds, $grnInfo, $qty_inv_seg);
                    if(isset($grnInfo->a) && $grnInfo->a > 0 && isset($grnInfo->q) && $grnInfo->q > 0){
                        $grn_price = number_format($grnInfo->a/$grnInfo->q, 3, '.', '');
                        $grnFlag = 1;
                    }
                    if(isset($value['approved_consumption']) && $value['approved_consumption'] > 0){
                        if($grnFlag == 1){
                            $grn_per_price = number_format($grn_price * $value['approved_consumption'], 3, '.', '');
                        }
                        $item_per_price = number_format($singleInv['unit_price'] * $value['approved_consumption'], 3, '.', '');
                    }elseif($request->item_type != 1 && isset($value['uom_name']) && $value['uom_name'] != 'Piece'){
                        if($grnFlag == 1){
                            $grn_per_price = number_format($grn_price * $value['unit_consumption'], 3, '.', '');
                        }
                        $item_per_price = number_format($singleInv['unit_price'] * $value['unit_consumption'], 3, '.', '');
                    }elseif($value['item_name'] == 'Thread'){
                        // per price calculate
                        $texLength = $getTex[$value['tex_id']]->length??1;
                        $texPcs = round($texLength/$value['unit_consumption'])??1;
                        if($grnFlag == 1){
                            $grn_per_price = number_format($grn_price / $texPcs, 3, '.', '');
                        }
                        $item_per_price = number_format($singleInv['unit_price'] / $texPcs, 3, '.', '');
                    }
                }
                
                $singleInv['group'] = $singleInv['order_id'].$singleInv['item_id'];
                $singleInv['issue_qty'] = $value['qty'];
                $singleInv['grn_price'] = $grn_price;
                $singleInv['grn_per_price'] = $grn_per_price;
                $singleInv['item_per_price'] = $item_per_price == 0?$singleInv['unit_price']:$item_per_price;
                $inv_details[] = $singleInv;
                // issue update
                $issueDetails = [
                    'issue_id' => $issueId,
                    'order_id' => $request->order_id,
                    'item_id' => $value['item_id'],
                    'uom_id' => $value['uom_id'],
                    'qty' => $value['qty'],
                    'req_qty' => $value['req_qty'],
                    'qty_seg' => json_encode($inv_segment),
                    'requisition_details_id' => $value['id']
                ];
                $details[] = $issueDetails;
                // stock update
                $qty = $stock->qty - $value['qty'];
                DB::table('mbm_store_inventory.st_stocks')->where('id', $stock->id)->update(['qty' => $qty]);
            }
            // issue details insert
            if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_issue_details')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // requisition update
            DB::table('mbm_store_inventory.st_requisition')->where('id', $request->id)->update(['delivery_status'=>1]);
            // create journal item wise
            $inv_journal = collect($inv_details)->groupBy('group', true);
            foreach ($inv_journal as $key => $invJour) {
                $itemJournal = (object)[];
                $itemJournal = collect($invJour)->where('unit_price', '>', 0)->first()??'';
                if($itemJournal != ''){
                    $itemJournal['issue_qty'] = collect($invJour)->sum('issue_qty')??0;
                    // dd($itemJournal);
                    $journal = $this->storeIssueJournal($issueId, $issueNo, $itemJournal, $request);
                    if($journal['type'] == 'error'){
                        DB::rollback();
                        return $journal;
                    }
                }
            }
            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url('/store_inventory/store-issue');
            $data['message'] = 'Successfully Issue';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function getInventoryRequestWise($value, $request)
    {
        $query = DB::table('mbm_store_inventory.st_inventory')
            ->select('id', 'item_inspection_id', 'ware_house_id', 'bin_id', 'roll', 'inspection_id', 'gate_in_id', 'inspection_type', 'clr_id', 'sup_id', 'style_id', 'buyer_id', 'challan_no', 'order_id', 'item_id', 'uom_id', 'qty', 'stock_qty', 'remaining_qty', 'depends_on', 'tape_id', 'size_length', 'acc_code', 'shade_id', 'tex_id', 'size_id', 'gate_in_details_id', 'pi_details_id', 'unit_price')
            ->where('order_id', $request->order_id)
            ->where('item_id', $value['item_id'])
            ->where('remaining_qty', '>', 0);
        if(isset($value['clr_id']) && $value['clr_id'] != null){
            $query->where('clr_id', $value['clr_id']);
        }
        if(isset($value['size_id']) && $value['size_id'] != null){
            $query->where('size_id', $value['size_id']);
        }
        if(isset($value['size_length_size']) && $value['size_length_size'] != null){
            $query->where('size_length', $value['size_length_size']);
        }
        if(isset($value['tape_id']) && $value['tape_id'] != null){
            $query->where('tape_id', $value['tape_id']);
        }
        if(isset($value['shade_id']) && $value['shade_id'] != null){
            $query->where('shade_id', $value['shade_id']);
        }
        if(isset($value['tex_id']) && $value['tex_id'] != null){
            $query->where('tex_id', $value['tex_id']);
        }
        $data = $query->get()->toArray();
        return $data;
    }

    public function getStockRequestWise($value, $request)
    {
        $query = DB::table('mbm_store_inventory.st_stocks')
            ->where('order_id', $request->order_id)
            ->where('item_id', $value['item_id'])
            ->where('qty', '>', 0);
        if(isset($value['item_type']) && $value['item_type'] != null){
            $query->where('item_type', $value['item_type']);
        }
        if(isset($value['clr_id']) && $value['clr_id'] != null){
            $query->where('clr_id', $value['clr_id']);
        }
        if(isset($value['size_id']) && $value['size_id'] != null){
            $query->where('size_id', $value['size_id']);
        }
        if(isset($value['size_length']) && $value['size_length'] != null){
            $query->where('size_length', $value['size_length']);
        }
        if(isset($value['tape_id']) && $value['tape_id'] != null){
            $query->where('tape_id', $value['tape_id']);
        }
        if(isset($value['shade_id']) && $value['shade_id'] != null){
            $query->where('shade_id', $value['shade_id']);
        }
        if(isset($value['tex_id']) && $value['tex_id'] != null){
            $query->where('tex_id', $value['tex_id']);
        }
        $data = $query->first();
        return $data;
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
        try {
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $department = department_by_id();
            $tapeColor = tape_color_by_id();
            $getShade =thread_shade_by_id();
            $size = size_by_id();

            $issue = StoreInventoryReturn::with('details','requisition')->findOrFail($id);
            $issue->details = collect($issue->details)->map(function($q)use($item){
                $q->item_name = $item[$q->item_id]->item_name;
                return $q;
            });

            // $po_get= DB::table("mr_purchase_order as mp")->select(
            //     "mp.*")
            // ->where('po_id',$issue->po_id)
            // ->first();

            // Buyer
            $buyer = buyer_by_id()[$issue->buyer_id] ?? null;
            $issue->buyer_name = $buyer->b_shortname ?? '';

            // Created & Approve Users
            $users = DB::table("users")
                ->leftJoin("hr_as_basic_info", "users.associate_id", "=", "hr_as_basic_info.associate_id")
                ->leftJoin("hr_designation", "hr_as_basic_info.as_designation_id", "=", "hr_designation.hr_designation_id")
                ->leftJoin("hr_department", "hr_as_basic_info.as_department_id", "=", "hr_department.hr_department_id")
                ->select(
                    "users.id",
                    "users.name",
                    "hr_designation.hr_designation_name as designation_name",
                    "hr_department.hr_department_name as department_name"
                )
                ->whereIn("users.id", [$issue->created_by, $issue->approve_by])
                ->get()
                ->keyBy("id");

            // Assign users
            $issue->created_by = $users[$issue->created_by] ?? null;
            $issue->approve_by = $users[$issue->approve_by] ?? null;


            // Issued Employee
            $issue->issued_by = DB::table("hr_as_basic_info")
                ->leftJoin("hr_designation", "hr_as_basic_info.as_designation_id", "=", "hr_designation.hr_designation_id")
                ->leftJoin("hr_department", "hr_as_basic_info.as_department_id", "=", "hr_department.hr_department_id")
                ->select(
                    "hr_as_basic_info.as_id",
                    "hr_as_basic_info.as_name as name",
                    "hr_designation.hr_designation_name as designation_name",
                    "hr_department.hr_department_name as department_name"
                )
                ->where("hr_as_basic_info.as_id", $issue->employee_id)
                ->first();

            return view("store_inventory.return_view", compact("issue"));
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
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

    public function issuePending($value='')
    {
        $getRequisition = [];
        return view('store_inventory.return.pending-list',compact('getRequisition'));
    }

    public function issuePendingList(Request $request)
    {
        $buyer = buyer_by_id();
        $getRequisition = DB::table('mbm_store_inventory.st_requisition as r')
            ->select('r.*', 's.stl_no', 'o.order_code')
            ->where('r.delivery_status', '!=', 1)
            ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
            ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
            ->get();
        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');
        $getRequisition = collect($getRequisition)
            ->map(function($q)use($buyer, $itemCat, $user){
                $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
                $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
                $q->approval_name = $user[$q->approve_by]??'';
                return $q;
            });
        $perPage = $request->itemsPerPage??10;
        // dd($getRequisition);
        return (new Collection($getRequisition))->paginate($perPage);
    }

    public function pendingView($id)
    {
        try {
            $uom = uom_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $buyer = buyer_by_id();
            $unit = unit_by_id();
            $tape_color = tape_color_by_id();

            $requisition = DB::table('mbm_store_inventory.st_requisition as r')
                ->select('r.*', 's.stl_no', 'o.order_code')
                ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
                ->where([['r.id', $id],['r.delivery_status','<>',1]])
                ->first();
            $requisition->buyer_name = $buyer[$requisition->buyer_id]->b_shortname??'';
            $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_name']??'';

            $details = DB::table('mbm_store_inventory.st_requisition_details')
                ->where('requisition_id', $requisition->id)
                ->get();

            $requisition->details = collect($details)->map(function($q)use($item, $color,$uom, $tape_color){
                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->color_name = $color[$q->clr_id]->clr_name??'';
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->req_qty = $q->qty;
                // $q->qty = $q->depend_type != 1?$q->qty:0;
                $q->qty = 0;
                $q->qty_inv_seg = (array)[];
                $q->roll_count = 0;
                $q->roll_lock = 0;
                $q->tape_color_name = $q->tape_id != null?$tape_color[$q->tape_id]->tape_color:'';
                return $q;
            });
            return view('store_inventory.return.pending', compact('requisition'));
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function getRoll(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        try {
            $inv = StInventory::where('roll', $request->roll)->where('remaining_qty', '>', 0)->first();
            if($inv != null){
                $data['type'] = 'success';
                $data['value'] = $inv;
            }else{
                $data['message'] = 'No Quantity Found!';
            }
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function getOrderWithBuyer(Request $request)
    {
        if (!$request->has('buyer_id') && intval($request->buyer_id) == 0) {
            return response()->json(['message' => 'Please provide a buyer.', 'type' => 'error']);
        }

        try {
            $orderLists = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.order_code', 'o.mr_style_stl_id as stl_id', 's.stl_no')
                ->where('o.mr_buyer_b_id', intval($request->buyer_id))
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id');

            if ($request->has('search') && strlen($request->search) > 0) {
                $orderLists = $orderLists->where('o.order_code', 'LIKE', '%'.$request->search.'%');
            }

            $orderLists = $orderLists->limit(intval($request->limit))->get();

            return collect($orderLists)->map(function($order) {
                $order->label = $order->order_code;
                $order->value = $order->order_id;

                return $order;
            });

        } catch (\Exception $e) {
            $data = [];
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data);
        }
    }

    public function getPoWithBuyerNOrder(Request $request)
    {
        if (!$request->has('buyer_id') && intval($request->buyer_id) == 0) {
            return response()->json(['message' => 'Please provide a buyer.', 'type' => 'error']);
        }

        try {
            $poLists = DB::table('mr_order_entry')
                ->select('mr_order_entry.order_id', 'mr_order_entry.order_code', 'mr_purchase_order.po_id', 'mr_purchase_order.po_no', 'mr_material_color.clr_name', 'mr_country.cnt_name')
                ->join('mr_purchase_order', 'mr_purchase_order.mr_order_entry_order_id', 'mr_order_entry.order_id')
                ->join('mr_material_color', 'mr_material_color.clr_id', 'mr_purchase_order.clr_id')
                ->join('mr_country', 'mr_country.cnt_id', 'mr_purchase_order.po_delivery_country');

            if ($request->has('order_id') && intval($request->order_id) > 0) {
                $poLists = $poLists->where('mr_order_entry.order_id', intval($request->order_id));
            }

            $poLists = $poLists->where('mr_buyer_b_id', intval($request->buyer_id));

            if ($request->has('search') && strlen($request->search) > 0) {
                $poLists = $poLists->where('mr_purchase_order.po_no', 'LIKE', '%'.$request->search.'%');
            }

            $poLists = $poLists->limit(intval($request->limit))->get();

            return collect($poLists)->map(function($po) {
                $po->label = $po->po_no . '-' . $po->clr_name . '-' . $po->cnt_name;
                $po->value = $po->po_id;

                return $po;
            });

        } catch (\Exception $e) {
            $data = [];
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data);
        }


    }

    public function storeIssueJournal($issueId, $issueNo, $value, $request)
    {
        $data['type'] = 'success';
        // dd($value);
        try {
            $default_coa = accountDefaultSettings();
            $getItem = item_by_id();
            $currencies = DB::table('currencies')->pluck('id','currency_name');
            // account journal
            $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
            $exchangeRateId = $systemExchangeRates->id;
            $exchangeRate = $systemExchangeRates->rate;
            $journalInfo = [];
            $journalInfo['item_name'] = $getItem[$value['item_id']]->item_name??null;
            $grn_status = 0;
            if(isset($value['grn_price']) && $value['grn_price'] > 0){
                $grn_status = 1;
                $value['unit_price'] = $value['grn_price'];
            }else{
                $value['unit_price'] = number_format($value['unit_price'] * $exchangeRate, 3, '.', '');
            }
            $journalInfo['price'] = ($value['unit_price']*$value['issue_qty']);
            $debitAccount = $getItem[$value['item_id']]->debit_account??null;
            $debitAccountInfo = $debitAccount!=null?$debitAccount:$default_coa['cutting_acc_id'];
            $debitAcc = coa_info($debitAccountInfo);
            $issueOpr = strtolower($debitAcc->name)??'';
            $journalInfo['debit_account_id'] = $debitAcc->id??'';
            $journalInfo['credit_account_id'] = $getItem[$value['item_id']]->mcat_id == 1? $default_coa['fabrics_acc_id'] : $default_coa['ta_acc_id'];
            $journalInfo['master_id'] = $issueId;
            $journalInfo['details_id'] = $issueId;
            $journalInfo['name'] = 'Issue';
            $journalInfo['des'] = 'Issue To '.$debitAcc->name??'';
            $costCenter = $this->financeService->cost_center_by_unit_dept($request->unit_id, 65); // 65 = production department
            if($costCenter == null){
                $data['type'] = 'error';
                $data['message'] = 'This Unit '.$request->unit_name.' and Department Production cost center not found, Please contract Finance/IT team';
                return $data;
            }
            $costCenterId = $costCenter->id;
            $companyId = $costCenter->company_id??0;
            $journalInfo['cost_centre_id'] = $costCenterId;
            if($grn_status == 1){
                $currencyId = $currencies['BDT']??0;
            }else{
                $currencyId = $currencies['USD']??0;
            }
            // $unit_currency = $grn_status == 1?'BDT - ':'USD - ';
            $unit_currency = 'BDT - ';
            $journalInfo['item_details'] = [
                [
                    'key' => 'Unit',
                    'value' => $request->unit_name
                ],[
                    'key' => 'Buyer',
                    'value' => $request->buyer_name
                ],[
                    'key' => 'Style No',
                    'value' => $request->stl_no
                ],[
                    'key' => 'Order No',
                    'value' => $request->order_code
                ],[
                    'key' => 'PO No',
                    'value' => $request->po_no??''
                ],[
                    'key' => 'Item Category',
                    'value' => $getItem[$value['item_id']]->mcat_id == 1?'Fabric':'Trims & Accessories'
                ],[
                    'key' => 'Item Name',
                    'value' => $journalInfo['item_name']
                ],[
                    'key' => 'Issue No',
                    'value' => $issueNo
                ],[
                    'key' => 'Issue Qty',
                    'value' => $value['issue_qty']
                ],[
                    'key' => 'Unit Price',
                    'value' => $unit_currency.$value['unit_price']
                ],[
                    'key' => 'Exchange rate',
                    'value' => $exchangeRate
                ]
            ];
            // dd($journalInfo);
            /*if($grn_status == 1){
                $total_amount = number_format($journalInfo['price'], 3, '.', '');
            }else{
                $total_amount = number_format($journalInfo['price'] * $exchangeRate, 3, '.', '');
            }*/
            $total_amount = number_format($journalInfo['price'], 3, '.', '');
            $json_details = $journalInfo['item_details'];
            $item_data = [];
            $json_data = (object)[
                'source_point' => $journalInfo['des'],
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => $journalInfo['master_id'],
                'subject_type' => 'mbm_store_inventory.st_issue',
            ];
            array_push($item_data, [
                'cost_centre_id' => $journalInfo['cost_centre_id'],
                'chart_of_account_id' => $journalInfo['debit_account_id'],
                'debit' => $total_amount,
                'credit' => 0,
                'narration' => '',
                'type' => 'mbm_store_inventory.st_issue_details',
                'source' => $journalInfo['details_id'],
            ]);

            array_push($item_data, [
                'cost_centre_id' => $journalInfo['cost_centre_id'],
                'chart_of_account_id' => $journalInfo['credit_account_id'],
                'debit' => 0,
                'credit' => $total_amount,
                'narration' => 'Item :: '.$journalInfo['item_name'],
                'type' => 'mbm_store_inventory.st_issue_details',
                'source' => $journalInfo['details_id']
            ]);

            $result = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, $companyId, $json_data);
            // update bom costing table
            $bomId = DB::table('cm_pi_details')->where('id', $value['pi_details_id'])->pluck('mr_order_bom_costing_booking_id')->first();
            $u_price = $value['item_per_price']??$value['unit_price'];
            if(isset($value['grn_per_price']) && $value['grn_per_price'] > 0){
                $u_price = $value['grn_per_price'];
            }
            DB::table('mr_order_bom_costing_booking')->where('id', $bomId)->update(['issue_flag' => 1, 'issue_opr'=> $issueOpr, 'issue_price'=>$u_price, 'currency_id'=>$currencyId]);

            $data['message'] = 'Successfully journal created';
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function getIssueNo($unitId)
    {
        $date = date('ymd');
        $getIssueNo = DB::table('mbm_store_inventory.st_issue')
            ->where('unit_id', $unitId)
            ->whereDate('created_at', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->pluck('issue_no')
            ->first();
        $no = $date.'-'.$unitId.'0001';
        if($getIssueNo != ''){
            $noExpl = explode('-', $getIssueNo);
            if(isset($noExpl[1])){
                $newNo = (int)$noExpl[1]+1;
                $no = $date.'-'.$newNo;
            }
        }
        return $this->checkIssueNoExists($no);
    }

    public function checkIssueNoExists($isseNo)
    {
        $checkIssueId = DB::table('mbm_store_inventory.st_issue')
            ->where('issue_no', $isseNo)
            ->exists();
        if(!$checkIssueId){
            return $isseNo;
        }else{
            $noExpl = explode('-', $isseNo);
            if(isset($noExpl[1])){
                $newNo = (int)$noExpl[1]+1;
                $isseNo = $noExpl[0].$newNo;
            }else{
                $isseNo = (int)$isseNo + 1;
            }
            return $this->checkIssueNoExists($isseNo);
        }
    }

    public function ordItems(Request $request)
    {
        $data['type'] = 'error';
        try {
            /*$getStock = DB::table('mbm_store_inventory.st_stocks')
                ->select('id', 'item_id', 'qty', 'stock', 'clr_id', 'pi_consumption', 'uom_id', 'size_length', 'art_id', 'shade_id', 'thread_brand', 'tex_id', 'depends_on', 'tape_id', 'size_id', 'qty', 'leftover_qty')
                ->where('order_id', $request->order_id)
                ->get();*/
            $getStock = DB::table('mbm_store_inventory.st_inventory as inv')
                ->selectRaw("
                    inv.id, inv.qty, inv.stock_qty, inv.leftover_qty, inv.remaining_qty, inv.issued_qty,inv.item_id, inv.clr_id, inv.uom_id, inv.po_id, inv.cnt_id, inv.size_id, inv.shade_id, inv.tex_id, inv.thread_brand, inv.bom_id, inv.art_id, 
                        inv.tape_id,inv.size_length,
                    CONCAT_WS(
                        '-',
                        inv.unit_id,
                        inv.order_id,
                        inv.item_id,
                        IFNULL(inv.po_id, 0),
                        IFNULL(inv.cnt_id, 0),
                        IFNULL(inv.clr_id, 0),
                        IFNULL(inv.size_id, 0),
                        IFNULL(inv.tape_id, 0),
                        IFNULL(inv.size_name, 0),
                        IFNULL(inv.size_length, 0),
                        IFNULL(inv.shade_id, 0),
                        IFNULL(inv.tex_id, 0),
                        IFNULL(inv.thread_brand, 0),
                        IFNULL(inv.bom_id, 0),
                        IFNULL(inv.art_id, 0)
                    ) as group_key
                ")
                ->whereNotNull('acc_code')
                ->where('unit_id', $request->unit_id)
                ->where('order_id', $request->order_id)
                ->get();

            $getPoIds = collect($getStock)->pluck('po_id')->unique()->filter()->values();
            $getCntIds = collect($getStock)->pluck('cnt_id')->unique()->filter()->values();
            $getPo = [];
            $getCountry = [];
            if(count($getPoIds) > 0) {
                $getPo = DB::table('mr_purchase_order')
                    ->select('po_id', 'po_no')
                    ->whereIn('po_id', $getPoIds)
                    ->pluck('po_no', 'po_id');
            }
            if(count($getPoIds) > 0) {
                $getCountry = collect(country_by_id())->whereIn('cnt_id', $getCntIds)->pluck('cnt_name', 'cnt_id');
            }
            $items = item_by_id();
            $colors = material_color_by_id();
            $articles = article_by_id();
            $uoms = uom_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();
            // dd($items);
            $getItems = collect($getStock)->map(function($q)use($items, $colors, $articles, $uoms, $shades, $texs, $tapes, $sizes, $getPo, $getCountry){
                $q->item_name = $items[$q->item_id]->item_name;
                $clr_name = '';
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $colors[$q->clr_id]->clr_name??'';
                    $clrAdd = $colors[$q->clr_id]->clr_addt_name??'';
                    $clr_name = '#Color-'.$clr.' | '.$clrAdd;
                }
                $q->clr_name = $clr_name;
                $q->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uoms[$q->uom_id]->measurement_name:'';
                // $art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->po_no = $getPo[$q->po_id]??null;
                $q->cnt_no = $getCountry[$q->cnt_id]??null;
                $q->shade_name = $q->shade_id !=null?', #shade-'.$shades[$q->shade_id]->shade_name:'';
                $q->tex_name = $q->tex_id !=null?', #tex-'.$texs[$q->tex_id]->tex_name:'';
                $q->tape_name = $q->tape_id !=null?', #tape-'.$tapes[$q->tape_id]->tape_color:'';
                $q->size_name = $q->size_id !=null?', #size-'.$sizes[$q->size_id]->mr_product_pallete_name:'';
                $q->size_length_size = $q->size_length;
                $q->size_length = $q->size_length !=null?', #Length-'.$q->size_length:'';
                $q->description = $q->clr_name.$q->size_name.$q->tape_name.$q->size_length.$q->shade_name.$q->tex_name;
                $q->description = ltrim($q->description, ', #');
                $q->pi_consumption = 0;
                $q->issue_stock = 0;
                $q->issue_leftover = 0;
                $q->issue_inventory = 0;
                unset($q->depends_on, $q->clr_name, $q->shade_name, $q->tex_name, $q->tape_name, $q->size_name);
                return $q;
            })->sortBy('group_key')->groupBy('item_id', true)->map(function($q){
                $item = (object)[];
                $item->item_name = $q->first()->item_name;
                $item->uom_name = $q->first()->uom_name;
                $item->art_name = $q->first()->art_name;
                $item->pi_consumption = $q->first()->pi_consumption;
                $item->approved_consumption = '';
                $item->values = $q->sortBy('description');
                $item->t_count = $q->count()??1;
                return $item;
            });
            // dd($getItems);
            $data['value'] = $getItems;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function manualStore(Request $request)
    {
        $data['type'] = 'error';

        $validator = Validator::make($request->all(), [
            'issue_date' => 'required',
            'employee_id' => 'required',
            'floor_id' => 'required',
            'line_id' => 'required',
        ]);

        if ($validator->fails()) {
            return [
                'type' => 'error',
                'message' => $validator->errors()->first()
            ];
        }

        DB::beginTransaction();

        try {

            $issueNo = $this->getIssueNo($request->unit_id);

            $issue = collect($request)->only([
                "unit_id","buyer_id","issue_date","floor_id",
                "line_id","employee_id","department_id"
            ])->merge([
                'issue_no' => 'R'.$issueNo,
                'requisition_id' => '',
                'type' => 0,
                'style_no' => $request->stl_no,
                'order_no' => $request->order['order_code'],
                'created_by' => auth()->id()
            ])->all();

            $issueId = DB::table('mbm_store_inventory.st_return')->insertGetId($issue);

            DB::table('mbm_store_inventory.st_return')
                ->where('id',$issueId)
                ->update([
                    'issue_no' => 'R'.$issueNo.'-'.$issueId
                ]);

            $details = [];

            foreach ($request->items as $items) {

                foreach ($items['values'] as $value) {

                    $issueQty =
                        (float)$value['issue_stock'] +
                        (float)$value['issue_leftover'] +
                        (float)$value['issue_inventory'];

                    if ($issueQty <= 0) {
                        continue;
                    }

                    $getInventory = DB::table('mbm_store_inventory.st_inventory')
                        ->where('id',$value['id'])
                        ->first();

                    if (!$getInventory) {
                        continue;
                    }

                    // -------------------------
                    // UPDATE INVENTORY
                    // -------------------------
                    $remainingQty =
                        (float)$getInventory->remaining_qty +
                        (float)$value['issue_inventory'];

                    $leftoverQty =
                        (float)$getInventory->leftover_qty +
                        (float)$value['issue_leftover'];

                    $stockQty =
                        (float)$getInventory->stock_qty +
                        (float)$value['issue_stock'];

                    $issuedQty =
                        max(0,(float)$getInventory->issued_qty - $issueQty);

                    DB::table('mbm_store_inventory.st_inventory')
                        ->where('id',$getInventory->id)
                        ->update([
                            'remaining_qty'=>$remainingQty,
                            'leftover_qty'=>$leftoverQty,
                            'stock_qty'=>$stockQty,
                            'issued_qty'=>$issuedQty,
                            'updated_at'=>now()
                        ]);
                    // -------------------------
                    // FIND STOCK
                    // -------------------------
                    $currentStock = DB::table('mbm_store_inventory.st_stocks')
                        ->whereRaw("
                            CONCAT_WS(
                                '-',
                                unit_id,
                                order_id,
                                item_id,
                                IFNULL(po_id,0),
                                IFNULL(cnt_id,0),
                                IFNULL(clr_id,0),
                                IFNULL(size_id,0),
                                IFNULL(tape_id,0),
                                IFNULL(size_name,0),
                                IFNULL(size_length,0),
                                IFNULL(shade_id,0),
                                IFNULL(tex_id,0),
                                IFNULL(thread_brand,0),
                                IFNULL(bom_id,0),
                                IFNULL(art_id,0)
                            ) = ?
                        ",[$value['group_key']])
                        ->first();

                    if ($currentStock) {

                        $qty =
                            (float)$currentStock->stock +
                            (float)$value['issue_stock'];

                        $leftover_qty =
                            (float)$currentStock->leftover_qty +
                            (float)$value['issue_leftover'];

                        $inventory_qty =
                            (float)$currentStock->qty +
                            (float)$value['issue_inventory'];

                        DB::table('mbm_store_inventory.st_stocks')
                            ->where('id',$currentStock->id)
                            ->update([
                                'stock'=>$qty,
                                'leftover_qty'=>$leftover_qty,
                                'qty'=>$inventory_qty,
                                'updated_at'=>now()
                            ]);
                    } else {
                        $req = (object)[
                            'order_id' => $getInventory->order_id,
                            'item_id' => $getInventory->item_id,
                            'bom_id' => $getInventory->bom_id
                        ];

                        $this->syncItem($req);
                    }

                    $details[] = [
                        'issue_id' => $issueId,
                        'order_id' => $request->order_id,
                        'item_id' => $value['item_id'],
                        'clr_id' => $value['clr_id'] ?? null,
                        'uom_id' => $value['uom_id'],
                        'stock_qty' => $value['issue_stock'],
                        'leftover_qty' => $value['issue_leftover'],
                        'inventory_qty' => $value['issue_inventory'],
                        'total_stock' => $stockQty,
                        'total_leftover' => $leftoverQty,
                        'total_inventory' => $remainingQty,
                        'req_qty' => $issueQty,
                        'requisition_details_id' => '',
                        'description' => $value['description'] ?? null
                    ];
                }
            }

            if (empty($details)) {
                DB::rollBack();
                return [
                    'type'=>'error',
                    'message'=>'No Stock Quantity Found!'
                ];
            }

            // -------------------------
            // INSERT DETAILS
            // -------------------------
            foreach (collect($details)->chunk(50) as $chunk) {
                DB::table('mbm_store_inventory.st_return_details')
                    ->insert($chunk->toArray());
            }

            DB::commit();

            return [
                'type'=>'success',
                'url'=>url('/store_inventory/store-return'),
                'message'=>'Successfully Return'
            ];

        } catch (\Exception $e) {

            DB::rollBack();

            return [
                'type'=>'error',
                'message'=>$e->getMessage()
            ];
        }
    }

    public function endBitIndex()
    {
        $data["buyerList"] = DB::table("mr_buyer")
            ->select("b_id", "b_shortname")
            ->get();
        
        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            // ->whereIn('hr_unit_id', [1,2,3,8])
            ->get();
        $data['current_date'] = date('Y-m-d');
        return view('store_inventory.return.end_bits_list', compact("data"));
    }

    public function endBitList(Request $request)
    {
        $buyer = buyer_by_id();
        $units = unit_by_id();
        $color = material_color_by_id();
        $unitPermissions = auth()->user()->unit_permissions();
        $query = DB::table('mbm_store_inventory.st_inventory as si')
            ->select('si.unit_id', 'si.item_id', 'si.buyer_id', 'si.order_id', 'si.clr_id', 'si.art_id', DB::raw('SUM(laysheet_remaining_qty) as qty'), 'cut.id as cut_id')
            ->whereIn('si.unit_id', $unitPermissions)
            ->where('si.laysheet_remaining_qty', '>', 0)
            ->where('si.roll_stage', 99)
            ->leftJoin('mbm_production.cut_complete as cut', function($join) {
                $join->on('si.order_id', '=', 'cut.order_id')
                     ->on('si.clr_id', '=', 'cut.clr_id');
            })
            ->groupBy('si.unit_id', 'si.order_id', 'si.clr_id', 'si.art_id') // Group by only necessary fields
            ->when($request->has('search') && strlen($request->search) > 0, function ($q) use ($request) {
                return $q->whereIn('si.order_id', function ($subquery) use ($request) {
                    $subquery->select('order_id')
                             ->from('mr_order_entry')
                             ->where('order_code', $request->search);
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'status':
                                    if($value == 1){
                                        $q->whereNull('cut.id');
                                    } else {
                                        $q->whereNotNull('cut.id');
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

        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $ordIds = $results->getCollection()->pluck('order_id')->unique()->values();
        $artIds = $results->getCollection()->pluck('art_id')->unique()->values();
        $getArticle = collect(article_by_id())->whereIn('id', $artIds)->pluck('art_name', 'id');
        $orders = collect([]);
        $cuttingProduction = collect([]);
        
        if(count($ordIds) > 0){
            $orders = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.order_code', 's.stl_no', 'o.order_qty', 'po.clr_id', DB::raw('SUM(po.po_qty) as clr_qty'), DB::raw("CONCAT_WS('-', o.order_id, po.clr_id) as order_clr"))
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_purchase_order as po', 'o.order_id', 'po.mr_order_entry_order_id')
                ->whereIn('o.order_id', $ordIds)
                ->groupBy('o.order_id', 'po.clr_id')
                ->get()
                ->keyBy('order_clr');

            $cuttingProduction = DB::table('daily_productions')
                ->select(DB::raw('SUM(prod_qty) as prod_qty'), DB::raw("CONCAT_WS('-', order_id, clr_id) as order_clr"))
                ->whereIn('order_id', $ordIds)
                ->where('mr_operation_type_id', 1)
                ->where('status', 'Out')
                ->whereIn('prod_unit_id', $unitPermissions)
                ->groupBy('order_id', 'clr_id')
                ->get()
                ->pluck('prod_qty', 'order_clr');

        }
        // dd($cuttingProduction);
        $results->getCollection()->transform(function ($q) use($buyer, $orders, $units, $color, $getArticle, $cuttingProduction){
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
            $q->unit_name = $units[$q->unit_id]['hr_unit_short_name']??'';
            if(isset($orders[$q->order_id.'-'.$q->clr_id])){
                $q->order_no  = $orders[$q->order_id.'-'.$q->clr_id]->order_code??null;
                $q->order_qty = $orders[$q->order_id.'-'.$q->clr_id]->order_qty??null;
                $q->clr_qty = $orders[$q->order_id.'-'.$q->clr_id]->clr_qty??null;
                $q->stl_no  = $orders[$q->order_id.'-'.$q->clr_id]->stl_no??null;
                $clrName = $color[$q->clr_id]->clr_addt_name??null;
                if($clrName == null){
                    $clrName = $color[$q->clr_id]->clr_name??null;
                }
                $q->clr_name = $clrName;
            }else{
                $q->stl_no = null;
                $q->order_no = null;
                $q->order_qty = null;
                $q->clr_name = null;
                $q->clr_qty = null;
            }
            
            $q->art_name = $getArticle[$q->art_id]??null;
            $q->qty = round($q->qty, 2);
            $q->cutting_prod = $cuttingProduction[$q->order_id.'-'.$q->clr_id]??0;
            return $q;
        });
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function endBitRoll(Request $request)
    {
        $data['type'] = 'error';
        try {
            $getRoll = DB::table('mbm_store_inventory.st_inventory as si')
                ->select('si.id as inv_id', 'si.item_id', 'fcr.roll_no', 'fcr.sup_roll_no', 'o.order_code', 'fcr.shrinkage_group', 'fcr.shade', 'si.laysheet_remaining_qty as qty', 'si.order_id', 'si.clr_id', 'fcr.art_id', 'si.unit_id', 'fcr.act_width', 's.stl_no', 'a.art_name',
                    DB::raw("CONCAT_WS(' ', c.clr_name, c.clr_addt_name) as clr_name"),
                    'usr.name as inputBy',
                    'gi.package'
                )
                ->join('mbm_store_inventory.fabric_color_rolls as fcr', 'si.roll', 'fcr.roll_no')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'si.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_article as a', 'si.art_id', 'a.id')
                ->leftJoin('mr_material_color as c', 'si.clr_id', 'c.clr_id')
                ->leftJoin('users as usr', 'usr.id', 'fcr.created_by')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'gi.id', 'si.gate_in_id')
                ->where('si.laysheet_remaining_qty', '>', 0)
                ->where('si.unit_id', $request->unit_id)
                ->where('si.order_id', $request->order_id)
                ->where('si.clr_id', $request->clr_id)
                ->get()
                ->unique('roll_no');
            // dd($getRoll);
            $data['values'] = $getRoll;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function endBitCompletedRoll(Request $request)
    {
        $data['type'] = 'error';
        try {
            $getRoll = DB::table('mbm_store_inventory.st_inventory as si')
                ->select('si.id as inv_id', 'si.item_id', 'fcr.roll_no', 'fcr.sup_roll_no', 'o.order_code', 'fcr.shrinkage_group', 'fcr.shade', 'si.laysheet_remaining_qty as qty', 'si.order_id', 'si.clr_id', 'fcr.art_id', 'si.unit_id', 'fcr.act_width', 's.stl_no', 'a.art_name',
                    DB::raw("CONCAT_WS(' ', c.clr_name, c.clr_addt_name) as clr_name"),
                )
                ->join('mbm_store_inventory.fabric_color_rolls as fcr', 'si.roll', 'fcr.roll_no')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'si.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_article as a', 'si.art_id', 'a.id')
                ->leftJoin('mr_material_color as c', 'si.clr_id', 'c.clr_id')
                ->whereNull('si.laysheet_remaining_qty')
                ->where('si.roll_stage', 99)
                ->where('si.unit_id', $request->unit_id)
                ->where('si.order_id', $request->order_id)
                ->where('si.clr_id', $request->clr_id)
                ->get()
                ->unique('roll_no');
            // dd($getRoll);
            $data['values'] = $getRoll;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function endBitRollReturn(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        $input = $request->fields;
        DB::beginTransaction();
        try {
            $requestRolls = collect($request->rolls)->whereIn('roll_no', $request->selected_roll_ids);
            
            $getRolls = collect($requestRolls)->pluck('roll_no')->unique()->values();
            if(count($getRolls) == 0){
                $data['message'] = 'No roll select!';
                return response()->json($data);
            }
            $rowInfo = $request->row_info;
            // requisition create

            $issueNo = $this->getIssueNo($rowInfo['unit_id']);
            $issue = [
                'issue_no' => 'R' . $issueNo,
                'requisition_id' => '',
                'issue_date' => $input['return_date'],
                'unit_id' => $rowInfo['unit_id'],
                'buyer_id' => $rowInfo['buyer_id'],
                'type' => 1,
                'style_no' => $rowInfo['stl_no'],
                'order_no' => $rowInfo['order_no'],
                'employee_id' => auth()->user()->id,
                'created_by' => auth()->user()->id,
            ];
            
            // Insert data and get the inserted ID
            $issueId = DB::table('mbm_store_inventory.st_return')->insertGetId($issue);

            // Update the 'issue_no' with the generated issue ID
            DB::table('mbm_store_inventory.st_return')->where('id', $issueId)->update([
                'issue_no' => 'R' . $issueNo . '-' . $issueId
            ]);
            // $issueId = 1;
            $requisitionRolls = [];
            $updateInv = [];
            if($input['type'] == 'leftover'){
                $rollStage = 3;
            }else if($input['type'] == 'stock'){
               $rollStage = 2;
            }else{
                $rollStage = 1;
            }
            // get inv
            $getInvData = DB::table('mbm_store_inventory.st_inventory')
                ->select('roll', 'qty', 'remaining_qty', 'issued_qty', 'laysheet_remaining_qty')
                ->whereIn('roll', $getRolls)
                ->get()
                ->keyBy('roll');
            // dd($getInvData);
            foreach ($requestRolls as $key => $roll) {
                $invRoll = $getInvData[$roll['roll_no']]??null;
                
                if($invRoll == null) {
                    DB::rollback();
                    $data['message'] = $roll['roll_no'].' roll inv not found';
                    return $data;
                }
                if(!is_array($invRoll)) {
                    $invRoll = (array) $invRoll;
                }
                // dd($invRoll);
                $requisitionRolls[] = [
                    'return_id' => $issueId,
                    'roll_no' => $roll['roll_no'],
                    'qty' => $roll['qty'],
                    'laysheet_qty' => $invRoll['laysheet_remaining_qty']??null
                ];
                // update inventory
                $newRemainingQty = (float)$invRoll['remaining_qty']+(float)$roll['qty'];
                // dd($newRemainingQty);
                $newIssuedQty = (float)$invRoll['issued_qty']-(float)$roll['qty'];
                $newLaysheetQty = (float)$roll['qty'];
                $updateInv[] = [
                    'data' => [
                        'roll_stage' => $rollStage,
                        'remaining_qty' => $newRemainingQty, 
                        'issued_qty' => max($newIssuedQty, 0),
                        'laysheet_remaining_qty' => $newLaysheetQty,
                    ],
                    'keyval' => $roll['inv_id'],
                ];
            }

            $reqQty = collect($requestRolls)->sum('qty')??0;   
            $currentStock = StStocks::where('unit_id', $rowInfo['unit_id'])->where('item_id', $rowInfo['item_id'])->where('order_id', $rowInfo['order_id'])->where('clr_id', $rowInfo['clr_id'])->where('art_id', $rowInfo['art_id'])->first();
            // dd($currentStock, $requisitionRolls, $updateInv);
            $returnStock = 0;
            $returnLeftover = 0;
            $returnInventory = 0;
            if($currentStock == null){
                DB::rollback();
                $data['message'] = 'Order, color not found, Please contract the IT team';
                return $data;
            }
            
            // details process
            $qty = (float)($currentStock['stock']);
            $leftover_qty = (float)($currentStock['leftover_qty']);
            $inventory_qty = (float)($currentStock['qty']);
            if($input['type'] == 'leftover'){
                $leftover_qty = (float)($currentStock['leftover_qty'] + $reqQty);
                $returnLeftover = $reqQty;
            }else if($input['type'] == 'stock'){
               $qty = (float)($currentStock['stock'] + $reqQty);
               $returnStock = $reqQty;
            }else{
                $inventory_qty = (float)($currentStock['qty'] + $reqQty);
                $returnInventory = $reqQty;
            }
            $issued_qty = max(0, $currentStock['issued_qty'] - $reqQty);
            // issue update
            $issueDetails = [
                'issue_id' => $issueId,
                'order_id' => $rowInfo['order_id'],
                'item_id' => $rowInfo['item_id'],
                'clr_id' => $rowInfo['clr_id']??null,
                'uom_id' => 6, // yds
                'stock_qty' => $returnStock,
                'leftover_qty' => $returnLeftover,
                'inventory_qty' => $returnInventory,
                'total_stock' => $qty,
                'total_leftover' => $leftover_qty,
                'total_inventory' => $inventory_qty,
                'req_qty' => $reqQty,
                'requisition_details_id' => '',
                'qty_seg' => json_encode($requisitionRolls),
                'description' => null
            ];

            $currentStock->update(['stock' => $qty, 'leftover_qty' => $leftover_qty, 'qty' => $inventory_qty, 'issued_qty' => $issued_qty]);
            DB::table('mbm_store_inventory.st_return_details')->insertOrIgnore(collect($issueDetails)->toArray());
            // update inspection fabric
            $chunkedInv = array_chunk($updateInv, 50);
            foreach ($chunkedInv as $key => $update) {
                if(count($update) > 0){
                    (new QueryExtra)
                    ->table('mbm_store_inventory.st_inventory')
                    ->whereKey('id')
                    ->bulkup($update);
                }
            }

            // st return roll create
            DB::table('mbm_store_inventory.st_return_roll')->insertOrIgnore($requisitionRolls);
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully return create!';
            $data["url"] = url("store_inventory/cutting-end-bits");
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function endBitRollReturnStore(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        $input = $request->fields;
        DB::beginTransaction();
        try {
            if($input['category'] == 'return'){
                $data['message'] = 'Development not done!';
                return response()->json($data);
            }
            $getRoll = collect($request->rolls)->whereNotNull('inv_id')->where('qty', '>', 0);
            $updateInv = [];
            foreach ($getRoll as $key => $roll) {
                // update inv
                $updateInv[] = [
                    'data' => ['laysheet_remaining_qty' => $roll['qty']],
                    'keyval' => $roll['inv_id'],
                ];
            }

            // update inspection fabric
            $chunkedInv = array_chunk($updateInv, 50);
            foreach ($chunkedInv as $key => $update) {
                if(count($update) > 0){
                    (new QueryExtra)
                    ->table('mbm_store_inventory.st_inventory')
                    ->whereKey('id')
                    ->bulkup($update);
                }
            }
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully return create!';
            $data["url"] = url("store_inventory/cutting-end-bits");
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function rollSearch(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $unitPermissions = auth()->user()->unit_permissions();
            $queryRoll = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->select('si.id as inv_id', 'si.roll_stage', 'si.item_id', 'fcr.id as fab_id', 'fcr.gi_id','fcr.roll_no', 'fcr.sup_roll_no', 'fcr.shrinkage_group', 'fcr.shade', 
                    // 'si.remaining_qty as qty', 
                    'fcr.order_id', 'fcr.aw_clr_id as clr_id', 'fcr.aw_clr_code as clr_code', 'fcr.aw_clr_addt_name as clr_addt_name', 'fcr.aw_clr_name as clr_name', 'fcr.art_id', 'fcr.unit_id', 'fcr.act_width', 'gi.challan_no', 'gi.gate_in_code', 'gi.package', DB::raw("CONCAT_WS('-', fcr.roll_no, fcr.sup_roll_no) as full_roll"),
                    DB::raw('CASE WHEN si.remaining_qty > 0 THEN si.remaining_qty ELSE fcr.inv_yds END as qty'),
                    // DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(fcr.unit_id, '-', fcr.order_id), '-', IFNULL (si.item_id, '')), '-', fcr.aw_clr_id), '-', IFNULL (fcr.art_id, '')) as unit_item_clr")
                    DB::raw("CONCAT_WS('-', 
                        IFNULL(fcr.unit_id, ''), 
                        IFNULL(fcr.order_id, ''), 
                        IFNULL(si.item_id, ''), 
                        IFNULL(fcr.aw_clr_id, ''), 
                        IFNULL(fcr.art_id, '')
                    ) as unit_item_clr")
                )
                ->leftJoin('mbm_store_inventory.st_inventory as si', 'fcr.roll_no', 'si.roll')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', 'gi.id')
                // ->where('si.remaining_qty', '>', 0)
                ->whereIn('fcr.unit_id', $unitPermissions)
                ->where('fcr.roll_no', 'LIKE', '%'.$request->code.'%');
            if(isset($request->unit_id) && $request->unit_id != null){
                $queryRoll->where('fcr.unit_id', $request->unit_id);
            }
            if(isset($request->order_ids) && count($request->order_ids) > 0){
                $queryRoll->whereIn('si.order_id', $request->order_ids);
            }
            $getRoll = $queryRoll->distinct()
                ->limit(30)
                ->get()
                ->toArray();
            $ordIds = collect($getRoll)->pluck('order_id')->unique();
            $getOrder = [];
            if(count($ordIds) > 0){
                $getOrder = DB::table('mr_order_entry')
                    ->whereIn('order_id', $ordIds)
                    ->pluck('order_code', 'order_id');
            }
            $getColor = material_color_by_id();
            $getRoll = collect($getRoll)->map(function($q)use($getOrder, $getColor){
                $q->order_code = $getOrder[$q->order_id]??null;
                $q->clr_name = $getColor[$q->clr_id]->clr_name??null;
                $q->clr_addt_name = $getColor[$q->clr_id]->clr_addt_name??null;
                $q->checked = true;
                return $q;
            });
            $data['values'] = $getRoll;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function issueRollSearch(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $unitPermissions = auth()->user()->unit_permissions();
            $queryRoll = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->select('si.id as inv_id', 'si.roll_stage', 'si.item_id', 'fcr.id as fab_id', 'fcr.gi_id','fcr.roll_no', 'fcr.sup_roll_no', 'fcr.shrinkage_group', 'fcr.shade', 
                    // 'si.remaining_qty as qty', 
                    'fcr.order_id', 'fcr.aw_clr_id as clr_id', 'fcr.aw_clr_code as clr_code', 'fcr.aw_clr_addt_name as clr_addt_name', 'fcr.aw_clr_name as clr_name', 'fcr.art_id', 'fcr.unit_id', 'fcr.act_width', 
                    // 'gi.challan_no', 'gi.gate_in_code', 'gi.package', 
                    DB::raw("CONCAT_WS('-', fcr.roll_no, fcr.sup_roll_no) as full_roll"),
                    DB::raw('CASE WHEN si.laysheet_remaining_qty > 0 THEN si.laysheet_remaining_qty ELSE si.issued_qty END as qty'),
                    // DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(fcr.unit_id, '-', fcr.order_id), '-', IFNULL (si.item_id, '')), '-', fcr.aw_clr_id), '-', IFNULL (fcr.art_id, '')) as unit_item_clr")
                    DB::raw("CONCAT_WS('-', 
                        IFNULL(fcr.unit_id, ''), 
                        IFNULL(fcr.order_id, ''), 
                        IFNULL(si.item_id, ''), 
                        IFNULL(fcr.aw_clr_id, ''), 
                        IFNULL(fcr.art_id, '')
                    ) as unit_item_clr")
                )
                ->leftJoin('mbm_store_inventory.st_inventory as si', 'fcr.roll_no', 'si.roll')
                // ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', 'gi.id')
                ->where('si.roll_stage', 99)
                ->whereIn('fcr.unit_id', $unitPermissions)
                ->where('fcr.roll_no', 'LIKE', '%'.$request->code.'%');
            if(isset($request->unit_id) && $request->unit_id != null){
                $queryRoll->where('fcr.unit_id', $request->unit_id);
            }
            if(isset($request->order_ids) && count($request->order_ids) > 0){
                $queryRoll->whereIn('si.order_id', $request->order_ids);
            }
            $getRoll = $queryRoll->distinct()
                ->limit(30)
                ->get()
                ->toArray();
            // dd($getRoll);
            $ordIds = collect($getRoll)->pluck('order_id')->unique();
            $getOrder = [];
            if(count($ordIds) > 0){
                $getOrder = DB::table('mr_order_entry')
                    ->whereIn('order_id', $ordIds)
                    ->pluck('order_code', 'order_id');
            }
            $getColor = material_color_by_id();
            $getRoll = collect($getRoll)->map(function($q)use($getOrder, $getColor){
                $q->order_code = $getOrder[$q->order_id]??null;
                $q->clr_name = $getColor[$q->clr_id]->clr_name??null;
                $q->clr_addt_name = $getColor[$q->clr_id]->clr_addt_name??null;
                $q->checked = true;
                return $q;
            });
            $data['values'] = $getRoll;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function rollReturnSearch(Request $request)
    {
        $data['type'] = 'error';
        try {
            $unitPermissions = auth()->user()->unit_permissions();
            $getRoll = DB::table('mbm_store_inventory.st_inventory as si')
                ->select('si.id as inv_id', 'si.roll_stage', 'si.item_id', 'fcr.id as fab_id', 'fcr.gi_id','fcr.roll_no', 'fcr.sup_roll_no', 'fcr.shrinkage_group', 'fcr.shade', 'si.qty as inv_qty', DB::raw("CASE WHEN si.laysheet_remaining_qty > 0 THEN si.laysheet_remaining_qty ELSE '0' END as qty"), 'si.order_id', 'si.clr_id', 'fcr.art_id', 'si.unit_id', 'fcr.act_width',
                    DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(si.unit_id, '-', si.order_id), '-', si.item_id), '-', si.clr_id), '-', IFNULL (fcr.art_id, '')) as unit_item_clr")
                )
                ->join('mbm_store_inventory.fabric_color_rolls as fcr', 'si.roll', 'fcr.roll_no')
                // ->whereColumn('si.qty', '!=', 'si.remaining_qty')
                ->whereIn('fcr.unit_id', $unitPermissions)
                ->where('si.roll', 'LIKE', '%'.$request->code.'%')
                ->where('si.laysheet_status', 0)
                ->where('si.roll_stage', 99)
                ->distinct()
                ->limit(30)
                ->get()
                ->toArray();
            $ordIds = collect($getRoll)->pluck('order_id')->unique();
            $getOrder = [];
            if(count($ordIds) > 0){
                $getOrder = DB::table('mr_order_entry')
                    ->whereIn('order_id', $ordIds)
                    ->pluck('order_code', 'order_id');
            }
            $getColor = material_color_by_id();
            $getRoll = collect($getRoll)->map(function($q)use($getOrder, $getColor){
                $q->order_code = $getOrder[$q->order_id]??null;
                $q->clr_name = $getColor[$q->clr_id]->clr_name??null;
                return $q;
            });
            $data['values'] = $getRoll;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function ordRolls(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $unitPermissions = auth()->user()->unit_permissions();
            $queryRoll = DB::table('mbm_store_inventory.st_inventory as si')
                ->select('si.id as inv_id', 'si.roll_stage', 'si.item_id', 'fcr.id as fab_id', 'fcr.gi_id','fcr.roll_no', 'fcr.sup_roll_no', 'fcr.shrinkage_group', 'fcr.shade', 'si.remaining_qty as qty', 'si.order_id', 'si.clr_id', 'fcr.art_id', 'si.unit_id', 'fcr.act_width', 'gi.challan_no', 'gi.gate_in_code', 'gi.package', DB::raw("CONCAT_WS('-', fcr.roll_no, fcr.sup_roll_no) as full_roll"),
                    DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(si.unit_id, '-', si.order_id), '-', si.item_id), '-', si.clr_id), '-', IFNULL (fcr.art_id, '')) as unit_item_clr")
                )
                ->join('mbm_store_inventory.fabric_color_rolls as fcr', 'si.roll', 'fcr.roll_no')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', 'gi.id')
                ->where('si.remaining_qty', '>', 0)
                ->whereIn('fcr.unit_id', $unitPermissions);
            if(isset($request->unit_id) && $request->unit_id != null){
                $queryRoll->where('fcr.unit_id', $request->unit_id);
            }
            if(isset($request->orders) && count($request->orders) > 0){
                $queryRoll->whereIn('si.order_id', $request->orders);
            }
            $getRoll = $queryRoll->distinct()
                ->get()
                ->toArray();
            $ordIds = collect($getRoll)->pluck('order_id')->unique();
            $getOrder = [];
            if(count($ordIds) > 0){
                $getOrder = DB::table('mr_order_entry')
                    ->whereIn('order_id', $ordIds)
                    ->pluck('order_code', 'order_id');
            }
            $getColor = material_color_by_id();
            $getRoll = collect($getRoll)->map(function($q)use($getOrder, $getColor){
                $q->order_code = $getOrder[$q->order_id]??null;
                $q->clr_name = $getColor[$q->clr_id]->clr_name??null;
                $q->clr_addt_name = $getColor[$q->clr_id]->clr_addt_name??null;
                $q->checked = false;
                return $q;
            });
            $data['values'] = $getRoll;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function ordIssueRolls(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $unitPermissions = auth()->user()->unit_permissions();
            $queryRoll = DB::table('mbm_store_inventory.st_inventory as si')
                ->select('si.id as inv_id', 'si.roll_stage', 'si.item_id', 'fcr.id as fab_id', 'fcr.gi_id','fcr.roll_no', 'fcr.sup_roll_no', 'fcr.shrinkage_group', 'fcr.shade', 'si.order_id', 'si.clr_id', 'fcr.art_id', 'si.unit_id', 'fcr.act_width', 
                    // 'gi.challan_no', 'gi.gate_in_code', 'gi.package', 
                    DB::raw('CASE WHEN si.laysheet_remaining_qty > 0 THEN si.laysheet_remaining_qty ELSE si.issued_qty END as qty'),
                    DB::raw("CONCAT_WS('-', fcr.roll_no, fcr.sup_roll_no) as full_roll"),
                    DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(si.unit_id, '-', si.order_id), '-', si.item_id), '-', si.clr_id), '-', IFNULL (fcr.art_id, '')) as unit_item_clr")
                )
                ->join('mbm_store_inventory.fabric_color_rolls as fcr', 'si.roll', 'fcr.roll_no')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', 'gi.id')
                ->where('si.roll_stage', 99)
                ->whereIn('fcr.unit_id', $unitPermissions);
            if(isset($request->unit_id) && $request->unit_id != null){
                $queryRoll->where('fcr.unit_id', $request->unit_id);
            }
            if(isset($request->orders) && count($request->orders) > 0){
                $queryRoll->whereIn('si.order_id', $request->orders);
            }
            $getRoll = $queryRoll->distinct()
                ->get()
                ->toArray();
            // dd($getRoll);
            $ordIds = collect($getRoll)->pluck('order_id')->unique();
            $getOrder = [];
            if(count($ordIds) > 0){
                $getOrder = DB::table('mr_order_entry')
                    ->whereIn('order_id', $ordIds)
                    ->pluck('order_code', 'order_id');
            }
            $getColor = material_color_by_id();
            $getRoll = collect($getRoll)->map(function($q)use($getOrder, $getColor){
                $q->order_code = $getOrder[$q->order_id]??null;
                $q->clr_name = $getColor[$q->clr_id]->clr_name??null;
                $q->clr_addt_name = $getColor[$q->clr_id]->clr_addt_name??null;
                $q->checked = false;
                return $q;
            });
            $data['values'] = $getRoll;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function rollRe(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $getRolls = collect($request->rolls)->where('unit_id', $request->fields['unit_id'])->where('checked', true)->all();
            if(count($getRolls) == 0){
                $data['message'] = 'No roll selected';
                return $data;
            }
            
            $existingGiId = collect($getRolls)->pluck('gi_id')->first();
            // check gate id
            $challanNo = $request->fields['challan_no'];
            if($request->fields['gi_id'] == null || $request->fields['gi_id'] == ''){
                $gateInfo = DB::table('mbm_store_inventory.gate_in')
                    ->select('mr_cat_id', 'mr_supplier_id', 'mr_buyer_b_id', 'mr_style_stl_id', 'pkg_uom_id', 'shrinkage_sheet')
                    ->where('id', $existingGiId)
                    ->first();
                $gateInInfo = collect($gateInfo)->merge([
                    'gate_in_code' => date('ymdhis').rand(0,10),
                    'challan_no' => $challanNo,
                    'inv_no' => 'M-'.$challanNo,
                    'inv_date'=> date('Y-m-d'),
                    'delivery' => date('Y-m-d'),
                    'total_roll_qty' => count($getRolls),
                    'package' => count($getRolls),
                    'receive_date' => date('Y-m-d'),
                    'received_by' => auth()->user()->id,
                    'status' => 2,
                    'package_status' => 2,
                    'unit_id' => $request->fields['unit_id'],
                    'receiver_unit_id' => $request->fields['unit_id'],
                    'package_status' => 2,
                    'color_source' => 2,
                ])->all();
                $newGateId = DB::table('mbm_store_inventory.gate_in')->insertGetId($gateInInfo);
            }else{
                $newGateId = $request->fields['gi_id'];
            }
            $newGateChildId = DB::table('mbm_store_inventory.gate_in_details')
                ->where('gate_in_id', $newGateId)
                ->value('id')??null;

            $package_pos = strpos($challanNo, 'package');
            $newChallanNo = ($package_pos !== false) ? substr($challanNo, 0, $package_pos) : $challanNo;
            //
            $rollHistory = array_map(function ($roll) use ($newGateId) {
                return [
                    'roll_no' => $roll['roll_no'],
                    'old_gi_id' => $roll['gi_id'],
                    'new_gi_id' => $newGateId,
                    'created_by' => auth()->user()->id
                ];
            }, $getRolls);
            
            $rollsNo = collect($getRolls)->pluck('roll_no')->unique();
            
            $orderIds = collect($getRolls)->pluck('order_id')->unique();
            // get stock
            $getStock = DB::table('mbm_store_inventory.st_stocks')
                ->select('id', 'qty', 'stock', 'leftover_qty', DB::raw("CONCAT(CONCAT(CONCAT(order_id, '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as item_clr"), DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(unit_id, '-', order_id), '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as unit_item_clr"))
                ->where('unit_id', $request->fields['unit_id'])
                ->whereIn('order_id', $orderIds)
                ->get()
                ->keyBy('unit_item_clr');
            // get fabric color
            $getFabClr = DB::table('mbm_store_inventory.fabric_colors')
                ->select('id', 'gi_id', 'pm_clr_id', DB::raw("CONCAT_WS('-', gi_id, pm_clr_id) as gi_clr"))
                ->where('gi_id', $newGateId)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->gi_clr => $item->id];
                });

            $groupItem = collect($getRolls)->groupBy('unit_item_clr', true);
            
            $stockUpdate = [];
            $invUpdate = [];
            $fabUpdate = [];
            $fabClrInsert = [];
            foreach ($groupItem as $key1 => $groupValue) {
                foreach ($groupValue as $key => $value) {
                    if($request->fields['is_bin'] == true && $value['inv_id'] != null){
                        // update inventory
                        $invUpdate[] = [
                            'data' => [
                                'gate_in_id' => $newGateId,
                                'challan_no' => $newChallanNo,
                                'gate_in_details_id' => $newGateChildId,
                            ],
                            'keyval' => $value['inv_id']
                        ];
                    }else{
                        $stageWiseQty = collect($value)->groupBy('roll_stage', true)->map(function($q){
                            return collect($q)->sum('qty')??0;
                        });
                        $stockData = $getStock[$key]??'';
                        if($stockData != ''){
                            $qty = $stockData->qty - ($stageWiseQty[1]??0);
                            $stock = $stockData->stock - ($stageWiseQty[2]??0);
                            $leftover_qty = $stockData->leftover_qty - ($stageWiseQty[3]??0);
                            $stockUpdate[] = [
                                'data' => [
                                    'qty' => $qty < 0?0:$qty,
                                    'stock' => $stock < 0?0:$stock,
                                    'leftover_qty' => $leftover_qty < 0?0:$leftover_qty,
                                    'updated_by' => auth()->user()->id
                                ],
                                'keyval' => $stockData->id
                            ];
                        }
                    }
                    // check fabric color exists
                    if(!isset($getFabClr[$newGateId.'-'.$value['clr_id']])){
                        $fcId = DB::table('mbm_store_inventory.fabric_colors')->insertGetId([
                            'gi_id' => $newGateId,
                            'pm_clr_id' => $value['clr_id'],
                            'art_id' => $value['art_id']??null,
                            'pm_clr_name' => $value['clr_name'],
                            'pm_clr_addt_name' => $value['clr_addt_name'],
                            'pm_clr_code' => $value['clr_code'],
                            'created_by' => auth()->user()->id,
                        ]);
                        $getFabClr = DB::table('mbm_store_inventory.fabric_colors')
                            ->select('id', 'gi_id', 'pm_clr_id', DB::raw("CONCAT_WS('-', gi_id, pm_clr_id) as gi_clr"))
                            ->where('gi_id', $newGateId)
                            ->get()
                            ->mapWithKeys(function ($item) {
                                return [$item->gi_clr => $item->id];
                            });
                    }else{
                        $fcId = $getFabClr[$newGateId.'-'.$value['clr_id']];
                    }
                    // update fabric color rolls
                    $fabUpdate[] = [
                        'data' => [
                            'fc_id' => $fcId,
                            'gi_id' => $newGateId,
                            'gi_details_id' => $newGateChildId,
                        ],
                        'keyval' => $value['fab_id']
                    ];
                    
                }
                
            }
            // insert fab clr
            if(count($fabClrInsert) > 0){
                $chunkFabClrInsert = collect($fabClrInsert)->chunk(200);
                foreach ($chunkFabClrInsert as $key => $n) {        
                    DB::table('mbm_store_inventory.fabric_colors')->insertOrIgnore(collect($n)->toArray());
                }
            }
            
            // insert history
            if(count($rollHistory) > 0){
                $chunkRollHis = collect($rollHistory)->chunk(200);
                foreach ($chunkRollHis as $key => $n) {        
                    DB::table('mbm_store_inventory.roll_relocation')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // inventory data remove
            if($request->fields['is_bin'] == false){
                DB::table('mbm_store_inventory.st_inventory')
                    ->whereIn('roll', $rollsNo)
                    ->delete();
            }
            // inventory update
            if(count($invUpdate) > 0){
                $invChunk = array_chunk($invUpdate, 50);
                foreach ($invChunk as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mbm_store_inventory.st_inventory')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }
            // fabric update
            if(count($fabUpdate) > 0){
                $fabChunk = array_chunk($fabUpdate, 50);
                foreach ($fabChunk as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mbm_store_inventory.fabric_color_rolls')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully save';
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function rollReAllocation(Request $request)
    {
        $data['type'] = 'error';

        DB::beginTransaction();
        try {
            $requestRolls = collect($request->rolls)->where('checked', true)->where('qty', '>', 0);
            if ($requestRolls->isEmpty()) {
                return response()->json(['type' => 'error', 'message' => 'No roll selected!']);
            }

            $rolls = $requestRolls->pluck('roll_no')->unique()->values()->toArray();

            $operationId = Str::uuid();
            $initialData = DB::table('mbm_store_inventory.st_inventory as i')
                                ->select('i.*', 'f.aw_clr_id', 'f.is_liability', 'f.roll_type', 'f.roll_no', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'o.mr_buyer_b_id')
                                ->leftJoin('mr_order_entry as o', 'o.order_id', 'i.order_id')
                                ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'i.roll')
                                ->whereIn('i.roll', $rolls)
                                ->get();
            $rowInfo = $request->fields;
            $issueNo = $this->getIssueNo($rowInfo['unit_id']);
            $selectedOrdInfo = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.order_code as order_no', 'o.mr_buyer_b_id as buyer_id', 's.stl_no', 'o.mr_style_stl_id as style_id', 'order_qty')
                ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
                ->where('o.order_id', $rowInfo['transfer_order_id'])
                ->first();

            $returnId = $this->createReturn($issueNo, $rowInfo, $selectedOrdInfo);
            $reqQty = $requestRolls->sum('qty');

            $requisition = $this->createRequisition($issueNo, $rowInfo, $selectedOrdInfo, $reqQty);
            $issueId = $this->createIssue($issueNo, $rowInfo, $selectedOrdInfo, $reqQty, $requisition->id);

            $this->processRolls($requestRolls, $rowInfo, $selectedOrdInfo, $returnId, $requisition->id, $issueId);

            $mutateData = DB::table('mbm_store_inventory.st_inventory as i')
                                ->select('i.*', 'f.aw_clr_id', 'f.is_liability', 'f.roll_type', 'f.roll_no', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'o.mr_buyer_b_id')
                                ->leftJoin('mr_order_entry as o', 'o.order_id', 'i.order_id')
                                ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'i.roll')
                                ->whereIn('i.roll', $rolls)
                                ->get();

            $colors = material_color_by_id();
            // $foreignFunction = new GateIn2InventoryController();
            $_rollCreationCallback = (new GateIn2InventoryController())->_rollCreationCallback($colors);
            // parameters: operationId, previous data, new data, callback function
            // operationId: unique identifier for this operation
            // previous data: collection of original data before change
            // new data: collection of data after change
            // callback function: this function will only be called if the roll buyer changed. e.g. LEVIS order to CENTRIC order
            \RollTracker::orderChange($operationId, $initialData->toArray(), $mutateData->toArray(), $_rollCreationCallback);
            
            DB::commit();
            return response()->json(['type' => 'success', 'message' => 'Successfully reallocated rolls']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['type' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function createReturn($issueNo, $rowInfo, $ord)
    {
        $return = [
            'issue_no' => 'A' . $issueNo,
            'requisition_id' => '',
            'issue_date' => date('Y-m-d'),
            'unit_id' => $rowInfo['unit_id'],
            'buyer_id' => $ord->buyer_id,
            'type' => 1,
            'category' => 1,
            'style_no' => $ord->stl_no,
            'order_no' => $ord->order_no,
            'employee_id' => auth()->id(),
            'created_by' => auth()->id(),
        ];

        $returnId = DB::table('mbm_store_inventory.st_return')->insertGetId($return);

        DB::table('mbm_store_inventory.st_return')->where('id', $returnId)->update([
            'issue_no' => 'A' . $issueNo . '-' . $returnId
        ]);

        return $returnId;
    }

    public function createRequisition($issueNo, $rowInfo, $ord, $qty)
    {
        return StoreInventoryRequisition::create([
            'requisition_no' => 'A' . $issueNo,
            'style_id' => $ord->style_id,
            'order_id' => $rowInfo['transfer_order_id'],
            'unit_id' => $rowInfo['unit_id'], 
            'buyer_id' => $ord->buyer_id,
            'remarks' => 'Cutting Side Auto Create',
            'requisition_date' => date('Y-m-d'),
            'item_type' => 1,
            'requisition_type' => 2,
            'approve_by' => auth()->id(),
            'created_by' => auth()->id(),
            'status' => 1,
            'delivery_status' => 1,
            'requisition_qty' => $qty,
            'issue_qty' => $qty
        ]);
    }

    public function createIssue($issueNo, $rowInfo, $ord, $qty, $requisitionId)
    {
        return DB::table('mbm_store_inventory.st_issue')->insertGetId([
            "unit_id" => $rowInfo['unit_id'], 
            "buyer_id" => $ord->buyer_id,
            "issue_date" => date('Y-m-d'),
            "employee_id" => auth()->user()->employee->associate_id,
            'issue_no' => 'A' . $issueNo,
            'requisition_id' => $requisitionId,
            'type' => 1,
            'category' => 1,
            'style_no' => $ord->stl_no,
            'order_no' => $ord->order_no,
            'ref_order_id' => $ord->order_id,
            'issue_qty' => $qty,
            'created_by' => auth()->id(),
        ]);
    }

    public function processRolls($requestRolls, $rowInfo, $ordInfo, $returnId, $requisitionId, $issueId)
    {
        $swsGrps = $requestRolls->map(function ($item) {
            $item['sws_key'] = $item['shrinkage_group'] . '-' . $item['act_width'] . '-' . $item['shade'];

            return $item;
        })->groupBy('sws_key');
        // dd($swsGrps);
        $rollGroupIng = $requestRolls->groupBy('unit_item_clr');
        // dd($rollGroupIng, $requestRolls, $rowInfo, $ordInfo, $returnId, $requisitionId, $issueId);

        $returnDetails = [];
        $reqDetails = [];
        $issueDetails = [];
        $issueRolls = [];
        $updateInv = [];
        $updateFab = [];
        $returnRolls = [];

        foreach ($requestRolls as $roll) {
            $returnRolls[] = [
                'return_id' => $returnId,
                'roll_no' => $roll['roll_no'],
                'qty' => $roll['qty']
            ];
            $updateInv[] = [
                'data' => ['order_id' => $rowInfo['transfer_order_id'], 'clr_id' => $rowInfo['clr']['clr_id']],
                'keyval' => $roll['inv_id'],
            ];
            $updateFab[] = [
                'data' => ['order_id' => $rowInfo['transfer_order_id'], 'aw_clr_id' => $rowInfo['clr']['clr_id'], 'aw_clr_name' => $rowInfo['clr']['clr_name'], 'aw_clr_addt_name' => $rowInfo['clr']['clr_addt_name']],
                'keyval' => $roll['fab_id'],
            ];
        }

        foreach ($swsGrps as $groupKey => $groupedRolls) {
            // $groupKeyExp = explode('-', $groupKey);
            $groupKeyExp = explode('-', $groupedRolls->first()['unit_item_clr']);
            // dd($groupKeyExp, $groupedRolls);
            $totalQty = collect($groupedRolls)->sum('qty');

            $src = StStocks::where([
                ['unit_id', $groupKeyExp[0]],
                ['item_id', $groupKeyExp[2]],
                ['order_id', $groupKeyExp[1]],
                ['clr_id', $groupKeyExp[3]],
                ['art_id', $groupKeyExp[4]],
            ])->first();

            if (!$src) {
                throw new \Exception("Stock not found for key: $groupKey");
            }

            $src->update(['issued_qty' => max(0, $src->issued_qty - $totalQty)]);

            $dst = StStocks::firstOrNew([
                'unit_id'  => $rowInfo['unit_id'],
                'item_id'  => $groupKeyExp[2],
                'order_id' => $rowInfo['transfer_order_id'],
                'clr_id'   => $rowInfo['clr']['clr_id'],
            ]);
            $dst->issued_qty += $totalQty;
            $dst->receive_qty += $totalQty;
            $dst->item_type = 1;
            $dst->save();

            $inventory_qty = (float)($src['qty'] + $totalQty);

            // Add details (requisition, return, issue)
            $reqId = DB::table('mbm_store_inventory.st_requisition_details')->insertGetId([
                "item_id" => $groupKeyExp[2],
                "uom_id" => 6,
                "clr_id" => $rowInfo['clr']['clr_id'],
                'art_id' => $groupKeyExp[4],
                'requisition_id' => $requisitionId,
                'qty' => $totalQty,
                'garment_qty' => $ordInfo->order_qty,
                'total_require_qty' => $totalQty,
                'final_require_qty' => $totalQty,
                'available_qty' => $inventory_qty,
                'created_by' => auth()->id(),
                'stock_id' => $dst->id
            ]);

            $returnDetails[] = [
                'issue_id' => $returnId,
                'order_id' => $rowInfo['transfer_order_id'],
                'item_id' => $groupKeyExp[2],
                'clr_id' => $rowInfo['clr']['clr_id'],
                'uom_id' => 6,
                'inventory_qty' => $totalQty,
                'total_inventory' => $inventory_qty,
                'req_qty' => $totalQty,
                'requisition_details_id' => '',
                'qty_seg' => json_encode($groupedRolls),
                'description' => null
            ];

            $issueDetailId = DB::table('mbm_store_inventory.st_issue_details')->insertGetId([
                'stock_id' => $dst->id,
                'issue_id' => $issueId,
                'order_id' => $rowInfo['transfer_order_id'],
                'item_id' => $groupKeyExp[2],
                'clr_id' => $rowInfo['clr']['clr_id'],
                'uom_id' => 6,
                'qty' => $totalQty,
                'req_qty' => $totalQty,
                'order_qty' => $ordInfo->order_qty,
                'qty_seg' => json_encode($groupedRolls),
                'requisition_details_id' => $reqId,
                'description' => null,
                'shrinkage' => $groupedRolls->first()['shrinkage_group'],
                'width' => $groupedRolls->first()['act_width'],
                'shade' => $groupedRolls->first()['shade'],
            ]);

            foreach ($groupedRolls as $roll) {
                $issueRolls[] = [
                    'issue_id' => $issueId,
                    'issue_details_id' => $issueDetailId,
                    'roll_no' => $roll['roll_no'],
                    'qty' => $roll['qty'],
                ];
            }
        }

        DB::table('mbm_store_inventory.st_return_roll')->insertOrIgnore($returnRolls);
        DB::table('mbm_store_inventory.st_issue_roll')->insertOrIgnore($issueRolls);
        DB::table('mbm_store_inventory.st_return_details')->insertOrIgnore($returnDetails);

        $this->commService->bulkUpdate('mbm_store_inventory.st_inventory', 'id', $updateInv);
        $this->commService->bulkUpdate('mbm_store_inventory.fabric_color_rolls', 'id', $updateFab);
    }

    public function syncItem($request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // check item and bom
            $getBom = DB::table('mr_order_bom_costing_booking')
                ->select('id', 'mr_cat_item_id', 'order_id')
                ->where('order_id', $request->order_id)
                ->where('mr_cat_item_id', $request->item_id)
                ->get();
            if(empty($getBom) || count($getBom) == 0) {
                $data['message'] = 'Order Costing item not found!';
                return $data;
            }
            $getItemCat = DB::table('mr_cat_item')
                ->where('id', $request->item_id)
                ->pluck('mcat_id')
                ->first();
            $getBomIds = collect($getBom)->pluck('id')->unique()->values()->toArray();
            if((int)$request->bom_id > 0) {
                if(!in_array($request->bom_id, $getBomIds)) {
                    $data['message'] = 'Order Costing item BOM ID not found!';
                    return $data;
                }
            }else {
                $request->bom_id = $getBomIds[0];
            }
            // dd($request->bom_id);
            $stockInsert = [];
            $stockUpdate = [];

            // update bom id st_inventory and fabric_color_roll
            if($getItemCat == 1) {
                // fabric
                DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->where('order_id', $request->order_id)
                    ->where('item_id', $request->item_id)
                    ->where(function ($q) {
                        $q->whereNull('assign_bom_id')
                          ->orWhere('assign_bom_id', 0);
                                })
                    ->update(['assign_bom_id'=>$request->bom_id]);
            }
            // st inventory
            DB::table('mbm_store_inventory.st_inventory')
                ->where('order_id', $request->order_id)
                ->where('item_id', $request->item_id)
                ->where(function ($q) {
                    $q->whereNull('bom_id')
                      ->orWhere('bom_id', 0);
                })
                ->update(['bom_id'=>$request->bom_id]);
            
            // check item category
            
            // accessories
            $itemCategory = 2;
            
            $getInv = DB::table('mbm_store_inventory.st_inventory as inv')
                ->where('inv.order_id', $request->order_id)
                ->where('inv.item_id', $request->item_id)
                ->selectRaw("
                    inv.unit_id, inv.order_id, inv.item_id, inv.clr_id, inv.bom_id, inv.art_id, inv.uom_id, gid.consumption, inv.bin_id, inv.po_id, inv.cnt_id,inv.size_id, inv.tape_id, inv.size_name, inv.size_length, inv.shade_id, inv.tex_id, inv.thread_brand, 

                    SUM(CASE WHEN inv.roll_stage = 1 THEN inv.remaining_qty ELSE 0 END) as inv_qty,
                    SUM(CASE WHEN inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock_qty,
                    SUM(CASE WHEN inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover_qty,

                    SUM(inv.qty) as receive_qty,
                    SUM(inv.issued_qty) as issued_qty,
                    SUM(inv.booking_qty) as booking_qty,

                    CONCAT_WS(
                        '-',
                        inv.unit_id,
                        inv.order_id,
                        inv.item_id,
                        IFNULL(inv.po_id, 0),
                        IFNULL(inv.cnt_id, 0),
                        IFNULL(inv.clr_id, 0),
                        IFNULL(inv.size_id, 0),
                        IFNULL(inv.tape_id, 0),
                        IFNULL(inv.size_name, 0),
                        IFNULL(inv.size_length, 0),
                        IFNULL(inv.shade_id, 0),
                        IFNULL(inv.tex_id, 0),
                        IFNULL(inv.thread_brand, 0),
                        IFNULL(inv.bom_id, 0),
                        IFNULL(inv.art_id, 0)
                    ) as group_key
                ")
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'inv.gate_in_details_id', 'gid.id')
                ->groupBy(
                    'inv.unit_id',
                    'inv.order_id',
                    'inv.item_id',
                    'inv.po_id',
                    'inv.cnt_id',
                    'inv.clr_id',
                    'inv.size_id',
                    'inv.tape_id',
                    'inv.size_name',
                    'inv.size_length',
                    'inv.shade_id',
                    'inv.tex_id',
                    'inv.thread_brand',
                    'inv.bom_id',
                    'inv.art_id'
                )

                ->get();
            if(count($getInv) > 0) {
                // get order qty and clr qty
                $orderQty = DB::table('mr_order_entry')
                    ->where('order_id', $request->order_id)
                    ->pluck('order_qty')
                    ->first()??0;

                $clrQty = DB::table('mr_purchase_order')
                    ->select('mr_order_entry_order_id', DB::raw("SUM(po_qty) as total_qty"), 'clr_id')
                    ->where('mr_order_entry_order_id', $request->order_id)
                    ->groupBy('clr_id')
                    ->pluck('total_qty', 'clr_id');

                // get stock and update
                $stQuery = DB::table('mbm_store_inventory.st_stocks')
                    ->where('order_id', $request->order_id)
                    ->select(
                        'id', 'qty', 'receive_qty', 'garment_qty', 'order_qty',
                        DB::raw("CONCAT_WS(
                            '-',
                            unit_id,
                            order_id,
                            item_id,
                            IFNULL(po_id, 0),
                            IFNULL(cnt_id, 0),
                            IFNULL(clr_id, 0),
                            IFNULL(size_id, 0),
                            IFNULL(tape_id, 0),
                            IFNULL(size_name, 0),
                            IFNULL(size_length, 0),
                            IFNULL(shade_id, 0),
                            IFNULL(tex_id, 0),
                            IFNULL(thread_brand, 0),
                            IFNULL(bom_id, 0),
                            IFNULL(art_id, 0)
                        ) as group_key")
                    )
                    ->get()
                    ->keyBy('group_key');
                // update if exists stock found 
                DB::table('mbm_store_inventory.st_stocks')
                    ->where('order_id', $request->order_id)
                    ->where('item_id', $request->item_id)
                    ->update([
                        'receive_qty' => 0,
                        'issued_qty' => 0,
                        'qty' => 0,
                        'stock' => 0,
                        'booking_qty' => 0,
                        'leftover_qty' => 0,
                    ]);
                
                $userId = auth()->user()->id;

                foreach ($getInv as $inv) {

                    // Normalize object → array
                    $inv = (array) $inv;

                    $groupKey = $inv['group_key'];
                    $st = [
                        'order_id'       => $inv['order_id'],
                        'item_id'        => $inv['item_id'],
                        'clr_id'         => $inv['clr_id'],
                        'art_id'         => $inv['art_id'] ?? null,
                        'garment_qty'    => $orderQty,
                        'order_qty'      => $clrQty[$inv['clr_id']] ?? $orderQty,
                        'bom_id'         => $inv['bom_id'],
                        'pi_consumption' => $inv['consumption'],
                        'uom_id'         => $inv['uom_id'],
                        'bin_id'         => $inv['bin_id'],
                        'unit_id'        => $inv['unit_id'],
                        'item_type'      => 1,
                        'created_by'     => $userId,
                        'po_id'          => $inv['po_id']??null,
                        'cnt_id'         => $inv['cnt_id']??null,
                        'size_id'        => $inv['size_id']??null,
                        'tape_id'        => $inv['tape_id']??null,
                        'size_name'      => $inv['size_name']??null,
                        'size_length'    => $inv['size_length']??null,
                        'shade_id'       => $inv['shade_id']??null,
                        'tex_id'         => $inv['tex_id']??null,
                        'thread_brand'   => $inv['thread_brand']??null,

                        // quantities (safe defaults)
                        'qty'            => $inv['inv_qty'] ?? 0,
                        'leftover_qty'   => $inv['leftover_qty'] ?? 0,
                        'receive_qty'    => $inv['receive_qty'] ?? 0,
                        'issued_qty'     => $inv['issued_qty'] ?? 0,
                        'stock'          => $inv['stock_qty'] ?? 0,
                        'booking_qty'    => $inv['booking_qty'] ?? 0,
                    ];

                    // Existing stock row
                    if (!empty($stQuery[$groupKey])) {

                        $stockUpdate[] = [
                            'keyval' => $stQuery[$groupKey]->id,
                            'data'   => [
                                'garment_qty'  => $st['garment_qty'],
                                'order_qty'    => $st['order_qty'],
                                'qty'          => $st['qty'],
                                'receive_qty'  => $st['receive_qty'],
                                'leftover_qty' => $st['leftover_qty'],
                                'issued_qty'   => $st['issued_qty'],
                                'stock'        => $st['stock'],
                                'booking_qty'  => $st['booking_qty'],
                                'bom_id'       => $st['bom_id'],
                                'bin_id'       => $st['bin_id'],
                                'updated_by'   => $userId,
                                'updated_at'   => now(),
                            ]
                        ];

                    } else {
                        $stockInsert[] = $st;
                    }
                }

            }
            // dd($stockUpdate, $stockInsert);
            // insert
            if(count($stockInsert) > 0) {
                DB::table('mbm_store_inventory.st_stocks')->insert($stockInsert);
            }

            if(count($stockUpdate) > 0){
                (new QueryExtra)
                ->table('mbm_store_inventory.st_stocks')
                ->whereKey('id')
                ->bulkup($stockUpdate);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully sync order item';

        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

}
