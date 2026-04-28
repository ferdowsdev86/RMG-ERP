<?php

namespace App\Http\Controllers\StoreInventory;

use App\User;
use Validator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\StoreInventory\StoreInventoryRequisitionDetails;
use App\Notifications\StoreInventory\InvRequisitionAlertNotification;
use App\Notifications\StoreInventory\InvRequisitionApprovalNotification;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Support\Arr;
use Barryvdh\DomPDF\Facade\Pdf;

class RequisitionController extends Controller
{
    public function index()
    {
        /*$data["requisition"] = StoreInventoryRequisition::orderBy(
            "id",
            "desc"
        )->get();*/
        $data["requisition"] = [];
        $data["units"] = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        return view("store_inventory.requisition_list", compact("data"));
    }

    public function deliveryStatusChange(Request $req){
        $rsp['sts'] = 'error';
        $req = $req->params;
        $qry = StoreInventoryRequisition::find($req['id']);
        if($qry->issue_qty > 0 && (int) $req['val'] === 0){
            $rsp['msg'] = 'This requisition already issued';
            return $rsp;
        }
        
        if((int) $req['val'] === 0){
            $qry->status = $req['val'];
        }

        $qry->delivery_status = $req['val'];        
        if($qry->save()){
            $rsp['msg'] = 'Delivery status successfully updated';
            $rsp['sts'] = 'success';
            return $rsp;
        }
        $rsp['msg'] = 'Unable to update delivery status!';
        return $rsp;
    }

    public function storeRequisitionList(Request $request)
    {
        $searchStyleId = collect();
        $searchOrderId = collect();
        $searchUserId = collect();
        $orderList = collect(order_by_id())->pluck('order_code', 'order_id');
        $buyerList = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $itemCat = item_category_by_id();
        $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $styleList = collect(style_by_id())->pluck('stl_no', 'stl_id');
        $getUser = DB::table('users')->pluck('name', 'id');

        if ($request->search) {
            $searchStyleId = DB::table('mr_style')
                ->where('stl_no', 'like', '%' . $request->search . '%')
                ->pluck('stl_id');

            $searchOrderId = DB::table('mr_order_entry')
                ->where('order_code', 'like', '%' . $request->search . '%')
                ->pluck('order_id');

            $searchUserId = DB::table('users')
                ->where('name', 'like', '%' . $request->search . '%')
                ->pluck('id');
        }
        $req_type = '';
        if($request->types == 1){
            $req_type = 0;
        } else if ($request->types == 2){
            $req_type = 1;
        }
        
        // Initial query to fetch the requisitions
        $query = DB::table('mbm_store_inventory.st_requisition as sr')
            ->select('sr.*', 
                DB::raw('MIN(s.created_at) as issue_date'),
                DB::raw('CASE WHEN sr.sewing_floor_id IS NOT NULL THEN f.hr_floor_name ELSE "-" END as floor_name')
            )
            ->leftJoin('mbm_store_inventory.st_issue as s', 'sr.id', '=', 's.requisition_id')
            ->leftJoin('hr_floor as f', 'sr.sewing_floor_id', 'f.hr_floor_id')
            ->groupBy('sr.id')
            ->orderBy('sr.id', 'desc')
            ->whereIn('sr.unit_id', auth()->user()->unit_permissions())
            ->when((!empty($req_type) && empty($request->is_foc)), function ($q) use ($req_type) {
                return $q->where('sr.req_type', $req_type)->where('sr.requisition_type', '!=', 5);
            })
            ->when((!empty($request->is_foc) && $request->is_foc == 'true'), function ($q){
                return $q->where('sr.requisition_type', 5);
            })
            ->when($request->filled('search'), function ($q) use ($request, $searchStyleId, $searchOrderId, $searchUserId) {
                if ($searchStyleId->isNotEmpty()) {
                    $q->whereIn('sr.style_id', $searchStyleId);
                } else if ($searchOrderId->isNotEmpty()) {
                    $q->whereIn('sr.order_id', $searchOrderId);
                } else if ($searchUserId->isNotEmpty()) {
                    $q->whereIn('sr.created_by', $searchUserId);
                } else {
                    $q->where('sr.requisition_no', 'like', '%' . $request->search . '%');
                }
            })
            ->when($request->filled('range'), function ($q) use ($request) {
                $range = json_decode($request->range, true);
                // dd($range);
                if ($range && isset($range['from']) && isset($range['to']) && !empty($range['from']) && !empty($range['to'])) {
                    $q->whereBetween('sr.requisition_date', [$range['from'], $range['to']]);
                }
            })
            ->when($request->filled('filter'), function ($q) use ($request, $orderList, $buyerList, $styleList, $getUser) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'requisition_no':
                                    $q->where('sr.requisition_no', $value);
                                    break;
                                case 'stl_no':
                                    $filteredStyleIds = $styleList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('sr.style_id', $filteredStyleIds);
                                    break;
                                case 'order_code':
                                    $filteredOrderIds = $orderList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('sr.order_id', $filteredOrderIds);
                                    break;
                                case 'buyer_name':
                                    $filteredBuyerIds = $buyerList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('sr.buyer_id', $filteredBuyerIds);
                                    break;
                                case 'unit_name':
                                    $q->where('sr.unit_id', $value);
                                    break;
                                case 'item':
                                    $q->where('sr.item_type', $value);
                                    break;
                                case 'requisition_category':
                                    if($value == 4){
                                        $q->where('sr.requisition_type', 4);
                                    }elseif($value == 3){
                                        $q->where('sr.requisition_type', 3);
                                    }elseif($value == 2){
                                        $q->where('sr.requisition_type', 2);
                                    }
                                    break;
                                case 'req_status':
                                    if($value == 1){
                                        $q->where('sr.status', 0);
                                    }elseif($value == 2){
                                        $q->where('sr.status', "!=", 0);
                                    }
                                    break;
                                case 'delivery_status':
                                    if($value == 1){
                                        $q->where('sr.delivery_status', 1);
                                    }elseif($value == 2){
                                        $q->where('sr.delivery_status', 2);
                                    }else{
                                        $q->whereIn('sr.delivery_status', '!=', [1,2]);
                                    }
                                    break;
                                case 'creator_name':
                                    $filteredBuyerIds = $getUser->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('sr.created_by', $filteredBuyerIds);
                                        break;
                                case 'floor_name':
                                    $q->where('f.hr_floor_name', 'like', "%{$value}%");
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });
            if($request->export == 'excel'){
                $filename = 'Requisition-list.xlsx';
                $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($orderList, $buyerList, $itemCat, $unitList, $styleList, $getUser) {
                    $delivery_status = 'Pending';
                    if ($row->delivery_status == '1'){
                        $delivery_status = 'Completed';
                    } else if ($row->delivery_status == '2'){
                        $delivery_status = 'Partial';
                    }
                    return [
                        'Req. No' => $row->requisition_no,
                        'Item' => $row->item_type == 1 ? 'Fabric' : 'Accessories',
                        'Unit' => $unitList[$row->unit_id] ?? '',
                        'Style' => $styleList[$row->style_id] ?? null,
                        'Order' => $orderList[$row->order_id] ?? null,
                        'Buyer' => $buyerList[$row->buyer_id] ?? '',
                        'Category' => $itemCat[$row->item_type]->mcat_name ?? '',
                        'Qty' => $row->requisition_qty,
                        'Req. Date' => $row->requisition_date,
                        'Created By' => $getUser[$row->created_by] ?? '',
                        'Review Status' => $row->status == 0 ? 'Pending' : 'Approved',
                        'Delivery Status' => $delivery_status
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];
                return response()->json(['download' => config('app.url').'/'.$fileName]);
            }
        // Pagination handling
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);

        // Extract order_ids and style_ids from the results
        $orderIds = collect($results->items())->pluck('order_id')->unique();
        $stlIds = collect($results->items())->pluck('style_id')->unique();

        // Fetch order codes and style numbers
        $getOrder = [];
        $getStyle = [];
        if (count($orderIds) > 0) {
            $getOrder = DB::table('mr_order_entry')->whereIn('order_id', $orderIds)->pluck('order_code', 'order_id');
        }
        if (count($stlIds) > 0) {
            $getStyle = DB::table('mr_style')->whereIn('stl_id', $stlIds)->pluck('stl_no', 'stl_id');
        }

        // Fetch unit details
        $buyer = buyer_by_id();
        $users = DB::table("users")->pluck('name','id');
        $reqIds = collect($results->items())->pluck('id')->unique();
        $requistionAppConsumption = [];
        if(count($reqIds) > 0) {
            $requistionAppConsumption = DB::table('mbm_store_inventory.st_requisition_details')
                ->select('requisition_id', DB::raw("AVG(approved_consumption) as consumption"))
                ->whereIn('requisition_id', $reqIds)
                ->where('approved_consumption', '>', 0)
                ->groupBy('requisition_id')
                ->pluck('consumption', 'requisition_id');
        }
        
        // dd($requistionAppConsumption);
        // Transform the results to include additional details
        $results->getCollection()->transform(function ($q) use ($unitList, $getOrder, $getStyle, $buyer, $itemCat, $users, $requistionAppConsumption) {
            $q->item = $q->item_type == 1 ? 'Fabric' : 'Accessories';
            $q->order_code = $getOrder[$q->order_id] ?? null;
            $q->stl_no = $getStyle[$q->style_id] ?? null;
            $q->unit_name = $unitList[$q->unit_id] ?? '';
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname ?? '';
            $q->item_category = $itemCat[$q->item_type]->mcat_name ?? '';
            $q->item_type = $q->item_type;
            $q->creator_name = isset($users[$q->created_by]) ? $users[$q->created_by] : "";
            $q->approved_consumption = round($requistionAppConsumption[$q->id]??null, 2);
            return $q;
        });

        return new QueryBuilderBaseDataTableCollection($results);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $data["buyerList"] = DB::table("mr_buyer")
            ->select("b_id", "b_shortname")
            ->get();
        $data["uomList"] = DB::table("uom")
            ->select("id", "measurement_name", "measurement_short_name")
            ->get();
        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', [1,2,3,8])
            ->get();
        return view("store_inventory.requisition_create", compact("data"));
    }

    public function filterData(Request $request)
    {
        //
        $buyer_id = $request->buyer_id ?? "";
        $style_id = $request->style_id ?? "";
        $order_id = $request->order_id ?? "";
        $search_po = $request->search ?? "";
        $data = (object)[];
        if(!isset($request->unit_id) || $request->unit_id == ''){
            return response()->json($data);
        }
        $data->po_list = DB::table("mr_purchase_order as po")
                ->leftJoin("mr_order_entry as o", "po.mr_order_entry_order_id","o.order_id")
                ->leftJoin("mr_buyer as b", "o.mr_buyer_b_id","b.b_id")
                ->leftJoin("mr_style as s", "o.mr_style_stl_id","s.stl_id")
                ->select("po.po_no", "po.po_id", "b.b_shortname", "o.mr_buyer_b_id as buyer_id", "o.mr_style_stl_id as stl_id", "s.stl_no", "po.mr_order_entry_order_id as order_id", "o.order_code")
                ->where('o.unit_id', $request->unit_id)
                ->when($buyer_id,function($q) use ($buyer_id){
                    $q->where("o.mr_buyer_b_id", $buyer_id);
                })
                ->when($style_id,function($q) use ($style_id){
                    $q->where("o.mr_style_stl_id", $style_id);
                })
                ->when($order_id,function($q) use ($order_id){
                    $q->where("po.mr_order_entry_order_id", $order_id);
                })
                ->when($search_po,function($q) use ($search_po){
                    $q->where("po.po_no", "like", "%" . $search_po . "%");
                })
                ->groupBy('po.po_no')
                // ->distinct()
                ->get();
        if ($request->stage == 1 && $request->buyer_id) {
            $data->style_list = DB::table("mr_style")
                ->select("stl_id", "stl_no")
                ->where("mr_buyer_b_id", $request->buyer_id)
                ->get();
        }
        if ($request->stage == 2 && $request->style_id) {
            $data->order_list = DB::table("mr_order_entry")
                ->select("order_id", "order_code")
                ->where("mr_style_stl_id", $request->style_id)
                ->where('unit_id', $request->unit_id)
                ->get();
        }

        return response()->json($data);
    }

    public function orderStockItemList(Request $request)
    {
        $data['type'] = 'error';
        try {
            $order_id = $request->order_id;
            $query = DB::table("mbm_store_inventory.st_stocks as sto")
            ->leftJoin("mr_cat_item as item", "sto.item_id", "item.id")
            ->leftJoin('mr_material_color as c', 'sto.clr_id', 'c.clr_id')
            ->leftJoin('mr_supplier_shades as s', 'sto.shade_id', 's.id')
            ->leftJoin('mr_thread_brand as b', 'sto.thread_brand', 'b.id')
            ->leftJoin('mr_tex_count as tx', 'sto.tex_id', 'tx.id')
            ->leftJoin('mr_tape_color as t', 'sto.tape_id', 't.id')
            ->leftJoin('mr_product_size as si', 'sto.size_id', 'si.id')
            ->select('sto.*','item.item_name','c.clr_name','t.tape_color','s.shade_name','tx.tex_name','tx.length','si.mr_product_pallete_name as size_name',
            DB::raw('null as total_issue_qty'))
            ->where('sto.order_id',$order_id);
            if($request->type == 1)
            {
                $query->where('item.mcat_id',1);
            }else{
                $query->where('item.mcat_id','<>',1);
            }
            $query = $query->get();
            $po = DB::table('mr_purchase_order')->where('po_id', $request->po_id)->first();
            $items = collect([]);
            if(!$query->isEmpty())
            {
                $items = collect($query)->groupBy('item_id')->map(function($q) use ($order_id, $po){
                    $item = (object)[];
                    $item->item_id = collect($q)->first()->item_id;
                    $item->item_name = collect($q)->first()->item_name;
                    $item->item_type = collect($q)->first()->item_type;
                    $item->acc_type = collect($q)->first()->acc_type;
                    $item->depends_on = collect($q)->first()->depends_on;
                    if($item->item_type == 1)
                    {
                        $item->colors = collect($q)->map(function($c) use ($order_id,$po){
                                $issue_data = DB::table("mbm_store_inventory.st_requisition_details as std")
                                ->leftJoin('mbm_store_inventory.st_requisition as sr','std.requisition_id','sr.id')
                                ->where([['sr.order_id',$order_id],['std.item_id',$c->id],['std.clr_id',$c->clr_id],['sr.delivery_status',1]])
                                ->sum('std.qty');
                            $c->po_qty = $po->po_qty??null;
                            $c->total_issue_qty = $issue_data ?? 0;
                            return $c;
                        });
                    }else{
                        if($item->acc_type == 1)
                        {
                            $item->colors =  collect($q)->map(function($c) use ($order_id){
                                if ($c->item_name == 'Thread' || $c->item_name == 'D-core') {
                                    $c->label_name = $c->clr_name . ' | ' . $c->shade_name . ' | ' . $c->tex_name . ' | ' . $c->qty;
                                } else if ($c->item_name == 'Zipper' || $c->item_name == 'Hidden Zipper' || $c->item_name == 'Drawcord' || $c->item_name == 'Draw Cord') {
                                    $c->label_name = $c->clr_name . ' | ' . $c->tape_color . ' | ' . $c->size_length . ' | ' . $c->qty;
                                } else {
                                    $c->label_name = $c->clr_name . ' | ' . $c->size_name. ' | ' . $c->length. ' | ' . $c->qty ;
                                }
                                $issue_data = DB::table("mbm_store_inventory.st_requisition_details as std")
                                ->leftJoin('mbm_store_inventory.st_requisition as sr','std.requisition_id','sr.id')
                                ->where([['sr.order_id',$order_id],['std.item_id',$c->item_id],['std.clr_id',$c->clr_id],
                                ['std.tape_id',$c->tape_id], ['std.size_length',$c->size_length],['sr.delivery_status',1]])
                                ->sum('std.qty');
                                $c->total_issue_qty = $issue_data ?? 0;
                                return $c;
                            })->values();

                        }
                    }
                    return $item;
                })->values();
            }

            $data['items'] = $items;
            $data['type'] = 'success';

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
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
        $data["type"] = "error";

        $validator = Validator::make($request->all(), [
            "unit_id" => "required",
            "buyer_id" => "required",
            "style_id" => "required",
            "order_id" => "required",
            "po_id" => "required",
            "type" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);

        DB::beginTransaction();
        try {

            $po_no = DB::table('mr_purchase_order')->where('po_id',$request->po_id)->value('po_no');
            $requisition = StoreInventoryRequisition::create(collect($request->all())->only(['po_id','style_id',
            'order_id','unit_id', 'buyer_id','remarks'])->merge([
                'po_no' => $po_no,
                'requisition_no' => $requisition_no,
                'requisition_date' => date('Y-m-d'),
                'item_type' => $request->type,
                'requisition_type' => $request->requisition_type == true ? 1 : 2,
                'created_by' => auth()->user()->id,
                'status' => 0,
                'delivery_status' => 0,
            ])->all());

            if ($requisition) {
                $items = [];
                foreach ($request->items as  $value) {
                    $items[] = collect($value)->only([
                        'item_id','uom_id','clr_id','garment_qty','unit_consumption','total_issue_qty','available_qty',
                        'approved_consumption','cutting_percentage','final_require_qty',
                        'size_id','tape_id','size_length','remarks','brand_id','shade_id','tex_id','depend_type',
                    ])->except('color_list')->merge(['requisition_id'=>$requisition->id, "total_require_qty" => $value['require_qty'],
                    'qty'=>$value['requisition_qty'],'created_by' => auth()->user()->id,'created_at' => date('Y-m-d')])->all();
                }
                if(count($items) > 0)
                {
                    StoreInventoryRequisitionDetails::insert($items);
                }

                $getProcess = StoreInventoryRequisition::getProcess();

                if (
                    $getProcess != null &&
                    count($getProcess->active_process) > 0
                ) {
                    $firstStage = $getProcess->active_process[0];
                    $mail_notification_data["subject"] =
                        "Requisition Approval Notification - " .
                        $requisition_no;
                    $mail_notification_data["notifiable_type"] =
                        "requisition_approval";
                    $mail_notification_data["requisition_no"] = $requisition_no;
                    $mail_notification_data["btn_link"] = url(
                        "store_inventory/requisition-approval-list"
                    );
                    $mail_notification_data["email_body"] =
                        'This is to inform you that a new Requisition <b>"' .
                        $requisition_no .
                        '"</b> is pending for approval process. Please kindly click the below button to complete the approval process.';
                    $users = User::permission($firstStage->permission)->get();
                    if (!$users->isEmpty()) {
                        foreach ($users as $user) {
                            $user->notify(
                                (new InvRequisitionApprovalNotification(
                                    $mail_notification_data
                                ))->delay(now()->addSeconds(2))
                            );
                        }
                    }
                }
                $data["url"] = url("store_inventory/requisition/requisition-operation");
                $data["type"] = "success";
                $data["message"] = "Data Saved Successfully";
            } else {
                $data["message"] = "Failed to save data";
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response | \Illuminate\Contracts\View\Factory | \Illuminate\View\View
     */
    public function show($id)
    {
        // $start_time = microtime(true);
        try {
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $department = department_by_id();
            $articles = article_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();

            $requisition = StoreInventoryRequisition::with('details')->findOrFail($id);
            // dd($requisition);
            $requisition->requisition_category = requisition_category_by_type($requisition->requisition_type);
            if($requisition->item_type == 1){
                $requisition->requisition_item = 'Fabric';
            }elseif($requisition->item_type == 2){
                $requisition->requisition_item = 'Accessories';
            }else{
                $requisition->requisition_item = 'Both';
            }

            $requisitionDetailIds = collect($requisition['details'])->pluck('id')->unique();
            $getIssueQuery = DB::table('mbm_store_inventory.st_issue_details as sid')
                ->leftJoin('mbm_store_inventory.st_issue as si', 'si.id', 'sid.issue_id')
                ->select('sid.requisition_details_id as details_id', DB::raw('SUM(sid.stock+sid.qty) as issue_qty'), 'si.created_by', 'si.employee_id', 'si.issue_date')
                ->whereIn('sid.requisition_details_id', $requisitionDetailIds)
                ->groupBy('sid.requisition_details_id')
                ->get();

            $issuedBy = null_clean_array($getIssueQuery->pluck('created_by')->unique()->filter()->toArray());
            $receivedBy = null_clean_array($getIssueQuery->pluck('employee_id')->unique()->filter()->toArray());
            $requisition->issue_date = $getIssueQuery->count() > 0 ? $getIssueQuery->first()->issue_date : '-';

            $getIssue = $getIssueQuery->pluck('issue_qty', 'details_id');


            /*$unit_id_get= DB::table("mr_order_entry as me")->select(
                "me.*")
                ->where('order_id',$requisition->order_id)
            ->first();*/

            $po_get= [];

            $style_get= DB::table("mr_style as ms")->select(
                "ms.stl_no")
            ->where('stl_id',$requisition->style_id)
            ->first();

            $buyer_get= DB::table("mr_buyer as mb")->select(
                "mb.b_shortname")
            ->where('b_id',$requisition->buyer_id)
            ->first();
            // $start_time = microtime(true);

            // $issuedBy = null_clean_array($requisition->pluck('issue_requisition_id')->unique()->filter()->toArray());
            $createdBy = null_clean_array($requisition->pluck('created_by')->unique()->filter()->toArray());
            $approvedBy = null_clean_array($requisition->pluck('approve_by')->unique()->filter()->toArray());
            $userIds = array_merge($issuedBy, $receivedBy, $createdBy, $approvedBy);
            // unset($issuedBy);
            unset($createdBy);
            unset($approvedBy);
            $user = DB::table("users as u")
                ->select(
                    "u.id as id",
                    "u.name as name",
                )
                ->whereIn('u.id', $userIds)
                ->get();
                $user =collect($user);
                // $execution_time = microtime(true) - $start_time; dd("Execution Time: " . $execution_time . " seconds");
                // $requisition->issued_by=$user->where('issue_requisition_id', $id)->first();
                $requisition->created_by=$user->where('id', $requisition->created_by)->first();
                $requisition->approve_by=$user->where('id', $requisition->approve_by)->first();
                $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_name']??'';
                $requisition->unit_logo = $unit[$requisition->unit_id]['hr_unit_logo']??'';
                $requisition->unit_address = $unit[$requisition->unit_id]['hr_unit_address']??'';
                $requisition->unit_telephone = $unit[$requisition->unit_id]['hr_unit_telephone']??'';
                $requisition->po_no = $po_get->po_no??'';
                $requisition->style_no = $style_get->stl_no??'';
                $requisition->buyer_name = $buyer_get->b_shortname??'';
                $requisition->order_code = DB::table('mr_order_entry')->where('order_id', $requisition->order_id)->pluck('order_code')->first()??'';
                if ($requisition->ref_order_id != null && $requisition->ref_order_id != $requisition->order_id) {
                    $requisition->ref_order_code = DB::table('mr_order_entry')->where('order_id', $requisition->ref_order_id)->pluck('order_code')->first()??'';
                } else {
                    $requisition->ref_order_code = '';
                }

                // $requisition->department_name = $department[$requisition->department_id]['hr_department_name']??'';

            $user = $user->keyBy('id');
            $receivedBy = '';
            $issuedBy = '';
            $requisition->details = collect($requisition->details)->map(function ($q) use ($user, $uom,$item,$color,$articles, $shades, $texs, $tapes, $sizes, $getIssue, &$receivedBy, &$issuedBy) {
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';

                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->color_name = $color[$q->clr_id]->clr_name??'';
                $clr_name = '';
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $color[$q->clr_id]->clr_name??'';
                    $clrAdd = $color[$q->clr_id]->clr_addt_name??'';
                    $clr_name = '#Color-'.$clr.' | '.$clrAdd;
                }
                $q->clr_name = $clr_name;
                $q->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uom[$q->uom_id]->measurement_name:'';
                // $art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->shade_name = $q->shade_id !=null?', #shade-'.$shades[$q->shade_id]->shade_name:'';
                $q->tex_name = $q->tex_id !=null?', #tex-'.$texs[$q->tex_id]->tex_name:'';
                $q->tape_name = $q->tape_id !=null?', #tape-'.$tapes[$q->tape_id]->tape_color:'';
                $q->size_name = $q->size_id !=null?', #size-'.$sizes[$q->size_id]->mr_product_pallete_name:'';
                $q->size_length_size = $q->size_length;
                $q->size_length = $q->size_length !=null?', #Length-'.$q->size_length:'';
                $q->description = $q->clr_name.$q->size_name.$q->tape_name.$q->size_length.$q->shade_name.$q->tex_name;
                $q->description = ltrim($q->description, ', #');
                $q->issue_qty = $q->total_issue_qty;
                $q->received_by = isset($user[$q->employee_id]) && isset($user[$q->employee_id]->name) ? $user[$q->employee_id]->name : '';
                if (strlen($receivedBy) == 0 && strlen($q->received_by) > 0) {
                    $receivedBy = $q->received_by;
                }
                $q->issued_by = isset($user[$q->updated_by]) && isset($user[$q->updated_by]->name) ? $user[$q->updated_by]->name : '';
                if ($q->issue_qty > 0 && strlen($issuedBy) == 0 && strlen($q->issued_by) > 0) {
                    $issuedBy = $q->issued_by;
                }

                return $q;
            });

            $requisition->received_by = $receivedBy;
            $requisition->issued_by = $issuedBy;
            $requisition->total_require_qty = round(collect($requisition->details)->sum('total_require_qty'), 2)??0;
            $requisition->total_approved_qty = round(collect($requisition->details)->sum('qty'), 2)??0;
            $requisition->total_issue_qty = round(collect($requisition->details)->sum('issue_qty'), 2)??0;
            $requisition->item_name = collect($requisition->details)->pluck('item_name')->unique()->implode(',') ?? '';


            // dd($requisition->toArray());
            // $execution_time = microtime(true) - $start_time; dd("Execution Time: " . $execution_time . " seconds");
            return view("store_inventory.requisition_view", compact("requisition"));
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
        $data["type"] = "error";
        DB::beginTransaction();
        try {
            $requisition = StoreInventoryRequisition::findOrFail($id);
            if ($requisition->status > 0) {
                $data["message"] =
                    "Requisition cannot be deleted because this Requisition is processed";
                return response($data);
            }
            $detailsId = [];
            foreach ($requisition->details as $key => $details) {
                $detailsId[] = $details->id;
            }

            // details delete
            if (count($detailsId) > 0) {
                StoreInventoryRequisitionDetails::whereIn(
                    "id",
                    $detailsId
                )->delete();
            }
            // requisition delete
            $requisition->delete();
            DB::commit();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
    public function approvalList()
    {
        /*$getRequisition = StoreInventoryRequisition::with(['details'])
            ->where('status', 0)
            ->whereIn('unit_id', auth()->user()->unit_permissions())
            ->orderBy('id', 'desc')->get();
        $orderIds = collect($getRequisition)->pluck('order_id')->unique();
        $stlIds = collect($getRequisition)->pluck('style_id')->unique();
        $getStyle = [];
        $getOrder = [];
        if(count($orderIds) > 0){
            $getOrder = DB::table('mr_order_entry')->whereIn('order_id', $orderIds)->pluck('order_code','order_id');
        }
        if(count($stlIds) > 0){
            $getStyle = DB::table('mr_style')->whereIn('stl_id', $stlIds)->pluck('stl_no', 'stl_id');
        }

        $getUnit = unit_by_id();
        $getRequisition = collect($getRequisition)->map(function($q)use($getUnit, $getOrder, $getStyle){
            $q->item = $q->item_type== 1?'Fabric':'Accessories';
            $q->order_code = $getOrder[$q->order_id]??null;
            $q->stl_no = $getStyle[$q->style_id]??null;
            $q->unit_name = $getUnit[$q->unit_id]['hr_unit_short_name']??null;
            return $q;
        });*/
        $getRequisition = [];
        return view("store_inventory.approval-list", compact("getRequisition"));
    }

    public function approvedListdata(Request $request)
    {
        $query = DB::table('mbm_store_inventory.st_requisition as sr')
            ->leftJoin('mr_style as ms', 'ms.stl_id', '=', 'sr.style_id')
            ->leftJoin('mr_order_entry as mo', 'mo.order_id', '=', 'sr.order_id')
            ->leftJoin('mbm_os.os_orders as oso', 'oso.id', '=', 'sr.os_order_id')
            ->select(
                'sr.*',
                'ms.stl_no',
                'mo.order_code',
                'oso.os_order_code',
                'oso.style as os_stl_no'
            )
            ->where('sr.status', 1)
            ->whereIn('sr.unit_id', auth()->user()->unit_permissions())
            ->orderByDesc('sr.id');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('sr.requisition_no', 'like', "%$search%")
                    ->orWhere('ms.stl_no', 'like', "%$search%")
                    ->orWhere('mo.order_code', 'like', "%$search%")
                    ->orWhere('oso.os_order_code', 'like', "%$search%");
            });
        }

        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All'
            ? $query->get()
            : $query->paginate($perPage);

        $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');

        if ($perPage !== 'All') {
            $results->getCollection()->transform(function ($q) use ($unitList) {
                $q->item = $q->item_type == 1 ? 'Fabric' : 'Accessories';
                $q->unit_name = $unitList[$q->unit_id] ?? '';
                return $q;
            });
        }

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function approvedListdataOld(Request $request)
    {
        $searchStyleId = collect();
        $searchOrderId = collect();
        $searchOsOrderId = collect();

        if ($request->search) {
            $searchStyleId = DB::table('mr_style')
                ->where('stl_no', 'like', '%' . $request->search . '%')
                ->pluck('stl_id');

            $searchOrderId = DB::table('mr_order_entry')
                ->where('order_code', 'like', '%' . $request->search . '%')
                ->pluck('order_id');

            $searchOsOrderId = DB::table('mbm_os.os_orders')
                ->where('os_order_code', 'like', '%' . $request->search . '%')
                ->pluck('id');
        }

        // Initial query to fetch the requisitions
        $query = DB::table('mbm_store_inventory.st_requisition as sr')
            ->select('sr.*')
            ->orderBy('sr.id', 'desc')
            ->where('sr.status', 1)
            ->whereIn('sr.unit_id', auth()->user()->unit_permissions())
            ->when($request->filled('search'), function ($q) use ($request, $searchStyleId, $searchOrderId,$searchOsOrderId) {
                if ($searchStyleId->isNotEmpty()) {
                    $q->whereIn('sr.style_id', $searchStyleId);
                } else if ($searchOsOrderId->isNotEmpty()) {
                    $q->whereIn('sr.os_order_id', $searchOsOrderId);
                } else if ($searchOrderId->isNotEmpty()) {
                    $q->whereIn('sr.order_id', $searchOrderId);
                } else {
                    $q->where('sr.requisition_no', 'like', '%' . $request->search . '%');
                }
            });

        // Pagination handling
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);

        // Extract order_ids and style_ids from the results
        $orderIds = collect($results->items())->pluck('order_id')->unique();
        $osOrderIds = collect($results->items())->pluck('os_order_id')->unique();
        $stlIds = collect($results->items())->pluck('style_id')->unique();

        // Fetch order codes and style numbers
        $getOrder = [];
        $getOsOrder = [];
        $getStyle = [];
        if (count($orderIds) > 0) {
            $getOrder = DB::table('mr_order_entry')->whereIn('order_id', $orderIds)->pluck('order_code', 'order_id');
        }
        if (count($osOrderIds) > 0) {
            $getOsOrder = DB::table('mbm_os.os_orders')->whereIn('id', $osOrderIds)->select('os_order_code', 'id','style')->get()->keyBy('id');
        }
        if (count($stlIds) > 0) {
            $getStyle = DB::table('mr_style')->whereIn('stl_id', $stlIds)->pluck('stl_no', 'stl_id');
        }

        // Fetch unit details
        $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');

        // Transform the results to include additional details
        $results->getCollection()->transform(function ($q) use ($unitList, $getOrder, $getStyle,$getOsOrder) {
            $q->item = $q->item_type == 1 ? 'Fabric' : 'Accessories';
            $q->order_code = $getOrder[$q->order_id] ?? null;
            $q->os_order_code = $getOsOrder[$q->os_order_id]->os_order_code ?? null;
            $q->stl_no = $getStyle[$q->style_id] ?? null;
            $q->os_stl_no = $getOsOrder[$q->os_order_id]->style ?? null;
            $q->unit_name = $unitList[$q->unit_id] ?? '';
            return $q;
        });

        // dd($results->toArray());

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function approvalListdata(Request $request)
    {
        $searchStyleId = collect();
        $searchOrderId = collect();
        $searchOsOrderId = collect();
        $status = $request->status ?? 1;

        if ($request->search) {
            $searchStyleId = DB::table('mr_style')
                ->where('stl_no', 'like', '%' . $request->search . '%')
                ->pluck('stl_id');

            $searchOrderId = DB::table('mr_order_entry')
                ->where('order_code', 'like', '%' . $request->search . '%')
                ->pluck('order_id');

                  $searchOsOrderId = DB::table('mbm_os.os_orders')
                ->where('os_order_code', 'like', '%' . $request->search . '%')
                ->pluck('id');
        }

        // Initial query to fetch the requisitions
        // $query = DB::table('mbm_store_inventory.st_requisition as sr')
        //     ->select('sr.*')
        //     ->orderBy('sr.id', 'desc')
        //     ->where('sr.status', 0)
        //     ->whereIn('sr.unit_id', auth()->user()->unit_permissions())
        //     ->when($request->filled('search'), function ($q) use ($request, $searchStyleId, $searchOrderId,$searchOsOrderId) {
        //         if ($searchStyleId->isNotEmpty()) {
        //             $q->whereIn('sr.style_id', $searchStyleId);
        //         } else if ($searchOsOrderId->isNotEmpty()) {
        //             $q->whereIn('sr.os_order_id', $searchOsOrderId);
        //         } else if ($searchOrderId->isNotEmpty()) {
        //             $q->whereIn('sr.order_id', $searchOrderId);
        //         } else {
        //             $q->where('sr.requisition_no', 'like', '%' . $request->search . '%');
        //         }
        //     });

        $query = DB::table('mbm_store_inventory.st_requisition as sr')
        ->select(
            'sr.*',
            'srd.item_id',
            'mci.item_name'
        )
        ->distinct('sr.id')
        ->join('mbm_store_inventory.st_requisition_details as srd', 'srd.requisition_id', '=', 'sr.id')
        ->join('mr_cat_item as mci', 'mci.id', '=', 'srd.item_id')
        ->where('sr.status', 0)
        ->whereIn('sr.unit_id', auth()->user()->unit_permissions())
        ->orderBy('sr.id', 'desc')
        ->when($request->filled('search'), function ($q) use ($request, $searchStyleId, $searchOrderId, $searchOsOrderId) {
            if ($searchStyleId->isNotEmpty()) {
                $q->whereIn('sr.style_id', $searchStyleId);
            } elseif ($searchOsOrderId->isNotEmpty()) {
                $q->whereIn('sr.os_order_id', $searchOsOrderId);
            } elseif ($searchOrderId->isNotEmpty()) {
                $q->whereIn('sr.order_id', $searchOrderId);
            } else {
                $q->where(function ($sub) use ($request) {
                    $sub->where('sr.requisition_no', 'like', '%' . $request->search . '%')
                        ->orWhere('mci.item_name', 'like', '%' . $request->search . '%');
                });
            }
        });


        // Pagination handling
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);

        // Extract order_ids and style_ids from the results
        $orderIds = collect($results->items())->pluck('order_id')->unique();
          $osOrderIds = collect($results->items())->pluck('os_order_id')->unique();
        $stlIds = collect($results->items())->pluck('style_id')->unique();

        // Fetch order codes and style numbers
        $getOrder = [];
         $getOsOrder = [];
        $getStyle = [];
        if (count($orderIds) > 0) {
            $getOrder = DB::table('mr_order_entry')->whereIn('order_id', $orderIds)->pluck('order_code', 'order_id');
        }
        if (count($osOrderIds) > 0) {
            $getOsOrder = DB::table('mbm_os.os_orders')->whereIn('id', $osOrderIds)->select('os_order_code', 'id','style')->get()->keyBy('id');
        }
        if (count($stlIds) > 0) {
            $getStyle = DB::table('mr_style')->whereIn('stl_id', $stlIds)->pluck('stl_no', 'stl_id');
        }

        // Fetch unit details
        $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');

        // Transform the results to include additional details
        $results->getCollection()->transform(function ($q) use ($unitList, $getOrder, $getStyle,$getOsOrder) {
            $q->item = $q->item_type == 1 ? 'Fabric' : 'Accessories';
            $q->order_code = $getOrder[$q->order_id] ?? null;
             $q->os_order_code = $getOsOrder[$q->os_order_id]->os_order_code ?? null;
            $q->stl_no = $getStyle[$q->style_id] ?? null;
            $q->os_stl_no = $getOsOrder[$q->os_order_id]->style ?? null;
            $q->unit_name = $unitList[$q->unit_id] ?? '';
            return $q;
        });

        // dd($results->toArray());

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function approvedList()
    {

        $data = [];
        $query = StoreInventoryRequisition::with(['details'])->where("status", 1);
        if (
            !auth()
                ->user()
                ->hasRole("Super Admin")
        ) {
            $query->where("approve_by", auth()->user()->id);
        }
        $getRequisition = $query->orderBy("id", "desc")->get();

        $data["items"] = $getRequisition ?? null;
        $data["approvedList"] = true;

        // dd($data);

        return view("store_inventory.approved-list", compact("data"));
    }

    public function approval($id)
    {
        $data["type"] = "error";
        try {
            $requisition = StoreInventoryRequisition::findOrFail($id);
            $requisition->update([
                "status" => 1,
                "approve_by" => auth()->user()->id,
            ]);

            if ($requisition->status == 1) {
                //Store Man Notification
                $mail_notification_data["subject"] =
                    "Requisition For Deliver - " . $requisition->requisition_no;
                $mail_notification_data["notifiable_type"] =
                    "requisition_approval";
                $mail_notification_data["requisition_no"] =
                    $requisition->requisition_no;
                $mail_notification_data["btn_link"] = url("store_inventory/requisition-approval-list");
                $mail_notification_data["email_body"] =
                    'This is to inform you that a new Requisition <b>"' .
                    $requisition->requisition_no .
                    '"</b> has been approved for deliver. Click the below button to deliver it.';
                $users = User::permission("Manage Store Inventory")->get();

                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        $user->notify(
                            (new InvRequisitionApprovalNotification(
                                $mail_notification_data
                            ))->delay(now()->addSeconds(2))
                        );
                    }
                }

                //Requisition Sender Notification
                $mail_notification_data["subject"] =
                    "Requisition Approved - " . $requisition->requisition_no;
                $mail_notification_data["notifiable_type"] =
                    "requisition_approval";
                $mail_notification_data["requisition_no"] =
                    $requisition->requisition_no;
                $mail_notification_data["btn_link"] = url("store_inventory/requisition/requisition-operation");
                $mail_notification_data["email_body"] =
                    'This is to inform you that your Requisition <b>"' .
                    $requisition->requisition_no .
                    '"</b> has been approved.';
                $user = User::find($requisition->created_by);
                if ($user) {
                    $user->notify(
                        (new InvRequisitionAlertNotification(
                            $mail_notification_data
                        ))->delay(now()->addSeconds(2))
                    );
                }
            }

            $data["type"] = "success";
            $data["message"] = "Successfully Approved";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
    public function requisitionIsseueSlip(Request $request)
    {
        $uom = uom_by_id();
        $item = store_item_by_id();
        $department = department_by_id();

        $requisition = StoreInventoryRequisition::findOrFail($request->req_id);
        $requisition->created_by = DB::table("users")
            ->where("id", $requisition->created_by)
            ->first();
        $requisition->department_name =
            $department[$requisition->department_id]["hr_department_name"] ??
            "";
        $requisition->details = collect($requisition->details)->map(function (
            $q
        ) use ($uom, $item) {
            $q->uom_name = $uom[$q->uom_id]->measurement_name ?? "";
            $q->item_name = $item[$q->item_id]->item_name ?? "";
            return $q;
        });
        return json_encode($requisition);
    }

    public function requisitionCreate()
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
        $data['unit_id'] = '';
        $data['buyer_id'] = '';
        if(in_array(1, $unitIds)){
            $data['unit_id'] = '1';
            $data['buyer_id'] = '68';
        }elseif(in_array(2, $unitIds)){
            $data['unit_id'] = '2';
        }elseif(in_array(3, $unitIds)){
            $data['unit_id'] = '3';
        }elseif(in_array(8, $unitIds)){
            $data['unit_id'] = '8';
        }
        $data['current_date'] = date('Y-m-d');
        return view('store_inventory.requisition.create', compact("data"));
    }

    public function requisitionStore(Request $request)
    {
        $data['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'requisition_date' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        $getItem = item_by_id();

        DB::beginTransaction();
        try {

            $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);

            // $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);
            $requisition = StoreInventoryRequisition::create(collect($request->all())->only(['style_id','order_id','unit_id', 'buyer_id','remarks'])->merge([
                'requisition_no' => $requisition_no,
                'requisition_date' => $request->requisition_date,
                'item_type' => $request->type,
                'requisition_type' => 2,
                'created_by' => auth()->user()->id,
                'status' => 0,
                'delivery_status' => 0
            ])->all());

            // get issue details
            $inv_details = [];
            $details = [];
            $totalReqQty = 0;
            foreach ($request->items as $items) {
                foreach ($items['values'] as $key => $value) {
                    if($value['issue_qty'] > 0){
                        $avaQty = (float)$value['qty'] + (float)$value['stock'];
                        $totalReqQty += $value['issue_qty'];
                        $reqItem = collect($value)->only([
                            "item_id", "uom_id","clr_id", 'art_id', 'size_id','shade_id', 'size_length', 'tex_id','tape_id', 'cutting_percentage'
                        ])->merge([
                            'requisition_id' => $requisition->id,
                            'qty' => $value['issue_qty'],
                            'unit_consumption' => $value['pi_consumption'],
                            'garment_qty' => $request->order['order_qty'],
                            'total_require_qty' => $value['issue_qty'],
                            'final_require_qty' => $value['issue_qty'],
                            'available_qty' => $avaQty,
                            'stock_id' => $value['id'],
                            'created_by' => auth()->user()->id
                        ])->all();
                        $details[] = $reqItem;
                    }
                }
            }

            if($totalReqQty > 0){
                StoreInventoryRequisition::where('id', $requisition->id)->update(['requisition_qty'=>$totalReqQty]);
            }
            // requisition details insert
            if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_requisition_details')->insertOrIgnore(collect($n)->toArray());
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url("/store_inventory/requisition/requisition-operation/$requisition->id?send=requisition");
            $data['message'] = 'Successfully requisition created';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function requisitionReview(Request $request)
    {
        $data['type'] = 'error';
        try {
            $items = item_by_id();
            $colors = material_color_by_id();
            $articles = article_by_id();
            $uoms = uom_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();

            $requisition = StoreInventoryRequisition::with('details')->where('requisition_no', $request->requisition_no)->first();
            $requisition->requisition_category = requisition_category_by_type($requisition->requisition_type);
            if($requisition->item_type == 1){
                $requisition->requisition_item = 'Fabric';
            }elseif($requisition->item_type == 2){
                $requisition->requisition_item = 'Accessories';
            }else{
                $requisition->requisition_item = 'Both';
            }
            $requisition->order_code = DB::table('mr_order_entry')->where('order_id', $requisition->order_id)->pluck('order_code')->first()??'';
            if($requisition->ref_order_id != null && $requisition->ref_order_id != $requisition->order_id){
                $requisition->ref_order_code = DB::table('mr_order_entry')->where('order_id', $requisition->ref_order_id)->pluck('order_code')->first()??'';
            }else{
                $requisition->ref_order_code = '';
            }
            // dd($requisition);
            $detailsCollection = collect($requisition->details);
            $os_order_id = $requisition['os_order_id'];
            $orderId = $requisition['order_id'];
            $requisitionType = $requisition->requisition_type;
            $itemId = $detailsCollection->pluck('item_id')->first();
            $clrId = $detailsCollection->pluck('clr_id')->first();
            $requisition->cutting_percentage = $detailsCollection->pluck('cutting_percentage')->first();
            $requisition->garment_qty = $detailsCollection->pluck('garment_qty')->first();
            $requisition->unit_consumption = $detailsCollection->pluck('unit_consumption')->first();
            // total issue
            $rollDetailsQuery = DB::table('mbm_store_inventory.st_inventory as inv')
                ->where('inv.unit_id', $requisition->unit_id)
                ->when(!empty($os_order_id), function ($query) use ($os_order_id) {
                    return $query->where('inv.os_order_id', $os_order_id);
                })
                ->when(empty($os_order_id), function ($query) use ($orderId) {
                    return $query->where('inv.order_id', $orderId);
                })
                ->where('inv.item_id', $itemId)
                ->where('inv.clr_id', $clrId);

            $requisition->total_issued = $rollDetailsQuery->sum('issued_qty')??0;
            // already approve consumption
            $reqQuery = DB::table('mbm_store_inventory.st_requisition as sr')
                ->selectRaw("
                    sr.require_garment,
                    SUM(COALESCE(srd.require_garment, 0)) as total_gmt,
                    SUM(COALESCE(srd.require_garment, 0) * COALESCE(srd.approved_consumption, 0)) as total_require,
                    ROUND(
                        SUM(COALESCE(srd.require_garment, 0) * COALESCE(srd.approved_consumption, 0))
                        / NULLIF(SUM(COALESCE(srd.require_garment, 0)), 0),
                        4
                    ) as avg_consumption
                ")
                ->leftJoin('mbm_store_inventory.st_requisition_details as srd', 'sr.id', '=', 'srd.requisition_id')
                ->where('sr.requisition_type', $requisitionType)
                ->where('srd.item_id', $itemId)
                ->where('srd.approved_consumption', '>', 0)
                ->whereNotIn('sr.id', [$requisition->id]);
            if($requisitionType != 2){ //Requisition Type 2 is for bulk fabric
                $reqQuery->leftJoin('mbm_store_inventory.st_issue_details as sid', 'srd.id', '=', 'sid.requisition_details_id')
                    ->addSelect(DB::raw('ROUND(SUM(COALESCE(sid.qty + sid.stock, 0))) as issued_qty'));
            }
            $reqQuery->where('sr.unit_id', $requisition->unit_id)
                ->when(!empty($os_order_id), function ($query) use ($os_order_id) {
                    return $query->where('sr.os_order_id', $os_order_id);
                })
                ->when(empty($os_order_id), function ($query) use ($orderId) {
                    return $query->where('sr.order_id', $orderId);
                })
                ->where('srd.clr_id', $clrId);
            $previousRequisitions = $reqQuery->first()??null;
            $requisition->consumption_data = $previousRequisitions;
            $requisition->avg_consumption = $previousRequisitions->avg_consumption??0;
            $requisition->weighted_avg_consumption = $previousRequisitions->avg_consumption??0;
            $requisition->current_consumption = 0;
            $requisition->special_approve = false;
            $requisition->total_require_qty = round($requisition->avg_consumption*$requisition->garment_qty);
            // dd($requisition);
            $inventoryQuery = DB::table('mbm_store_inventory.st_inventory as inv')
                ->select('inv.id', 'inv.roll','inv.remaining_qty',
                    DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(inv.item_id, '-', inv.clr_id), '-', IFNULL (fab.art_id, '')), '-', IFNULL (fab.shrinkage_group, '')), '-',(CASE WHEN fab.act_width > 0 THEN fab.act_width ELSE fab.inv_width END)) as item_shirnk")
                )
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as fab', 'inv.roll', 'fab.roll_no')
                ->where('inv.order_id', $requisition->order_id)
                ->where('inv.remaining_qty', '>', 0)
                ->whereIn('inv.roll_stage', [1,2])
                ->get()
                ->groupBy('item_shirnk', true);

            $requisition->details = collect($requisition->details)->map(function($q)use($items, $colors, $articles, $uoms, $shades, $texs, $tapes, $sizes, $request, $inventoryQuery){
                $q->item_name = $items[$q->item_id]->item_name;
                $clr_name = '';
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $colors[$q->clr_id]->clr_name??'';
                    $clrAdd = $colors[$q->clr_id]->clr_addt_name??'';
                    $clr_name = '#Color-'.$clr.' | '.$clrAdd;
                    $clr_name =  rtrim($clr_name, ' | ');
                }
                $q->clr_name = $clr_name;
                $q->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uoms[$q->uom_id]->measurement_name:'';
                // $art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->shade_name = $q->shade_id !=null?', #shade-'.$shades[$q->shade_id]->shade_name:'';
                $q->tex_name = $q->tex_id !=null?', #tex-'.$texs[$q->tex_id]->tex_name:'';
                $q->tape_name = $q->tape_id !=null?', #tape-'.$tapes[$q->tape_id]->tape_color:'';
                $q->size_name = $q->size_id !=null?', #size-'.$sizes[$q->size_id]->mr_product_pallete_name:'';
                $q->size_length_size = $q->size_length;
                $q->size_length = $q->size_length !=null?', #Length-'.$q->size_length:'';
                $q->description = $q->clr_name.$q->size_name.$q->tape_name.$q->size_length.$q->shade_name.$q->tex_name;
                $q->description = ltrim($q->description, ', #');
                // $q->order_qty = $q->order_qty > 0?$q->order_qty:$request->order_qty;
                $keys = $q->item_id.'-'.$q->clr_id.'-'.$q->art_id.'-'.$q->shrinkage.'-'.$q->width;
                $q->no_of_roll = isset($inventoryQuery[$keys]) ? $inventoryQuery[$keys]->count():0;
                $q->total_yds = isset($inventoryQuery[$keys]) ? $inventoryQuery[$keys]->sum('remaining_qty'):0;
                if($q->qty_seg != null){
                    $qtySeg = (array)json_decode($q->qty_seg);
                    $q->requisition_no_of_roll = count($qtySeg);
                }else{
                    $q->requisition_no_of_roll = 0;
                }
                $q->requisition_yds = $q->total_require_qty;
                unset($q->clr_name, $q->shade_name, $q->tex_name, $q->tape_name, $q->size_name);
                return $q;
            })->sortBy('item_id')->groupBy('item_id', true)->map(function($q){
                $item = (object)[];
                $item->item_name = $q->first()->item_name;
                $item->uom_name = $q->first()->uom_name;
                $item->art_name = $q->first()->art_name;
                $item->pi_consumption = $q->first()->pi_consumption;
                $item->approved_consumption = '';
                $item->values = $q->sortBy('description');
                $item->t_count = $q->count()??1;
                $item->total_qty = $q->sum('remaining_qty')??0;
                $item->total_stock = $q->sum('stock')??0;
                return $item;
            });

           $requisition->item_name = collect($requisition->details)->pluck('item_name')->unique()->implode(',') ?? '';
            // dd($requisition->details);
            $data['value'] = $requisition;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function requisitionReviewOld(Request $request)
    {
        $data['type'] = 'error';
        try {
            $items = item_by_id();
            $colors = material_color_by_id();
            $articles = article_by_id();
            $uoms = uom_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();

            $requisition = StoreInventoryRequisition::with('details')->where('requisition_no', $request->requisition_no)->first();
            $requisition->requisition_category = requisition_category_by_type($requisition->requisition_type);
            if($requisition->item_type == 1){
                $requisition->requisition_item = 'Fabric';
            }elseif($requisition->item_type == 2){
                $requisition->requisition_item = 'Accessories';
            }else{
                $requisition->requisition_item = 'Both';
            }
            $requisition->order_code = DB::table('mr_order_entry')->where('order_id', $requisition->order_id)->pluck('order_code')->first()??'';
            if($requisition->ref_order_id != null && $requisition->ref_order_id != $requisition->order_id){
                $requisition->ref_order_code = DB::table('mr_order_entry')->where('order_id', $requisition->ref_order_id)->pluck('order_code')->first()??'';
            }else{
                $requisition->ref_order_code = '';
            }

            $inventoryQuery = DB::table('mbm_store_inventory.st_inventory as inv')
                ->select('inv.id', 'inv.roll','inv.remaining_qty',
                    DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(inv.item_id, '-', inv.clr_id), '-', IFNULL (fab.art_id, '')), '-', IFNULL (fab.shrinkage_group, '')), '-',(CASE WHEN fab.act_width > 0 THEN fab.act_width ELSE fab.inv_width END)) as item_shirnk")
                )
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as fab', 'inv.roll', 'fab.roll_no')
                ->where('inv.order_id', $requisition->order_id)
                ->where('inv.remaining_qty', '>', 0)
                ->whereIn('inv.roll_stage', [1,2])
                ->get()
                ->groupBy('item_shirnk', true);

            $requisition->details = collect($requisition->details)->map(function($q)use($items, $colors, $articles, $uoms, $shades, $texs, $tapes, $sizes, $request, $inventoryQuery){
                $q->item_name = $items[$q->item_id]->item_name;
                $clr_name = '';
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $colors[$q->clr_id]->clr_name??'';
                    $clrAdd = $colors[$q->clr_id]->clr_addt_name??'';
                    $clr_name = '#Color-'.$clr.' | '.$clrAdd;
                    $clr_name =  rtrim($clr_name, ' | ');
                }
                $q->clr_name = $clr_name;
                $q->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uoms[$q->uom_id]->measurement_name:'';
                // $art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->shade_name = $q->shade_id !=null?', #shade-'.$shades[$q->shade_id]->shade_name:'';
                $q->tex_name = $q->tex_id !=null?', #tex-'.$texs[$q->tex_id]->tex_name:'';
                $q->tape_name = $q->tape_id !=null?', #tape-'.$tapes[$q->tape_id]->tape_color:'';
                $q->size_name = $q->size_id !=null?', #size-'.$sizes[$q->size_id]->mr_product_pallete_name:'';
                $q->size_length_size = $q->size_length;
                $q->size_length = $q->size_length !=null?', #Length-'.$q->size_length:'';
                $q->description = $q->clr_name.$q->size_name.$q->tape_name.$q->size_length.$q->shade_name.$q->tex_name;
                $q->description = ltrim($q->description, ', #');
                // $q->order_qty = $q->order_qty > 0?$q->order_qty:$request->order_qty;
                $keys = $q->item_id.'-'.$q->clr_id.'-'.$q->art_id.'-'.$q->shrinkage.'-'.$q->width;
                $q->no_of_roll = isset($inventoryQuery[$keys]) ? $inventoryQuery[$keys]->count():0;
                $q->total_yds = isset($inventoryQuery[$keys]) ? $inventoryQuery[$keys]->sum('remaining_qty'):0;
                if($q->qty_seg != null){
                    $qtySeg = (array)json_decode($q->qty_seg);
                    $q->requisition_no_of_roll = count($qtySeg);
                }else{
                    $q->requisition_no_of_roll = 0;
                }
                $q->requisition_yds = $q->total_require_qty;
                unset($q->clr_name, $q->shade_name, $q->tex_name, $q->tape_name, $q->size_name);
                return $q;
            })->sortBy('item_id')->groupBy('item_id', true)->map(function($q){
                $item = (object)[];
                $item->item_name = $q->first()->item_name;
                $item->uom_name = $q->first()->uom_name;
                $item->art_name = $q->first()->art_name;
                $item->pi_consumption = $q->first()->pi_consumption;
                $item->approved_consumption = '';
                $item->values = $q->sortBy('description');
                $item->t_count = $q->count()??1;
                $item->total_qty = $q->sum('remaining_qty')??0;
                $item->total_stock = $q->sum('stock')??0;
                return $item;
            });

           $requisition->item_name = collect($requisition->details)->pluck('item_name')->unique()->implode(',') ?? '';
            // dd($requisition->details);
            $data['value'] = $requisition;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function requisitionUpdate(Request $request)
    {
        $data['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'requisition_date' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        $getItem = item_by_id();
        $requisition = $request->all();
        // dd($request->all());
        DB::beginTransaction();
        try {

            // get issue details
            $totalReqGarment = collect($requisition['details'])->where('approved_consumption', '>', 0)->sum('require_garment')??0;
            // dd(collect($requisition['details'])->sum('total_require_qty'), $requisition, $requisition['details']);
            $inv_details = [];
            $details = [];
            $totalReqQty = 0;
            foreach ($requisition['details'] as $value) {
                if($value['approved_consumption'] > 0){
                    $totalReqQty += $value['qty'];
                    StoreInventoryRequisitionDetails::where('id', $value['id'])->update(
                        [
                            'approved_consumption'=>$value['approved_consumption'],
                            'qty'=>$value['qty'],
                            'total_require_qty'=>$value['total_require_qty'],
                            'require_garment'=>$value['require_garment'],
                        ]
                    );
                }
            }

            // StoreInventoryRequisition::where('id', $requisition['id'])->update(['status'=>1, 'approve_by'=>auth()->user()->id, 'updated_by'=>auth()->user()->id, 'requisition_qty' => $totalReqQty, 'require_garment' => $totalReqGarment]);
            $updateData = [
                'status' => 1,
                'approve_by' => auth()->user()->id,
                'updated_by' => auth()->user()->id,
                'require_garment' => $totalReqGarment,
                'special_approve' => $requisition['special_approve']??0
            ];
            // dd($updateData);
            if ($totalReqQty > 0) {
                $updateData['requisition_qty'] = $totalReqQty;
            }

            StoreInventoryRequisition::where('id', $requisition['id'])->update($updateData);

            // auto approved issue
            if ((int) ($requisition['requisition_for'] ?? 0) === 2) {
                $this->autoIssueSpecialApproveRolls($requisition);
            }
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully requisition review';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    private function autoIssueSpecialApproveRolls(array $requisition)
    {
        $details = collect($requisition['details'] ?? []);

        if ($details->isEmpty()) return;

        $remainingNeed = max(
            (float)($requisition['total_require_qty'] ?? 0) - (float)($requisition['total_issued'] ?? 0),
            0
        );

        if ($remainingNeed <= 0) return;

        /**
         * Details group by shrinkage-width-shade
         */
        $reqDetails = $details
            ->filter(fn($d) => !empty($d['qty_seg']))
            ->map(function ($d) {
                $d['shrinkage_width'] = $this->makeShrinkageWidth(
                    $d['shrinkage'] ?? null,
                    $d['width'] ?? null
                );

                return (object) $d;
            })
            ->groupBy('shrinkage_width');
        /**
         * Extract rolls from qty_seg
         */
        $allRolls = $details->flatMap(function ($detail) {
            $segments = $this->decodeQtySeg($detail['qty_seg'] ?? null);

            return collect($segments)->map(function ($roll) use ($detail) {
                $roll['requisition_details_id'] = $detail['id'];
                $roll['detail_qty'] = $detail['qty'] ?? 0;
                $roll['approved_consumption'] = $detail['approved_consumption'] ?? 0;
                $roll['shrinkage_width'] = $this->makeShrinkageWidth(
                    $roll['shrinkage_group'] ?? null,
                    $roll['fab_width'] ?? ($roll['width'] ?? null)
                );

                return $roll;
            });
        })
        ->filter(fn($roll) => !empty($roll['roll']) && !empty($roll['inv_id']))
        ->values();

        if ($allRolls->isEmpty()) return;

        /**
         * Relaxation employee info
         */
        $rollNos = $allRolls->pluck('roll')->unique()->values()->all();

        $relaxEmployee = DB::table('mbm_store_inventory.issue_relaxation as ir')
            ->join('mbm_store_inventory.relaxation_roll as rr', 'ir.id', '=', 'rr.issue_relax_id')
            ->leftJoin('hr_as_basic_info as emp', 'emp.as_id', '=', 'ir.employee_id')
            ->whereNotNull('ir.employee_id')
            ->whereIn('rr.roll_no', $rollNos)
            ->where('rr.status', 2)
            ->select('ir.employee_id', 'ir.created_by', 'emp.as_floor_id', 'emp.as_department_id', 'emp.as_line_id')
            ->first();

        /**
         * Create issue master
         */
        $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId([
            'issue_no'         => $this->getIssueNo($requisition['unit_id'], 'RA'),
            'type'             => 1,
            'unit_id'          => $requisition['unit_id'],
            'buyer_id'         => $requisition['buyer_id'] ?? null,
            'requisition_id'   => $requisition['id'],
            'style_no'         => $requisition['style_id'] ?? null,
            'order_no'         => $requisition['order_code'] ?? null,
            'issue_date'       => now()->toDateString(),
            'employee_id'      => $relaxEmployee->employee_id ?? null,
            'floor_id'         => $relaxEmployee->as_floor_id ?? null,
            'line_id'          => $relaxEmployee->as_line_id ?? null,
            'department_id'    => $relaxEmployee->as_department_id ?? null,
            'issue_qty'        => 0,
            'ref_order_id'     => $requisition['order_id'] ?? null,
            'os_order_id'      => $requisition['os_order_id'] ?? null,
            'created_by'       => $relaxEmployee->created_by??auth()->id(),
            'cutting_floor_id' => $requisition['cutting_floor_id'] ?? null,
            'sewing_floor_id'  => $requisition['sewing_floor_id'] ?? null,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        $totalAutoIssue = 0;
        $issueRollData = [];
        $reqDetailIssueMap = [];

        foreach ($allRolls->groupBy('shrinkage_width') as $groupKey => $rollGroup) {
            $firstReq = optional($reqDetails->get($groupKey, collect()))->first();
            if (!$firstReq) continue;

            $groupIssueQty = 0;
            $groupRollInfo = [];

            foreach ($rollGroup as $roll) {
                /**
                 * Important: recheck inventory with lock
                 */
                $inv = DB::table('mbm_store_inventory.st_inventory')
                    ->where('id', $roll['inv_id'])
                    ->where('remaining_qty', '>', 0)
                    ->lockForUpdate()
                    ->first();

                if (!$inv) continue;

                $availableQty = (float) $inv->remaining_qty;
                $issueQty = min($availableQty, $remainingNeed);

                if ($issueQty <= 0) continue;

                $remainingNeed -= $issueQty;
                $totalAutoIssue += $issueQty;
                $groupIssueQty += $issueQty;

                $newRemainingQty = max($availableQty - $issueQty, 0);
                $newIssuedQty = min((float) $inv->qty, (float) $inv->issued_qty + $issueQty);

                $groupRollInfo[] = [
                    'inventory_id'     => $inv->id,
                    'roll'             => $roll['roll'],
                    'issuing_qty'      => $issueQty,
                    'remaining_qty'    => $newRemainingQty,
                    'issued_qty'       => $newIssuedQty,
                    'qty'              => $inv->qty,
                    'shade'            => $roll['shade'] ?? null,
                    'shrinkage_group'  => $roll['shrinkage_group'] ?? null,
                    'fab_width'        => $roll['fab_width'] ?? ($roll['width'] ?? null),
                    'roll_stage'       => 99,
                    'package'          => $roll['package'] ?? null,
                ];

                DB::table('mbm_store_inventory.st_inventory')
                    ->where('id', $inv->id)
                    ->update([
                        'remaining_qty' => $newRemainingQty,
                        'issued_qty'    => $newIssuedQty,
                        'roll_stage'    => 99,
                        'updated_at'    => now(),
                    ]);

                $reqDetailIssueMap[$firstReq->id] =
                    ($reqDetailIssueMap[$firstReq->id] ?? 0) + $issueQty;

                if ($remainingNeed <= 0) break;
            }

            if ($groupIssueQty <= 0) continue;

            $issueDetailsId = DB::table('mbm_store_inventory.st_issue_details')->insertGetId([
                'issue_id'               => $issueId,
                'item_id'                => $firstReq->item_id,
                'order_id'               => $requisition['order_id'] ?? null,
                'os_order_id'            => $requisition['os_order_id'] ?? null,
                'clr_id'                 => $firstReq->clr_id,
                'uom_id'                 => $firstReq->uom_id ?? 6,
                'shrinkage'              => $firstReq->shrinkage ?? null,
                'width'                  => $firstReq->width ?? null,
                'shade'                  => $firstReq->shade ?? null,
                'requisition_details_id' => $firstReq->id,
                'approved_consumption'   => $firstReq->approved_consumption ?? 0,
                'qty'                    => $groupIssueQty,
                'req_qty'                => $firstReq->qty ?? 0,
                'qty_seg'                => json_encode($groupRollInfo),
                'created_at'             => now(),
                'updated_at'             => now(),
            ]);

            foreach ($groupRollInfo as $rollInfo) {
                $issueRollData[] = [
                    'issue_details_id' => $issueDetailsId,
                    'issue_id'         => $issueId,
                    'roll_no'          => $rollInfo['roll'],
                    'qty'              => $rollInfo['issuing_qty'],
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
            }

            if ($remainingNeed <= 0) break;
        }

        if (!empty($issueRollData)) {
            DB::table('mbm_store_inventory.st_issue_roll')->insert($issueRollData);
        }

        foreach ($reqDetailIssueMap as $reqDetailId => $issueQty) {
            DB::table('mbm_store_inventory.st_requisition_details')
                ->where('id', $reqDetailId)
                ->update([
                    'total_issue_qty' => DB::raw('COALESCE(total_issue_qty,0) + ' . (float) $issueQty),
                    'updated_at'      => now(),
                ]);
        }

        DB::table('mbm_store_inventory.st_issue')
            ->where('id', $issueId)
            ->update([
                'issue_qty'  => $totalAutoIssue,
                'updated_at' => now(),
            ]);

        $summary = DB::table('mbm_store_inventory.st_requisition_details')
            ->where('requisition_id', $requisition['id'])
            ->selectRaw("
                SUM(COALESCE(total_issue_qty,0)) as total_issue_qty,
                COUNT(*) as total_rows,
                SUM(CASE WHEN COALESCE(total_issue_qty,0) >= qty THEN 1 ELSE 0 END) as done_rows
            ")
            ->first();

        $totalIssueQty = (float) ($summary->total_issue_qty ?? 0);
        $isClosed = $summary && $summary->total_rows > 0 && $summary->total_rows == $summary->done_rows;

        DB::table('mbm_store_inventory.st_requisition')
            ->where('id', $requisition['id'])
            ->update([
                'issue_qty'       => $totalIssueQty,
                'delivery_status' => $isClosed ? 1 : ($totalIssueQty > 0 ? 2 : 0),
                'updated_at'      => now(),
            ]);
    }

    private function makeShrinkageWidth($shrinkage, $width, $shade = null): string
    {
        return implode('-', [
            trim((string) $shrinkage),
            trim((string) $width),
            trim((string) ($shade ?? '')),
        ]);
    }

    private function decodeQtySeg($qtySeg): array
    {
        if (empty($qtySeg)) {
            return [];
        }

        $decoded = json_decode($qtySeg, true);

        if (!is_array($decoded)) {
            $decoded = json_decode('[' . $qtySeg . ']', true);
        }

        if (!is_array($decoded)) {
            return [];
        }

        $rolls = [];

        foreach ($decoded as $row) {
            if (isset($row['roll'])) {
                $rolls[] = $row;
            } elseif (is_array($row)) {
                foreach ($row as $child) {
                    if (is_array($child) && isset($child['roll'])) {
                        $rolls[] = $child;
                    }
                }
            }
        }

        return $rolls;
    }

    private function getIssueNo($unitId, $category = 'RA')
    {
        $date = date('ymd');

        // last issue no for this category + date + unit
        $last = DB::table('mbm_store_inventory.st_issue')
            ->where('issue_no', 'like', $category . $date . '-' . $unitId . '-%')
            ->orderBy('id', 'desc')
            ->value('issue_no');

        $next = 1;

        if ($last) {
            // example: A250426-1-12
            $parts = explode('-', $last);

            $next = isset($parts[2]) ? ((int)$parts[2] + 1) : 1;
        }

        return $category . $date . '-' . $unitId . '-' . $next;
    }

    public function issuePending($id)
    {
        $data['type'] = 'error';
        try {
            $items = item_by_id();
            $colors = material_color_by_id();
            $articles = article_by_id();
            $uoms = uom_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();

            $requisition = StoreInventoryRequisition::with('details')->findOrFail($id);

            $requisition->requisition_category = requisition_category_by_type($requisition->requisition_type);
            if($requisition->item_type == 1){
                $requisition->requisition_item = 'Fabric';
            }elseif($requisition->item_type == 2){
                $requisition->requisition_item = 'Accessories';
            }else{
                $requisition->requisition_item = 'Both';
            }
            $orderInfo = DB::table('mr_order_entry')->where('order_id', $requisition->order_id)->select('order_id', 'order_qty', 'order_code')->first();
            $requisition->order_code = $orderInfo->order_code;
            $requisition->group_qty = $orderInfo->order_qty;
            $requisition->style_no = DB::table('mr_style')->where('stl_id', $requisition->style_id)->pluck('stl_no')->first()??'';
            $requisition->buyer_name = buyer_by_id()[$requisition->buyer_id]->b_name??'';
            $userIds = [$requisition->created_by, $requisition->approve_by];
            $users = DB::table('users')->whereIn('id', $userIds)->pluck('name', 'id');
            $stockIds = collect($requisition->details)->pluck('stock_id')->unique();
            $_rolls = [];
            collect($requisition->details)->pluck('qty_seg')->unique()->map(function ($rolls) use (&$_rolls) {
                collect(json_decode($rolls, true))->pluck('roll')->unique()->map(function ($_r) use (&$_rolls) {
                    $_rolls[] = $_r;
                });
            });

            $_rollDetails = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select('s.sup_name', 'b.b_shortname', 'g.package', 'f.roll_no', 'f.sup_roll_no', 'g.challan_no', 'stl.stl_no', 'o.order_code', 'o.order_qty', 'o.order_delivery_date', 'a.art_name', 'a.composition', 'a.construction', 'f.aw_clr_id', 'f.aw_clr_name', 'aw_clr_addt_name', 'shade', 'shrinkage_group', 'pi.pi_no', 'gi_id', 'inv.id as inv_id', 'inv.roll_stage', 'inv.remaining_qty', DB::raw('CASE WHEN f.act_width > 0 THEN f.act_width ELSE f.inv_width END as fab_width'), 'f.relaxation_status')
                ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'f.gi_id')
                ->leftJoin('mr_article as a', 'a.id', 'f.art_id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'f.order_id')
                ->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id')
                ->leftJoin('mr_supplier as s', 's.sup_id', 'g.mr_supplier_id')
                ->leftJoin('mr_buyer as b', 'b.b_id', 'g.mr_buyer_b_id')
                ->leftJoin('cm_pi_master as pi', 'pi.id', 'f.gi_pi_id')
                ->leftJoin('mbm_store_inventory.st_inventory as inv', 'inv.roll', 'f.roll_no')
                ->whereIn('f.roll_no', $_rolls)
                ->get()->map(function ($roll) {
                    $roll->color = $roll->aw_clr_name;
                    $roll->color .= (strlen(!is_null($roll->aw_clr_addt_name) && $roll->aw_clr_addt_name) > 0) ? ' ('.$roll->aw_clr_addt_name.')' : '';
                    $roll->order = $roll->order_code . ' | Ex. Fty. Date: ' . Carbon::parse($roll->order_delivery_date)->toFormattedDateString();

                    return $roll;
                })->keyBy('roll_no');

            $inventoryRolls = $_rollDetails->where('inv_id', '!=', NULL);

            $data['summary'] = [];

            $data['summary']['challan_no'] = implode(', ', $inventoryRolls->pluck('challan_no')->unique()->filter()->values()->toArray());

            $data['summary']['package'] = implode(', ', $inventoryRolls->pluck('package')->unique()->filter()->values()->toArray());

            $data['summary']['supplier'] = implode(', ', $inventoryRolls->pluck('sup_name')->unique()->filter()->values()->toArray());

            $data['summary']['buyer'] = implode(', ', $inventoryRolls->pluck('b_shortname')->unique()->filter()->values()->toArray());

            $data['summary']['style'] = implode(', ', $inventoryRolls->pluck('stl_no')->unique()->filter()->values()->toArray());

            $data['summary']['order'] = implode(', ', $inventoryRolls->pluck('order_code')->unique()->filter()->values()->toArray());

            $data['summary']['order_qty'] = implode(', ', $inventoryRolls->pluck('order_qty')->unique()->filter()->values()->toArray());

            $data['summary']['order_ex_fty'] = implode(', ', $inventoryRolls->pluck('order_delivery_date')->unique()->filter()->values()->toArray());

            $data['summary']['pc9'] = implode(', ', $inventoryRolls->pluck('aw_clr_name')->unique()->filter()->values()->toArray());

            $data['summary']['color'] = implode(', ', $inventoryRolls->pluck('aw_clr_addt_name')->unique()->filter()->values()->toArray());


            $pis = null_clean_array($inventoryRolls->pluck('po_no')->unique()->toArray());
            // $pis = implode(', ', $pis);
            $giForPiSearch = $inventoryRolls->where('po_no', null)->pluck('gi_id')->unique()->filter()->values()->toArray();
            if (count($giForPiSearch)) {
                $pis2 = DB::table("mbm_store_inventory.gate_in as g")
                    ->select('pm.pi_no')
                    ->leftJoin("mbm_store_inventory.gate_in_details as gd", 'gd.gate_in_id', 'g.id')
                    ->leftJoin('cm_pi_details as pd', 'pd.id', 'gd.cm_pi_details_id')
                    ->leftJoin('cm_pi_master as pm', 'pd.pi_id', 'pm.id')
                    ->whereIn('g.id', $giForPiSearch)
                    ->where('g.import_master_id', null)
                    ->get()->pluck('pi_no')->unique()->filter()->values()->toArray();

                $pis3 = DB::table("mbm_store_inventory.gate_in as g")
                    ->select('pm.pi_no')
                    // ->leftJoin("mbmcomm.import_master as im", 'im.id', 'g.import_master_id')
                    ->leftJoin('mbmcomm.import_child as ic', 'ic.import_id', 'g.import_master_id')
                    ->leftJoin('mbmcomm.import_child_pi as icp', 'icp.import_child_id', 'ic.id')
                    ->leftJoin('cm_pi_master as pm', 'icp.cm_pi_master_id', 'pm.id')
                    ->whereIn('g.id', $giForPiSearch)
                    ->where('g.import_master_id', '!=', null)
                    ->get()->pluck('pi_no')->unique()->filter()->values()->toArray();

                $pis = array_merge($pis, $pis2, $pis3);
            }

            $data['summary']['pis'] = implode(', ', $pis);

            // dd($data);
            // dd($_rollDetails);
            // dd($_rolls);
            $getStock= [];
            if(count($stockIds) > 0){
                $getStock = DB::table('mbm_store_inventory.st_stocks')->select('id', 'leftover_qty', 'receive_stock', 'receive_qty', 'stock', 'issued_stock', 'qty', 'issued_qty')->whereIn('id', $stockIds)->get()->keyBy('id');
            }
            $requisitionIds = collect($requisition->details)->pluck('id')->unique();
            $inventoryQuery = DB::table('mbm_store_inventory.st_inventory as inv')
                ->select('inv.gate_in_id','inv.id', 'inv.roll','inv.remaining_qty','inv.qty', 'fab.shade', 'fab.shrinkage_group', DB::raw('CASE WHEN fab.act_width > 0 THEN fab.act_width ELSE fab.inv_width END as fab_width'),'inv.roll_stage',
                    DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(inv.item_id, '-', inv.clr_id), '-', IFNULL (fab.art_id, '')), '-', IFNULL (fab.shrinkage_group, '')), '-',(CASE WHEN fab.act_width > 0 THEN fab.act_width ELSE fab.inv_width END)) as item_shirnk",
                    DB::raw("'' as cutting_selected")
                ),
                    DB::raw('FALSE as checked')
                )
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as fab', 'inv.roll', 'fab.roll_no')
                ->where('inv.order_id', $requisition->order_id)
                ->where('inv.remaining_qty', '>', 0)
                ->whereIn('inv.roll_stage', [1,2])
                ->get();
                $gateIns = $inventoryQuery->pluck('gate_in_id')->unique()->values()->toArray();
                // dump($gateIns);
                $inventoryQuery = $inventoryQuery->groupBy('item_shirnk', true);
                DB::enableQueryLog();
                // $gateIns = DB::table("mbm_store_inventory.gate_in")->select('id as gi_id', 'challan_no', 'package')->whereIn('id', $gateIns)->get()->keyBy('gi_id');
                // dd(DB::getQueryLog(), $gateIns);
            // dd($requisition->details, $inventoryQuery);
            $getIssue = DB::table('mbm_store_inventory.st_issue_details')
                ->select('requisition_details_id as details_id', DB::raw('SUM(qty+stock) as issued_qty'))
                ->whereIn('requisition_details_id', $requisitionIds)
                ->groupBy('requisition_details_id')
                ->get()
                ->pluck('issued_qty', 'details_id');
            $requisitionType = $requisition->requisition_type;
            // dd($requisitionIds, $getIssue);
            $requisition->created_name = $users[$requisition->created_by]??null;
            $requisition->approve_name = $users[$requisition->approve_by]??null;
            $requisition_rolls = [];
            $requisition->details = collect($requisition->details)->map(function($q)use($_rollDetails, $items, $colors, $articles, $uoms, $shades, $texs, $tapes, $sizes, $getStock, $getIssue, $inventoryQuery, $requisitionType, &$requisition_rolls) {
                collect((array)json_decode($q->qty_seg))->map(function ($r) use (&$requisition_rolls) {
                    $requisition_rolls[] = $r->roll;
                });

                $requisitionRolls = collect(json_decode($q->qty_seg, true))->pluck('roll')->unique()->values();
                $requisitionRollDetails = [];
                $requisitionRolls->map(function ($roll) use ($_rollDetails, &$requisitionRollDetails) {
                    $requisitionRollDetails[] = isset($_rollDetails[$roll]) ? $_rollDetails[$roll] : null;
                });
                $q->supplier = implode(', ',collect($requisitionRollDetails)->pluck('sup_name')->unique()->toArray());
                $q->buyer = implode(', ',collect($requisitionRollDetails)->pluck('b_shortname')->unique()->toArray());
                $q->package = implode(', ',collect($requisitionRollDetails)->pluck('package')->unique()->toArray());
                $q->challan = implode(', ',collect($requisitionRollDetails)->pluck('challan_no')->unique()->toArray());
                $q->order = implode(', ',collect($requisitionRollDetails)->pluck('order')->unique()->toArray());
                $q->aw_clr_name = implode(', ',collect($requisitionRollDetails)->pluck('aw_clr_name')->unique()->toArray());
                $q->color = implode(', ',collect($requisitionRollDetails)->pluck('color')->unique()->toArray());
                $q->article = implode(', ',collect($requisitionRollDetails)->pluck('art_name')->unique()->toArray());
                // dd($q, $requisitionRollDetails, $_rollDetails);
                $q->item_name = $items[$q->item_id]->item_name;
                $clr_name = '';
                $q->require_qty = $q->qty;
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $colors[$q->clr_id]->clr_name??'';
                    $clrAdd = $colors[$q->clr_id]->clr_addt_name??'';
                    $clrAdd = $clrAdd != ''?' | '.$clrAdd:'';
                    $clr_name = 'Color#'.$clr.$clrAdd;
                }
                $q->clr_name = $clr_name;
                $q->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uoms[$q->uom_id]->measurement_name:'';
                // $art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->art_name = $q->art_id !=null?', Article# '.$articles[$q->art_id]->art_name:'';
                $q->shade_name = $q->shade_id !=null?', shade#'.$shades[$q->shade_id]->shade_name:'';
                $q->tex_name = $q->tex_id !=null?', tex#'.$texs[$q->tex_id]->tex_name:'';
                $q->tape_name = $q->tape_id !=null?', tape#'.$tapes[$q->tape_id]->tape_color:'';
                $q->size_name = $q->size_id !=null?', size#'.$sizes[$q->size_id]->mr_product_pallete_name:'';
                $q->size_length_size = $q->size_length;
                $q->size_length = $q->size_length !=null?', Length#'.$q->size_length:'';
                $q->description = $q->clr_name.$q->size_name.$q->tape_name.$q->size_length.$q->shade_name.$q->tex_name.$q->art_name;
                $q->description = ltrim($q->description, ', ');
                // $q->order_qty = $q->order_qty > 0?$q->order_qty:$request->order_qty;
                $q->qty = $getStock[$q->stock_id]->qty??0;
                $q->stock = $getStock[$q->stock_id]->stock??0;
                $q->issued_qty = $getStock[$q->stock_id]->issued_qty??0;
                $q->issued_stock = $getStock[$q->stock_id]->issued_stock??0;
                $q->receive_qty = $getStock[$q->stock_id]->receive_qty??0;
                $q->receive_stock = $getStock[$q->stock_id]->receive_stock??0;
                $q->receive_qty = $q->receive_qty+$q->receive_stock;
                $keys = $q->item_id.'-'.$q->clr_id.'-'.$q->art_id.'-'.$q->shrinkage.'-'.$q->width;
                $q->roll_qty = null;

                // additional info
                // dd($q);



                if($requisitionType == 4){
                    $rolls = $inventoryQuery[$keys]??[];
                    if(count($rolls) > 0){
                        $rolls = collect($rolls)->where('shade', $q->shade)->all();
                    }
                }else{
                    $rolls = $inventoryQuery[$keys]??[];
                    // dd($rolls);
                    if($q->qty_seg != null){
                        $requisitionRolls = (array)json_decode($q->qty_seg);
                        if(count($requisitionRolls) > 0){
                            $getRollNo = collect($requisitionRolls)->pluck('roll', 'roll');
                            $q->roll_qty = count($getRollNo)??null;
                            $rolls = collect($rolls)->map(function($q)use($getRollNo){
                                $q->cutting_selected = isset($getRollNo[$q->roll])?'Yes':null;
                                return $q;
                            });
                        }
                    }
                }

                $q->roll_details = $_rollDetails;
                $q->inventory_roll = collect($rolls)->where('roll_stage', 1)->map(function ($item) use($_rollDetails) {
                    $item->checked = $item->checked ? true : false;
                    // $item->sup_roll = $_rollDetails[1]
                    return $item;
                })->all()??[];
                // $q->inventory_roll_select = [];
                $q->stock_roll = collect($rolls)->where('roll_stage', 2)->map(function ($item) {
                    $item->checked = $item->checked ? true : false;
                    return $item;
                })->all()??[];
                // $q->stock_roll_select = [];
                $q->issue_stock = 0;
                $q->issue_qty = 0;
                $q->already_issue = $getIssue[$q->id]??0;
                unset($q->clr_name, $q->shade_name, $q->tex_name, $q->tape_name, $q->size_name);
                return $q;
            })->sortBy('item_id')->groupBy('item_id', true)->map(function($q){
                $item = (object)[];
                $item->item_name = $q->first()->item_name;
                $item->uom_name = $q->first()->uom_name;
                $item->art_name = $q->first()->art_name;
                $item->values = $q->sortBy('description');
                $item->t_count = $q->count()??1;
                $item->total_qty = $q->sum('qty')??0;
                $item->total_stock = $q->sum('stock')??0;
                return $item;
            });

            $data['rolls'] = $inventoryRolls->filter(function ($_roll) use ($requisition_rolls) {
                $_roll->cutting_req = in_array($_roll->roll_no, $requisition_rolls) ? 'Yes' : 'No';

                return $_roll;
            })->toArray();

            $data['roll_color_wise'] = collect($data['rolls'])->groupBy('aw_clr_id')->map(function ($colorRolls) {
                return [
                    'summary' => [
                        'package' => implode(', ', $colorRolls->pluck('package')->unique()->toArray()),
                        'buyer' => implode(', ', $colorRolls->pluck('b_shortname')->unique()->toArray()),
                        'challan_no' => implode(', ', $colorRolls->pluck('challan_no')->unique()->toArray()),
                        'style' => implode(', ', $colorRolls->pluck('stl_no')->unique()->toArray()),
                        'order' => implode(', ', $colorRolls->pluck('order_code')->unique()->toArray()),
                        'suppler' => implode(', ', $colorRolls->pluck('sup_name')->unique()->toArray()),
                        'pc9' => implode(', ', $colorRolls->pluck('aw_clr_name')->unique()->toArray()),
                        'color' => implode(', ', $colorRolls->pluck('aw_clr_addt_name')->unique()->toArray()),
                        'order_qty' => implode(', ', $colorRolls->pluck('order_qty')->unique()->toArray()),
                        'pis' => implode(', ', $colorRolls->pluck('pi_no')->unique()->toArray()),
                        'order_ex_fty' => implode(', ', $colorRolls->pluck('order_delivery_date')->unique()->toArray()),
                    ],
                    'rolls' => $colorRolls,
                ];
            });

            $data['current_date'] = date('Y-m-d');
            $data['requisition'] = $requisition;
            return view('store_inventory.issue.raw-material-create', compact("data"));
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return back()->with($e->getMessage());
        }
    }

    public function issuePendingGrp(Request $request)
    {
        $data['type'] = 'error';
        $result = [];
        try {
            $os_order_id = $request->os_order_id ?? null;

            // $reqRolls = collect($request->req_rolls)->flip()->all();
            // export order clr data
            $ordClrExp = explode('-', $request->ord_clr);
            // dd($ordClrExp);
            if(count($ordClrExp) != 6){
                $data['message'] = 'Something wrong, please reload the page and try again';
                return $data;
            }
            // index 0=unit, 1=order_id, 2=clr_id, 3=item_id, 4=approval status, 5=requisition type
            $rollDetailsQuery = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select('f.id as fab_id', 'f.inv_width', 'f.act_width', 'f.inv_mtr', 'f.roll_no', 'f.sup_roll_no', 'f.gi_id', 'f.art_id', 'inv.clr_id', 'f.aw_clr_name', 'f.aw_clr_addt_name', 'f.shade', 'f.shrinkage_group', 'inv.id as inv_id', 'inv.roll_stage', 'inv.qty', 'inv.remaining_qty', 'inv.remaining_qty as issuing_qty', 'inv.issued_qty', 'inv.item_id', 'f.relaxation_status','g.package',
                    'bin.name as bin_name','wh.name as  warehouse_name',
                    DB::raw('CASE WHEN f.shade IS NOT NULL THEN f.shade ELSE "(Blank)" END as shade_filter'),
                    DB::raw('CASE WHEN f.shrinkage_group IS NOT NULL THEN f.shrinkage_group ELSE "(Blank)" END as shrinkage_filter'),
                    DB::raw('CASE WHEN f.act_width > 0 THEN f.act_width WHEN f.inv_width IS NOT NULL THEN f.inv_width ELSE "(Blank)" END as width_filter'),
                    DB::raw('CASE WHEN f.act_width > 0 THEN f.act_width ELSE f.inv_width END as width'),
                    DB::raw("CONCAT_WS('-', f.unit_id, f.order_id, inv.clr_id, f.art_id) as stock_key"),
                )
                ->leftJoin('mbm_store_inventory.st_bin as bin', 'bin.id', 'f.bin_id')
                ->leftJoin('mbm_store_inventory.st_warehouse as wh', 'wh.id', 'bin.warehouse_id')
                ->leftJoin('mbm_store_inventory.st_inventory as inv', 'inv.roll', 'f.roll_no')
                ->leftJoin('mbm_store_inventory.gate_in as g', 'inv.gate_in_id', 'g.id')
                ->where('inv.is_shade_approve', true)
                ->where('f.unit_id', $ordClrExp[0])
                ->when(!empty($os_order_id), function ($query) use ($os_order_id) {
                    return $query->where('inv.os_order_id', $os_order_id);
                })
                ->when(empty($os_order_id), function ($query) use ($ordClrExp) {
                    return $query->where('inv.order_id', $ordClrExp[1]);
                })
                // ->where('inv.order_id', $ordClrExp[1])
                ->whereIn('inv.roll_stage', [1,99])
                ->where('inv.item_id', $ordClrExp[3])
                ->where('inv.clr_id', $ordClrExp[2]);

            if($ordClrExp[5] == 4){
                $rollDetailsQuery->addSelect(DB::raw("CONCAT_WS('-', f.shrinkage_group, CASE WHEN f.act_width > 0 THEN f.act_width ELSE f.inv_width END, IFNULL(f.shade, '')) as shrinkage_width"));
            }else{
                // $rollDetailsQuery->addSelect(DB::raw("CONCAT_WS('-', f.shrinkage_group, CASE WHEN f.act_width > 0 THEN f.act_width ELSE f.inv_width END, IFNULL(f.shade, '')) as shrinkage_width"));
                $rollDetailsQuery->addSelect(DB::raw("CONCAT_WS('-', f.shrinkage_group, CASE WHEN f.act_width > 0 THEN f.act_width ELSE f.inv_width END, '') as shrinkage_width"));
            }
            $rollDetails = $rollDetailsQuery->get()->keyBy('roll_no');

            $getRolls = collect($rollDetails)->pluck('roll_no')->unique()->values()->toArray();
            $getGateIds = collect($rollDetails)->pluck('gi_id')->unique()->values()->toArray();
            $getGateInInfo = DB::table('mbm_store_inventory.gate_in as gi')
                ->selectRaw('
                    GROUP_CONCAT(DISTINCT gi.gate_in_code) as gate_in_code,
                    GROUP_CONCAT(DISTINCT gi.receive_date) as receive_date,
                    GROUP_CONCAT(DISTINCT gi.challan_no) as challan_no,
                    GROUP_CONCAT(DISTINCT gi.package) as package,
                    GROUP_CONCAT(DISTINCT gi.inv_no) as inv_no,
                    GROUP_CONCAT(DISTINCT s.sup_name) as sup_name
                ')
                ->leftJoin('mr_supplier AS s', 'gi.mr_supplier_id', '=', 's.sup_id')
                ->whereIn('gi.id', $getGateIds)
                ->first();
            // multiple requisition
            $reqExp = explode(',', $request->reqs_id);
            $reqQuery = DB::table('mbm_store_inventory.st_requisition as sr')
                ->select('srd.unit_consumption','srd.width', 'srd.shrinkage', 'srd.shade','srd.qty', 'srd.total_issue_qty',
                    DB::raw('ROUND(AVG(srd.approved_consumption), 2) as approved_consumption'),
                    DB::raw('SUM(COALESCE(srd.total_require_qty, 0)) as total_require_qty'),
                    DB::raw('ROUND(SUM(srd.available_qty)) as available_qty'),
                    DB::raw("CONCAT_WS('-', srd.shrinkage, srd.width, IFNULL(srd.shade, '')) as shrinkage_width"),
                    DB::raw('GROUP_CONCAT(srd.qty_seg) as qty_seg_array'),
                    DB::raw('GROUP_CONCAT(srd.id) as req_details_ids_array'),
                    DB::raw('GROUP_CONCAT(srd.art_id) as art_ids_array'),
                    'unit_id'
                )
                ->leftJoin('mbm_store_inventory.st_requisition_details as srd', 'sr.id', '=', 'srd.requisition_id')
                ->where('sr.requisition_type', $ordClrExp[5])
                ->where('srd.item_id', $ordClrExp[3]);
                // ->where('sr.delivery_status', '!=', 1);
            /*if($ordClrExp[5] == 4){
                $reqQuery->addSelect(DB::raw("CONCAT_WS('-', srd.shrinkage, srd.width, IFNULL(srd.shade, '')) as shrinkage_width"));
            }else{
                $reqQuery->addSelect(DB::raw("CONCAT_WS('-', srd.shrinkage, srd.width) as shrinkage_width"));
            }*/
            if($ordClrExp[5] != 2){//Requisition Type 2 is for bulk fabric
                $reqQuery->leftJoin('mbm_store_inventory.st_issue_details as sid', 'srd.id', '=', 'sid.requisition_details_id')
                    ->whereIn('srd.requisition_id', $reqExp)
                    // ->whereColumn('srd.qty', '>', 'srd.total_issue_qty')
                    ->addSelect(DB::raw('ROUND(SUM(COALESCE(sid.qty + sid.stock, 0))) as issued_qty'));
            }else{
                $reqQuery->where('sr.unit_id', $ordClrExp[0])
                // ->where('sr.order_id', $ordClrExp[1])
                ->when(!empty($os_order_id), function ($query) use ($os_order_id) {
                    return $query->where('sr.os_order_id', $os_order_id);
                })
                ->when(empty($os_order_id), function ($query) use ($ordClrExp) {
                    return $query->where('sr.order_id', $ordClrExp[1]);
                })
                ->where('srd.clr_id', $ordClrExp[2]);
            }

            $requisitions = $reqQuery->groupBy('shrinkage_width')->get();

            $requsitionQuery = DB::table('mbm_store_inventory.st_requisition as sr')
                ->selectRaw("
                    MAX(srd.garment_qty) as garment_qty,
                    MAX(sr.special_approve) as special_approve,
                    SUM(COALESCE(srd.require_garment, 0)) as total_gmt,
                    SUM(COALESCE(srd.require_garment, 0) * COALESCE(srd.approved_consumption, 0)) as total_require,
                    ROUND(
                        SUM(COALESCE(srd.require_garment, 0) * COALESCE(srd.approved_consumption, 0))
                        / NULLIF(SUM(COALESCE(srd.require_garment, 0)), 0),
                        4
                    ) as avg_consumption
                ")
                ->leftJoin('mbm_store_inventory.st_requisition_details as srd', 'sr.id', '=', 'srd.requisition_id')
                ->where('sr.requisition_type', $ordClrExp[5])
                ->where('srd.item_id', $ordClrExp[3])
                ->where('srd.approved_consumption', '>', 0)
                ->where('sr.unit_id', $ordClrExp[0])
                ->when(!empty($os_order_id), function ($query) use ($os_order_id) {
                    return $query->where('sr.os_order_id', $os_order_id);
                })
                ->when(empty($os_order_id), function ($query) use ($ordClrExp) {
                    return $query->where('sr.order_id', $ordClrExp[1]);
                })
                ->where('srd.clr_id', $ordClrExp[2]);
            $requsitionDataSummary = $requsitionQuery->first()??null;

            $unitId = $requisitions->first()->unit_id;

            $reqRolls = [];
            foreach ($requisitions as $key => $req) {
                $seg = json_decode('[' . $req->qty_seg_array . ']', true);
                if($seg == null) {
                    $seg = json_decode('{' . $req->qty_seg_array . '}', true);
                }
                foreach ($seg as $key => $segItem) {
                    foreach ($segItem as $key => $value) {
                        $reqRolls[$value['roll']] = [
                            'roll' => $value['roll'],
                            'qty' => $value['remaining_qty']??$value['qty'],
                            'unit_consumption' => $req->unit_consumption,
                            'req_shrinkage_width' => $req->shrinkage_width,
                            'approved_consumption' => $req->approved_consumption,
                        ];
                    }
                }
            }
            $reqShrinkWidth = collect($requisitions)->pluck('shrinkage_width')->unique()->values()->toArray();
            
            if($ordClrExp[5] == 2){
                $getShrinkWid = collect($requisitions)->pluck('shrinkage_width')->unique()->values();
            }else{
                $getShrinkWid = collect($requisitions)->filter(function ($item) {
                    return $item->qty > $item->total_issue_qty;
                })->pluck('shrinkage_width')->unique()->values();
            }
            $getReqRoll = collect($reqRolls)
                ->pluck('roll')
                ->filter()
                ->unique()
                ->values();

            
            $getIssue = DB::table('mbm_store_inventory.st_issue_details as sid')
                ->select('qty_seg')
                ->where('sid.order_id', $ordClrExp[1])
                ->where('sid.clr_id', $ordClrExp[2])
                ->get();

            $getIssueRoll = [];
            foreach ($getIssue as $key => $issue) {
                $seg = json_decode('[' . $issue->qty_seg . ']', true);
                foreach ($seg as $key => $segItem) {
                    foreach ($segItem as $key => $value) {
                        if(!isset($value['roll']) && isset($value['roll_no'])) {
                            $value['roll'] = $value['roll_no'];
                        }
                        $getIssueRoll[$value['roll']] = [
                            'roll' => $value['roll'],
                            'qty' => $value['qty']
                        ];
                    }
                }
            }

            $getGateInInfo->clr_qty = DB::table('mr_purchase_order')
                ->where('mr_order_entry_order_id', $ordClrExp[1])
                ->where('clr_id', $ordClrExp[2])
                ->sum('po_qty')??0;
            // dd($rollDetails);
            $rollDetails = collect($rollDetails)->map(function($roll)use($getIssueRoll, $reqRolls, $reqShrinkWidth){
                $roll->status = '';
                $roll->req_status = 'No';
                $roll->issue_status = 'No';
                if($roll->relaxation_status == 1){
                    $roll->status = '';
                }elseif($roll->relaxation_status == 2){
                    $roll->status = 'issued for relaxation';
                }
                /*$roll->issue_qty = 0;
                if(isset($getIssueRoll[$roll->roll_no])){
                    if($roll->remaining_qty == 0) {
                        $roll->issue_status = 'Yes';
                    }
                    $roll->issue_qty = $getIssueRoll[$roll->roll_no]['qty']??0;
                }*/
                if($roll->issued_qty > 0 && $roll->remaining_qty == 0) {
                    $roll->issue_status = 'Yes';
                }
                $roll->approved_consumption = 0;
                $roll->req_shrinkage_width = $roll->shrinkage_width;
                $roll->match_shinkage_width = false;
                if(in_array($roll->shrinkage_width, $reqShrinkWidth)) {
                    $roll->match_shinkage_width = true;
                }

                $roll->req_qty = 0;
                $roll->unit_consumption = 0;
                if(isset($reqRolls[$roll->roll_no])){
                    $roll->req_qty = $reqRolls[$roll->roll_no]['qty']??0;
                    $roll->req_status = 'Yes';
                    $roll->unit_consumption = $reqRolls[$roll->roll_no]['unit_consumption']??0;
                    $roll->approved_consumption = $reqRolls[$roll->roll_no]['approved_consumption']??0;
                    $roll->req_shrinkage_width = $reqRolls[$roll->roll_no]['req_shrinkage_width']??$roll->shrinkage_width;
                }
                $roll->status_filter = $roll->status == ''?'(Blank)':$roll->status;
                return $roll;
            });
            // dd($rollDetails);
            if($ordClrExp[5] != 5) {
                $rollDetails = collect($rollDetails)->whereIn('req_shrinkage_width', $getShrinkWid);
            }
            if($ordClrExp[5] != 2){
                $requisitionsGroup = collect($requisitions);
                $getGateInInfo->avg_consumption = round(collect($requisitionsGroup)->avg('approved_consumption'), 2)??0;
                $getGateInInfo->requisition_qty = round(collect($requisitionsGroup)->sum('total_require_qty'))??0;
                $getGateInInfo->total_issue = round(collect($requisitionsGroup)->sum('total_issue_qty'),2)??0;
                $getGateInInfo->requisition_base_issue = $getGateInInfo->total_issue;
            }else{
                $rollRequisitionGroup = collect($rollDetails)->groupBy('req_shrinkage_width', true)
                    ->map(function($q, $key){
                        $shrinkData = $q->first();
                        $reqShrinkKey = explode('-', $key);
                        $p = (object)[];
                        $p->unit_consumption = $shrinkData->unit_consumption;
                        $p->width = $reqShrinkKey[1]??null;
                        $p->shrinkage = $reqShrinkKey[0]??null;
                        $p->shade = $reqShrinkKey[2]??null;
                        $p->total_roll = collect($q)->count()??0;
                        $p->total_require_qty = round(collect($q)->sum('req_qty'), 2)??0;
                        $p->available_qty = round(collect($q)->sum('remaining_qty'), 2)??0;
                        $p->issued_qty = round(collect($q)->sum('issued_qty'), 2)??0;
                        $p->approved_consumption = $shrinkData->approved_consumption;
                        return $p;
                    });
                $getGateInInfo->avg_consumption = round(collect($rollDetails)->where('req_status', 'Yes')->avg('approved_consumption'), 2)??0;
                // $getGateInInfo->requisition_qty = round(collect($rollDetails)->where('req_status', 'Yes')->sum('req_qty'), 2)??0;
                $getGateInInfo->total_issue = round(collect($rollDetails)->sum('issued_qty'),2)??0;
                $getGateInInfo->requisition_base_issue = round(collect($rollRequisitionGroup)->sum('issued_qty'), 2)??0;

                $requisitionsGroup = collect($requisitions);
                // dd($requisitionsGroup);
                // $getGateInInfo->avg_consumption = round(collect($requisitionsGroup)->avg('approved_consumption'), 2)??0;
                $getGateInInfo->avg_consumption = ($requsitionDataSummary->avg_consumption??(round(collect($requisitionsGroup)->avg('approved_consumption'), 2)??0));
                $getGateInInfo->requisition_qty = round(collect($requisitionsGroup)->sum('total_require_qty'))??0;
                // $getGateInInfo->total_issue = round(collect($requisitionsGroup)->sum('total_issue_qty'),2)??0;
                $getGateInInfo->requisition_base_issue = $getGateInInfo->total_issue;
            }

            if(!empty($requsitionDataSummary->garment_qty) && $requsitionDataSummary->garment_qty > 0) {
                $getGateInInfo->clr_qty = $requsitionDataSummary->garment_qty;
            }
            $getGateInInfo->total_req = $getGateInInfo->clr_qty > 0?round($getGateInInfo->clr_qty*$getGateInInfo->avg_consumption,2):$getGateInInfo->requisition_qty;
            
            if($getGateInInfo->requisition_qty > $getGateInInfo->total_req){
               $getGateInInfo->requisition_qty = $getGateInInfo->total_req;
            }
            /*if($getGateInInfo->total_req > $getGateInInfo->requisition_qty){
               $getGateInInfo->total_req = $getGateInInfo->requisition_qty;
            }*/
            if(!in_array($ordClrExp[5], [2,5])) {
                $getGateInInfo->total_req = $getGateInInfo->requisition_qty;
            }
            $getGateInInfo->requisition_base_qty = round(collect($requisitionsGroup)->sum('total_require_qty'), 2)??0;
            // dd($getGateInInfo);
            // summary
            $result['top_summary'] = array_merge((array)$getGateInInfo, (array)$requsitionDataSummary);
            // dd($result['top_summary']);
            $result['shadeList'] = collect($rollDetails)->sortBy('shade_filter')->pluck('shade_filter')->unique()->values()->toArray()??[];
            // dd($rollDetails);
            $result['shrinkageList'] = collect($rollDetails)->sortBy('shrinkage_filter')->pluck('shrinkage_filter')->unique()->values()->toArray()??[];
            $result['widthList'] = collect($rollDetails)->sortBy('width_filter')->pluck('width_filter')->unique()->values()->toArray();
            $result['issueStatusList'] = collect($rollDetails)->pluck('issue_status')->unique()->values()->toArray();
            $result['reqStatusList'] = collect($rollDetails)->pluck('req_status')->unique()->values()->toArray();
            $result['statusList'] = collect($rollDetails)->pluck('status_filter')->unique()->values()->toArray();
            $result['rollList'] = collect($rollDetails)->pluck('roll_no')->unique()->values()->toArray();
            $result['rolls'] = collect($rollDetails)->values();
            $result['requisition_summary'] = $requisitionsGroup;
            $result['issue_rolls'] = $getIssueRoll;
            $result['unit_id'] = $unitId;
            $data['type'] = 'success';
            $data['values'] = $result;

            return response()->json($data, 200);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();

            return response()->json($data, 500);
        }
    }

    public function issuePendingFilter(Request $request)
    {
        $data['type'] = 'error';
        try {
            // dd($request->all());

            // Get the filters and selected rolls
            $filter = $request->search;
            $selectedRolls = $request->selected_rolls;

            // Initialize the rolls collection
            $rolls = collect($request->rolls);

            // Apply filters dynamically
            $filterConditions = [
                'rolls' => 'roll_no',
                'shrinkages' => 'shrinkage_filter',
                'widths' => 'width_filter',
                'shades' => 'shade_filter',
                'issue_status' => 'issue_status',
                'req_status' => 'req_status',
                'status' => 'status_filter',
            ];

            foreach ($filterConditions as $filterKey => $column) {
                if (!empty(Arr::get($filter, $filterKey))) {
                    $rolls = $rolls->whereIn($column, Arr::get($filter, $filterKey));
                }
            }

            // Mark the selected rolls as checked
            $rolls = $rolls->map(function($roll) use ($selectedRolls) {
                $roll['checked'] = in_array($roll['roll_no'], $selectedRolls);
                return $roll;
            });

            // Get the unique values for the lists
            $sortedRolls = $rolls->values();  // Reindex the collection

            $result['rolls'] = $sortedRolls->all();
            $result['shadeList'] = $sortedRolls->pluck('shade_filter')->unique()->sort()->values()->toArray();
            $result['shrinkageList'] = $sortedRolls->pluck('shrinkage_filter')->unique()->sort()->values()->toArray();
            $result['widthList'] = $sortedRolls->pluck('width_filter')->unique()->sort()->values()->toArray();
            $result['rollList'] = $sortedRolls->pluck('roll_no')->unique()->values()->toArray();
            $result['issueStatusList'] = $sortedRolls->pluck('issue_status')->unique()->values()->toArray();
            $result['reqStatusList'] = $sortedRolls->pluck('req_roll')->unique()->values()->toArray();
            $result['statusList'] = $sortedRolls->pluck('status_filter')->unique()->values()->toArray();

            // Prepare the final response data
            $data = [
                'type' => 'success',
                'values' => $result,
            ];

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function downloadSlip($id)
    {
        // $start_time = microtime(true);
        try {
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $department = department_by_id();
            $articles = article_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();

            $requisition = StoreInventoryRequisition::with('details')->findOrFail($id);

            $requisition->requisition_category = requisition_category_by_type($requisition->requisition_type);
            if($requisition->item_type == 1){
                $requisition->requisition_item = 'Fabric';
            }elseif($requisition->item_type == 2){
                $requisition->requisition_item = 'Accessories';
            }else{
                $requisition->requisition_item = 'Both';
            }

            $requisitionDetailIds = collect($requisition['details'])->pluck('id')->unique();
            $getIssueQuery = DB::table('mbm_store_inventory.st_issue_details as sid')
                ->leftJoin('mbm_store_inventory.st_issue as si', 'si.id', 'sid.issue_id')
                ->select('sid.requisition_details_id as details_id', DB::raw('SUM(sid.stock+sid.qty) as issue_qty'), 'si.created_by', 'si.employee_id', 'si.issue_date')
                ->whereIn('sid.requisition_details_id', $requisitionDetailIds)
                ->groupBy('sid.requisition_details_id')
                ->get();

            $issuedBy = null_clean_array($getIssueQuery->pluck('created_by')->unique()->filter()->toArray());
            $receivedBy = null_clean_array($getIssueQuery->pluck('employee_id')->unique()->filter()->toArray());
            $requisition->issue_date = $getIssueQuery->count() > 0 ? $getIssueQuery->first()->issue_date : '-';

            $getIssue = $getIssueQuery->pluck('issue_qty', 'details_id');
            /*$unit_id_get= DB::table("mr_order_entry as me")->select(
                "me.*")
                ->where('order_id',$requisition->order_id)
            ->first();*/

            $po_get= [];

            $style_get= DB::table("mr_style as ms")->select(
                "ms.stl_no")
            ->where('stl_id',$requisition->style_id)
            ->first();

            $buyer_get= DB::table("mr_buyer as mb")->select(
                "mb.b_shortname")
            ->where('b_id',$requisition->buyer_id)
            ->first();
            // $start_time = microtime(true);

            // $issuedBy = null_clean_array($requisition->pluck('issue_requisition_id')->unique()->filter()->toArray());
            $createdBy = null_clean_array($requisition->pluck('created_by')->unique()->filter()->toArray());
            $approvedBy = null_clean_array($requisition->pluck('approve_by')->unique()->filter()->toArray());
            $userIds = array_merge($issuedBy, $receivedBy, $createdBy, $approvedBy);
            // unset($issuedBy);
            unset($createdBy);
            unset($approvedBy);
            $user = DB::table("users as u")
                ->select(
                    "u.id as id",
                    "u.name as name",
                )
                ->whereIn('u.id', $userIds)
                ->get();
                $user =collect($user);
                // $execution_time = microtime(true) - $start_time; dd("Execution Time: " . $execution_time . " seconds");
                // $requisition->issued_by=$user->where('issue_requisition_id', $id)->first();
                $requisition->created_by=$user->where('id', $requisition->created_by)->first();
                $requisition->approve_by=$user->where('id', $requisition->approve_by)->first();
                $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_name']??'';
                $requisition->unit_logo = $unit[$requisition->unit_id]['hr_unit_logo']??'';
                $requisition->unit_address = $unit[$requisition->unit_id]['hr_unit_address']??'';
                $requisition->unit_telephone = $unit[$requisition->unit_id]['hr_unit_telephone']??'';
                $requisition->po_no = $po_get->po_no??'';
                $requisition->style_no = $style_get->stl_no??'';
                $requisition->buyer_name = $buyer_get->b_shortname??'';
                $requisition->order_code = DB::table('mr_order_entry')->where('order_id', $requisition->order_id)->pluck('order_code')->first()??'';
                if ($requisition->ref_order_id != null && $requisition->ref_order_id != $requisition->order_id) {
                    $requisition->ref_order_code = DB::table('mr_order_entry')->where('order_id', $requisition->ref_order_id)->pluck('order_code')->first()??'';
                } else {
                    $requisition->ref_order_code = '';
                }

                // $requisition->department_name = $department[$requisition->department_id]['hr_department_name']??'';

            $user = $user->keyBy('id');
            $receivedBy = '';
            $issuedBy = '';
            $requisition->details = collect($requisition->details)->map(function ($q) use ($user, $uom,$item,$color,$articles, $shades, $texs, $tapes, $sizes, $getIssue, &$receivedBy, &$issuedBy) {
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';

                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->color_name = $color[$q->clr_id]->clr_name??'';
                $clr_name = '';
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $color[$q->clr_id]->clr_name??'';
                    $clrAdd = $color[$q->clr_id]->clr_addt_name??'';
                    $clr_name = '#Color-'.$clr.' | '.$clrAdd;
                }
                $q->clr_name = $clr_name;
                $q->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uom[$q->uom_id]->measurement_name:'';
                // $art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->shade_name = $q->shade_id !=null?', #shade-'.$shades[$q->shade_id]->shade_name:'';
                $q->tex_name = $q->tex_id !=null?', #tex-'.$texs[$q->tex_id]->tex_name:'';
                $q->tape_name = $q->tape_id !=null?', #tape-'.$tapes[$q->tape_id]->tape_color:'';
                $q->size_name = $q->size_id !=null?', #size-'.$sizes[$q->size_id]->mr_product_pallete_name:'';
                $q->size_length_size = $q->size_length;
                $q->size_length = $q->size_length !=null?', #Length-'.$q->size_length:'';
                $q->description = $q->clr_name.$q->size_name.$q->tape_name.$q->size_length.$q->shade_name.$q->tex_name;
                $q->description = ltrim($q->description, ', #');
                $q->issue_qty = $getIssue[$q->id]??0;
                $q->received_by = isset($user[$q->employee_id]) && isset($user[$q->employee_id]->name) ? $user[$q->employee_id]->name : '';
                if (strlen($receivedBy) == 0 && strlen($q->received_by) > 0) {
                    $receivedBy = $q->received_by;
                }
                $q->issued_by = isset($user[$q->updated_by]) && isset($user[$q->updated_by]->name) ? $user[$q->updated_by]->name : '';
                if ($q->issue_qty > 0 && strlen($issuedBy) == 0 && strlen($q->issued_by) > 0) {
                    $issuedBy = $q->issued_by;
                }
                $q->grp_key = $q->item_id . '-' . $q->clr_id . '-' . $q->art_id;

                return $q;
            });
            
            $requisition->details = collect($requisition->details)->groupBy('grp_key')
                ->map(function ($q) {
                    $p = (object)[];
                    $p = $q->first();
                    $p->qty = collect($q)->sum('qty');
                    $p->total_require_qty = collect($q)->sum('total_require_qty');
                    $p->issue_qty = collect($q)->sum('issue_qty');
                    return $p;
                })->values()->toArray();
            $requisition->received_by = $receivedBy;
            $requisition->issued_by = $issuedBy;
            $requisition->total_require_qty = round(collect($requisition->details)->sum('total_require_qty'), 2)??0;
            $requisition->total_approved_qty = round(collect($requisition->details)->sum('qty'), 2)??0;
            $requisition->total_issue_qty = round(collect($requisition->details)->sum('issue_qty'), 2)??0;
            // dd($requisition->toArray());
            // $execution_time = microtime(true) - $start_time; dd("Execution Time: " . $execution_time . " seconds");
            // return view("store_inventory.requisition_view", compact("requisition"));

            // dd($requisition->details);
            // dd($requisition);
            $pdf = Pdf::loadView('store_inventory.requisition.requisition-operation-slip-download', compact('requisition'))
                ->setPaper('A4', 'portrait');

            return $pdf->stream('requisition-'.$requisition->requisition_no.'.pdf');

        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }

}
