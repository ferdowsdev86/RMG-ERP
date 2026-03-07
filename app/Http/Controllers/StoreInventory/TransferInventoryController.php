<?php
namespace App\Http\Controllers\StoreInventory;

use App\Exceptions\UserDisplayableException;
use App\Exports\StoreInventory\RawMaterialTransferExport;
use App\Http\Controllers\Controller;
use App\Models\Production\PrChallanChildGeneral;
use App\Models\Production\PrChallanMaster;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\InspectionResult;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StoreInventoryStocks;
use App\Models\StoreInventory\StStocks;
use App\Services\StoreInventory\TransferInventoryService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class TransferInventoryController extends Controller
{
    protected $transferInventory;
    public function __construct(TransferInventoryService $transferInventory)
    {
          $this->transferInventory = $transferInventory;
    }
    public function index()
    {

        // return redirect('/production/newchallan/list');
        // $data = $this->transferInventory->index();
        // $data['transferPermission'] = auth()->user()->canany(['Transfer Inventory With Existing Data']);
        // return view('store_inventory.transfer-inventory.index');
        return view('store_inventory.index');
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data = $this->transferInventory->index();
            $data['transferPermission'] = auth()->user()->canany(['Transfer Inventory With Existing Data']);
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function dataTable(Request $request)
    {
        return $this->transferInventory->dataTable($request);
    }

    public function show(int $id)
    {
        return response()->json($this->transferInventory->show($id));
    }

    public function store(Request $request)
    {
        return response()->json($this->transferInventory->store($request));
    }

    public function challan_list(Request $request)
    {
        return response()->json($this->transferInventory->challan_list($request));
    }

    public function roll_list(Request $request,int $gi_id)
    {
        return response()->json($this->transferInventory->roll_list($request,$gi_id));
    }

    public function rawMaterialTransferList()
    {
        $unitPermission = explode(',', auth()->user()->unit_permissions);
        $data = DB::table('mbm_production.pr_challan_master as c')
            ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', '=', 'c.gi_id')
            ->leftJoin('mbm_os.os_units as o', 'c.os_unit_id', '=', 'o.id')
            ->select([
                'c.id',
                'c.challan_no',
                'c.challan_date','c.unit_id',
                DB::raw("
                    CASE
                        WHEN c.unit_id = 1 THEN 'MBM'
                        WHEN c.unit_id = 2 THEN 'CEIL'
                        WHEN c.unit_id = 3 THEN 'AQL'
                        WHEN c.os_unit_id IS NOT NULL THEN o.shortcode
                    END AS from_unit
                "),
                "c.to_unit_id",
                DB::raw("
                    CASE
                        WHEN c.to_unit_id = 1 THEN 'MBM'
                        WHEN c.to_unit_id = 2 THEN 'CEIL'
                        WHEN c.to_unit_id = 3 THEN 'AQL'
                    END AS to_unit
                "),
                'g.challan_no as gate_in_challan_no',
                'g.package',
                'c.total_roll_qty',
                'c.total_rolls',
                DB::raw("
                    CASE
                        WHEN c.material_type = 1 THEN 'Fabric'
                        WHEN c.material_type = 2 THEN 'Accessories'
                    END AS raw_material_type
                "),
                DB::raw("(c.store_rcv_status = 1) as is_floating"),
                DB::raw("(c.store_rcv_status = 2) as is_received"),
                DB::raw("(c.store_rcv_status = 3) as is_rejected"),
                'c.created_at'
            ])
            ->where('c.challan_type', 3)
            ->where('c.rm_garment', 1)
            ->where('c.material_type', 1)
            ->where('c.to_unit_id', '!=', 16)
            ->when(!empty(request()->search) && request()->search != 'null', function ($q) {
                $q->where('c.challan_no', 'LIKE', '%'.request()->search.'%')->orWhere('g.challan_no', 'LIKE', '%'.request()->search.'%');
            })
            ->orderBy('c.id', 'desc');

        // if (request()->has('action') && request()->action == 'excel') {
        //     if (request()->has('action') && request()->action == 'excel') {
        //         $data = $data->get();
        //         return Excel::download(new RawMaterialTransferExport($data), 'raw_material_transfer.xlsx');
        //     }
        // }

        if (request()->has('action') && request()->action == 'excel') {

            $excelData = (clone $data)
                ->select([
                    'c.challan_no',
                    'c.challan_date',
                    DB::raw("
                        CASE
                            WHEN c.unit_id = 1 THEN 'MBM'
                            WHEN c.unit_id = 2 THEN 'CEIL'
                            WHEN c.unit_id = 3 THEN 'AQL'
                        END AS from_unit
                    "),
                    DB::raw("
                        CASE
                            WHEN c.to_unit_id = 1 THEN 'MBM'
                            WHEN c.to_unit_id = 2 THEN 'CEIL'
                            WHEN c.to_unit_id = 3 THEN 'AQL'
                        END AS to_unit
                    "),
                    'g.challan_no as gate_in_challan_no',
                    'g.package',
                    'c.total_roll_qty',
                    'c.total_rolls',
                    DB::raw("
                        CASE
                            WHEN c.material_type = 1 THEN 'Fabric'
                            WHEN c.material_type = 2 THEN 'Accessories'
                        END AS raw_material_type
                    "),
                    'c.created_at'
                ])
                ->get();

            return Excel::download(
                new RawMaterialTransferExport($excelData),
                'raw_material_transfer.xlsx'
            );
        }


        $data = $data->paginate(10);
        
        return response()->json([
            'unit_permission' => explode(',', auth()->user()->unit_permissions),
            'data'  => $data->items(),
            'links' => [
                'first' => $data->url(1),
                'last'  => $data->url($data->lastPage()),
                'prev'  => $data->previousPageUrl(),
                'next'  => $data->nextPageUrl(),
            ],
            'meta'  => [
                'current_page' => $data->currentPage(),
                'from'         => $data->firstItem(),
                'last_page'    => $data->lastPage(),
                'path'         => $data->path(),
                'per_page'     => $data->perPage(),
                'to'           => $data->lastItem(),
                'total'        => $data->total(),
            ]
        ], 200);
    }

    public function challanReceiveAction(PrChallanMaster $challan)
    {
        DB::beginTransaction();
        try {
            $challan->store_rcv_status = PrChallanMaster::STORE_RCV_STATUS_RECEIVED;
            $challan->save();

            $rollData = DB::table("mbm_store_inventory.transfer_challan_rolls as r")
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', "f.id", "r.fcr_id")
                ->where("r.tc_id", $challan->id)
                ->select('f.id as fcr_id', 'f.roll_no', 'f.inp_from_unit_id', 'f.inp_to_unit_id')->get();

            $rolls = $rollData->pluck('roll_no')->toArray();
            $operationId = Str::uuid();
            $initialData = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                                ->select('i.*', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id) as order_id"), 'f.aw_clr_id', 'f.is_liability', 'f.roll_type', 'f.roll_no', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'o.mr_buyer_b_id', 'f.inp_from_unit_id', 'f.inp_to_unit_id')
                                ->leftJoin('mbm_store_inventory.st_inventory as i', 'f.roll_no', 'i.roll')
                                ->leftJoin('mr_order_entry as o', 'o.order_id', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id)"))
                                ->whereIn('f.roll_no', $rolls)
                                ->get()->map(function ($item) {
                                    $item->unit_id = $item->inp_from_unit_id;

                                    return $item;
                                });

            $mutateData = $initialData->map(function ($item) {
                $item = clone $item; // Ensure mutation doesn't affect original
                $item->unit_id = $item->inp_to_unit_id;

                return $item;
            });

            // $mutateData = (clone $initialData)->map(function ($item) {
            //     $item->unit_id = $item->inp_to_unit_id;

            //     return $item;
            // });
            // dd($rolls, $initialData, $mutateData);

            // parameters: operationId, previous data, new data, callback function
            // operationId: unique identifier for this operation
            // previous data: collection of original data before change
            // new data: collection of data after change
            // callback function: this function will only be called if the roll buyer changed. e.g. LEVIS order to CENTRIC order
            \RollTracker::orderChange($operationId, $initialData->toArray(), $mutateData->toArray(), null);

            // DB::rollBack();
            $fcrIds = $rollData->pluck('fcr_id');
            $sourceUnitId = $rollData->pluck('inp_from_unit_id')->first();
            $destinationUnitId = $rollData->pluck('inp_to_unit_id')->first();

            // dd($fcrIds);

            // if ($challan->inspection_data_clearable == "1") { // Clear inspection data
            //     DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id', $fcrIds)->delete();
            //     DB::table('mbm_store_inventory.fabric_four_point_defects')->whereIn('fcr_id', $fcrIds)->delete();
            // }

            $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                        ->join('mbm_store_inventory.fabric_colors as c','f.fc_id','c.id')
                        ->join('mbm_store_inventory.gate_in as g','f.gi_id','g.id')
                        ->leftJoin('mr_order_entry as o','f.order_id','o.order_id')
                        ->leftJoin('mr_style as s','f.stl_id','s.stl_id')
                        ->leftJoin('mr_purchase_order as po','f.po_id','po.po_id')
                        ->leftJoin('mbm_store_inventory.st_inventory as inv','f.roll_no','inv.roll')
                        ->leftJoin('mbm_store_inventory.gate_in_details as gid','f.gi_details_id','gid.id')
                        ->whereIn('f.id', $fcrIds)
                        ->selectRaw("f.*,c.pm_clr_name,c.pm_clr_addt_name,c.pm_clr_id,c.pm_clr_code, f.aw_clr_id,f.aw_clr_name,
                        f.aw_clr_addt_name, f.aw_clr_code,gid.mr_cat_item_id, f.inp_from_unit_id,inv.bin_id,c.art_id as article_id,CONCAT_WS('_',c.pm_clr_id,c.art_id) as color_article,
                        CONCAT(
                            COALESCE(f.order_id, '0'), '_',
                            COALESCE(f.aw_clr_id, '0'), '_',
                            COALESCE(gid.mr_cat_item_id, '0'), '_',
                            COALESCE(f.art_id, '0'), '_',
                            COALESCE(f.inp_from_unit_id, '0')
                        ) AS stock_key, 
                        CASE WHEN inv.roll IS NOT NULL THEN inv.remaining_qty ELSE f.inv_yds END as transferable_qty, g.id as gi_id")
                        ->orderBy('f.id','asc')
                        ->get();

            $gateInId = $rolls->pluck('gi_id')->first();

            $color_articles = collect($rolls)->groupBy('color_article')->map(function($q) use ($destinationUnitId){
                $data = $q->first();
                return (Object)[
                    'clr_id' => $data->pm_clr_id,
                    'art_id' => $data->article_id,
                    'unit_id' => $destinationUnitId
                ];
            })->values();

            $inspection_result_list = [];
            foreach ($color_articles as $value) {
                $inspection_results = InspectionResult::where([
                    'gi_id'=>$gateInId,
                    'clr_id' => $value->clr_id,
                    'art_id' => $value->art_id,
                    'unit_id' => $value->unit_id
                    ])->first();

                if(!$inspection_results)
                {
                    $inspection_results = InspectionResult::create([
                        'gi_id'=> $gateInId,
                        'clr_id' => $value->clr_id,
                        'art_id' => $value->art_id,
                        'unit_id' => $value->unit_id,
                        'created_by' => auth()->user()->id,
                        'updated_by' => auth()->user()->id,
                    ]);
                }

                if(!isset($inspection_result_list[$value->unit_id][$value->clr_id][$value->art_id]))
                {
                    $inspection_result_list[$value->unit_id][$value->clr_id.'_'.$value->art_id] = $inspection_results->id;
                }
            }
            // dd($inspection_results, $color_articles, $rolls,$gateInId);

            $roll_counter = 0;
            if($challan->inspection_data_clearable == 1) {
                // Clear inspection data
                DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id', $fcrIds)->delete();
                DB::table('mbm_store_inventory.fabric_four_point_defects')->whereIn('fcr_id', $fcrIds)->delete();

                foreach ($rolls as $key => $roll) {
                    $rollUpdate = FabricColorRoll::where('id',$roll->id)->update([
                        'stl_id' => null,'order_id' => null,'po_id' => null,'act_width' => null,'act_yds' => null,
                        'shrinkage_group' => null,'shade' => null,'total_point' => null,'avg_point' => null,
                        'fabric_length' => null,'fp_status' => 0, 'fp_comment' => null,'fp_by' => null,
                        'fp_date' => null,'total_first_pt' => null,'total_second_pt' => null,'total_third_pt' => null,
                        'total_fourth_pt' => null,'inv_point' => null,'inv_weight' => null,'inv_net_weight' => null,
                        'fabric_width' => null,'fabric_width_first' => null,'fabric_width_middle' => null,'fabric_width_last' => null,
                        'declaration_weight' => null,'physical_weight' => null,'weight' => null,'weight_remarks' => null,
                        'fab_weight' => null,'weight_record_date' => null,'avg_shrinkage_length' => null,
                        'avg_shrinkage_width' => null,'binable' => 0,'remarks' => null,'wash_shrinkage_status' => 0,'gi_details_id' => null,
                        'inspection_result_id' => $inspection_result_list[$destinationUnitId][$roll->pm_clr_id.'_'.$roll->article_id] ?? null,
                        'unit_id' => $destinationUnitId,
                        'inp_from_unit_id' => null,
                        'inp_to_unit_id' => null,
                    ]);

                    if($rollUpdate) {
                        $roll_counter++;
                    }
                }
            } else {
                foreach ($rolls as $key => $roll) {
                    $rollUpdate = FabricColorRoll::where('id', $roll->id)->update([
                        'unit_id' => $destinationUnitId, 
                        'inspection_result_id' => $inspection_result_list[$destinationUnitId][$roll->pm_clr_id.'_'.$roll->art_id] ?? null,
                        'inp_from_unit_id' => null,
                        'inp_to_unit_id' => null
                    ]);
                    
                    if($rollUpdate) {
                        $roll_counter++;
                    }
                }
            }
            if($roll_counter == $rolls->count())
            {
                InspectionResult::whereDoesntHave('rolls')->delete();
            }

            // check bin roll present
            $bin_rolls = collect($rolls)->whereNotNull('bin_id');

            if($bin_rolls->count() > 0) { // binned roll selected
                $order_stock_groups = collect($bin_rolls)->groupBy('stock_key')->map(function($q){
                    $roll = collect($q)->first();

                    return (Object)[
                        'order_id' => $roll->order_id,
                        'clr_id' => $roll->aw_clr_id,
                        'item_id' => $roll->item_id,
                        'art_id' => $roll->art_id,
                        'unit_id' => $roll->inp_from_unit_id,
                        'qty'     => collect($q)->sum('transferable_qty')
                    ];
                })->values();

                // dd($order_stock_groups);

                foreach ($order_stock_groups as $stock_order) {
                    $order_stock = DB::table('mbm_store_inventory.st_stocks as ss')
                                    ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                    ->where([
                                        'ss.order_id' => $stock_order->order_id,
                                        'ss.clr_id'   => $stock_order->clr_id,
                                        'ss.item_id'  => $stock_order->item_id,
                                        'ss.art_id'   => $stock_order->art_id,
                                        'ss.unit_id'   => $stock_order->unit_id,
                                    ])
                                    ->select('ss.id','ss.order_id','ss.qty','o.order_code','ss.clr_id','ss.art_id')
                                    ->first();
                                    

                    if (is_null($order_stock)) {
                        throw new UserDisplayableException("Stock not found!");
                    }

                    if($order_stock) {
                        if(number_format($order_stock->qty,2,'.','') < number_format($stock_order->qty,2,'.','')) {
                            $data['message'] = "Order $order_stock->order_code transfer qty ($stock_order->qty Yds) can't be greter than stock qty ($order_stock->qty Yds)";
                            DB::rollBack();

                            return response()->json($data, 400);
                        }
                        $stock  = StoreInventoryStocks::find($order_stock->id);
                        $stock->qty = $stock->qty - $stock_order->qty;
                        $stock->receive_qty = $stock->receive_qty - $stock_order->qty;
                        $stock->update();

                        // dd($stock);
                    }

                    // create/ update new stock
                    // first find if there is any stock
                    $stockInDestinationUnit = DB::table('mbm_store_inventory.st_stocks as ss')
                                    ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                    ->where([
                                        'ss.order_id' => $stock_order->order_id,
                                        'ss.clr_id'   => $stock_order->clr_id,
                                        'ss.item_id'  => $stock_order->item_id,
                                        'ss.art_id'   => $stock_order->art_id,
                                        'ss.unit_id'  => $destinationUnitId,
                                    ])
                                    ->select('ss.id','ss.order_id','ss.qty','o.order_code','ss.clr_id','ss.art_id')
                                    ->first();

                    // dd($stockInDestinationUnit);

                    if (!is_null($stockInDestinationUnit)) {
                        $stock = StoreInventoryStocks::find($stockInDestinationUnit->id);
                        $stock->increment('qty', $stock_order->qty);
                        $stock->increment('receive_qty', $stock_order->qty);
                        $stock->update();
                    } else { // no stock found in destination unit
                        $sendingUnitStockRow = collect(DB::table('mbm_store_inventory.st_stocks as ss')
                                    ->join('mr_order_entry as o','ss.order_id','o.order_id')
                                    ->where([
                                        'ss.order_id' => $stock_order->order_id,
                                        'ss.clr_id'   => $stock_order->clr_id,
                                        'ss.item_id'  => $stock_order->item_id,
                                        'ss.art_id'   => $stock_order->art_id,
                                        'ss.unit_id'   => $sourceUnitId,
                                    ])
                                    ->select('ss.*')
                                    ->first())->toArray();
                                    // dd($sendingUnitStockRow);

                        $receivingUnitStockRow = $sendingUnitStockRow;
                        $receivingUnitStockRow['unit_id'] = $destinationUnitId;
                        $receivingUnitStockRow['qty'] = $stock_order->qty;
                        $receivingUnitStockRow['receive_qty'] = $stock_order->qty;
                        unset($receivingUnitStockRow['id']);
                        // dd($receivingUnitStockRow);

                        DB::table("mbm_store_inventory.st_stocks")->insert($receivingUnitStockRow);
                    }

                }

                // Change the unit id of the transferring roll
                $invRolls = $bin_rolls->pluck('roll_no')->filter()->toArray();
                // dd($invRolls);
                if (!empty($invRolls)) {
                    DB::table("mbm_store_inventory.st_inventory")
                        ->whereIn('roll', $invRolls)
                        ->update([
                            'unit_id'           => (int) $destinationUnitId, // cast to int if not numeric
                            "inp_from_unit_id"  => null,
                            "inp_to_unit_id"    => null,
                        ]);
                }
            }

            // dd($rolls);



            // Update on fabric_color_rolls
            // DB::table("mbm_store_inventory.transfer_challan_rolls as r")
            //     ->leftJoin("mbm_store_inventory.fabric_color_rolls as f", "f.id", "r.fcr_id")
            //     ->where("r.tc_id", $challan->id)
            //     ->update([
            //         "f.unit_id"         => DB::raw("f.inp_to_unit_id"),
            //         "f.inp_from_unit_id"=> null,
            //         "f.inp_to_unit_id"  => null,
            //     ]);

            // Update on st_inventory if found
            // DB::table("mbm_store_inventory.transfer_challan_rolls as r")
            //     ->leftJoin("mbm_store_inventory.fabric_color_rolls as f", "f.id", "r.fcr_id")
            //     ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "f.roll_no")
            //     ->where("r.tc_id", $challan->id)
            //     ->whereNotNull("i.roll")
            //     ->update([
            //         "i.unit_id"         => DB::raw("i.inp_to_unit_id"),
            //         "i.inp_from_unit_id"=> null,
            //         "i.inp_to_unit_id"  => null,
            //     ]);

            // update stock

            DB::commit();
            // DB::rollBack();

            return response()->json(['message' => 'Challan receive successful!', 'status' => 'success'], 200);
        } catch (Exception $exception) {
            DB::rollback();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function challanRejectAction(PrChallanMaster $challan)
    {
        DB::beginTransaction();
        try {
            $challan->store_rcv_status = PrChallanMaster::STORE_RCV_STATUS_REJECTED;
            $challan->save();

            // Update on fabric_color_rolls
            DB::table("mbm_store_inventory.transfer_challan_rolls as r")
                ->leftJoin("mbm_store_inventory.fabric_color_rolls as f", "f.id", "r.fcr_id")
                ->where("r.tc_id", $challan->id)
                ->update([
                    "f.unit_id"         => DB::raw("f.inp_from_unit_id"),
                    "f.inp_from_unit_id"=> null,
                    "f.inp_to_unit_id"  => null,
                ]);

            // Update on st_inventory if found
            DB::table("mbm_store_inventory.transfer_challan_rolls as r")
                ->leftJoin("mbm_store_inventory.fabric_color_rolls as f", "f.id", "r.fcr_id")
                ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "f.roll_no")
                ->where("r.tc_id", $challan->id)
                ->whereNotNull("i.roll")
                ->update([
                    "i.unit_id"         => DB::raw("i.inp_from_unit_id"),
                    "i.inp_from_unit_id"=> null,
                    "i.inp_to_unit_id"  => null,
                ]);

            DB::commit();

            return response()->json(['message' => 'Challan reject successful!', 'status' => 'success'], 200);
        } catch (Exception $exception) {
            DB::rollback();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function gslFabricReturnData(int $id)
    {
        $challan_master = DB::table('mbm_production.pr_challan_master as m')
        ->join('mbm_os.os_units as fu','m.os_unit_id','fu.id')
        ->join('hr_unit as tu','m.to_unit_id','tu.hr_unit_id')
        ->where('m.id',$id)
        ->selectRaw("m.*,COALESCE(fu.replaced_by,fu.unit_name) as from_unit,tu.hr_unit_name as to_unit")
        ->first();
        $challan_master->rolls = DB::table('mbm_production.pr_challan_child_general as c')
        ->leftJoin('mbm_production.pr_challan_child_general as cc','c.ref_pccg_id','cc.id')
        ->leftJoin('mbm_production.pr_challan_master as m','cc.pr_challan_master_id','m.id')
        ->leftJoin('mbm_store_inventory.fabric_color_rolls as r','c.fcr_id','r.id')
        ->leftJoin('mbm_store_inventory.fabric_color_rolls as rr','rr.ref_fcr_id','r.id')
        ->where('c.pr_challan_master_id',$id)
        ->selectRaw("c.*,m.challan_no,cc.transfer_qty as sent_qty,rr.roll_no as ref_roll_no,c.fcr_id as old_fcr_id,COALESCE(rr.id,c.fcr_id) as fcr_id")
        ->orderBy('c.id','asc')
        ->get();

        return response()->json($challan_master);
    }

    public function gslFabricReturnDataUpdate(Request $request)
    {
        $data['status']       = 'error';
        $id                   = $request->id;
        $challanMaster        = PrChallanMaster::where('id', $id)->lockForUpdate()->first();
        if (!$challanMaster) {
            return response()->json(['status' => 'error', 'message' => 'Challan not found.']);
        }
        if ($challanMaster->receive_status == 1) {
            return response()->json(['status' => 'error', 'message' => 'Challan already received.']);
        }
        $rolls = collect($request->rolls)->filter(function ($item) {
            return isset($item['receive_qty']) && $item['receive_qty'] > 0;
        })->values();
        $challan_child_ids    = $rolls->pluck('id')->toArray();
        $fcr_ids              = $rolls->pluck('fcr_id')->toArray();
        DB::beginTransaction();
        try {
            
            $challan_child    = PrChallanChildGeneral::whereIn('id',$challan_child_ids)->lockForUpdate()->get()->keyBy('id');
            $fabric_rolls     = FabricColorRoll::whereIn('id',$fcr_ids)->lockForUpdate()->get()->keyBy('id');
            $stInventory      = StInventory::whereIn('roll',$fabric_rolls->pluck('roll_no')->toArray())->lockForUpdate()->get()->keyBy('roll');
            $stInventoryIds   = $stInventory->pluck('id')->toArray();
            foreach ($rolls as $key => $roll) {
                $childData = $challan_child[$roll['id']] ?? null;
                $childData->update([
                    'receive_qty' => $roll['receive_qty'],
                    'ref_roll_no' => $roll['ref_roll_no'],
                ]);
                $rollData = $fabric_rolls[$roll['fcr_id']] ?? null;
                if($rollData)
                {
                    $rollData->update([
                        'unit_id' => $challanMaster->to_unit_id,
                        'inv_yds' => ($rollData->inv_yds ?? 0) + $roll['receive_qty'],
                        'inv_mtr' => round((($rollData->inv_yds ?? 0) + $roll['receive_qty']) * 0.9144,2),
                        'act_yds' => null,
                    ]);
                }
                
                $invData = isset($stInventory[$roll['ref_roll_no']]) ? $stInventory[$roll['ref_roll_no']] : (isset($stInventory[$roll['roll_no']]) ? $stInventory[$roll['roll_no']] : null);
                if($invData)
                {
                    $invData->update([
                        'unit_id' => $challanMaster->to_unit_id,
                        'remaining_qty' => ($invData->remaining_qty ?? 0) + $roll['receive_qty']
                    ]);
                }
                
            }
            if(count($stInventoryIds) > 0)
            {
                $stockGroups = StInventory::whereIn('id',$stInventoryIds)
                ->selectRaw("order_id,clr_id,art_id,item_id,unit_id,SUM(remaining_qty) as qty,roll_stage")
                ->groupBy('order_id','clr_id','art_id','item_id','unit_id','roll_stage')
                ->lockForUpdate()
                ->get();

                if(!$stockGroups->isEmpty())
                {
                    foreach ($stockGroups as $stock) {
                        $stStock = StStocks::where([
                            'order_id' => $stock->order_id,
                            'clr_id' => $stock->clr_id,
                            'art_id' => $stock->art_id,
                            'item_id' => $stock->item_id,
                            'unit_id' => $stock->unit_id,
                        ])->lockForUpdate()->first();
                        if($stStock)
                        {
                            if($stock->roll_stage == 1)
                            {
                                $stStock->qty = $stStock->qty + $stock->qty;
                            }elseif ($stock->roll_stage == 2) {
                                $stStock->stock = $stStock->stock + $stock->qty;
                            }elseif ($stock->roll_stage == 3) {
                                $stStock->leftover_qty = $stStock->leftover_qty + $stock->qty;
                            }
                            $stStock->save();
                        }
                    }
                }
            }
            $updated = $challanMaster->update([
                'receive_status' => 1,
                'store_rcv_status' => PrChallanMaster::STORE_RCV_STATUS_RECEIVED,
                'received_by' => auth()->id(),
                'received_time' => now()
            ]);
            if(!$updated)
            {
                DB::rollBack();
                $data['message'] = 'Failed to update challan master.';
                return $data;
            }
            DB::commit();
            $data = ['status' => 'success', 'message' => 'Challan received successfully.'];
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
