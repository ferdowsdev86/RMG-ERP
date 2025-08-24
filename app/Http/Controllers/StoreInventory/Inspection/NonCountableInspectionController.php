<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\NoneCountDefectPoint;
use App\Models\StoreInventory\AccessoriesInspection;
use App\Models\StoreInventory\AccessoriesInspectionSummary;
use App\Http\Resources\StoreInventory\AccNonCountableResource;

class NonCountableInspectionController extends Controller
{
   public function index()
    {
        return view('store_inventory.inspection.non-countable-inspection');
    }

    function list(Request $request) {
        $data['type'] = 'error';
        try {
            $limit = 15;
            if($request->has('limit') && !empty($request->limit))
            {
                $limit = $request->limit == "All" ? -1 : $request->limit;
            }
            $from_date = $to_date = "";
            $challan_no = $request->has('challan_no') && !empty($request->challan_no) ? $request->challan_no : '';
            $acc_code = $request->has('acc_code') && !empty($request->acc_code) ? $request->acc_code : '';
            if($request->has('from_date') && $request->has('to_date'))
            {
                if(!empty($request->from_date) && !empty($request->to_date))
                {
                    $from_date = $request->from_date;
                    $to_date = $request->to_date;
                }
            }
            $query = DB::table('mbm_store_inventory.st_accessories_inspection_summary as a')
            ->leftJoin('mbm_store_inventory.gate_in_details as gd','a.gi_child_id','gd.id')
            ->leftJoin('mbmcomm.import_child_item_details as pid', 'gd.import_child_details_id', 'pid.id')
            ->leftJoin('mr_cat_item as i','gd.mr_cat_item_id','i.id')
            ->leftJoin('mr_order_entry as o','gd.order_id','o.order_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master as m','a.inspection_id','m.id')
            ->leftJoin('mbm_store_inventory.gate_in as g','m.gi_id','g.id')
            ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            ->leftJoin('uom AS um', 'gd.pi_uom_id', 'um.id')
            ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
            ->leftJoin('users as u','a.nc_inspected_by','u.id')
            ->where(function($q){
                $q->where('m.type','LIKE',"%2%")
                  ->orWhere('m.type','LIKE',"%3%");
            })
            ->when($challan_no,function($q) use ($challan_no){
                $q->where('g.id',$challan_no);
            })
            ->when($acc_code,function($q) use ($acc_code){
                $q->where('a.acc_code','LIKE',"%{$acc_code}%");
            })
            ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                $q->whereBetween('f.inspection_date',[$from_date,$to_date]);
            })
            ->select(DB::raw("false as inspection_date_editing"), 'a.id','a.acc_code','a.nc_checked_qty','a.nc_defect_qty','a.nc_defect_percentage','o.order_code','b.b_shortname','sp.sup_name',
            DB::raw("CASE WHEN a.nc_inspection_stage = '1' THEN '10'  WHEN a.nc_inspection_stage = '2' THEN '15' ELSE '100' END AS nc_inspection_stage"),
            DB::raw("CASE WHEN a.nc_inspection_result = '1' THEN 'Pass'  WHEN a.nc_inspection_result = '2' THEN 'Fail' ELSE '' END AS nc_inspection_result"),
            DB::raw("CASE WHEN a.nc_inspection_result = '1' THEN 'bg-success'  WHEN a.nc_inspection_result = '2' THEN 'bg-danger' ELSE '' END AS nc_inspection_result_bg"),
            'g.challan_no',DB::raw('DATE_FORMAT(a.nc_inspection_date,"%d-%b-%Y") AS nc_inspection_date'),'h.hr_unit_short_name',
            'a.nc_status','i.item_name','gd.receive_qty','u.name')
            ->orderByDesc('a.id');

            if($limit == -1)
            {
                $limit = $query->count();
            }
            $query = $query->paginate($limit);
            return AccNonCountableResource::collection($query);
        }catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
            return response()->json($data);
        }

    }

    public function updateInspectionDate(Request $request, AccessoriesInspectionSummary $summary) 
    {
        try {
            $summary->nc_inspection_date = $request->inspection_date;
            $summary->save();

            return response()->json(['status' => 'success', 'message' => 'Inspection date has been updated!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function inspection_data($barcode)
    {

        $data['type'] = 'error';
        try {
            $inspection_data =  DB::table('mbm_store_inventory.st_accessories_inspection_summary as a')
            ->leftJoin('mbm_store_inventory.gate_in_details as gd','a.gi_child_id','gd.id')
            ->leftJoin('mbmcomm.import_child_item_details as pid', 'gd.import_child_details_id', 'pid.id')
            ->leftJoin('mr_cat_item as i','pid.mr_cat_item_id','i.id')
            ->leftJoin('mr_order_entry as o','gd.order_id','o.order_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master as m','a.inspection_id','m.id')
            ->leftJoin('mbm_store_inventory.gate_in as g','m.gi_id','g.id')
            ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            ->leftJoin('uom AS um', 'gd.pi_uom_id', 'um.id')
            ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
            ->leftJoin('users as u','a.nc_inspected_by','u.id')
            ->where(function($q){
                $q->where('m.type','LIKE',"%2%")
                  ->orWhere('m.type','LIKE',"%3%");
            })
            ->where('a.acc_code',$barcode)
            ->select(DB::raw("false as inspection_date_editing"), 'a.id','a.acc_code','a.inspection_id','a.nc_checked_qty','a.nc_defect_qty','a.nc_defect_percentage','o.order_code','b.b_shortname as buyer','sp.sup_name as supplier', 'a.nc_inspection_result',
            DB::raw("CASE WHEN a.nc_inspection_result = '1' THEN 'bg-success'  WHEN a.nc_inspection_result = '2' THEN 'bg-danger' ELSE '' END AS nc_inspection_result_bg"),
            'g.challan_no','a.nc_inspection_date','h.hr_unit_short_name','g.stl_description','g.construction','s.stl_no',
            'a.nc_status','i.item_name','gd.receive_qty','a.nc_total_critical_pt', 'a.nc_total_major_pt','a.nc_total_minor_pt',
            'g.inv_no','gd.import_child_pi_qty','u.name','h.hr_unit_logo','g.receive_date','a.nc_inspection_stage','a.sample_test_status','a.trim_card_test_status','a.light_box_test_status',
            'a.metal_detector_test_status','a.nickel_test_status','um.measurement_short_name as uom')
            ->first();

            if($inspection_data)
            {
                $inspection_data->nc_inspection_date = $inspection_data->nc_inspection_date ?? date('Y-m-d');
                $inspection_data->nc_inspection_stage = $inspection_data->nc_inspection_stage ?? 10;
                $nc_checked_qty = 0;
                if(!$inspection_data->nc_checked_qty)
                {
                    $inspection_data->nc_checked_qty = ceil($inspection_data->receive_qty * ($inspection_data->nc_inspection_stage/100));
                }

                $defect_points = DB::table('mbm_store_inventory.st_nc_defect_points')
                ->selectRaw('id, inspection_id, ins_acc_id, critical, major, minor,description')
                ->where('ins_acc_id',$inspection_data->id)
                ->get();

                if(!$defect_points->isEmpty())
                {
                    $inspection_data->check_points = collect($defect_points)->all();
                }else{
                    $inspection_data->check_points = [];
                }

                $data['inspection_data'] = $inspection_data;

                $data['type'] = 'success';
            }else{
                $data['message'] = "No Data Found";
            }

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $inspected_data = AccessoriesInspectionSummary::with('check_points')->findOrFail($request->id);

            if($inspected_data)
            {
                $inspected_data->update(
                    collect($request->all())->only([
                        'nc_checked_qty','nc_defect_qty','nc_defect_percentage','nc_inspection_result','nc_inspection_date','nc_inspection_stage','sample_test_status',
                        'trim_card_test_status','light_box_test_status','metal_detector_test_status','nickel_test_status',
                        'nc_total_critical_pt','nc_total_major_pt','nc_total_minor_pt'
                    ])->merge(['nc_status'=>1,'nc_inspected_by'=>auth()->user()->id])->all());
                // dd($inspected_data);
                $check_points = [];
                foreach ($request->check_points as $key => $value) {
                    $check_points[] = collect($value)->except(['id'])->merge(['created_at'=>date('Y-m-d H:i:s')])->all();
                }

                if(count($check_points) > 0)
                {
                    NoneCountDefectPoint::where('ins_acc_id',$request->id)->delete();
                    NoneCountDefectPoint::insert($check_points);
                }
                $data['type'] = 'success';
                $data['message'] = 'Data has been saved successfully';
            }else{
                $data['message'] = 'Failed to save data!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


}
