<?php

namespace App\Http\Controllers\StoreInventory;

use Exception;
use TableActivityLog;
use App\Models\Hr\Unit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\GateIn;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\FabricColorRoll;

class RollTransferController extends Controller
{
    public function index()
    {
        if (auth()->user()->canany(['Fabric Internal Roll Transfer'])) {
            $data['units'] = Unit::select('hr_unit_id', 'hr_unit_short_name')->whereIn('hr_unit_id', [1, 2, 3, 16, 18])->get();
            return view('store_inventory.roll-transfer.index', compact('data'));
        }
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            // dump($request->rolls);
            $rolls = collect($request->rolls)->where('disabled', false)->where('is_bin', false)->where('checked', true);
            // dd($rolls);
            if (count($rolls) > 0) {
                if (collect($rolls)->pluck('unit')->unique()->filter()->count() == 1) {
                    if (collect($rolls)->pluck('unit')->unique()->filter()->first() != $request->to_unit_id) {
                        // INITIAL ROLL INFOS
                        $initialRollInfos = DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('id', collect($rolls)->pluck('id')->all())->get()->keyBy('roll_no');

                        collect($rolls)->map(function ($roll) {
                            $fcr = FabricColorRoll::find($roll['id']);
                            $fcr->remarks = $roll['remarks'];
                            $fcr->save();
                        });
                        $updated = FabricColorRoll::whereIn('id', collect($rolls)->pluck('id')->all())->update(['unit_id' => $request->to_unit_id]);

                        // MUTATE ROLL INFOS
                        $mutateRollInfos = DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('id', collect($rolls)->pluck('id')->all())->get()->keyBy('roll_no');

                        // LOG STOCK CHANGE
                        TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateRollInfos, $initialRollInfos, 'roll_no', ['description' => 'Unit change by Internal Roll Transfer']);

                        if ($updated) {
                            $gateIn = GateIn::find($request->gi_id);
                        
                            // INITIAL GATE IN
                            $initialGateIns = DB::table("mbm_store_inventory.gate_in")->select("*")->where('id', $request->gi_id)->get()->keyBy('id');

                            $history = $gateIn->transfer_history ? json_decode($gateIn->transfer_history) : [];
                            $history[] = (object)[
                                'name' => auth()->user()->name . ' (' . auth()->user()->associate_id . ')',
                                'date' => date('d-M-y h:i A'),
                                'to_unit_id' => $request->to_unit_id,
                                'rolls' => $rolls
                            ];
                            $gateIn->update(['transfer_history' => json_encode($history)]);

                            // MUTATE GATE IN
                            $mutateGateIns = DB::table("mbm_store_inventory.gate_in")->select("*")->where('id', $request->gi_id)->get()->keyBy('id');

                            // LOG STOCK CHANGE
                            TableActivityLog::createLog($operationId, GateIn::class, 'Gate In', 'Roll', $mutateGateIns, $initialGateIns, 'id', ['description' => 'Log Transfer History due to internal roll transfer.']);

                            DB::commit();
                            $data['status'] = 'success';
                            $data['message'] = 'Rolls has been transferd';
                        } else {
                            DB::rollBack();
                            $data['message'] = 'Failed to transfer';
                        }
                    } else {
                        $data['message'] = 'Can\'t transfer to same unit';
                    }
                } else {
                    DB::rollBack();
                    $data['message'] = 'Multiple unit transfer not possible. Please select single unit rolls';
                }
            }

            $binnedRolls = collect($request->rolls)->where('disabled', false)->where('is_bin', true)->where('checked', true);

            // dd($binnedRolls);
            if ($binnedRolls->count() > 0) { // binned roll found
                $uniqueUnits = $binnedRolls->pluck('unit')->unique()->filter();
                if ($uniqueUnits->count() == 1) { // ensure only one unit
                    // dump($uniqueUnits->first(), $request->to_unit_id);
                    if ($uniqueUnits->first() != $request->to_unit_id) { // ensure transfer unit is different
                        // Get inventory grouped by unit, order, color, article, item, stage
                        $initialRollInfos = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                            ->select(
                                DB::raw("SUM(i.remaining_qty) as qty"),
                                "f.unit_id as fcr_unit_id",
                                "i.unit_id",
                                "i.order_id",
                                "i.clr_id",
                                "i.art_id",
                                "i.item_id",
                                "i.roll_stage",
                                DB::raw("CONCAT_WS('-', i.unit_id, i.order_id, i.clr_id, i.art_id, i.item_id, i.roll_stage) as uocair")
                            )
                            ->leftJoin("mbm_store_inventory.st_inventory as i", "f.roll_no", "i.roll")
                            ->whereIn('f.id', $binnedRolls->pluck('id')->all())
                            ->whereIn("i.roll_stage", [
                                StInventory::ROLL_STAGE_INVENTORY,
                                StInventory::ROLL_STAGE_STOCK,
                                StInventory::ROLL_STAGE_LEFTOVER
                            ])
                            ->groupBy("uocair")
                            ->get()
                            ->keyBy('uocair');

                        // dd($initialRollInfos);

                        if ($initialRollInfos->count() > 0) {
                            $initialRollInfos->map(function ($_data) use ($request, $operationId) {
                                // if ((int)$_data->fcr_unit_id != (int)$_data->unit_id) {

                                // }
                                $unit_id = $_data->unit_id; // st_inventory unit id

                                $stock = DB::table("mbm_store_inventory.st_stocks")
                                    ->select('*')
                                    ->where("unit_id", $unit_id)
                                    ->where("order_id", $_data->order_id)
                                    ->where("clr_id", $_data->clr_id)
                                    ->where("art_id", $_data->art_id)
                                    ->where("item_id", $_data->item_id)
                                    ->where('item_type', 1)
                                    ->get();

                                if ($stock->count() == 0) { // if no stock found for inventory unit id
                                    $unit_id = $_data->fcr_unit_id;

                                    $stock = DB::table("mbm_store_inventory.st_stocks")
                                        ->select('*')
                                        ->where("unit_id", $unit_id)
                                        ->where("order_id", $_data->order_id)
                                        ->where("clr_id", $_data->clr_id)
                                        ->where("art_id", $_data->art_id)
                                        ->where("item_id", $_data->item_id)
                                        ->where('item_type', 1)
                                        ->get();
                                }

                                // dd($unit_id, $stock);

                                if ($stock->count() > 0) {
                                    // Decrement from previous unit stock
                                    DB::table("mbm_store_inventory.st_stocks")
                                        ->where("unit_id", $unit_id)
                                        ->where("order_id", $_data->order_id)
                                        ->where("clr_id", $_data->clr_id)
                                        ->where("art_id", $_data->art_id)
                                        ->where("item_id", $_data->item_id)
                                        ->where('item_type', 1)
                                        ->update([
                                            $_data->roll_stage == StInventory::ROLL_STAGE_INVENTORY ? 'qty' :
                                            ($_data->roll_stage == StInventory::ROLL_STAGE_STOCK ? 'stock' : 'leftover_qty') 
                                            => DB::raw(
                                                ($_data->roll_stage == StInventory::ROLL_STAGE_INVENTORY ? 'qty' :
                                                ($_data->roll_stage == StInventory::ROLL_STAGE_STOCK ? 'stock' : 'leftover_qty')) . " - {$_data->qty}"
                                            ),
                                            'updated_by' => auth()->user()->id,
                                        ]);
                                }

                                $mutateStock = DB::table("mbm_store_inventory.st_stocks")
                                    ->select('*')
                                    ->where("unit_id", $unit_id)
                                    ->where("order_id", $_data->order_id)
                                    ->where("clr_id", $_data->clr_id)
                                    ->where("art_id", $_data->art_id)
                                    ->where("item_id", $_data->item_id)
                                    ->where('item_type', 1)
                                    ->get()->keyBy('id');

                                // dd($stock, $mutateStock);

                                TableActivityLog::createLog($operationId, StStocks::class, 'Stock', 'Roll', $mutateStock, $stock->keyBy('id'), 'id', ['description' => 'Stock updated due to Internal Roll Transfer']);

                                // Add or update to new unit
                                $column = $_data->roll_stage == StInventory::ROLL_STAGE_INVENTORY ? 'qty' :
                                        ($_data->roll_stage == StInventory::ROLL_STAGE_STOCK ? 'stock' : 'leftover_qty');

                                $binId = 0;
                                if ((int)$request->to_unit_id == 1) {
                                    $binId = 1;
                                } 
                                if ((int)$request->to_unit_id == 2) {
                                    $binId = 15;
                                }      
                                if ((int)$request->to_unit_id == 3) {
                                    $binId = 412;
                                }
                            
                                $stock = $stock->first();

                                $newStock = DB::table("mbm_store_inventory.st_stocks")
                                    ->where(
                                        [
                                            'unit_id' => $request->to_unit_id,
                                            'order_id' => $_data->order_id,
                                            'clr_id' => $_data->clr_id,
                                            'art_id' => $_data->art_id,
                                            'item_id' => $_data->item_id,
                                            'item_type' => 1,
                                            'uom_id' => 6
                                        ]
                                    )->get()->keyBy('id');

                                // DB::enableQueryLog();

                                $_order = DB::table("mr_order_entry as o")
                                            ->leftJoin("mr_order_bom_costing_booking as bm", "bm.order_id", "o.order_id")
                                            ->where("o.order_id", $_data->order_id)
                                            ->where("bm.mr_cat_item_id", $_data->item_id)
                                            ->select('o.order_qty', 'bm.consumption', 'bm.garments_qty', 'bm.id as bm_id')
                                            ->first();
                                // try {
                                    DB::table("mbm_store_inventory.st_stocks")
                                    ->updateOrInsert(
                                        [
                                            'unit_id' => $request->to_unit_id,
                                            'order_id' => $_data->order_id,
                                            'clr_id' => $_data->clr_id,
                                            'art_id' => $_data->art_id,
                                            'item_id' => $_data->item_id,
                                            'item_type' => 1,
                                            'uom_id' => 6,
                                            'garment_qty' => !is_null($stock) && isset($stock->garment_qty) ? $stock->garment_qty : $_order->garments_qty,
                                            'pi_consumption' => !is_null($stock) && isset($stock->pi_consumption) ? $stock->pi_consumption : $_order->consumption, 
                                            'order_qty' => !is_null($stock) && isset($stock->order_qty) ? $stock->order_qty : $_order->order_qty, 
                                            'bom_id' => !is_null($stock) && isset($stock->bom_id) ? $stock->bom_id : $_order->bm_id
                                        ],
                                        [
                                            $column => DB::raw("COALESCE($column, 0) + {$_data->qty}"),
                                            'receive_qty' => DB::raw("COALESCE(receive_qty, 0) + {$_data->qty}"),
                                            'created_by' => auth()->user()->id,
                                            'bin_id' => $binId
                                        ]
                                    );

                                // } catch (Exception $exception) {
                                //     dd($exception->getMessage());
                                // }
                                
                                $newMutateStock = DB::table("mbm_store_inventory.st_stocks")
                                    ->where(
                                        [
                                            'unit_id' => $request->to_unit_id,
                                            'order_id' => $_data->order_id,
                                            'clr_id' => $_data->clr_id,
                                            'art_id' => $_data->art_id,
                                            'item_id' => $_data->item_id,
                                            'item_type' => 1,
                                            'uom_id' => 6
                                        ]
                                    )->get()->keyBy('id');

                                TableActivityLog::createLog($operationId, StStocks::class, 'Stock', 'Roll', $newMutateStock, $newStock, 'id', ['description' => 'Stock Create/Update due to Internal Roll Transfer']);
                            });
                        }

                        $initialRolls = DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('id', $binnedRolls->pluck('id')->all())->get()->keyBy('roll_no');
                        // dump('jjj');
                        // dd($initialRolls);
                        // Update fabric_color_rolls
                        DB::table("mbm_store_inventory.fabric_color_rolls")
                            ->whereIn('id', $binnedRolls->pluck('id')->all())
                            ->update(['unit_id' => $request->to_unit_id]);

                        collect($binnedRolls)->map(function ($roll) {
                            // dd($roll);
                            $fcr = FabricColorRoll::find($roll['id']);
                            $fcr->remarks = $roll['remarks'];
                            $fcr->save();
                        });

                        $mutateRolls = DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('id', $binnedRolls->pluck('id')->all())->get()->keyBy('roll_no');

                        TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateRolls, $initialRolls, 'roll_no', ['description' => 'Unit change by Internal Roll Transfer']);


                        $initialInventoryRolls = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                            ->select("i.*")
                            ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "f.roll_no")
                            ->whereIn('f.id', $binnedRolls->pluck('id')->all())->get()->keyBy('roll');
                        // Update st_inventory
                        DB::table("mbm_store_inventory.st_inventory")
                            ->whereIn("roll", function ($query) use ($binnedRolls) {
                                $query->select('roll_no')
                                    ->from('mbm_store_inventory.fabric_color_rolls')
                                    ->whereIn('id', $binnedRolls->pluck('id')->all());
                            })
                            ->whereIn("roll_stage", [
                                StInventory::ROLL_STAGE_INVENTORY,
                                StInventory::ROLL_STAGE_STOCK,
                                StInventory::ROLL_STAGE_LEFTOVER
                            ])
                            ->update(['unit_id' => $request->to_unit_id]);

                        $mutateInventoryRolls = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                            ->select("i.*")
                            ->leftJoin("mbm_store_inventory.st_inventory as i", "i.roll", "f.roll_no")
                            ->whereIn('f.id', $binnedRolls->pluck('id')->all())->get()->keyBy('roll');

                        // dd($initialInventoryRolls, $mutateInventoryRolls);

                        TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateInventoryRolls, $initialInventoryRolls, 'roll', ['description' => 'Unit change by Internal Roll Transfer']);
                    
                    } else {
                        DB::rollBack();
                        $data['message'] = 'Can\'t transfer to same unit';

                        return response()->json($data);
                    }
                    // dd('---END---');
                } else {
                    DB::rollBack();
                    $data['message'] = 'Multiple unit transfer not possible. Please select single unit rolls';

                    return response()->json($data);
                }
            }

            // DB::rollBack();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }

        DB::commit();

        $data['status'] = 'success';
        $data['message'] = 'Transfer Successful!';

        return response()->json($data);
    }

    public function rollList(int $id)
    {
        $query = DB::table('mbm_store_inventory.fabric_color_rolls as f')
            ->join('mbm_store_inventory.fabric_colors as c', 'f.fc_id', 'c.id')
            ->join('mbm_store_inventory.gate_in as g', 'f.gi_id', 'g.id')
            ->leftJoin('hr_unit as u', 'f.unit_id', 'u.hr_unit_id')
            ->leftJoin('mr_order_entry as o', 'f.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'f.stl_id', 's.stl_id')
            ->leftJoin('mr_purchase_order as po', 'f.po_id', 'po.po_id')
            ->leftJoin('mbm_store_inventory.st_inventory as inv', 'f.roll_no', 'inv.roll')
            ->where('f.gi_id', $id)
            ->whereIn('f.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_REPLACE])
            ->selectRaw("f.remarks, f.id,f.roll_no,f.sup_roll_no,o.order_code, o.order_id, s.stl_no, s.stl_id, po.po_no,f.wash_shrinkage_status,f.fp_status,f.inv_yds,f.unit_id,
                    u.hr_unit_short_name as unit,
                    CASE WHEN c.pm_clr_addt_name IS NOT NULL THEN CONCAT(c.pm_clr_name, ' (', c.pm_clr_addt_name, ')') ELSE c.pm_clr_name END as clr_name,
                    CASE WHEN f.aw_clr_addt_name IS NOT NULL THEN CONCAT(f.aw_clr_name, ' (', f.aw_clr_addt_name, ')') ELSE f.aw_clr_name END as after_clr_group_name,
                    f.roll_type, c.pm_clr_id as clr_id,inv.bin_id, CASE WHEN f.roll_type = 1 THEN 'Regular' WHEN f.roll_type = 2 THEN 'Claimed' WHEN f.roll_type = 3 THEN 'Replaced' WHEN f.roll_type = 4 THEN 'Deleted' END as roll_type_name, CASE WHEN inv.roll_stage = 1 THEN 'Inventory' WHEN inv.roll_stage = 2 THEN 'Stock' WHEN inv.roll_stage = 3 THEN 'Leftover' ELSE inv.roll_stage END as roll_stage")
            ->orderBy('f.id', 'asc')
            ->get()->map(function ($row) {
                $row->checked = false;
                $row->disabled = false;
                $row->is_bin = $row->bin_id ? true : false;
                // $row->disabled = $row->bin_id ? true : false;

                // if ($row->roll_type == FabricColorRoll::FABRIC_CLAIMED) {
                //     $row->disabled = true;
                // }

                // if ($row->roll_type == FabricColorRoll::FABRIC_DELETE) {
                //     $row->disabled = true;
                // }
                return $row;
            });
        return response()->json($query);
    }
}
