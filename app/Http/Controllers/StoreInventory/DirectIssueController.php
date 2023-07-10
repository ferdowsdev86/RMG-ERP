<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Validator, DataTables, Str;

class DirectIssueController extends Controller
{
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
        $data = DB::table('st_dir_issue')->select('id', 'issue_no', 'requisition_no', 'issue_date', 'unit_id', 'buyer_id', 'style_no', 'created_by')->where('type', $type)->get();
        $issueTableModel = $this->getTypeWiseTypeTable($type);
        // dd($issueModel);
        $unit = unit_by_id();
        $buyer = buyer_by_id();
        $user = DB::table('users')->pluck('name', 'id');
        $getDetails = DB::table('st_dir_issue_details')->select('issue_id', 'item_name', 'issue_qty')->where('stock_type', $issueTableModel['stock_type'])->get()->groupBy('issue_id');
        $data = collect($data)->map(function($q)use($unit, $buyer, $user, $getDetails){
            $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'];
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
            $q->issue_by = $user[$q->created_by]??'';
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
                $action_buttons = '<a class="btn btn-sm btn-outline-primary open-modal" data-id="'.$data->id.'"><i class="fa fa-eye"></i></a>';
                return $action_buttons;

            })
            ->rawColumns(['unit_name', 'buyer_name', 'style_no', 'issue_no', 'issue_date', 'items', 'total_qty', 'issue_by', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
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
        if(isset($request->issue_id)){
            $data['issue_id'] = $request->issue_id;
        }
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
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            "type" => "required",
            "unit_id" => "required",
            "requisition_no" => "required",
            "po_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        $issue_no = $this->getIssueNo($request->unit_id);
        DB::beginTransaction();
        try {
            $issueId = DB::table('st_dir_issue')
                ->insertGetId([
                    'issue_no' => $issue_no,
                    'requisition_no' => $request->requisition_no,
                    'type' => $request->type,
                    'unit_id' => $request->unit_id,
                    'buyer_id' => $request->buyer_id??'',
                    'po_id' => $request->po_id??'',
                    'style_no' => $request->style_no??'',
                    'remarks' => $request->remarks,
                    'issue_date' => date('Y-m-d'),
                    'created_by' => auth()->user()->id,
                ]);
            $res = $this->issueDetails($request->items, $issueId, $request->type);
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
                $no = $date.'-'.$newNo;
            }else{
                $no = $date.'-'.$unitId.'0001';
            }
        }else{
            $no = $date.'-'.$unitId.'0001';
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
            $isseNo = (int)$isseNo + 1;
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
        $data['issue'] = DB::table('st_dir_issue')->select('st_dir_issue.id', 'st_dir_issue.issue_no', 'st_dir_issue.requisition_no', 'mr_purchase_order.po_no', 'st_dir_issue.issue_date', 'st_dir_issue.unit_id', 'st_dir_issue.buyer_id', 'st_dir_issue.style_no', 'st_dir_issue.created_by', 'st_dir_issue.remarks')
                            ->leftJoin('mr_purchase_order', 'mr_purchase_order.po_id', 'st_dir_issue.po_id')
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
        $query = DB::table('st_dir_material_stocks')
            ->select('id', 'category', 'hr_unit_id', 'uom', 'mr_buyer_id', 'item_name', 'mr_style_no', 'clr_name', 'size', 'art_name', 'stock_qty', 'mr_order_no', 'mr_po_no')
            ->where('mr_buyer_id', $buyer_id)
            ->where('hr_unit_id', $unit_id);
        if($request->type == 2){
            $query->where('category', [2,3]);
        }elseif($request->type == 1){
            $query->where('category', [1]);
        }
        $data = $query->get();

        if($request->stage == '1'){
            $data = collect($data)->pluck('mr_style_no')->unique()->values();
        }elseif($request->stage == '2'){
            $getItem = item_by_id();
            $data = collect($data)->where('mr_style_no', $request->style_no)
                ->filter(function ($item) use ($request, $getItem) {
                    $color = $item->clr_name != null?', Color: '.$item->clr_name:'';
                    $size = $item->size != null?', '.$item->size:'';
                    $art_name = $item->art_name != null?', Article/Code: '.$item->art_name:'';
                    $order_no = $item->mr_order_no != null?', Order No: '.$item->mr_order_no:'';
                    $po_no = $item->mr_po_no != null?', PO No: '.$item->mr_po_no:'';
                    $item->item_description = $item->item_name.$color.$size.$art_name.$order_no.$po_no;
                    $item->issue_qty = 0;
                    unset($item->clr_name, $item->category, $item->hr_unit_id, $item->mr_buyer_id, $item->mr_style_no, $item->mr_material_color_id, $item->size, $item->art_name);
                    if($request->search_item == ''){
                        return $item;
                    }
                    return false !== stristr(strtolower($item->item_name), strtolower($request->search_item));
                });
            $data = collect($data)->take(20);
        }
        return $data;
    }
    public function getGeneralItem($request)
    {
        $unit_id = $request->unit_id ?? "";
        return DB::table('st_dir_stationary_stock')
            ->select('id', 'category', 'hr_unit_id', 'uom', 'item_name', 'stock_qty', DB::raw("CONCAT_WS(' - ', category, item_name) as item_description"), DB::raw("0 as issue_qty"))
            ->where('hr_unit_id', $unit_id)
            ->where('item_name', 'LIKE', '%'.$request->search_item.'%')
            ->limit(20)
            ->get();

    }
    public function getMaintenanceItem($request)
    {
        $unit_id = $request->unit_id ?? "";
        return DB::table('st_dir_machinary_stock')
            ->select('id', 'category', 'hr_unit_id', 'uom', 'item_name', 'stock_qty', DB::raw("CONCAT_WS(' - ', category, item_name) as item_description"), DB::raw("0 as issue_qty"))
            ->where('category', $request->category)
            ->where('hr_unit_id', $unit_id)
            ->where('item_name', 'LIKE', '%'.$request->search_item.'%')
            ->limit(20)
            ->get();

    }
    public function issueDetails($m_items, $issueId, $type)
    {
        $data['type'] = 'error';
        try {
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
            $items = [];
            foreach ($m_items as  $value) {
                $item_data = collect($value)->only([
                    'stock_qty','item_name', 'item_description', 'issue_qty', 'uom'
                ])->merge(['issue_id'=>$issueId, "stock_id" => $value['id'],'created_by' => auth()->user()->id])->all();
                $item_data['stock_type'] = $stock_type;
                $items[] = $item_data;
            }
            if(count($items) > 0)
            {
                DB::table('st_dir_issue_details')->insert($items);
            }
            // update stock
            foreach ($m_items as  $value) {
                $stock = DB::table($stock_table)->where('id', $value['id'])->first();
                $stock_qty = $stock->stock_qty - $value['issue_qty'];
                if($stock_qty < 0){
                    $data["message"] = $value['item_description']." Stock not found!, Please reload the page and try again";
                    return $data;
                }
                DB::table($stock_table)->where('id', $stock->id)->update(['stock_qty'=>$stock_qty]);
            }
            $data['type'] = 'success';
        } catch (\Exception $e) {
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
}
