<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exceptions\UserDisplayableException;
use App\Exports\StoreInventory\BinCardExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\StoreInventory\BinCardListResource;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class BinCardInventoryController extends Controller
{
    public function index()
    {
        $data = [];
        $data['units'] = unit_by_id()->whereIn('hr_unit_id', [1, 2, 3, 16])->map(function ($item) {
            return ['label' => $item['hr_unit_short_name'], 'value' => $item['hr_unit_id']];
        })->values()->toArray();
        $data['warehouses'] = collect(warehouse_by_id())->whereIn('unit_id', [1, 2, 3, 16])->map(function ($item) {
            return ['label' => $item->name, 'value' => $item->id, 'unit_id' => $item->unit_id];
        })->groupBy('unit_id')->values()->toArray();
        // dd($data);

        return view('store_inventory.bin_card_inventory', compact('data'));
    }

    public function getBins(Request $request)
    {
        if (empty($request->warehouse_id)) {
            throw new UserDisplayableException("Warehouse required!");
        }

        return DB::table("mbm_store_inventory.st_bin")->select("id as value", "name as label")->where('warehouse_id', $request->warehouse_id)->get();
    }

    public function records(Request $request)
    {
        if (empty($request->unit_id)) {
            throw new UserDisplayableException("Unit required!");
        }

        if (empty($request->warehouse_id)) {
            throw new UserDisplayableException("Warehouse required!");
        }

        $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                ->select(
                    DB::raw("COALESCE(NULLIF(f.order_id, 0), f.gi_order_id) as order_id"),
                    "o.order_code as order",
                    "f.aw_clr_id as clr_id",
                    "c.clr_name as color1",
                    "c.clr_addt_name as color2",
                    "a.id as art_id",
                    "a.art_name as article",
                    "i.id as item_id",
                    "i.ref_item as item",
                    "f.unit_id",
                    "w.id as warehouse_id",
                    "w.name as warehouse",
                    "b.id as bin_id",
                    "b.name as bin",
                    DB::raw("COUNT(f.roll_no) as roll_count"),
                    DB::raw("
                        ROUND(SUM(
                            CASE 
                                WHEN v.roll IS NULL 
                                THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) 
                                ELSE v.remaining_qty 
                            END
                        ), 2) as yds
                    "),
                    DB::raw("GROUP_CONCAT(f.roll_no SEPARATOR ', ') as rolls")
                )
                ->leftJoin(
                    "mr_order_entry as o",
                    "o.order_id",
                    DB::raw("COALESCE(NULLIF(f.order_id, 0), f.gi_order_id)")
                )
                ->leftJoin("mr_material_color as c", "c.clr_id", "=", "f.aw_clr_id")
                ->leftJoin("mr_article as a", "a.id", "=", "f.art_id")
                ->leftJoin("mr_cat_item as i", "i.id", "=", "f.item_id")
                ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "=", "f.gi_id")
                ->leftJoin("mbm_store_inventory.st_inventory as v", function ($join) {
                    $join->on("v.roll", "=", "f.roll_no")
                        ->whereIn("v.roll_stage", [1, 2, 3, 99])->where("v.remaining_qty", ">", 0);
                })
                ->leftJoin("mbm_store_inventory.st_warehouse as w", "w.id", "f.warehouse_id")
                ->leftJoin("mbm_store_inventory.st_bin as b", "b.id", "f.bin_id")
                ->where('f.unit_id', $request->unit_id)
                ->where('f.warehouse_id', $request->warehouse_id)
                ->when(!empty($request->bin_id), function ($q) use ($request) {
                    $q->where('f.bin_id', $request->bin_id);
                })
                ->where('g.packing_status', 2)
                ->whereIn('f.roll_type', [1, 2, 3])
                ->groupBy(
                    // DB::raw("COALESCE(NULLIF(f.order_id, 0), f.gi_order_id)"),
                    // "o.order_code",
                    // "f.aw_clr_id",
                    // "c.clr_name",
                    // "c.clr_addt_name",
                    // "f.art_id",
                    // "a.art_name",
                    // "f.item_id",
                    // "i.ref_item",
                    "f.warehouse_id",
                    "f.bin_id"
                )
                ->paginate($request->per_page ?? 10);

        return BinCardListResource::collection($data);
    }

    public function getBinCard(Request $request)
    {
        // dd($request->all());
        $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
            ->select(
                "f.id as fcr_id",
                "g.challan_no",
                "s.sup_name as supplier",
                "i.item_name",
                "i.ref_item",
                "b.b_shortname",
                "o.order_code",
                "st.stl_no",
                "f.roll_no",
                "f.sup_roll_no",
                "f.shade",
                "f.shrinkage_group",
                "f.act_width",
                DB::raw("COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) as receive_qty"),
                DB::raw("CASE WHEN si.roll IS NOT NULL THEN si.issued_qty ELSE 0 END as issue_qty"),
                DB::raw("CASE WHEN si.roll IS NOT NULL THEN si.remaining_qty ELSE COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) END as balance_qty"),
                DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as color"),
                "g.package",
                DB::raw("'Yds' as uom"),
                "a.art_name as article",
                "bn.name as bin",
                "f.unit_id"
            )
            ->leftJoin("mbm_store_inventory.st_inventory as si", function ($join) {
                $join->on("si.roll", "=", "f.roll_no")
                    ->whereIn("si.roll_stage", [1, 2, 3, 99])->where("si.remaining_qty", ">", 0);
            })
            ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "=", "f.gi_id")
            ->leftJoin("mr_supplier as s", "s.sup_id", "=", "g.mr_supplier_id")
            ->leftJoin(
                "mr_order_entry as o",
                "o.order_id",
                "=",
                DB::raw("COALESCE(NULLIF(f.order_id, 0), f.gi_order_id)")
            )
            ->leftJoin("mr_style as st", "st.stl_id", "=", "o.mr_style_stl_id")
            ->leftJoin(
                "mr_buyer as b",
                "b.b_id",
                "=",
                DB::raw("COALESCE(NULLIF(o.mr_buyer_b_id, 0), g.mr_buyer_b_id)")
            )
            ->leftJoin("mr_cat_item as i", "i.id", "=", "f.item_id")
            ->leftJoin("mr_material_color as c", "c.clr_id", "=", "f.aw_clr_id")
            ->leftJoin("mr_article as a", "a.id", "=", "f.art_id")
            ->leftJoin("mbm_store_inventory.st_bin as bn", "bn.id", "f.bin_id")
            // ->where(
            //     DB::raw("COALESCE(NULLIF(f.order_id, 0), f.gi_order_id)"),
            //     $request->order_id
            // )
            // ->where('f.aw_clr_id', $request->clr_id)
            // ->where('f.art_id', $request->art_id)
            // ->where('f.item_id', $request->item_id)
            ->where('g.packing_status', 2)
            ->whereIn('f.roll_type', [1, 2, 3])
            ->where('f.unit_id', $request->unit_id)
            ->where('f.warehouse_id', $request->warehouse_id)
            ->where('f.bin_id', $request->bin_id)
            ->get();

        $unit = unit_by_id()[$data->first()->unit_id];
        $warehouses = collect(warehouse_by_id())->where('unit_id', $data->first()->unit_id)->map(function ($item) {
            return [
                'label' => $item->name,
                'value' => $item->id
            ];
        })->values();

        return [
            'warehouses' => $warehouses,
            'summary' => [
                'unit_name' => $unit['hr_unit_name'],
                'unit_address' => $unit['hr_unit_address'],
                'unit_logo' => $unit['hr_unit_logo'],
                'bin' => $data->first()->bin,
                'buyer' => $data->pluck('b_shortname')->unique()->join(", "),
                'style' => $data->pluck('stl_no')->unique()->join(", "),
                'color' => $data->pluck('color')->unique()->join(", "),
                'package' => $data->pluck('package')->unique()->join(", "),
                'article' => $data->pluck('article')->unique()->join(", "),
                'supplier' => $data->pluck('supplier')->unique()->join(", "),
                'uom' => 'Yds'
            ],
            'details' => $data->map(function ($row) {
                return [
                    'checked' => false,
                    'fcr_id' => $row->fcr_id,
                    'challan_no' => $row->challan_no,
                    'item_name' => $row->item_name,
                    'b_shortname' => $row->b_shortname,
                    'order_code' => $row->order_code,
                    'roll_no' => $row->roll_no,
                    'sup_roll_no' => $row->sup_roll_no,
                    'shade' => $row->shade,
                    'shrinkage_group' => $row->shrinkage_group,
                    'act_width' => $row->act_width,
                    'receive_qty' => $row->receive_qty,
                    'issue_qty' => $row->issue_qty,
                    'balance_qty' => $row->balance_qty,
                    'color' => $row->color,
                    'article' => $row->article,
                    'package' => $row->package,
                    'uom' => $row->uom,
                ];
            })
        ];
    }

    public function downloadBinCard(Request $request)
    {
        $responseData = $this->getBinCard($request);

        return Excel::download(
            new BinCardExport($responseData),
            'bin_card.xlsx'
        );
    }

    public function setWarehouseNBin(Request $request)
    {
        DB::beginTransaction();
        try {
            if (empty($request->warehouse_id)) {
                throw new UserDisplayableException("Please set warehouse.");
            }

            if (empty($request->bin_id)) {
                throw new UserDisplayableException("Please set bin.");
            }

            DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn("roll_no", $request->rolls)->update([
                "warehouse_id" => $request->warehouse_id,
                "bin_id" => $request->bin_id
            ]);

            DB::commit();

            return response()->json(['status' => "success", 'message' => "Warehouse and bin set successful!", 'rolls' => $request->rolls], 200);
        } catch (Exception $ex) {
            DB::rollBack();

            return response()->json(['status' => "error", 'message' => $ex->getMessage()]);
        }
    }
}