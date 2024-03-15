<?php

namespace App\Http\Controllers\StoreInventory;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator, DataTables, Str;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Hr\Department;
use App\Packages\QueryExtra\QueryExtra;
use App\Services\Finance\FinanceService;

class DirectIssueController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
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

    public function typeList($type)
    {
        $data['type'] = $type;
        // $data['list'] = DB::table('st_dir_issue')->where('type', $type)->get();
        // dd($data);
        return view("store_inventory.direct_issue.list", $data);
    }

    public function getList(Request $request, $type)
    {
        $query = DB::table('st_dir_issue')
            ->select('id', 'issue_no', 'requisition_no', 'issue_date', 'unit_id', 'buyer_id', 'style_no', 'created_by', 'employee_id', 'department_id')
            ->whereIn('unit_id', array_keys(unit_authorization_by_id()->toArray()));
        if($type == 1){
            $query->whereIn('type', [1,2]);
        }else{
            $query->where('type', $type);
        }
        $data = $query->orderBy('id', 'desc')->get();
        $issueTableModel = $this->getTypeWiseTypeTable($type);
        $unit = unit_by_id();
        $buyer = buyer_by_id();
        $department = department_by_id();
        $user = DB::table('users')->pluck('name', 'id');
        $employee = DB::table('hr_as_basic_info')->pluck('as_name', 'as_id');
        $getDetails = DB::table('st_dir_issue_details')->select('issue_id', 'item_name', 'issue_qty')->where('stock_type', $issueTableModel['stock_type'])->get()->groupBy('issue_id');
        $data = collect($data)->map(function($q)use($unit, $buyer, $department, $user, $employee, $getDetails){
            $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'];
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
            $q->issue_by = $user[$q->created_by]??'';
            $q->issued_department = $department[$q->department_id]['hr_department_name']??'';
            $q->issue_to = $employee[$q->employee_id]??'';
            if(isset($getDetails[$q->id])){
                $items = array_column($getDetails[$q->id]->toArray(), 'item_name');
                $q->items = implode(', ', $items);
                $q->total_qty = collect($getDetails[$q->id])->sum('issue_qty')??0;
            }else{
                $q->items = '';
                $q->total_qty = 0;
            }
            return $q;
        });
        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn("items", function ($data) {
                return Str::of($data->items)->limit(40);
            })
            ->editColumn("style_no", function ($data) {
                return Str::of($data->style_no)->limit(22);
            })
            ->addColumn("action", function ($data) {
                $action_buttons =
                '<div class="btn-group">
                    <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action">
                        <i class="las la-cog action-icon-group"></i>
                    </a>
                    <div class="dropdown-menu" style=" position: absolute;  will-change: transform; top: -15px; left: 0px; transform: translate3d( -150px, -52px, 0px  );">
                        <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print open-modal" data-id="'.$data->id.'">
                            <i class="ace-icon fa fa-eye bigger-120"></i>
                            <span class="text-black">View</span>
                        </a>
                        <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" href="/store_inventory/direct-issue/'.$data->id.'/edit">
                            <i class="ace-icon fa fa-pencil bigger-120"></i>
                            <span class="text-black">Edit</span>
                        </a>
                    </div>
                </div>';
                return $action_buttons;

            })
            ->rawColumns(['unit_name', 'buyer_name', 'style_no', 'issue_no', 'issue_date', 'items', 'total_qty', 'issue_by', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create(Request $request)
    {
        $data["unitList"] = collect(unit_authorization_by_id())->whereIn('hr_unit_id', [1,2,3,8])->values();
        $data['select_unit'] = auth()->user()->employee->as_unit_id??1;
        $data["buyer_list"] = DB::table("mr_buyer")
            ->select("b_id", "b_name")
            ->get();

        $data["uom_list"] = DB::table("uom")
            ->select("id", "measurement_name", "measurement_short_name")
            ->get();
        
        $data["departments"] = DB::table("hr_department")
            ->select("hr_department_id", "hr_department_name")
            ->get();

        if(isset($request->issue_id)){
            $data['issue_id'] = $request->issue_id;
        }

        $data['current_date'] = Carbon::now()->toDateString();

        return view("store_inventory.direct_issue.create", compact("data"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data["type"] = "error";
        if(in_array($request->type, [1,2]) && (!isset($request->order['order_id']) || $request->order['order_id'] == '')){
            $data["message"][] = "Order Not Found!";
            return $data;
        }
        $validator = Validator::make($request->all(), [
            "type" => "required",
            "unit_id" => "required",
            "floor_id" => "required",
            "line_id" => "required",
            "employee_id" => "required",
            "requisition_no" => "required",
            "issue_date" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        $issue_date = $request->issue_date??date('Y-m-d');
        $issue_no = $this->getIssueNo($request->unit_id);
        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($request->items as $key => $item) {
                if($item['stock_qty'] > 0){
                    $qty = $item['stock_qty'];
                    $price = (float)$item['unit_price']??0;
                    $totalAmount += number_format((float)($qty * $price), 2, '.', '');
                }
            }
            if(isset($request->order['order_id']) && $request->order['order_id'] != ''){
                $orderId = $request->order['order_id']??'';
            }elseif(isset($request->po['order_id']) && $request->po['order_id'] != ''){
                $orderId = $request->po['order_id']??'';
            }else{
                $orderId = '';
            }

            $issueId = DB::table('st_dir_issue')
                ->insertGetId([
                    'issue_no' => $issue_no,
                    'requisition_no' => $request->requisition_no,
                    'type' => $request->type,
                    'unit_id' => $request->unit_id,
                    'floor_id' => $request->floor_id,
                    'line_id' => $request->line_id,
                    'employee_id' => $request->employee_id,
                    'department_id' => $request->department_id,
                    'buyer_id' => $request->buyer_id??'',
                    'order_id' => $orderId,
                    'po_id' => $request->po['po_id']??'',
                    'style_no' => $request->style_no??'',
                    'remarks' => $request->remarks,
                    'issue_date' => $issue_date,
                    'total_amount' => $totalAmount,
                    'created_by' => auth()->user()->id,
                ]);
            $res = $this->issueDetails($issueId, $request);
            if($res['type'] == 'error'){
                DB::rollback();
                return $res;
            }

            $data["url"] = url("store_inventory/direct-issue/create?issue_id=$issueId");
            $data["type"] = "success";
            $data["message"] = "Data Saved Successfully";
            $data['issue_no'] = $issue_no;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
        }
        return $data;
    }

    public function getIssueNo($unitId)
    {
        $date = date('ymd');
        $getIssueNo = DB::table('st_dir_issue')
            ->where('unit_id', $unitId)
            ->where('issue_date', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->pluck('issue_no')
            ->first();
        if($getIssueNo != ''){
            $noExpl = explode('-', $getIssueNo);
            if(isset($noExpl[1])){
                $newNo = (int)$noExpl[1]+1;
                $no = $date.'dir'.'-'.$newNo;
            }else{
                $no = $date.'dir'.'-'.$unitId.'0001';
            }
        }else{
            $no = $date.'dir'.'-'.$unitId.'0001';
        }
        return $this->checkIssueNoExists($no);
    }

    public function checkIssueNoExists($isseNo)
    {
        $checkIssueId = DB::table('st_dir_issue')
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data["unitList"] = unit_by_id();
        $data['select_unit'] = auth()->user()->employee->as_unit_id??1;
        $data["buyer_list"] = buyer_by_id();
        $data['issue'] = DB::table('st_dir_issue')
            ->select('st_dir_issue.id', 'st_dir_issue.issue_no', 'st_dir_issue.requisition_no',
            'mr_purchase_order.po_no', 'mr_order_entry.order_code', 'st_dir_issue.issue_date',
             'st_dir_issue.unit_id', 'st_dir_issue.buyer_id', 'st_dir_issue.style_no',
             'st_dir_issue.created_by', 'st_dir_issue.remarks','hr_floor.hr_floor_name',
             'hr_line.hr_line_name','hr_as_basic_info.as_name','hr_as_basic_info.associate_id')
            ->leftJoin('mr_order_entry', 'mr_order_entry.order_id', 'st_dir_issue.order_id')
            ->leftJoin('mr_purchase_order', 'mr_purchase_order.po_id', 'st_dir_issue.po_id')
            ->leftJoin('hr_floor', 'st_dir_issue.floor_id', 'hr_floor.hr_floor_id')
            ->leftJoin('hr_line', 'st_dir_issue.line_id', 'hr_line.hr_line_id')
            ->leftJoin('hr_as_basic_info', 'st_dir_issue.employee_id', 'hr_as_basic_info.as_id')
            ->where('st_dir_issue.id', $id)->first();
        $data['issue_details'] = DB::table('st_dir_issue_details')->select('id', 'item_name', 'issue_qty', 'item_description', 'stock_qty', 'uom')->where('issue_id', $id)->orderBy('id', 'asc')->get();
        $data['total_qty'] = collect($data['issue_details'])->sum('issue_qty')??0;
        $data['user'] = DB::table('users')->pluck('name', 'id');
        // dd($data);
        return view("store_inventory.direct_issue.view", $data);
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
            $data['issue'] = DB::table('st_dir_issue')->where('id', $id)->first();
            $data['issue']->issue_details = DB::table('st_dir_issue_details')->select('st_dir_issue_details.*', 'st_dir_issue_details.issue_qty as previous_issue_qty')->where('issue_id', $id)->orderBy('id', 'asc')->get();
            $data['issue']->stock_table = $this->getTypeWiseTypeTable($data['issue']->type)['stock_table'];
            $data['issue']->stock_data = DB::table($data['issue']->stock_table)->whereIn('id', $data['issue']->issue_details->pluck('stock_id'))->get();
            $data["unitList"] = collect(unit_authorization_by_id())->whereIn('hr_unit_id', [1, 2, 3, 8])->values();
            $data["departments"] = DB::table("hr_department")
            ->select("hr_department_id", "hr_department_name")
            ->get();
            $data["buyer_list"] = DB::table("mr_buyer")
            ->select("b_id", "b_name")
            ->get();
            $data["uom_list"] = DB::table("uom")
                ->select("id", "measurement_name", "measurement_short_name")
                ->get();

            $data['orderLists'] = DB::table('mr_order_entry')
                ->select('mr_order_entry.*', 'mr_order_entry.order_id as value', 'mr_order_entry.order_code as label')
                ->where('mr_order_entry.order_id', $data['issue']->order_id)
                ->get();
            $data['poLists'] = DB::table('mr_purchase_order')
                ->select('mr_purchase_order.po_id', 'mr_purchase_order.po_no', 'mr_material_color.clr_name', 'mr_country.cnt_name')
                ->join('mr_material_color', 'mr_material_color.clr_id', 'mr_purchase_order.clr_id')
                ->join('mr_country', 'mr_country.cnt_id', 'mr_purchase_order.po_delivery_country')
                ->where('mr_purchase_order.po_id', $data['issue']->po_id)
                ->get();

            $data['poLists'] = collect($data['poLists'])->map(function ($po) {
                $po->label = $po->po_no . '-' . $po->clr_name . '-' . $po->cnt_name;
                $po->value = $po->po_id;
                return $po;
            });

            return view('store_inventory.direct_issue.edit', compact('data'));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect()->back()->with('error', $msg);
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
        $data["type"] = "error";
        if (in_array($request->type, [1, 2]) && (!isset($request->order['order_id']) || $request->order['order_id'] == '')) {
            $data["message"][] = "Order Not Found!";
            return $data;
        }
        $validator = Validator::make($request->all(), [
            "type" => "required",
            "unit_id" => "required",
            "floor_id" => "required",
            "line_id" => "required",
            "employee_id" => "required",
            "requisition_no" => "required",
            "issue_date" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        $issue_date = $request->issue_date ?? date('Y-m-d');
        DB::beginTransaction();
        try {
            $stock_table = $this->getTypeWiseTypeTable(intval($request->type))['stock_table'];
            // $totalAmount = 0;
            // foreach ($request->items as $key => $item) {
            //     $stock_data = collect($request->stock_data)->where('id', $item['stock_id'])->first();
            //     DB::table($stock_table)
            //         ->where('id', $item['stock_id'])
            //         ->update(['stock_qty' => ($stock_data['stock_qty'] + ($item['previous_issue_qty'] - $item['issue_qty']))]);
            //     DB::table('st_dir_issue_details')
            //     ->where('id', $item['id'])
            //         ->update(['issue_qty' => $item['issue_qty']]);

            //     if ($item['stock_qty'] > 0) {
            //         $totalAmount += number_format((float)($item['item_price']), 2, '.', '');
            //     }
            // }
            if (isset($request->order['order_id']) && $request->order['order_id'] != '') {
                $orderId = $request->order['order_id'] ?? '';
            } elseif (isset($request->po['order_id']) && $request->po['order_id'] != '') {
                $orderId = $request->po['order_id'] ?? '';
            } else {
                $orderId = '';
            }
            DB::table('st_dir_issue')
            ->where('id', $id)
                ->update([
                    'requisition_no' => $request->requisition_no,
                    'unit_id' => $request->unit_id,
                    'floor_id' => $request->floor_id,
                    'line_id' => $request->line_id,
                    'employee_id' => $request->employee_id,
                    'department_id' => $request->department_id,
                    'order_id' => $orderId,
                    'po_id' => $request->po['po_id'] ?? '',
                    'remarks' => $request->remarks,
                    'issue_date' => $issue_date,
                    // 'total_amount' => $totalAmount,
                    'updated_by' => auth()->user()->id,
                ]);
            $issueId = $id;

            if ($stock_table == 'st_dir_stationary_stock') {
                $data["url"] = url("/store_inventory/direct-issue-list/3");
            } elseif ($stock_table == 'st_dir_machinary_stock') {
                $data["url"] = url("/store_inventory/direct-issue-list/4");
            } else {
                $data["url"] = url("/store_inventory/direct-issue-list/1");
            }


            $data["type"] = "success";
            $data["message"] = "Data Saved Successfully";
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
        }
        return $data;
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

    public function filter(Request $request)
    {
        $unit_id = $request->unit_id ?? "";
        if($unit_id == ''){
            return [];
        }
        if(in_array($request->type, [1,2])){
            return $this->getMaterialItem($request);
        }elseif(in_array($request->type, [3])){
            return $this->getGeneralItem($request);
        }elseif(in_array($request->type, [4])){
            return $this->getMaintenanceItem($request);
        }

    }
    public function getMaterialItem($request)
    {
        $buyer_id = $request->buyer_id ?? "";
        $style_id = $request->style_id ?? "";
        $unit_id = $request->unit_id ?? "";
        $search_order = $request->search_order ?? "";
        $query = DB::table('st_dir_material_stocks')
            ->select('id', 'category', 'hr_unit_id', 'uom', 'mr_buyer_id', 'item_name', 'mr_style_no', 'clr_name', 'size', 'shade', 'art_name', 'stock_qty', 'mr_order_no', 'mr_po_no', 'unit_price')
            ->where('mr_buyer_id', $buyer_id)
            ->where('hr_unit_id', $unit_id)
            ->where('stock_qty', '>', 0);
        if($request->type == 2){
            $query->where('category', [2,3]);
        }elseif($request->type == 1){
            $query->where('category', [1]);
        }
        if($search_order != ''){
            $query->where('mr_order_no', 'like', '%'.$search_order.'%');
        }
        $data = $query->get();
        if($request->stage == '1'){
            $data = collect($data)->pluck('mr_style_no')->unique()->values();
        }elseif($request->stage == '2'){
            $getItem = item_by_id();
            $data = collect($data)->where('mr_style_no', $request->style_no)
                ->filter(function ($item) use ($request, $getItem) {
                    $color = $item->clr_name != null && $item->clr_name != 'n/a'?', Color: '.$item->clr_name:'';
                    $shade = $item->shade != null && $item->shade != 'n/a'?', Shade: '.$item->shade:'';
                    $size = $item->size != null && $item->size != 'n/a'?', '.$item->size:'';
                    $art_name = $item->art_name != null?', Article/Code: '.$item->art_name:'';
                    $order_no = $item->mr_order_no != null?', Order No: '.$item->mr_order_no:'';
                    $po_no = $item->mr_po_no != null?', PO No: '.$item->mr_po_no:'';
                    $item->item_description = $item->item_name.$color.$shade.$size.$art_name.$order_no.$po_no;
                    $item->issue_qty = 0;
                    unset($item->clr_name, $item->category, $item->hr_unit_id, $item->mr_buyer_id, $item->mr_style_no, $item->mr_material_color_id, $item->size, $item->art_name, $item->shade);
                    if($request->search_item == ''){
                        return $item;
                    }
                    return false !== stristr(strtolower($item->item_name), strtolower($request->search_item));
                });
            // $data = collect($data)->take(100);
        }
        return $data;
    }
    public function getGeneralItem($request)
    {
        $unit_id = $request->unit_id ?? "";
        $query = DB::table('st_dir_stationary_stock')
            ->select('id', 'category', 'hr_unit_id', 'unit_price', 'uom', 'item_name', 'stock_qty', DB::raw("CONCAT_WS(' - ', category, item_name) as item_description"), DB::raw("0 as issue_qty"))
            ->where('hr_unit_id', $unit_id);
        if($request->search_item != '' && isset($request->search_type) && $request->search_type == 'manual'){
            $query->where('item_name', 'LIKE', '%'.$request->search_item.'%');
        }else{
            $query->where('item_name', 'LIKE', $request->search_item.'%')->limit(50);
        }
        // ->where('item_name', 'LIKE', $request->search_item.'%')
        // ->limit(50)
        $data = $query->get();
        return $data;

    }
    public function getMaintenanceItem($request)
    {
        $unit_id = $request->unit_id ?? "";
        $query = DB::table('st_dir_machinary_stock')
            ->select('id', 'category', 'hr_unit_id', 'unit_price', 'uom', 'item_name', 'stock_qty', DB::raw("CONCAT_WS(' - ', category, item_name) as item_description"), DB::raw("0 as issue_qty"))
            ->where('category', $request->category)
            ->where('hr_unit_id', $unit_id);
        if($request->search_item != '' && isset($request->search_type) && $request->search_type == 'manual'){
            $query->where('item_name', 'LIKE', '%'.$request->search_item.'%');
        }else{
            $query->where('item_name', 'LIKE', $request->search_item.'%')->limit(50);
        }
        // ->where('item_name', 'LIKE', $request->search_item.'%')
        // ->limit(50)
        $data = $query->get();
        return $data;

    }
    public function issueDetails($issueId, $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            if($request->type == 3){
                $stock_type = 'App\Models\StoreInventory\StoreDirectStationaryStock';
                $stock_table = 'st_dir_stationary_stock';
            }elseif($request->type == 4){
                $stock_type = 'App\Models\StoreInventory\StoreDirectMachinaryStock';
                $stock_table = 'st_dir_machinary_stock';
            }else{
                $stock_type = 'App\Models\StoreInventory\StoreDirectMatetialStock';
                $stock_table = 'st_dir_material_stocks';
            }
            $unit = unit_by_id();
            $buyer = buyer_by_id();
            $items = [];

            foreach ($request->items as  $value) {
                $item_data = collect($value)->only([
                    'stock_qty','item_name', 'item_description', 'issue_qty', 'uom'
                ])->merge(['issue_id'=>$issueId, "stock_id" => $value['id'],'created_by' => auth()->user()->id])->all();
                $item_data['stock_type'] = $stock_type;
                $qty = $value['issue_qty'];
                $price = (float)$value['unit_price']??0;
                $item_data['item_price'] = number_format((float)($qty * $price), 2, '.', '');
                // dd($item_data);
                $dId = DB::table('st_dir_issue_details')->insertGetId($item_data);
                if(in_array($request->type, [1,2])){
                    // account journal
                    $default_coa = accountDefaultSettings();
                    $journalInfo = [];
                    $journalInfo['item_name'] = $value['item_name'];
                    $journalInfo['price'] = $item_data['item_price'];
                    // $journalInfo['debit_account_id'] = coa_info('102010301')->id??'';
                    $journalInfo['debit_account_id'] = $request->type == 1? $default_coa['cutting_acc_id'] : $default_coa['sewing_acc_id'];
                    $journalInfo['credit_account_id'] = $request->type == 1? $default_coa['fabrics_acc_id'] : $default_coa['ta_acc_id'];
                    $journalInfo['master_id'] = $issueId;
                    $journalInfo['details_id'] = $dId;
                    $journalInfo['name'] = 'Dir Issue';
                    $journalInfo['des'] = 'Direct Issue To Cutting';
                    $costCenter = $this->financeService->cost_center_by_unit_dept($request->unit_id, 65); // 65 = production department
                    if($costCenter == null){
                        $data['type'] = 'error';
                        $data['message'] = 'This Unit '.$unit[$request->unit_id]['hr_unit_name'].' and Department Production cost center not found, Please contract Finance/IT team';
                        return $data;
                    }
                    $journalInfo['costCenterId'] = $costCenter->id;
                    $journalInfo['company_id'] = $costCenter->company_id??0;
                    $journalInfo['item_details'] = [
                        [
                            'key' => 'Unit',
                            'value' => $unit[$request->unit_id]['hr_unit_name']
                        ],[
                            'key' => 'Buyer',
                            'value' => $buyer[$request->buyer_id]->b_name
                        ],[
                            'key' => 'Style No',
                            'value' => $request->style_no
                        ],[
                            'key' => 'Order No',
                            'value' => $request->order['order_code']??''
                        ],[
                            'key' => 'Item Category',
                            'value' => $request->type == 1?'Fabric':'Trims & Accessories'
                        ],[
                            'key' => 'Item Name',
                            'value' => $value['item_name']
                        ],[
                            'key' => 'Issue Qty',
                            'value' => $value['issue_qty'].' '.$value['uom']
                        ],[
                            'key' => 'Unit Price',
                            'value' => $value['unit_price']
                        ]
                    ];

                    if (isset($request->po) && count($request->po) > 0 && $request->po['po_no']) {
                        array_splice($journalInfo['item_details'], 5, 0, [[
                            'key' => 'PO No',
                            'value' => $request->po['po_no']??''
                        ]]);
                    }

                    $journal = $this->issueJournal($journalInfo);
                    if($journal['type'] == 'error'){
                        DB::rollback();
                        return $journal;
                    }
                }

                $items[] = $item_data;
            }
            /*if(count($items) > 0)
            {
                DB::table('st_dir_issue_details')->insert($items);
            }*/
            // update stock
            $stockIds = array_column($request->items, 'id');
            $getStock = DB::table($stock_table)->whereIn('id', $stockIds)->pluck('stock_qty', 'id');
            $stockUpdate = [];
            foreach ($request->items as  $value) {
                /*$stock = DB::table($stock_table)->where('id', $value['id'])->first();
                $stock_qty = $stock->stock_qty - $value['issue_qty'];*/
                $stockQty = $getStock[$value['id']]??'';
                if($stockQty == ''){
                    DB::rollback();
                    $data["message"] = $value['item_description']." Something wrong!, Please reload the page and try again";
                    return $data;
                }
                $stock_qty = $stockQty - $value['issue_qty'];
                if($stock_qty < 0){
                    DB::rollback();
                    $data["message"] = $value['item_description']." Stock not found!, Please reload the page and try again";
                    return $data;
                }
                $p = ['stock_qty' => $stock_qty];
                $stockUpdate[] = [
                    'data' => $p,
                    'keyval' => $value['id']
                ];
                // DB::table($stock_table)->where('id', $value['id'])->update(['stock_qty'=>$stock_qty]);
            }
            // bulk update
            if(count($stockUpdate) > 0){
                (new QueryExtra)
                ->table($stock_table)
                ->whereKey('id')
                ->bulkup($stockUpdate);
            }
            DB::commit();
            $data['type'] = 'success';
        } catch (\Exception $e) {
            DB::rollback();
            $data["message"] = $e->getMessage();
        }
        return $data;
    }

    public function getTypeWiseTypeTable($type)
    {
        if($type == 3){
            $stock_type = 'App\Models\StoreInventory\StoreDirectStationaryStock';
            $stock_table = 'st_dir_stationary_stock';
        }elseif($type == 4){
            $stock_type = 'App\Models\StoreInventory\StoreDirectMachinaryStock';
            $stock_table = 'st_dir_machinary_stock';
        }else{
            $stock_type = 'App\Models\StoreInventory\StoreDirectMatetialStock';
            $stock_table = 'st_dir_material_stocks';
        }
        return [
            'stock_type' => $stock_type,
            'stock_table' => $stock_table,
        ];
    }

    public function issueJournal($journalInfo)
    {
        $data['type'] = 'success';
        try {
            $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
            $exchangeRateId = $systemExchangeRates->id;
            $exchangeRate = $systemExchangeRates->rate;
            $total_amount = number_format($journalInfo['price'] * $exchangeRate, 2, '.', '');
            $json_details = $journalInfo['item_details'];
            $item_data = [];
            $json_data = (object)[
                'source_point' => $journalInfo['des'],
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => $journalInfo['master_id'],
                'subject_type' => 'st_dir_issue',
            ];
            array_push($item_data, [
                'cost_centre_id' => $journalInfo['costCenterId'],
                'chart_of_account_id' => $journalInfo['debit_account_id'],
                'debit' => $total_amount,
                'credit' => 0,
                'narration' => '',
                'type' => 'st_dir_issue_details',
                'source' => $journalInfo['details_id'],
            ]);

            array_push($item_data, [
                'cost_centre_id' => $journalInfo['costCenterId'],
                'chart_of_account_id' => $journalInfo['credit_account_id'],
                'debit' => 0,
                'credit' => $total_amount,
                'narration' => 'Item :: '.$journalInfo['item_name'],
                'type' => 'st_dir_issue_details',
                'source' => $journalInfo['details_id']
            ]);
            $result = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, $journalInfo['company_id'], $json_data);
            $data['message'] = 'Successfully journal created';
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function employees(Request $request)
    {
        $employees = DB::table('hr_as_basic_info')->select('as_id as id',DB::raw("CONCAT(associate_id,' | ',as_name) as name"))
        ->where('as_unit_id',$request->unit_id)
        ->get();
        return response()->json($employees);
    }
}
