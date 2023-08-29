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
        try {
            if (!isset($request['unit_id']) || intval($request['unit_id']) == 0)  throw new UserDisplayableException("Unit required!");
            
            if (!isset($request['opr_id']) || intval($request['opr_id']) == 0) throw new UserDisplayableException("Operation required!");
            
            if (!isset($request['production_date']) || intval($request['production_date']) == 0) throw new \Exception("Production date required!");

            if (!isset($request['line_id']) || intval($request['line_id']) == 0) throw new UserDisplayableException("Line required!");

            // get total production quantity group by order
            $totalProductionByOrderId = DB::table('daily_productions as dp')
                                            ->select('dp.order_id', 'odr.order_code', DB::raw('SUM(dp.prod_qty) as prod_qty'))
                                            ->leftJoin('pt_sewing_daily_line_targets as lt', 'lt.id', 'dp.pt_daily_line_target_id')
                                            ->leftJoin('hr_line as l', 'l.hr_line_id', 'lt.hr_line_id')
                                            ->leftJoin('mr_order_entry as odr', 'odr.order_id', 'dp.order_id')
                                            ->where('dp.mr_operation_type_id', $request['opr_id'])
                                            ->where('dp.prod_unit_id', $request['unit_id'])
                                            ->where('dp.prod_date', $request['production_date'])
                                            ->where('dp.prod_qty', '<>', 0)
                                            ->where('dp.status', 'In')
                                            ->where('l.hr_line_id', $request['line_id'])->groupBy('dp.order_id')->get()->keyBy('order_id');

            $orderIds = array_keys($totalProductionByOrderId->toArray());

            $bomCosting = DB::table('mr_order_bom_costing_booking as bom')
                                            ->select('bom.id as bom_id', 'bom.order_id', 'bom.uom', 'bom.consumption', 'bom.extra_percent', 'bom.item_description', DB::raw('FORMAT(((consumption / 100) * extra_percent) + consumption, 4) as unit_consumption'), 'i.id as item_id', 'i.item_name')
                                            ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
                                            ->leftJoin('mr_material_category as cat', 'cat.mcat_id', 'i.mcat_id')
                                            ->whereIn('bom.order_id', $orderIds)
                                            ->whereIn('cat.mcat_id', [2, 3]) // accessories
                                            ->get();
        
            $bomIds = $bomCosting->pluck('bom_id');

            // find alread requisitioned items
            $alreadyIssuedRequestionsData = [];
            $alreadyIssuedRequestions = SubStoreRequisitionIssueMaster::with('details')->whereIn('order_id', $orderIds)->get()->keyBy('order_id');
            
            $alreadyIssuedRequestions = $alreadyIssuedRequestions->map(function($issue) use (&$alreadyIssuedRequestionsData) {
                if (!isset($alreadyIssuedRequestionsData[$issue->order_id])) {
                    $alreadyIssuedRequestionsData[$issue->order_id] = [];
                }
                
                $issue->details->map(function($detail) use ($issue, &$alreadyIssuedRequestionsData) {
                    $alreadyIssuedRequestionsData[$issue->order_id][$detail->item_id] = $detail->toArray()['total_iss_qty'];
                });
            });

            // finding out the stock
            DB::enableQueryLog();
            $stocks = DB::table('mbm_store_inventory.st_inventory as si')
                        ->select("item_id", DB::raw("SUM(si.remaining_qty) as remaining_qty"), "cpd.mr_order_bom_costing_booking_id as bom_id", "cpd.pi_unit_price", "bom.order_id")
                        // ->select("*")
                        ->leftJoin('cm_pi_details as cpd', 'cpd.id', 'si.pi_details_id')
                        ->leftJoin('mr_order_bom_costing_booking as bom', 'bom.id', 'cpd.mr_order_bom_costing_booking_id')
                        ->whereIn('bom.id', $bomIds)
                        ->whereIn('bom.order_id', $orderIds)
                        ->groupBy('bom_id')
                        ->get()->keyBy('item_id');
            // dd($stocks);
            
            $bomCostingGrpByOrderId = $bomCosting->groupBy('order_id');
            $requisitionables = [];
            $totalProductionByOrderId->map(function($order, $order_id) use (&$requisitionables, $bomCostingGrpByOrderId, $stocks, $alreadyIssuedRequestionsData) {
                $requisitionables[$order->order_code] = [];

                $bomCostingGrpByOrderId[$order_id]->map(function($item, $itemId) use (&$requisitionables, $order, $order_id, $stocks, $alreadyIssuedRequestionsData) {
                    $stock = isset($stocks[$item->item_id]) && $stocks[$item->item_id]->order_id == $order_id ? $stocks[$item->item_id]->remaining_qty : 0;
                    $bomId = $item->bom_id;
                    $piUnitPrice = isset($stocks[$item->item_id]) && $stocks[$item->item_id]->order_id == $order_id ? $stocks[$item->item_id]->pi_unit_price : 0;
                    $reqQty = ceil(floatval($item->unit_consumption) * floatval($order->prod_qty)); // unit consumption is calculated from the database
                    $alreadyIssuedQty = isset($alreadyIssuedRequestionsData[$order_id]) && isset($alreadyIssuedRequestionsData[$order_id][$item->item_id]) ? intval($alreadyIssuedRequestionsData[$order_id][$item->item_id]) : 0;
                    $requisitionableQty = $reqQty - $alreadyIssuedQty;
                    if (!isset($requisitionables[$order->order_code])) $requisitionables[$order->order_code] = [];
                    $requisitionables[$order->order_code]['checked'] =  false;
                    if (!isset($requisitionables[$order->order_code]['details'])) $requisitionables[$order->order_code]['details'] = [];
                    $requisitionables[$order->order_code]['details'][$itemId] = [
                        'order_id' => $order_id,
                        'pi_unit_price' => $piUnitPrice,
                        'bom_id' => $bomId,
                        'uom' => $item->uom,
                        'consumption' => $item->consumption,
                        'extra_percent' => $item->extra_percent,
                        'item_id' => $item->item_id,
                        'item_name' => $item->item_name,
                        'item_description' => $item->item_description,
                        'per_unit_cost' => $item->unit_consumption,
                        'prod_qty' => $order->prod_qty,
                        'req_qty' => $reqQty,
                        'total_cost' => floatval($item->unit_consumption) * floatval($order->prod_qty),
                        'stock' => $stock,
                        'already_issued' => $alreadyIssuedQty, // this will come upon calculating requisition
                        'new_issue' => $stock < $requisitionableQty ? $stock : $requisitionableQty,
                        'checked' => false
                    ];
                });
            });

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
}