<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exports\StoreInventory\WarehouseInventoryReportExport;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\WarehouseInventory;
use App\Services\Common\CommonService;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Validator, Excel;

class WarehouseInventoryController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data["warehouseInventory"] = [];
        return view("store_inventory.warehouse_inventory", compact("data"));
    }

    public function list(Request $request)
    {
        $query = DB::table("mbm_store_inventory.st_inventory as sti")
            ->leftJoin(
                "mbm_store_inventory.gate_in aS gi",
                "sti.gate_in_id",
                "gi.id"
            )
            ->leftJoin(
                "mbm_store_inventory.st_inspection_master as m",
                "gi.id",
                "m.gi_id"
            )
            ->leftJoin(
                "mbm_store_inventory.st_warehouse as w",
                "sti.ware_house_id",
                "w.id"
            )
            ->leftJoin("mbm_store_inventory.st_bin as b", "sti.bin_id", "b.id")
            ->leftJoin("mr_supplier as s", "gi.mr_supplier_id", "s.sup_id")
            ->leftJoin("mr_style as st", "gi.mr_style_stl_id", "st.stl_id")
            ->leftJoin("uom as u", "gi.pkg_uom_id", "u.id")
            ->groupBy('sti.item_id')
            ->select(
                "gi.*",
                "st.stl_no",
                "sti.inspection_type",
                "s.sup_id",
                "s.sup_name",
                "w.name as warehouse_name",
                "b.name as bin_name",
                "u.measurement_short_name",
                /*"m.qty",*/
                DB::raw('sum(sti.qty) as qty'),
                "m.act_qty"
            )
            ->when($request->filled('search'), function ($q) use ($request){
                $q->where(function ($q) use ($request){
                    $q->where('sti.challan_no', 'like', "%{$request->search}%")
                    ->orWhere('gi.inv_no', 'like', "%{$request->search}%")
                    ->orWhere('st.stl_no', 'like', "%{$request->search}%")
                    ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                    ->orWhere('sti.inspection_type', 'like', "%{$request->search}%")
                    ->orWhere('b.name', 'like', "%{$request->search}%")
                    ->orWhere('u.measurement_short_name', 'like', "%{$request->search}%")
                    ->orWhere('m.qty', 'like', "%{$request->search}%")
                    ->orWhere('w.name', 'like', "%{$request->search}%")
                    ->orWhere('m.act_qty', 'like', "%{$request->search}%");
                });
            });

        $priId = "id"; // primary key

        $itemsPerPage = 10;
        /*if ($request->has("search") && trim($request->get("search")) != "") {
            $searchKey = trim($request->get("search"));
            foreach ($request->columns as $key => $value) {
                $col = json_decode($value);
                if (isset($col->filterable) && $col->filterable == true) {
                    $sortEx = explode(".", $col->value);
                    if (count($sortEx) > 1) {
                        $column = $sortEx[1];
                        $query->orWhereHas($sortEx[0], function ($q) use (
                            $column,
                            $searchKey
                        ) {
                            $q->where($column, "like", "%" . $searchKey . "%");
                        });
                    } else {
                        $column = $sortEx[0];
                        $query->orWhere(
                            $column,
                            "LIKE",
                            "%" . $searchKey . "%"
                        );
                    }
                }
            }
        }*/


        if ($request->has("sortBy")) {
            $sortEx = explode(".", $request->get("sortBy"));
            if (count($sortEx) > 1) {
                $sortBy = $sortEx[1];
            } else {
                $sortBy = $sortEx[0];
            }
            if ($request->get("sortDesc") === "true") {
                $query->orderBy($sortBy, "desc");
            } else {
                $query->orderBy($sortBy, "asc");
            }
        } else {
            $query->orderBy($priId, "desc");
        }
        if ($request->has("itemsPerPage")) {
            $itemsPerPage = $request->get("itemsPerPage");
            if ($itemsPerPage == -1) {
                // dd('ok',$itemsPerPage,$query->get());
                $itemsPerPage = $query->count();
            }
        }

        $query = $query->get()->unique(function ($item){
            return $item;
        });

        $queryData = [];
        foreach ($query as $queryValue){
            unset($queryValue->id);
            $queryData[] = $queryValue;
        }

        $query = collect($queryData)->paginate($itemsPerPage);

        $query = tap($query, function ($q) {
            return $q->getCollection()->transform(function ($value) {
                $items_id = explode(",", $value->mr_cat_id);
                $items_data = DB::table("mr_material_category")
                    ->whereIn("mcat_id", $items_id)
                    ->pluck("mcat_name")
                    ->all();
                if (count($items_data) > 0) {
                    $value->item =
                        count($items_data) > 2
                            ? rtrim(implode(", ", $items_data), ",")
                            : rtrim(implode(" & ", $items_data), "&");
                } else {
                    $value->item = "";
                }
                return $value;
            });
        });

        return $query;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
    public function downloadFile($type, Request $request)
    {
        // return $type;
        $query = DB::table("mbm_store_inventory.st_inventory as sti")
            ->Join(
                "mbm_store_inventory.gate_in aS gi",
                "sti.gate_in_id",
                "gi.id"
            )
            ->leftJoin(
                "mbm_store_inventory.st_inspection_master as m",
                "gi.id",
                "m.gi_id"
            )
            ->leftJoin(
                "mbm_store_inventory.st_warehouse as w",
                "sti.ware_house_id",
                "w.id"
            )
            ->leftJoin("mbm_store_inventory.st_bin as b", "sti.bin_id", "b.id")
            ->leftJoin("mr_supplier as s", "gi.mr_supplier_id", "s.sup_id")
            ->leftJoin("mr_style as st", "gi.mr_style_stl_id", "st.stl_id")
            ->leftJoin("uom as u", "gi.pkg_uom_id", "u.id")
            ->select(
                "gi.*",
                "st.stl_no",
                "s.sup_id",
                "s.sup_name",
                "w.name as warehouse_name",
                "b.name as bin_name",
                "u.measurement_short_name",
                "m.qty",
                "m.act_qty"
            )
            ->get();

        $query = collect($query)->transform(function ($value) {
            $items_id = explode(",", $value->mr_cat_id);
            $items_data = DB::table("mr_material_category")
                ->whereIn("mcat_id", $items_id)
                ->pluck("mcat_name")
                ->all();
            if (count($items_data) > 0) {
                $value->item =
                    count($items_data) > 2
                        ? rtrim(implode(", ", $items_data), ",")
                        : rtrim(implode(" & ", $items_data), "&");
            } else {
                $value->item = "";
            }
            return $value;
        });

        if ($type == "excel") {
            $data["warehouseInventory"] = $query;
            $filename = "warehouse_inventory.xlsx";
            return Excel::download(
                new WarehouseInventoryReportExport($data),
                $filename
            );
        }
        if ($type == "pdf") {
            $warehouseInventory = $query;
            $pdf = PDF::loadView(
                "store_inventory.reports.warehouse_inventory_pdf",
                compact("warehouseInventory")
            );
            return $pdf->download("warehouse_inventory.pdf");
        }
    }

    public function getWarehouses(Request $request)
    {
        $data = DB::table("mbm_store_inventory.st_warehouse")->select("id as value", "name as label")->where("unit_id", $request->unit_id)->get();

        return response()->json(["data" => $data], 200);
    }

    public function getBins(Request $request)
    {
        $data = DB::table("mbm_store_inventory.st_bin")->select("id as value", "name as label")->where("warehouse_id", $request->warehouse_id)->get();

        return response()->json(["data" => $data], 200);
    }
}
