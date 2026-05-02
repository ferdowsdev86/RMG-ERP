<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exceptions\UserDisplayableException;
use App\Http\Controllers\Controller;
use App\Models\Merch\Brand;
use App\Models\Merch\Operation;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Models\StoreInventory\StoreInventoryRequisitionDetails;
use App\Services\StoreInventory\SubStoreRequisitionService;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class SubStoreRequisitionController extends Controller
{
    public $service;

    /**
     * Undocumented function
     *
     * @param SubStoreRequisitionService $service
     */
    public function __construct(SubStoreRequisitionService $service)
    {
        $this->service = $service;
    }

    /**
     * Undocumented function
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $data['units'] = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values();
        $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->where('opr_id', 2)->get();
        $data['current_date'] = now()->format('Y-m-d');
        $users = User::select('id', 'name', 'associate_id')->limit(10)->get();
        
        $data['users'] = [];
        $users->map(function($user) use (&$data) {
            $data['users'][] = [
                'value' => $user->id,
                'text' => $user->associate_id . ' | ' . $user->name
            ];
        });

        return view('store_inventory.sub_store_requisition.index', compact('data'));
    }

    public function getAvailableLines(Request $request)
    {
        try {
            if (!$request->has('unit_id') || intval($request->unit_id) == 0)  throw new UserDisplayableException("Unit required!");
            
            if (!$request->has('opr_id') || intval($request->opr_id) == 0) throw new UserDisplayableException("Operation required!");
            
            if (!$request->has('production_date') || intval($request->production_date) == 0) throw new UserDisplayableException("Production date required!");

            $lines = DB::table('daily_productions as dp')
                ->select('l.hr_line_id', 'l.hr_line_name', 'f.hr_floor_id', 'f.hr_floor_name')
                ->join('pt_sewing_daily_line_targets as lt', 'lt.id', 'dp.pt_daily_line_target_id')
                ->join('hr_line as l', 'l.hr_line_id', 'lt.hr_line_id')
                ->join('hr_floor as f', 'f.hr_floor_id', 'l.hr_line_floor_id')
                ->where('dp.mr_operation_type_id', $request->opr_id)
                ->where('dp.prod_unit_id', $request->unit_id)
                ->where('dp.prod_date', $request->production_date)
                ->where('dp.prod_qty', '<>', 0)
                ->where('dp.status', 'In')->distinct()
                ->get();
            
            $lines = $lines->map(function($line) {
                $tmp = [
                    'hr_line_id' => $line->hr_line_id,
                    'hr_line_name' => $line->hr_line_name . ' of ' . $line->hr_floor_name,
                ];
                
                return $tmp;
            });

            return response()->json($lines);
        } catch (\Exception $e) {
            return response()->json([
                "message" => $e->getMessage()
            ], 400);
        }
    }

    public function getRequisitionables(Request $request)
    {
        $requisitionables = $this->service->getRequisitionables($request->all());

        return response()->json($requisitionables);
    }

    public function getOtherInfo(Request $request)
    {
        $data = $this->service->getOtherInfoData($request->all());
        return $data;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $requisitions = $this->service->store($request->all());

        $status = 200;
        if (isset($requisitions['type']) && $requisitions['type'] == 'error') {
            $status = 400;
        }
        
        return response()->json($requisitions, $status);
    }

    /**
     * Undocumented function
     *
     * @return \Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function history()
    {
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $data['units'] = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values();
        $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->where('opr_id', 2)->get();
        $data['current_date'] = now()->format('Y-m-d');

        // $this->service->getAllRequisitions();

        return view('store_inventory.sub_store_requisition.list', compact('data'));
    }

    public function xhrHistory()
    {
        return JsonResource::collection($this->service->getAllRequisitions());
    }

    public function saveIssue(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();

        try {
            $employeeId = $request->employee_id;
            $orders = $request->orders ?? [];

            if (empty($orders)) {
                throw new \Exception("No data found");
            }

            $employee = DB::table('hr_as_basic_info')
                ->select('as_floor_id', 'as_department_id', 'as_line_id')
                ->where('as_id', $employeeId)
                ->first();

            $departmentId = $employee->as_department_id ?? null;
            $issueDate = date('Y-m-d');
            $itemType = 2;
            $statementData = [];

            foreach ($orders as $order) {

                $requisition = StoreInventoryRequisition::create([
                    'requisition_date' => $issueDate,
                    'requisition_no'   => StoreInventoryRequisition::generateRequisitionNo(10),
                    'unit_id'          => $order['unit_id'],
                    'style_id'         => $order['stl_id'],
                    'order_id'         => $order['order_id'],
                    'buyer_id'         => $order['buyer_id'],
                    'item_type'        => $itemType,
                    'requisition_type' => 0,
                    'approve_by'       => auth()->id(),
                    'created_by'       => auth()->id(),
                    'status'           => 1,
                    'delivery_status'  => 1,
                    'remarks'          => $request->remarks??null,
                    'requisition_qty'  => $order['total_issue_qty'],
                ]);

                $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId([
                    'requisition_id'   => $requisition->id,
                    'unit_id'          => $order['unit_id'],
                    'buyer_id'         => $order['buyer_id'],
                    'issue_date'       => $issueDate,
                    'floor_id'         => $order['floor_id'],
                    'line_id'          => $order['line_id'],
                    'employee_id'      => $employeeId,
                    'ref_order_id'     => $order['order_id'],
                    'department_id'    => $departmentId,
                    'issue_no'         => $this->getIssueNo($order['unit_id'], 'F'),
                    'type'             => $itemType,
                    'style_no'         => $order['stl_no'] ?? null,
                    'order_no'         => $order['order_no'] ?? null,
                    'created_by'       => auth()->id(),
                    'created_at'       => now(),
                    'category'         => 1,
                    'issue_qty'        => $order['total_issue_qty'],
                    'sewing_floor_id'  => $order['floor_id'],
                ]);

                foreach ($order['items'] as $item) {

                    foreach ($item['stock_info'] as $stock) {

                        $issueInv = (float) ($stock['issue_inv'] ?? 0);
                        $issueBooking = (float) ($stock['issue_booking'] ?? 0);
                        $issueQty = $issueInv + $issueBooking;

                        if ($issueQty <= 0) {
                            continue;
                        }

                        $sourceInventory = StInventory::where('id', $stock['inv_id'])
                            ->lockForUpdate()
                            ->first();

                        if (!$sourceInventory) {
                            throw new \Exception("Inventory not found ID: {$stock['inv_id']}");
                        }

                        if ($issueQty > $sourceInventory->remaining_qty) {
                            throw new \Exception("Stock exceeded for inv_id: {$stock['inv_id']}");
                        }

                        $isOtherOrder = (int) $sourceInventory->order_id !== (int) $item['order_id'];
                        $issueInventory = $sourceInventory;
                        $sourceInvId = $sourceInventory->id;
                        $remainingQty = 0;

                        if ($isOtherOrder) {

                            $newAccCode = $this->makeNewAccCode($sourceInventory->acc_code);

                            $sourceAccessories = StAccessoriesDetail::where('barcode', $sourceInventory->acc_code)
                                ->lockForUpdate()
                                ->first();

                            if (!$sourceAccessories) {
                                throw new \Exception("Accessories details not found barcode: {$sourceInventory->acc_code}");
                            }

                            $newAccessoriesData = $sourceAccessories->replicate()->toArray();
                            unset($newAccessoriesData['id']);

                            $newAccessoriesData = array_merge($newAccessoriesData, [
                                'barcode'     => $newAccCode,
                                'gi_order_id' => $item['order_id'],
                                'order_id'    => $item['order_id'],
                                'qty'         => $issueQty,
                                'receive_qty' => $issueQty,
                                'created_at'  => now(),
                                'updated_at'  => now(),
                            ]);

                            StAccessoriesDetail::create($newAccessoriesData);

                            $sourceAccessories->update([
                                'qty'         => max((float) $sourceAccessories->qty - $issueQty, 0),
                                'receive_qty' => max((float) $sourceAccessories->receive_qty - $issueQty, 0),
                                'updated_at'  => now(),
                            ]);

                            $newInventoryData = $sourceInventory->replicate()->toArray();
                            unset($newInventoryData['id']);

                            $newInventoryData = array_merge($newInventoryData, [
                                'acc_code'      => $newAccCode,
                                'order_id'      => $item['order_id'],
                                'bom_id'        => $item['bom_id'],
                                'item_id'       => $item['item_id'],
                                'qty'           => $issueQty,
                                'remaining_qty' => 0,
                                'issued_qty'    => $issueQty,
                                'roll_stage'    => 99,
                                'created_at'    => now(),
                                'updated_at'    => now(),
                            ]);

                            $issueInventory = StInventory::create($newInventoryData);

                            $sourceInventory->update([
                                'qty'           => max((float) $sourceInventory->qty - $issueQty, 0),
                                'remaining_qty' => max((float) $sourceInventory->remaining_qty - $issueQty, 0),
                                'updated_at'    => now(),
                            ]);

                        } else {

                            $remainingQty = max((float) $sourceInventory->remaining_qty - $issueQty, 0);

                            $sourceInventory->update([
                                'remaining_qty' => $remainingQty,
                                'issued_qty'    => (float) $sourceInventory->issued_qty + $issueQty,
                                'roll_stage'    => 99,
                                'updated_at'    => now(),
                            ]);
                        }

                        $requisitionDetails = StoreInventoryRequisitionDetails::create([
                            'requisition_id'    => $requisition->id,
                            'item_id'           => $item['item_id'],
                            'uom_id'            => $issueInventory->uom_id,
                            'qty'               => $issueInv,
                            'clr_id'            => $issueInventory->clr_id,
                            'size_id'           => $issueInventory->size_id,
                            'shade_id'          => $issueInventory->shade_id,
                            'size_length'       => $issueInventory->size_length,
                            'tex_id'            => $issueInventory->tex_id,
                            'garment_qty'       => $order['order_qty'] ?? 0,
                            'total_issue_qty'   => $issueQty,
                            'total_require_qty' => $issueQty,
                            'available_qty'     => $remainingQty,
                            'tape_id'           => $issueInventory->tape_id,
                            'brand_id'          => $issueInventory->thread_brand,
                            'remarks'           => $stock['remarks'] ?? null,
                            'final_require_qty' => $issueQty,
                            'art_id'            => $issueInventory->art_id,
                            'require_garment'   => $item['required_qty'] ?? 0,
                            'created_at'        => now(),
                            'created_by'        => auth()->id(),
                        ]);

                        DB::table('mbm_store_inventory.st_issue_details')->insert([
                            'issue_id'               => $issueId,
                            'order_id'               => $issueInventory->order_id,
                            'item_id'                => $item['item_id'],
                            'clr_id'                 => $issueInventory->clr_id,
                            'uom_id'                 => $issueInventory->uom_id,
                            'qty'                    => $issueInv,
                            'balance_qty'            => $remainingQty,
                            'req_qty'                => $issueQty,
                            'requisition_details_id' => $requisitionDetails->id,
                            'description'            => $stock['remarks'] ?? null,
                            'order_qty'              => $order['order_qty'] ?? 0,
                            'shade'                  => $issueInventory->shade_id,
                            'booking_qty'            => $issueBooking,
                            'ref_order_id'           => $isOtherOrder ? $sourceInventory->order_id : null,
                            'ref_inv'                => $isOtherOrder ? $sourceInvId : null,
                            'created_at'             => now(),
                        ]);
                    }

                    if (!empty($request->statement_no)) {
                        $statementData[] = [
                            'st_id'      => $request->statement_no,
                            'item_id'    => $item['item_id'],
                            'bom_id'     => $item['bom_id'],
                            'order_id'   => $item['order_id'],
                            'issue_qty'  => $item['issue_qty'],
                            'req_id'     => $requisition->id,
                            'issue_id'   => $issueId,
                            'issue_date' => date('Y-m-d'),
                            'created_at' => now(),
                        ];
                    }
                }
            }

            if (!empty($statementData)) {
                DB::table('mbm_store_inventory.st_statement_issue')->insert($statementData);
            }

            DB::commit();

            return response()->json([
                'type' => 'success',
                'message' => 'Issue completed successfully',
                'url' => url("/store_inventory/store-issue")
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function makeNewAccCode($existingAccCode)
    {
        $lastCode = DB::table('mbm_store_inventory.st_inventory')
            ->where('acc_code', 'LIKE', $existingAccCode . '%')
            ->orderBy('id', 'desc')
            ->value('acc_code');

        if (!$lastCode) {
            return $existingAccCode . '01';
        }

        if ($lastCode == $existingAccCode) {
            return $existingAccCode . '01';
        }

        return (string) ((int) $lastCode + 1);
    }

     public function getIssueNo($unitId, $category=null)
    {
        $date = date('ymd');
        $getIssueNo = DB::table('mbm_store_inventory.st_issue')
            ->where('unit_id', $unitId)
            ->whereDate('created_at', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->pluck('issue_no')
            ->first();
        $no = $category.$date.'-'.$unitId.'0001';
        if($getIssueNo != ''){
            $noExpl = explode('-', $getIssueNo);
            if(isset($noExpl[1])){
                $newNo = (int)$noExpl[1]+1;
                $no = $category.$date.'-'.$newNo;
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
                $isseNo = $noExpl[0].'-'.$newNo;
            }else{
                $isseNo = (int)$isseNo + 1;
            }
            return $this->checkIssueNoExists($isseNo);
        }
    }
}
