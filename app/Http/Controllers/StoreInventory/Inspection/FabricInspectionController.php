<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use App\Helpers\PaginationHelper;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use DB, DataTables;
use Illuminate\Http\Request;

class FabricInspectionController extends Controller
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
        $data['color'] = material_color_by_id();
        return view('store_inventory.inspection.fabric.index', compact('data'));
    }

    public function list()
    {
        $getBuyer = buyer_by_id();
        $getSupplier = supplier_by_id();

        $queryData = DB::table('mbm_store_inventory.gate_in AS g')
            ->select(['g.id', 'g.challan_no', 'g.inv_no', 'g.receive_date', 'stl.stl_no', 'p.pi_no', 'g.mr_supplier_id', 'g.mr_buyer_b_id', 'g.total_receive_qty', 'i.package_qty'])
            ->where('g.mr_cat_id', 'like', '%1%')
            ->where('g.status', 1)
            ->leftJoin('mbm_store_inventory.st_inspection_master AS i', 'i.gi_id', "g.id")
            ->leftJoin('mr_style AS stl', 'stl.stl_id', "g.mr_style_stl_id")
            ->leftJoin('cm_pi_master AS p', 'p.id', "g.pi_id")
            ->orderBy('g.id', 'DESC');
        $data = $queryData->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('b_name', function ($data) use ($getBuyer){
                return $getBuyer[$data->mr_buyer_b_id]->b_name??'';
            })
            ->addColumn('sup_name', function ($data) use ($getSupplier){
                return $getSupplier[$data->mr_supplier_id]->sup_name??'';
            })
            ->addColumn('action', function ($data) {
                $action_buttons = "<a href='".url("store_inventory/inspection/fabric-inspection-create/$data->id")."' class=\"btn btn-sm btn-success\" data-toggle=\"tooltip\" title=\"Fabric Inspection\">
                    <i class=\"las la-clipboard-list\"></i>
                    </a>";
                return $action_buttons;
            })
            ->rawColumns(['pi_no', 'challan_no', 'inv_no', 'sup_name', 'b_name', 'stl_no', 'total_receive_qty', 'package_qty', 'action'])
            ->make(true);
    }

    public function rollList(Request $request)
    {
        $query = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
        ->select('f.*','im.imp_code','im.inv_no','s.sup_name')
        ->leftJoin('mbm_store_inventory.gate_in_details AS g','f.gi_child_id','g.id')
        ->leftJoin('mbmcomm.import_master AS im','g.import_master_id','im.id')
        ->leftJoin('mbmcomm.btb_master AS btb','im.btb_master_id','btb.id')
        ->leftJoin('mr_supplier AS s','btb.mr_supplier_id','s.sup_id');
        return $this->commService->sortPaginate($query, $request);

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

    public function insCreate($id)
    {
        $color = material_color_by_id();
        $data['color'] = $color;
        $data['buyer'] = buyer_by_id();
        $data['supplier'] = supplier_by_id();
        $inspection = DB::table('mbm_store_inventory.gate_in AS g')
            ->select(['g.id', 'g.challan_no', 'g.inv_no', 'g.receive_date', 'stl.stl_no', 'p.pi_no', 'g.mr_supplier_id', 'g.mr_buyer_b_id', 'g.total_receive_qty', 'g.stl_description', 'g.construction', 'i.package_qty', 'i.id as ins_id', 'i.inspection_date', 'i.width', 'i.weight', 'i.shrinkage_group', 'i.shade', 'i.qty', 'i.uom', 'i.package_qty'])
            ->where('g.id', $id)
            ->leftJoin('mbm_store_inventory.st_inspection_master AS i', 'i.gi_id', "g.id")
            ->leftJoin('mr_style AS stl', 'stl.stl_id', "g.mr_style_stl_id")
            ->leftJoin('cm_pi_master AS p', 'p.id', "g.pi_id")
            ->first();
        $insColor = DB::table('mbm_store_inventory.gate_in_details')
            ->select('clr_id')
            ->where('gate_in_id', $inspection->id)
            ->pluck('clr_id');
        $inspection->color = collect($insColor)->map(function($q)use($color){
            return [
                'clr_id' => $q,
                'clr_name' => $color[$q]->clr_name
            ];
        });
        if($inspection->ins_id != ''){
            $inspection->details = DB::table('mbm_store_inventory.st_inspection_fabric')
                ->where('inspection_id', $inspection->ins_id)
                ->orderBy('id', 'asc')
                ->get();
        }
        $data['inspection'] = $inspection;
        return view('store_inventory.inspection.fabric.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data['type'] = 'error';
        try {
            DB::table('mbm_store_inventory.st_inspection_fabric')
            ->where('id', $request->id)
            ->update([
                "before_wash_width" => $request->before_wash_width,
                "before_wash_length" => $request->before_wash_length,
                "length_1" => $request->length_1,
                "length_2" => $request->length_2,
                "length_3" => $request->length_3,
                "width_1" => $request->width_1,
                "width_2" => $request->width_2,
                "width_3" => $request->width_3,
                "avg_length" => $request->avg_length,
                "avg_width" => $request->avg_width,
                "shrinkage_length" => $request->shrinkage_length,
                "shrinkage_width" => $request->shrinkage_width,
                "shrinkage_group" => $request->shrinkage_group,
                "shade" => $request->shade,
                "remarks" => $request->remarks
            ]);
            $data['type'] = 'success';
            $data['message'] = 'Successfully Updated inspection';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }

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

    public function getRoll($roll)
    {
        $data['type'] = 'error';
        try {
            $data['value'] = DB::table('mbm_store_inventory.st_inspection_fabric')
            ->where('roll_no', $roll)
            ->first();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }

    }
}
