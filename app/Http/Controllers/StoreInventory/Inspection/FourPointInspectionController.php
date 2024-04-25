<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\InspectionFabric;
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
        return view('store_inventory.inspection.four-point-inspection');
    }

    function list(Request $request)
    {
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
                        ->leftJoin('mbm_store_inventory.gate_in as g','m.gi_id','g.id')
                        ->leftJoin('mr_material_color as c','f.reference_clr_id','c.clr_id')
                        ->leftJoin('users as u','f.inspected_by','u.id')
                        ->leftJoin('mbm_store_inventory.st_inspection_results as r', 'r.id', 'f.st_inspection_result_id')
                        ->when($challan_no,function($q) use ($challan_no){
                            $q->where('g.id',$challan_no);
                        })
                        ->when($roll_no,function($q) use ($roll_no){
                            $q->where('f.roll_no','LIKE',"%{$roll_no}%");
                        })
                        ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                            $q->whereBetween('f.inspection_date',[$from_date,$to_date]);
                        })
                        ->select('f.id','f.roll_no','f.sup_roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','c.clr_name','u.name', 
                        "f.fabric_length",
                        DB::raw("CASE WHEN f.inspection_status = '1' THEN 'Done' ELSE 'Pending' END AS inspection_status_label"),
                        // DB::raw("CASE WHEN f.result = '1' THEN 'Pass'  WHEN f.result = '0' THEN 'Fail' ELSE 'Pending' END AS result_label"),
                        // DB::raw("CASE WHEN f.result = '1' THEN 'bg-success'  WHEN f.result = '0' THEN 'bg-danger' ELSE '' END AS result_bg"),
                        'f.inspection_status','f.total_point','f.avg_point','g.challan_no',DB::raw('DATE_FORMAT(f.inspection_date,"%d-%b-%Y") AS inspection_date'), 
                        DB::raw("CASE WHEN r.is_passed = '1' THEN 'Pass' WHEN r.is_passed = '0' THEN 'Fail' ELSE 'Pending' END AS result"),
                        DB::raw("CASE WHEN r.is_passed = '1' THEN 'bg-success'  WHEN r.is_passed = '0' THEN 'bg-danger' ELSE '' END AS result_bg")
                    );
                    
            if ($request->has('clr_name')) {
                $query->where('c.clr_name', 'like', '%'.$request->clr_name.'%');
            }
            if ($request->has('lot_no')) {
                $query->where('f.lot_no', 'like', '%'.$request->lot_no.'%');
            }
            if ($request->has('sup_roll_no')) {
                $query->where('f.sup_roll_no', 'like', '%'.$request->sup_roll_no.'%');
            }
            if ($request->has('act_yds')) {
                $query->where('f.act_yds', 'like', '%'.$request->act_yds.'%');
            }
            if ($request->has('inv_width')) {
                $query->where('f.inv_width', 'like', '%'.$request->inv_width.'%');
            }
            if ($request->has('act_width')) {
                $query->where('f.fabric_length', 'like', '%'.$request->act_width.'%');
            }
            if ($request->has('inspection_status_label')) {
                if ($request->inspection_status_label == 2) {
                    $query->where('f.inspection_status', '<>', 1);
                } else {
                    $query->where('f.inspection_status', $request->inspection_status_label);
                }
            }
            if ($request->has('result_label')) {
                if ($request->result_label == 1) {
                    $query->where('r.is_passed', $request->result_label);
                }
                else if ($request->result_label == 0) {
                    $query->where('r.is_passed', $request->result_label);
                } else if ($request->result_label == 2) {
                    $query->where('r.is_passed', null);
                }
            }

            $query->orderByDesc('f.id');
            
            if($limit == -1)
            {
                $limit = $query->count();
            }
            $query = $query->paginate($limit);

            return FabricRollResource::collection($query);
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();     
            return response()->json($data);
        }
        
    }

    public function fabric_roll_data($barcode)
    {
        $data['type'] = 'error';
        try {
            $inspection_fabrics = DB::table('mbm_store_inventory.st_inspection_fabric as f')
            ->leftJoin('mbm_store_inventory.st_inspection_master as m','f.inspection_id','m.id')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
            ->leftJoin('mr_order_entry AS o', 'f.order_id', 'o.order_id')
            ->leftJoin('mr_purchase_order AS po', 'f.po_id', 'po.po_id')
            // ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            ->leftJoin('uom AS um', 'm.uom', 'um.id')
            ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
            ->leftJoin('mr_material_color as c','f.reference_clr_id','c.clr_id')
            ->leftJoin('users as u','f.inspected_by','u.id')
            ->select('f.id','f.roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','u.name',
            DB::raw("CASE WHEN f.inspection_status = '2' THEN 'Complete'
            WHEN f.inspection_status = '1' THEN 'Processing' ELSE '' END AS inspection_status_text"),'f.inspection_status','b.b_shortname', 'sp.sup_name', 'h.hr_unit_name', 'c.clr_name','um.measurement_short_name as uom',
            'f.total_point','f.avg_point','g.challan_no', 'g.mr_buyer_b_id', 'g.mr_supplier_id','g.stl_description','g.construction', 'g.unit_id', 'm.uom', 'm.width','m.weight',
            'g.inv_no', 'g.mr_style_stl_id', 'f.stl_id', 'o.order_code', 'po.po_no', 'po.remarks' ,DB::raw("CASE WHEN f.result = '1' THEN 'Pass'  WHEN f.result = '0' THEN 'Fail' ELSE '' END AS result_label"),
            'm.qty','g.total_receive_qty','f.comment',
            'f.inspection_id','f.inspection_date','f.fabric_length','f.total_first_pt','f.total_second_pt','f.total_third_pt','f.total_fourth_pt','f.sup_roll_no','f.fabric_width','f.fabric_width_first','f.fabric_width_middle','f.fabric_width_last','f.clr_id')
            ->where('f.roll_no',$barcode)
            ->first();
            
            if($inspection_fabrics)
            {
                // style info
                if($inspection_fabrics->stl_id != 0 && $inspection_fabrics->stl_id != ''){
                    $inspection_fabrics->stl_id = $inspection_fabrics->stl_id;
                }else{
                    $inspection_fabrics->stl_id = $inspection_fabrics->mr_style_stl_id;
                }
                $inspection_fabrics->stl_no = DB::table('mr_style')->where('stl_id', $inspection_fabrics->stl_id)->pluck('stl_no')->first()??'';
                
                $inspection_fabrics->inspection_date = $inspection_fabrics->inspection_date ?? date('Y-m-d');

                $fabric_defects = DB::table('mbm_store_inventory.st_inspection_fabric_defect')
                ->selectRaw('id, inspection_id, ins_fab_id, defect_point_id, first_point, second_point, third_point, fourth_point')
                ->where('ins_fab_id',$inspection_fabrics->id)
                ->get();

                $fabric_defects = !$fabric_defects->isEmpty() ? collect($fabric_defects)->groupBy('defect_point_id')->all() : [];
                // ->where('unit_id', $inspection_fabrics->unit_id)
                // ->orderBy('serial','asc')
                $inspection_fabrics->defect_points = collect(DB::table('mbm_store_inventory.st_defect_point')->select('id','name')->where('status',1)->orderBy('id','asc')->get())
                ->map(function($q) use ($fabric_defects,$inspection_fabrics){
                    $fd = (object)[];
                    $fd->defect_name = $q->name;
                    $fd->id = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->id : '';
                    $fd->inspection_id = $inspection_fabrics->inspection_id;
                    $fd->ins_fab_id = $inspection_fabrics->id;
                    $fd->defect_point_id = $q->id;
                    $fd->first_point = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->first_point : 0;
                    $fd->second_point = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->second_point : 0;
                    $fd->third_point = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->third_point : 0;
                    $fd->fourth_point = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->fourth_point : 0;
                    return $fd;
                });

                $data['inspection_fabrics'] = $inspection_fabrics;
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
            $inspected_fabric = InspectionFabric::with('defect_points')->findOrFail($request->id);
            
            if($inspected_fabric)
            {
                $result = 1;
                $comment = $inspected_fabric->comment;
                if($request->avg_point > 24)
                {
                    $result = 0;
                    $four_points = [
                        'first_point' => $request->total_first_pt,
                        'second_point' => $request->total_second_pt,
                        'third_point' => $request->total_third_pt,
                        'fourth_point' =>  $request->total_fourth_pt,
                    ];
                    $highest_point =  array_keys($four_points, max($four_points));
                    $defect_names  = rtrim(implode(', ',collect($request->defect_points)->where($highest_point[0],'<>',0)->pluck('defect_name')->all()),',');

                    $comment = "As per four point inspection system fail because of $defect_names defect problem";
                }else{
                    $comment = "As per four point inspection system pass";
                }
               
                $inspected_fabric->update(
                    collect($request->all())->only([
                        'total_point','avg_point','inspection_date','fabric_length',
                        'total_first_pt','total_second_pt','total_third_pt','total_fourth_pt','fabric_width_first','fabric_width_middle','fabric_width_last','fabric_width'
                    ])->merge(['inspection_status'=>1,'result'=>$result,'comment'=>$comment,'inspected_by'=>auth()->user()->id])->all());
                $fabric_defects = [];
                foreach ($request->defect_points as $key => $value) {
                    if(!$value['first_point'] == 0 || !$value['second_point'] == 0 || !$value['third_point'] == 0 || !$value['fourth_point'] == 0){
                        $fabric_defects[$value['defect_point_id']] = collect($value)->except(['id','defect_point_id','defect_name'])->all();
                    }
                    
                }

                if(count($fabric_defects) > 0)
                {
                    $inspected_fabric->defect_points()->sync($fabric_defects);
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
    public function commentUpdate(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            DB::table("mbm_store_inventory.st_inspection_fabric")->whereIn('id', $request->inspectionIds)->update(['comment_four_point' => $request->remarks]);

            $results = DB::table("mbm_store_inventory.st_inspection_fabric")->whereIn('id', $request->inspectionIds)->select('st_inspection_result_id')->get()->pluck("st_inspection_result_id")->toArray();

            $result = array_unique($results);
            
            $resultId = $result[0];

            DB::table("mbm_store_inventory.st_inspection_results")->where('id', $resultId)->update(['notes' => $request->remarks]);

            // InspectionFabric::whereIn('id', $request->inspectionIds)->update(['remarks' => $request->remarks]);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Comment updated successfully';
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
