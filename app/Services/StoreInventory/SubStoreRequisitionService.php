<?php

namespace App\Services\StoreInventory;

use Carbon\Carbon;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;
use App\Exceptions\UserDisplayableException;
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
                    $requisitionables[$order->order_code][$itemId] = [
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
            
            // group by requisitionables by order id
            $requitionables->map(function($requisition, $orderId) use ($request) {
                // create sub store requisition issue master for each order id group
                $subStoreRequisitionIssueMaster = SubStoreRequisitionIssueMaster::where('req_date', $request['production_date'])
                                                                                    ->where('unit_id', $request['unit_id'])
                                                                                    ->where('opr_id', $request['opr_id'])
                                                                                    ->where('line_id', $request['line_id'])
                                                                                    ->where('order_id', $orderId)
                                                                                    ->where('prod_qty', $requisition->first()['prod_qty']);
                
                if ($subStoreRequisitionIssueMaster->exists()) {
                    $master = $subStoreRequisitionIssueMaster->first();
                } else {
                    $master = SubStoreRequisitionIssueMaster::create(
                        [
                            'req_date' => $request['production_date'],
                            'unit_id' => $request['unit_id'],
                            'opr_id' => $request['opr_id'],
                            'line_id' => $request['line_id'],
                            'order_id' => $orderId,
                            'prod_qty' => $requisition->first()['prod_qty']
                        ]
                    );
                }
                $requisition->map(function($item) use ($master, $orderId) {
                    // create sub store requisition issue details
                    $subStoreRequisitionIssueDetails = SubStoreRequisitionIssueDetail::where('master_id', $master->id)
                                                    ->where('mr_order_bom_costing_booking_id', $item['bom_id'])
                                                    ->where('item_id', $item['item_id'])
                                                    ->where('unit_consumption', $item['per_unit_cost'])
                                                    ->where('req_qty', $item['req_qty'])
                                                    ->where('pi_unit_price', $item['pi_unit_price']);

                    if ($subStoreRequisitionIssueDetails->exists()) {
                        $detail = $subStoreRequisitionIssueDetails->first();
                    } else {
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
                    }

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
}