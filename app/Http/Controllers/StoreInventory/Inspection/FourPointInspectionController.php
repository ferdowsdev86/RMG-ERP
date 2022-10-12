<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Http\Resources\StoreInventory\FabricRollResource;

class FourPointInspectionController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

   public function index()
    {
        $data['defect_points'] = DB::table('mbm_store_inventory.st_defect_point')->select('id','name')->where('status',1)->get();
        return view('store_inventory.inspection.four-point-inspection',compact('data'));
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
            $lot_no = $request->has('lot_no') && !empty($request->lot_no) ? $request->lot_no : '';
            $roll_no = $request->has('roll_no') && !empty($request->roll_no) ? $request->roll_no : '';
            if($request->has('from_date') && $request->has('to_date'))
            {
                if(!empty($request->from_date) && !empty($request->to_date))
                {
                    $from_date = $request->from_date;
                    $to_date = $request->to_date;
                }
            }
            $query = DB::table('mbm_store_inventory.st_inspection_fabric as f')
            ->leftJoin('mbm_store_inventory.st_inspection_master as m','f.inspection_id','m.id')
            ->leftJoin('mbm_store_inventory.gate_in as g','m.gi_id','g.challan_no')
            ->leftJoin('mr_material_color as c','f.clr_id','c.clr_id')
            ->leftJoin('users as u','f.inspected_by','u.id')
            ->when($challan_no,function($challan_no){
                $q->where('g.challan_no','LIKE',"%{$challan_no}%");
            })
            ->when($lot_no,function($lot_no){
                $q->where('f.lot_no','LIKE',"%{$lot_no}%");
            })
            ->when($roll_no,function($roll_no){
                $q->where('f.roll_no','LIKE',"%{$roll_no}%");
            })
            ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                $q->whereBetween('a.po_ex_fty',[$from_date,$to_date]);
            })
            ->select('f.id','f.roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','c.clr_name','u.name',
            DB::raw("CASE WHEN f.inspection_status = '1' THEN 'Complete' ELSE '' END AS inspection_status_label"),
            'f.inspection_status','f.total_point','f.avg_point','g.challan_no',DB::raw('DATE_FORMAT(f.inspection_date,"%d-%b-%Y") AS inspection_date'))
            ->orderByDesc('f.id');

            if($limit == -1)
            {
                $limit = $query->count();
            }
            $query = $query->paginate($limit);
            return FabricRollResource::collection($query);
        }catch (\Throwable $th) {
            $data['message'] = $th->getMessage();     
            return response()->json($data);
        }
        
    }

    // public function roll_list($id)
    // {
    //     $data['type'] = 'error';
    //     try {
    //         $inspection_master = DB::table('mbm_store_inventory.st_inspection_master as m')
    //             ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
    //             ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
    //             ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
    //             ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
    //             ->leftJoin('uom AS u', 'm.uom', 'u.id')
    //             ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
    //             ->select('m.id','g.challan_no','g.inv_no','s.stl_no','b.b_shortname','sp.sup_name',
    //             'm.qty','u.measurement_short_name as uom','g.total_receive_qty',
    //             DB::raw('DATE_FORMAT(g.receive_date,"%d-%b-%Y") as receive_date'),'m.total_avg_point','m.inspection_result','g.stl_description','g.construction','m.width','m.weight','h.hr_unit_name')
    //             ->where([['m.type',1],['m.id',$id]])
    //             ->first();

           

    //         $fabric_defects = DB::table('mbm_store_inventory.st_inspection_fabric_defect')
    //         ->selectRaw('id, inspection_id, ins_fab_id, defect_point_id, first_point, second_point, third_point, fourth_point')
    //         ->where('inspection_id',$id)
    //         ->get();

    //         $fabric_defects = !$fabric_defects->isEmpty() ? collect($fabric_defects)->groupBy('ins_fab_id') : [];

    //         $inspection_fabrics = collect(DB::table('mbm_store_inventory.st_inspection_fabric as f')
    //         ->leftJoin('mbm_store_inventory.st_inspection_master as m','f.inspection_id','m.id')
    //         ->leftJoin('mbm_store_inventory.gate_in as g','m.gi_id','g.challan_no')
    //         ->leftJoin('mr_material_color as c','f.clr_id','c.clr_id')
    //         ->leftJoin('users as u','f.lock_by','u.id')
    //         ->select('f.id','f.roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','c.clr_name','u.name',
    //         DB::raw("CASE WHEN f.lock_status = '2' THEN 'Complete'
    //         WHEN f.lock_status = '1' THEN 'Processing' ELSE 'Initial' END AS lock_status_text"),'f.lock_status','f.total_point','f.avg_point','g.challan_no')
    //         ->where('f.inspection_id',$id)
    //         ->get())->map(function($q) use ($id,$fabric_defects){
    //             if(isset($fabric_defects[$q->id]))
    //             {
    //                 $defects = $fabric_defects[$q->id];
    //             }else{
    //                 $defects[] = [
    //                     'id' => '',
    //                     'inspection_id' => $id, 
    //                     'ins_fab_id' => $q->id, 
    //                     'defect_point_id' => '', 
    //                     'first_point' => 0, 
    //                     'second_point' => 0, 
    //                     'third_point' => 0, 
    //                     'fourth_point' => 0
    //                 ];
    //             }
    //             $q->defects = $defects;
    //             return $q;
                
    //         });
    //         $inspection_master->sample_roll = collect($inspection_fabrics)->count();
    //         $inspection_master->sample_yds = collect($inspection_fabrics)->sum('act_yds');
    //         $data['inspection_master'] = $inspection_master;
    //         $data['inspection_fabrics'] = $inspection_fabrics;
    //         $data['type'] = 'success';

    //     } catch (\Throwable $th) {
    //         $data['message'] = $th->getMessage();
    //     }
    //     return response()->json($data);
        
    // }

}
