<?php

namespace App\Http\Controllers\StoreInventory;

use TableActivityLog;
use App\Models\Hr\Unit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\GateIn;
use App\Models\StoreInventory\FabricColorRoll;

class RollTransferController extends Controller
{
    public function index()
    {
        if (auth()->user()->canany(['Fabric Internal Roll Transfer'])) {
            $data['units'] = Unit::select('hr_unit_id', 'hr_unit_short_name')->whereIn('hr_unit_id', [1, 2, 3])->get();
            return view('store_inventory.roll-transfer.index', compact('data'));
        }
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        // try {
            $operationId = Str::uuid();
            $rolls = collect($request->rolls)->where('disabled', false)->where('checked', true);
            if (count($rolls) > 0) {
                if (collect($rolls)->pluck('unit')->unique()->filter()->count() == 1) {
                    if (collect($rolls)->pluck('unit')->unique()->filter()->first() != $request->to_unit_id) {
                        // INITIAL ROLL INFOS
                        $initialRollInfos = DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('id', collect($rolls)->pluck('id')->all())->get()->keyBy('roll_no');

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
        // } catch (\Throwable $th) {
        //     DB::rollBack();
        //     $data['message'] = $th->getMessage();
        // }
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
            ->selectRaw("f.id,f.roll_no,f.sup_roll_no,o.order_code, o.order_id, s.stl_no, s.stl_id, po.po_no,f.wash_shrinkage_status,f.fp_status,f.inv_yds,f.unit_id,
                    u.hr_unit_short_name as unit,
                    CASE WHEN c.pm_clr_addt_name IS NOT NULL THEN CONCAT(c.pm_clr_name, ' (', c.pm_clr_addt_name, ')') ELSE c.pm_clr_name END as clr_name,
                    CASE WHEN f.aw_clr_addt_name IS NOT NULL THEN CONCAT(f.aw_clr_name, ' (', f.aw_clr_addt_name, ')') ELSE f.aw_clr_name END as after_clr_group_name,
                    f.roll_type, c.pm_clr_id as clr_id,inv.bin_id, CASE WHEN f.roll_type = 1 THEN 'Regular' WHEN f.roll_type = 2 THEN 'Claimed' WHEN f.roll_type = 3 THEN 'Replaced' WHEN f.roll_type = 4 THEN 'Deleted' END as roll_type_name")
            ->orderBy('f.id', 'asc')
            ->get()->map(function ($row) {
                $row->checked = false;
                $row->disabled = $row->bin_id ? true : false;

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
