<?php

namespace App\Services\StoreInventory;

use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\SubStoreRequisition;
use App\Models\StoreInventory\SubStoreRequisitionIssueDetail;
use App\Models\StoreInventory\SubStoreRequisitionIssueMaster;

class SubStoreRequisitionService extends BaseService
{
    /**
     * Return requiistionables for sub store requisition
     *
     * @param array $request
     * @return array | \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory
     */
    public function getRequisitionables(array $request)
    {
        // dd($request);
        try {
            if(!empty($request['statement_no'])) {
                $totalProductionByOrderId = DB::table('mbm_production.bundle_statement_details as bsd')
                    ->select('bs.unit_id', 'o.order_id', 'o.mr_style_stl_id as stl_id', 'o.mr_buyer_b_id as buyer_id', 'o.order_code', 'o.order_qty', DB::raw('SUM(bsd.po_qty) as prod_qty'), 's.stl_no', 'bs.line_id', 'bs.statement_date', 'l.hr_line_name', 'l.hr_line_floor_id as floor_id',
                        DB::raw("
                            JSON_ARRAYAGG(
                                JSON_OBJECT(
                                    'po_no', p.po_no,
                                    'po_id', bsd.po_id,
                                    'qty', bsd.po_qty
                                )
                            ) as po_details
                        ")
                    )
                    ->leftJoin('mbm_production.bundle_statement as bs', 'bsd.bs_id', 'bs.id')
                    // ->leftJoin('daily_productions as d', 'bsd.prod_id', 'd.id')
                    ->leftJoin('mr_purchase_order as p', 'bsd.po_id', 'p.po_id')
                    ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                    ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                    ->leftJoin('hr_line as l', 'bs.line_id', 'l.hr_line_id')
                    ->where('bs.id', $request['statement_no'])
                    ->groupBy('o.order_id')
                    ->get()
                    ->keyBy('order_id');
                $statementIssue = DB::table('mbm_store_inventory.st_statement_issue')
                    ->where('st_id', $request['statement_no'])
                    ->select(
                        'order_id',
                        'bom_id',
                        DB::raw("SUM(issue_qty) as total_issue_qty")
                    )
                    ->groupBy(['order_id', 'bom_id'])
                    ->get();

                $unitId = collect($totalProductionByOrderId)->pluck('unit_id')->first()??0;
            } else {
                if (!isset($request['unit_id']) || intval($request['unit_id']) == 0)  throw new UserDisplayableException("Unit required!");
            
                if (!isset($request['opr_id']) || intval($request['opr_id']) == 0) throw new UserDisplayableException("Operation required!");
                
                if (!isset($request['production_date']) || intval($request['production_date']) == 0) throw new \Exception("Production date required!");

                if (!isset($request['line_id']) || intval($request['line_id']) == 0) throw new UserDisplayableException("Line required!");

                // get total production quantity group by order
                $totalProductionByOrderId = DB::table('daily_productions as dp')
                    ->select(
                        'dp.order_id', 'dp.prod_unit_id as unit_id', 'dp.stl_id', 'odr.order_code', 'odr.mr_buyer_b_id as buyer_id', 'odr.order_qty', DB::raw('SUM(dp.prod_qty) as prod_qty'), 'dp.e_stl_no as stl_no', 'l.hr_line_name', 'dp.prod_date as statement_date', 'lt.hr_line_id as line_id', 'l.hr_line_floor_id as floor_id',
                        DB::raw("
                            JSON_ARRAYAGG(
                                JSON_OBJECT(
                                    'po_no', dp.e_po_no,
                                    'po_id', dp.po_id,
                                    'qty', dp.prod_qty
                                )
                            ) as po_details
                        ")
                    )
                    ->leftJoin('pt_sewing_daily_line_targets as lt', 'lt.id', 'dp.pt_daily_line_target_id')
                    ->leftJoin('hr_line as l', 'l.hr_line_id', 'lt.hr_line_id')
                    ->leftJoin('mr_order_entry as odr', 'odr.order_id', 'dp.order_id')
                    ->where('dp.mr_operation_type_id', $request['opr_id'])
                    ->where('dp.prod_unit_id', $request['unit_id'])
                    ->where('dp.prod_date', $request['production_date'])
                    ->where('dp.prod_qty', '<>', 0)
                    ->where('dp.status', 'In')
                    ->where('l.hr_line_id', $request['line_id'])
                    ->groupBy('dp.order_id')
                    ->get()
                    ->keyBy('order_id');
                $unitId = $request['unit_id'];
            }

            $orderIds = array_keys($totalProductionByOrderId->toArray());
            if(empty($orderIds)) {
                return response()->json([
                    "message" => "No data found!"
                ], 400);
            }

            if(empty($request['statement_no'])) {
                $statementIssue = DB::table('mbm_store_inventory.st_inventory')
                    ->whereIn('order_id', $orderIds)
                    ->select('order_id', 'bom_id', DB::raw("SUM(issued_qty) as total_issue_qty"))
                    ->groupBy(['order_id', 'bom_id'])
                    ->get();
            }

            $statementIssue = $statementIssue
                ->groupBy('order_id')
                ->map(function ($orders) {
                    return $orders->pluck('total_issue_qty', 'bom_id');
                })
                ->toArray();

            $bomCosting = DB::table('mr_order_bom_costing_booking as bom')
                ->select('bom.id as bom_id', 'bom.order_id', 'bom.uom', 'bom.consumption', 'bom.extra_percent', 'bom.size', 'bom.item_description', DB::raw('FORMAT(((consumption / 100) * extra_percent) + consumption, 4) as unit_consumption'), 'i.id as item_id', 'i.item_name')
                ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
                // ->leftJoin('mr_material_category as cat', 'cat.mcat_id', 'i.mcat_id')
                ->whereIn('bom.order_id', $orderIds)
                // ->whereIn('cat.mcat_id', [2, 3]) // accessories
                ->where(function ($q){
                    $q->whereNotIn('i.ref_item', ['fabric', 'pocketing', 'interlining'])
                        ->orWhereNull('i.ref_item');
                })
                ->get();

            $bomIds = $bomCosting->pluck('bom_id');

            // find alread requisitioned items
            /*$alreadyIssuedRequestionsData = [];
            $alreadyIssuedRequestions = SubStoreRequisitionIssueMaster::with('details')->whereIn('order_id', $orderIds)->get()->keyBy('order_id');
            
            $alreadyIssuedRequestions = $alreadyIssuedRequestions->map(function($issue) use (&$alreadyIssuedRequestionsData) {
                if (!isset($alreadyIssuedRequestionsData[$issue->order_id])) {
                    $alreadyIssuedRequestionsData[$issue->order_id] = [];
                }
                
                $issue->details->map(function($detail) use ($issue, &$alreadyIssuedRequestionsData) {
                    $alreadyIssuedRequestionsData[$issue->order_id][$detail->item_id] = $detail->toArray()['total_iss_qty'];
                });
            });*/

            // finding out the stock
            $stocks = DB::table('mbm_store_inventory.st_inventory as inv')
                // ->select("item_id", DB::raw("SUM(si.remaining_qty) as remaining_qty"), "cpd.mr_order_bom_costing_booking_id as bom_id", "cpd.pi_unit_price", "bom.order_id")
                ->selectRaw("
                    inv.unit_id, inv.order_id, inv.item_id, inv.po_id, inv.cnt_id, inv.clr_id, inv.size_id, inv.tape_id, inv.size_name, inv.size_length, inv.shade_id, inv.tex_id, inv.thread_brand, inv.bom_id, inv.art_id, inv.remaining_qty, inv.booking_qty, inv.uom_id,
                    inv.id,
                    CONCAT_WS(
                        '-',
                        inv.unit_id, inv.order_id, inv.item_id, IFNULL(inv.po_id, 0), IFNULL(inv.cnt_id, 0), IFNULL(inv.clr_id, 0), IFNULL(inv.size_id, 0), IFNULL(inv.tape_id, 0), IFNULL(inv.size_name, 0), IFNULL(inv.size_length, 0), IFNULL(inv.shade_id, 0), IFNULL(inv.tex_id, 0), IFNULL(inv.thread_brand, 0), IFNULL(inv.bom_id, 0), IFNULL(inv.art_id, 0)
                    ) as group_key
                ")
                ->whereIn('inv.bom_id', $bomIds)
                ->whereIn('inv.order_id', $orderIds)
                ->where('inv.unit_id', $unitId)
                ->where('inv.remaining_qty', '>', 0)
                ->get();
            $poIds = collect($stocks)->where('po_id', '>', 0)->pluck('po_id')->unique()->values();
            $getPo = [];
            if(!empty($poIds)) {
                $getPo = DB::table('mr_purchase_order')
                    ->whereIn('po_id', $poIds)
                    ->pluck('po_no', 'po_id');
            }
            $items = item_by_id();
            $colors = material_color_by_id();
            $articles = article_by_id();
            $uoms = uom_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $thread_brands = thread_brand_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();
            $stockData = collect($stocks)->map(function($q)use($items, $colors, $articles, $uoms, $shades, $texs, $tapes, $sizes, $thread_brands, $totalProductionByOrderId, $getPo){
                $q->item_name = $items[$q->item_id]->item_name;
                $q->item_category = $items[$q->item_id]->mcat_id;
                $clr_name = '';
                if($q->clr_id != null && $q->clr_id != ''){
                    $clr = $colors[$q->clr_id]->clr_name??'';
                    $clrAdd = $colors[$q->clr_id]->clr_addt_name??'';
                    $clr_name = ', #Color: '.$clr.' | '.$clrAdd;
                }

                $q->uom_name = $q->uom_id !=null && $q->uom_id != '0'?$uoms[$q->uom_id]->measurement_name:'';
                // $art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $q->brand_id =  $q->thread_brand;
                $q->art_name = $q->art_id !=null?$articles[$q->art_id]->art_name:'';
                $shade_name = $q->shade_id !=null?', #Shade: '.$shades[$q->shade_id]->shade_name:'';
                $tex_name = $q->tex_id !=null?', #Tex: '.$texs[$q->tex_id]->tex_name:'';
                $thread_brand = $q->thread_brand !=null?', #Brand: '.$thread_brands[$q->thread_brand]->name:'';
                $tape_name = $q->tape_id !=null?', #Tape: '.$tapes[$q->tape_id]->tape_color:'';
                $size_name = $q->size_id > 0?', #Size: '.($sizes[$q->size_id]->mr_product_pallete_name??''):'';
                $q->size_length_size = $q->size_length;
                $size_length = $q->size_length !=null?', #Length: '.$q->size_length:'';
                $poNo = $q->po_id != null ?'#PO: '.($getPo[$q->po_id]??null):'';
                $q->description = $poNo.$clr_name.$size_name.$tape_name.$size_length.$shade_name.$thread_brand.$tex_name;
                $q->description = ltrim($q->description, ', #');
                return collect($q)->only(['id', 'unit_id', 'item_id', 'bom_id', 'order_id', 'remaining_qty', 'booking_qty', 'uom_name', 'item_name', 'size_length_size', 'art_name', 'description'])
                    ->merge([
                        'order_code' => $totalProductionByOrderId[$q->order_id]->order_code,
                        'issue_inv' => 0,
                        'issue_booking' => 0
                    ]);
            })->groupBy('bom_id', true);
            
            $bomCostingGrpByOrderId = $bomCosting->groupBy('order_id');
            $requisitionables = [];
            foreach ($totalProductionByOrderId as $order_id => $order) {
                $poDetails = json_decode($order->po_details, true);

                $poSummary = collect($poDetails)
                    ->groupBy('po_id')
                    ->map(function ($items) {
                        return [
                            'po_no' => $items->first()['po_no'],
                            'po_id' => $items->first()['po_id'],
                            'qty'   => $items->sum('qty'),
                        ];
                    })
                    ->values();

                $orderCode = $order->order_code;
                $requisitionables[$orderCode] = [
                    'checked'   => false,
                    'order_id'  => $order_id,
                    'order_no'  => $orderCode,
                    'stl_no'    => $order->stl_no,
                    'prod_qty'  => $order->prod_qty,
                    'unit_id'   => $order->unit_id,
                    'buyer_id'  => $order->buyer_id,
                    'stl_id'    => $order->stl_id,
                    'line_id'   => $order->line_id,
                    'order_qty' => $order->order_qty,
                    'line_name' => $order->hr_line_name,
                    'floor_id'  => $order->floor_id,
                    'details'   => [],
                    'statement_date' => $order->statement_date,
                    'po_details'     => $poSummary,
                ];
                if (!isset($bomCostingGrpByOrderId[$order_id])) {
                    continue;
                }
                foreach ($bomCostingGrpByOrderId[$order_id] as $itemId => $item) {

                    $stockInfo = collect($stockData[$item->bom_id]??[]);

                    $stockQty = $stockInfo->sum('remaining_qty') ?? 0;

                    // Required quantity
                    $reqQty = (int) ceil(
                        (float) $item->unit_consumption * (float) $order->prod_qty
                    );

                    // Already issued
                    $alreadyIssuedQty = (!empty($statementIssue[$order_id]) && !empty($statementIssue[$order_id][$item->bom_id]))?($statementIssue[$order_id][$item->bom_id] ?? 0):0;

                    // Remaining requisition able qty
                    $requisitionableQty = max(0, $reqQty - $alreadyIssuedQty);

                    $requisitionables[$orderCode]['details'][$itemId] = [
                        'order_id'        => $order_id,
                        'bom_id'          => $item->bom_id,
                        'uom'             => $item->uom,
                        'consumption'     => $item->consumption,
                        'extra_percent'   => $item->extra_percent,
                        'unit_id'         => $unitId,
                        'item_id'         => $item->item_id,
                        'item_name'       => $item->item_name,
                        'item_description'=> $item->item_description,
                        'per_unit_cost'   => $item->unit_consumption,
                        'prod_qty'        => $order->prod_qty,
                        'req_qty'         => $reqQty,
                        'total_cost'      => (float) $item->unit_consumption * (float) $order->prod_qty,
                        'stock'           => $stockQty,
                        'already_issued'  => $alreadyIssuedQty,
                        'new_issue'       => min($stockQty, $requisitionableQty),
                        'checked'         => false,
                        'stock_info'      => $stockInfo->values(),
                        'issue_qty'       => 0,
                        'remarks'         => null,
                    ];
                }
            }
            // dd($requisitionables);
            return $requisitionables;
            
        } catch (\Exception $e) {
            return response()->json([
                "message" => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Store order wise sub store requisition as issue and return
     *
     * @param array $request
     * @return array | \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory
     */
    public function store($request)
    {
        DB::beginTransaction();
        try {
            if (count($request['requisitionables']) == 0) throw new UserDisplayableException('Please select requisitionables.');

            // filter the empty issue row, resulting only requisitionables
            $requitionables = collect($request['requisitionables'])->filter(function($requisition) {
                return intval($requisition['new_issue']) > 0; // this has either 0 or > 0 value
            })->groupBy('order_id');

            if ($requitionables->count() == 0) throw new UserDisplayableException('Please select requisitionables or you selected requisitionables doesn\'t have issue quantity.');

            $code = Carbon::now()->format('ym').Str::upper(Str::random(6));
            $subStoreRequisition = SubStoreRequisition::create([
                'code' => $code,
                'req_date' => $request['production_date'],
                'unit_id' => $request['unit_id'],
                'opr_id' => $request['opr_id'],
                'line_id' => $request['line_id'],
                'received_by' => $request['received_by']
            ]);
            
            // group by requisitionables by order id
            $requitionables->map(function($requisition, $orderId) use ($request, $subStoreRequisition) {
                // create sub store requisition issue master for each order id group
                $master = SubStoreRequisitionIssueMaster::create(
                    [
                        'requisition_id' => $subStoreRequisition->id,
                        'order_id' => $orderId,
                        'prod_qty' => $requisition->first()['prod_qty']
                    ]
                );

                $requisition->map(function($item) use ($master, $orderId) {
                    
                    $detail = SubStoreRequisitionIssueDetail::create(
                        [
                            'master_id' => $master->id,
                            'mr_order_bom_costing_booking_id' => $item['bom_id'],
                            'item_id' => $item['item_id'],
                            'unit_consumption' => $item['per_unit_cost'],
                            'req_qty' => $item['req_qty'],
                            'pi_unit_price' => $item['pi_unit_price']
                        ]
                    );

                    // search remaining quantity from st_inventory group by item id on collection
                    $stocks = DB::table('mbm_store_inventory.st_inventory as si')
                                ->select("si.id", "si.item_id", "si.remaining_qty")
                                // ->select("*")
                                ->leftJoin('cm_pi_details as cpd', 'cpd.id', 'si.pi_details_id')
                                ->leftJoin('mr_order_bom_costing_booking as bom', 'bom.id', 'cpd.mr_order_bom_costing_booking_id')
                                ->where('bom.id', $item['bom_id'])
                                ->where('si.item_id', $item['item_id'])
                                ->where('si.order_id', $orderId)
                                ->orderBy('si.id', 'asc')
                                ->get();
                    // dd($stocks);
                    if (count($stocks) > 0) {
                        // consider the $stocks as STACK data structure and distribute element as 0 - n
                        // loop throw the stack issue the required quantity and update the remaining quantity
                        $stock = 0;
                        $remainingIssuableQty = intval($item['new_issue']);

                        $remainingQtyToBeUpdated = 0;
                        
                        foreach($stocks as $stock) {
                            // if remaining issuable quantity is 0 break the loop
                            if ($remainingIssuableQty == 0) {
                                break;
                            }

                            // if stock quantity is greater or equal to requisition quantity
                            if (intval(($stock->remaining_qty)) >= $remainingIssuableQty) {
                                $detail->issueDetails()->attach(
                                    $stock->id,
                                    [
                                        'iss_qty' => $remainingIssuableQty, // full issue
                                        'created_by' => auth()->user()->id,
                                        'created_at' => Carbon::now()
                                    ]
                                );

                                $remainingQtyToBeUpdated = intval(($stock->remaining_qty)) - $remainingIssuableQty;
                                
                                DB::table('mbm_store_inventory.st_inventory as si')->where('si.id', $stock->id)->update(['si.remaining_qty' => $remainingQtyToBeUpdated]);

                                break;
                            }

                            // if no remaining quantity continue the loop
                            if (intval(($stock->remaining_qty)) == 0) {
                                continue;
                            }

                            // if remaining stock is less than requisition quantity
                            if (intval(($stock->remaining_qty)) < $remainingIssuableQty) {
                                $detail->issueDetails()->attach(
                                    $stock->id,
                                    [
                                        'iss_qty' => intval(($stock->remaining_qty)),
                                        'created_by' => auth()->user()->id,
                                        'created_at' => Carbon::now()
                                    ]
                                );
                                
                                $remainingIssuableQty -= intval(($stock->remaining_qty));
                                
                                DB::table('mbm_store_inventory.st_inventory as si')->where('si.id', $stock->id)->update(['si.remaining_qty' => 0]);
                            }
                        }

                        $detail->total_iss_qty = $detail->issueDetails()->sum('iss_qty');
                        $detail->update();     
                    }
                });
            });

            DB::commit();
            
            // return as sub store requisitionables
            return $this->getRequisitionables($request);
        } catch (\Exception $e) {
            $data['type'] = 'error';

            $data['message'] = "Something went wrong. Ref: " . error_logger($e);

            if ($e instanceof UserDisplayableException) {
                $data['message'] = $e->getMessage();
            }

            return $data;
        }
    }

    public function getAllRequisitions()
    {
        $requisitions = DB::table('sub_store_requisitions as r')
                            ->select('r.code', 'r.req_date', 'u.hr_unit_short_name as unit', 'u.hr_unit_name as unit_name', 'u.hr_unit_address as unit_address', 'u.hr_unit_logo as unit_logo', 'f.hr_floor_name as floor', 'l.hr_line_name as line', 'o.opr_name as operation', 'odr.order_code', 'm.prod_qty', 'i.item_name', 'sd.id as detail_id', 'sd.mr_order_bom_costing_booking_id as bom_id', 'sd.unit_consumption as consumption', 'sd.req_qty', 'sd.total_iss_qty', 'sd.pi_unit_price as pi_price', 'rsp.st_inventory_id', 'rsp.iss_qty', 'r.created_at', 'w.name as created_by', 'x.name as received_by')
                            ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'r.unit_id')
                            ->leftJoin('mr_operation as o', 'o.opr_id', 'r.opr_id')
                            ->leftJoin('hr_line as l', 'l.hr_line_id', 'r.line_id')
                            ->leftJoin('hr_floor as f', 'f.hr_floor_id', 'l.hr_line_floor_id')
                            ->leftJoin('sub_store_requisition_issue_master as m', 'm.requisition_id', 'r.id')
                            ->leftJoin('mr_order_entry as odr', 'odr.order_id', 'm.order_id')
                            ->leftJoin('sub_store_requisition_issue_details as sd', 'sd.master_id', 'm.id')
                            ->leftJoin('mr_cat_item as i', 'i.id', 'sd.item_id')
                            ->leftJoin('sub_store_requisition_issue_st_inventory_pivot as rsp', 'rsp.sub_store_requisition_issue_detail_id', 'sd.id')
                            ->leftJoin('users as w', 'w.id', 'r.created_by')
                            ->leftJoin('users as x', 'x.id', 'r.received_by')
                            ->orderBy('r.created_at', 'desc')
                            ->get();

        if (request()->has('search') && strlen(request()->search) > 2) {
            $search = strtolower(request()->search);
            $requisitions = $requisitions->filter(function ($requisition) use ($search) {
                return false !== strpos($requisition->req_date, $search) 
                        || false !== strpos(strtolower($requisition->unit), $search) 
                        || false !== strpos(strtolower($requisition->code), $search) 
                        || false !== strpos(strtolower($requisition->unit_name), $search) 
                        || false !== strpos(strtolower($requisition->floor), $search) 
                        || false !== strpos(strtolower($requisition->line), $search) 
                        || false !== strpos(strtolower($requisition->order_code), $search) 
                        || false !== strpos(strtolower($requisition->item_name), $search) 
                        || false !== strpos(strtolower($requisition->created_by), $search)
                        || false !== strpos(strtolower($requisition->received_by), $search);
            });
        }

        $data = [];

        $requisitions->map(function($requisition) use (&$data) {
            $code = $requisition->code;
            
            if (!isset($data[$code])) $data[$code] = [];
            $data[$code]['date'] = $requisition->req_date;
            $data[$code]['code'] = $requisition->code;

            if (!isset($data[$code]['unit'])) $data[$code]['unit'] = [];
            $data[$code]['unit']['short_name'] = $requisition->unit;
            $data[$code]['unit']['name'] = $requisition->unit_name;
            $data[$code]['unit']['address'] = $requisition->unit_address;
            $data[$code]['unit']['logo'] = $requisition->unit_logo;
            $data[$code]['floor_n_line'] = $requisition->line . ' of ' . $requisition->floor;
            $data[$code]['operation'] = $requisition->operation;

            if (!isset($data[$code]['orders'])) $data[$code]['orders'] = [];
            $order = $requisition->order_code . " (" . $requisition->prod_qty . ")";
            if (!in_array($order, $data[$code]['orders'])) $data[$code]['orders'][] = $order;

            $data[$code]['items'][$requisition->detail_id] = $requisition->item_name . ' (' . ceil($requisition->total_iss_qty) . ')';

            $data[$code]['details'][$requisition->order_code]['prod_qty'] = $requisition->prod_qty;
            if (!isset($data[$code]['details'][$requisition->order_code]['details'])) $data[$code]['details'][$requisition->order_code]['details'] = [];
            if (!isset($data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id])) $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id] = [];

            $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['bom_id'] = $requisition->bom_id;
            $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['detail_id'] = $requisition->detail_id;
            $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['item'] = $requisition->item_name;
            $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['total_iss_qty'] = ceil($requisition->total_iss_qty);
            $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['pi_price'] = $requisition->pi_price;
            $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['consumption'] = $requisition->consumption;
            $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['consumption'] = sprintf("%0.4f", $requisition->consumption);
            if (!isset($data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id])) $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id] = [];
            if (!isset($data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['details'])) $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['details'] = [];
            if (!isset($data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['details'][$requisition->st_inventory_id])) $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['details'][$requisition->st_inventory_id] = [];

            $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['details'][$requisition->st_inventory_id]['st_inventory'] = $requisition->st_inventory_id;
            $data[$code]['details'][$requisition->order_code]['details'][$requisition->bom_id]['details'][$requisition->st_inventory_id]['iss_qty'] = ceil($requisition->iss_qty);

            $data[$code]['issued_by'] = $requisition->created_by;
            $data[$code]['received_by'] = $requisition->received_by;

        });
        
        return collect($data)->paginate(10);
    }

    public function getOtherInfoData(array $request)
    {
        // dd($request);
        try {
            $stockQuery = DB::table('mbm_store_inventory.st_inventory as inv')
                ->selectRaw("
                    inv.unit_id, inv.order_id, inv.item_id, inv.po_id, inv.cnt_id, inv.clr_id, inv.size_id, inv.tape_id, inv.size_name, inv.size_length, inv.shade_id, inv.tex_id, inv.thread_brand, inv.bom_id, inv.art_id, inv.remaining_qty, inv.booking_qty, inv.uom_id,
                    inv.id,
                    o.order_code, s.stl_no,
                    CONCAT_WS(
                        '-',
                        inv.unit_id, inv.order_id, inv.item_id, IFNULL(inv.po_id, 0), IFNULL(inv.cnt_id, 0), IFNULL(inv.clr_id, 0), IFNULL(inv.size_id, 0), IFNULL(inv.tape_id, 0), IFNULL(inv.size_name, 0), IFNULL(inv.size_length, 0), IFNULL(inv.shade_id, 0), IFNULL(inv.tex_id, 0), IFNULL(inv.thread_brand, 0), IFNULL(inv.bom_id, 0), IFNULL(inv.art_id, 0)
                    ) as group_key
                ")
                ->join('mbm_store_inventory.st_accessories_details as ad', 'inv.acc_code', 'ad.barcode')
                ->leftJoin('mr_order_entry as o', 'inv.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->where('inv.remaining_qty', '>', 0)
                ->where('inv.unit_id', $request['unit_id'])
                ->where('inv.item_id', $request['item_id']);
            if(!empty($request['inv_id'])) {
                $stockQuery->whereNotIn('inv.id', $request['inv_id']);
            }
            // filter

            $stocks = $stockQuery->get();
            // dd($stocks);
            $poIds = collect($stocks)->where('po_id', '>', 0)->pluck('po_id')->unique()->values();
            $getPo = [];
            if(!empty($poIds)) {
                $getPo = DB::table('mr_purchase_order')
                    ->whereIn('po_id', $poIds)
                    ->pluck('po_no', 'po_id');
            }
            $items = item_by_id();
            $colors = material_color_by_id();
            $articles = article_by_id();
            $uoms = uom_by_id();
            $shades = thread_shade_by_id();
            $texs = thread_tex_by_id();
            $threadBrands = thread_brand_by_id();
            $tapes = tape_color_by_id();
            $sizes = size_by_id();
            $country = country_by_id();

            $stockData = $stocks->map(function ($q) use (
                $items, $colors, $articles, $uoms,
                $shades, $texs, $tapes, $sizes,
                $threadBrands, $getPo, $country
            ) {
                $item = $items[$q->item_id] ?? null;

                $q->item_name     = $item->item_name ?? null;
                $q->item_category = $item->mcat_id ?? null;
                $q->uom_name      = $uoms[$q->uom_id]->measurement_name ?? null;
                $q->art_name      = $articles[$q->art_id]->art_name ?? null;

                $q->clr_name     = $colors[$q->clr_id]->clr_name ?? null;
                $q->shade_name   = $shades[$q->shade_id]->shade_name ?? null;
                $q->tex_name     = $texs[$q->tex_id]->tex_name ?? null;
                $q->thread_brand = $threadBrands[$q->thread_brand]->name ?? null;
                $q->tape_name    = $tapes[$q->tape_id]->tape_color ?? null;
                $q->size_name    = $sizes[$q->size_id]->mr_product_pallete_name ?? null;
                $q->country_name = $country[$q->cnt_id]->cnt_name ?? null;

                $q->size_length_size = $q->size_length ?? null;
                $q->poNo             = $getPo[$q->po_id] ?? null;

                /* =====================
                   DESCRIPTION BUILDER
                ====================== */
                $q->description = collect([
                    'PO'      => $q->poNo,
                    'Country' => $q->country_name,
                    'Color'   => $q->clr_name,
                    'Size'    => $q->size_name,
                    'Length'  => $q->size_length,
                    'Tape'    => $q->tape_name,
                    'Shade'   => $q->shade_name,
                    'Brand'   => $q->thread_brand,
                    'Tex'     => $q->tex_name,
                ])
                    ->filter()
                    ->map(fn ($v, $k) => "{$k}: {$v}")
                    ->implode(', ');
                // dd($q->description);
                $q->issue_inv     = 0;
                $q->issue_booking = 0;
                $q->checked       = false;

                /* =====================
                   CLEANUP (CORRECT)
                ====================== */
                unset(
                    $q->po_id,
                    $q->cnt_id,
                    $q->art_id,
                    $q->clr_id,
                    $q->size_id,
                    $q->tape_id,
                    $q->shade_id,
                    $q->uom_id
                );

                return $q;
            });
            // dd($stockData);
            return response()->json([
                'type' => 'success',
                'values' => $stockData
            ]);
        } catch (\Exception $e) {
            // dd($e->getMessage());
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}