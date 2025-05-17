<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\InspectionFabricDefect;
use App\Http\Resources\StoreInventory\FabricRollResource;
use App\Models\StoreInventory\InspectionFabricDefectInstructionPoint;

class FabricDefectInstructionPointController extends Controller
{

    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|Illuminate\View\View
     */
    public function index()
    {
        //
        return view('store_inventory.inspection.fabric-defect-instruction-point');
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
                        ->leftJoin('mr_material_color as c','f.clr_id','c.clr_id')
                        ->leftJoin('users as u','f.inspected_by','u.id')
                        ->leftJoin('mbm_store_inventory.st_inspection_results as r', 'r.id', 'f.st_inspection_result_id')
                        ->when($challan_no,function($q) use ($challan_no){
                            $q->where('g.id',$challan_no);
                        })
                        ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                            $q->whereBetween('f.inspection_date',[$from_date,$to_date]);
                        })
                        ->select('f.id','f.roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','c.clr_id','c.clr_name','c.clr_code', 'c.clr_addt_name','u.name',
                        DB::raw("CASE WHEN f.inspection_status = '1' THEN 'Done' ELSE '' END AS inspection_status_label"),
                        // DB::raw("CASE WHEN f.result = '1' THEN 'Pass'  WHEN f.result = '0' THEN 'Fail' ELSE '' END AS result_label"),
                        // DB::raw("CASE WHEN f.result = '1' THEN 'bg-success'  WHEN f.result = '0' THEN 'bg-danger' ELSE '' END AS result_bg"),
                        'f.inspection_status','f.sup_roll_no','f.total_point','f.avg_point','g.challan_no',DB::raw('DATE_FORMAT(f.inspection_date,"%d-%b-%Y") AS inspection_date'), 'f.fabric_length',
                        DB::raw("CASE WHEN r.is_passed = '1' THEN 'Pass' WHEN r.is_passed = '0' THEN 'Fail' ELSE 'Pending' END AS result"),
                        DB::raw("CASE WHEN r.is_passed = '1' THEN 'bg-success'  WHEN r.is_passed = '0' THEN 'bg-danger' ELSE '' END AS result_bg")
                        )
                        ->where('f.inspection_status', 1)
                        ->groupBy(['f.clr_id', 'g.id'])
                        ->orderByDesc('f.id');

            if($limit == -1) {
                $limit = $query->count();
            }

            $query = $query->paginate($limit);

            return FabricRollResource::collection($query);
        }catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
            return response()->json($data);
        }

    }

    public function inspection_data($challanNo = false)
    {
        if (!$challanNo) {
            if (!request()->challan_no) {
                throw new UserDisplayableException('Challan information required');
            }

            if (strlen(request()->challan_no) == 0) {
                throw new UserDisplayableException('Challan information required');
            }

            $challanNo = request()->challan_no;
        }

        // if (!request()->has('clr_id')) {
        //     throw new UserDisplayableException("Color information required.");
        // }

        $data['type'] = 'error';
        try {
            $clrId = request()->clr_id;
            $inspection_fabrics = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                                    ->leftJoin('mbm_store_inventory.st_inspection_master as m','f.inspection_id','m.id')
                                    ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
                                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'gid.gate_in_id', 'g.id')
                                    ->leftJoin('mr_article as art', 'art.id', 'gid.art_id')
                                    ->leftJoin('mbm_store_inventory.fabric_defect_instruction_point as fdip', 'f.inspection_id', 'fdip.inspection_id')
                                    ->leftJoin('mr_style AS s', 'f.stl_id', 's.stl_id')
                                    ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                                    ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
                                    ->leftJoin('uom AS um', 'm.uom', 'um.id')
                                    ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
                                    ->leftJoin('mr_material_color as c','f.clr_id','c.clr_id')
                                    ->leftJoin('users as u','f.inspected_by','u.id')
                                    ->select('f.id', 'art.composition', 'f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','c.clr_name', 'c.clr_id', 'u.name',
                                    DB::raw("CASE WHEN f.inspection_status = '2' THEN 'Complete'
                                    WHEN f.inspection_status = '1' THEN 'Processing' ELSE '' END AS inspection_status_text"),'f.inspection_status',
                                    'f.total_point','f.avg_point','g.challan_no','g.stl_description','g.construction','m.width','m.weight','h.hr_unit_name',
                                    'g.inv_no','s.stl_no','b.b_shortname','sp.sup_name',DB::raw("CASE WHEN f.result = '1' THEN 'Pass'  WHEN f.result = '0' THEN 'Fail' ELSE '' END AS result_label"),
                                    'm.qty','um.measurement_short_name as uom','g.total_receive_qty','f.comment',
                                    'f.inspection_id','f.inspection_date',
                                    // 'fdip.relaxation_time', // challan wise relaxation time
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.relaxations, '$.$clrId')) as relaxation_time"), // search relaxation time value in the json column
                                    // 'fdip.selvedge_wavy', // challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.selvedge_wavys, '$.color.$clrId')) as selvedge_wavy"), // color wise
                                    // 'fdip.shade_color',// challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.shade_colors, '$.color.$clrId')) as shade_color"), // color wise
                                    // 'fdip.print_check_bowing', // challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.print_check_bowings, '$.color.$clrId')) as print_check_bowing"), // color wise
                                    // 'fdip.running_shading', // challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.running_shadings, '$.color.$clrId')) as running_shading"), // color wise
                                    // 'fdip.selvedge_center_shading', // challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.selvedge_center_shadings, '$.color.$clrId')) as selvedge_center_shading"), // color wise
                                    // 'fdip.selvedge_wavy_remarks', // challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.selvedge_wavys, '$.remarks.$clrId')) as selvedge_wavy_remarks"), // color wise
                                    // 'fdip.shade_color_remarks', // challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.selvedge_center_shadings, '$.remarks.$clrId')) as shade_color_remarks"), // color wise
                                    // 'fdip.print_check_bowing_remarks',// challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.print_check_bowings, '$.remarks.$clrId')) as print_check_bowing_remarks"), // color wise
                                    // 'fdip.running_shading_remarks',// challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.running_shadings, '$.remarks.$clrId')) as running_shading_remarks"), // color wise
                                    // 'fdip.selvedge_center_shading_remarks', // challan wise
                                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fdip.selvedge_center_shadings, '$.remarks.$clrId')) as selvedge_center_shading_remarks"), // color wise
                                    'fdip.id as fdip_id','fdip.defect_instruction_point_date as defect_instruction_point_date')
                                    ->where('g.challan_no', $challanNo)
                                    ->when(strlen(request()->clr_id) > 0, function ($q) {
                                        $q->where('f.clr_id', request()->clr_id);
                                    })
                                    ->where('f.inspection_status', 1)
                                    ->first();
            // dd($inspection_fabrics);
            if($inspection_fabrics) {
                $inspection_fabrics->inspection_date = $inspection_fabrics->inspection_date ?? date('Y-m-d');

                $inspection_fabrics->relaxation_time = $inspection_fabrics->relaxation_time == null ? 0 : $inspection_fabrics->relaxation_time;

                $fabric_defects = DB::table('mbm_store_inventory.st_defect_point as dp')
                                    ->leftJoin('mbm_store_inventory.st_inspection_fabric_defect as fd','dp.id','fd.defect_point_id')
                                    ->leftJoin('mbm_store_inventory.st_inspection_fabric as ins', 'ins.id', 'fd.ins_fab_id')
                                    ->select('dp.id','dp.name as defect_name','fd.solution','fd.id as fabric_defect_id')
                                    ->where('fd.ins_fab_id', $inspection_fabrics->id)
                                    ->where('ins.inspection_status', 1)
                                    ->when(strlen(request()->clr_id) > 0, function ($q) {
                                        $q->where('ins.clr_id', request()->clr_id);
                                    })
                                    ->orderBy('dp.id', 'asc')
                                    ->get();

                $inspection_fabrics->defect_points = $fabric_defects;

                $data['inspection_fabrics'] = $inspection_fabrics;
                $data['type'] = 'success';
            } else {
                $data['message'] = "No Data Found";
            }

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd():
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $inspectionFabric = InspectionFabricDefectInstructionPoint::updateOrCreate(['id' => $request->fdip_id],[
                                'relaxation_time' => $request->relaxation_time,
                                'inspection_id' => $request->inspection_id ?? '',
                                'ins_fab_id' => $request->id ?? '',
                                'running_shading' => $request->running_shading ?? '',
                                'selvedge_wavy' => $request->selvedge_wavy ?? 0,
                                'shade_color' => $request->shade_color ?? '',
                                'print_check_bowing' => $request->print_check_bowing ?? '',
                                'selvedge_center_shading' => $request->selvedge_center_shading ?? '',
                                'selvedge_wavy_remarks' => $request->selvedge_wavy_remarks ?? '',
                                'shade_color_remarks' => $request->shade_color_remarks ?? '',
                                'print_check_bowing_remarks' => $request->print_check_bowing_remarks ?? '',
                                'running_shading_remarks' => $request->running_shading_remarks ?? '',
                                'selvedge_center_shading_remarks' => $request->selvedge_center_shading_remarks ?? '',
                                'defect_instruction_point_date' => $request->defect_instruction_point_date ?? '',
                                "relaxations->$request->clr_id" => $request->relaxation_time ?? '',
                                "selvedge_center_shadings->color->$request->clr_id" => $request->selvedge_center_shading ?? '',
                                "selvedge_center_shadings->remarks->$request->clr_id" => $request->selvedge_center_shading_remarks ?? '',
                                "running_shadings->color->$request->clr_id" => $request->running_shading ?? '',
                                "running_shadings->remarks->$request->clr_id" => $request->running_shading_remarks ?? '',
                                "print_check_bowings->color->$request->clr_id" => $request->print_check_bowing ?? '',
                                "print_check_bowings->remarks->$request->clr_id" => $request->print_check_bowing_remarks ?? '',
                                "shade_colors->color->$request->clr_id" => $request->shade_color ?? '',
                                "shade_colors->remarks->$request->clr_id" => $request->shade_color_remarks ?? '',
                                "selvedge_wavys->color->$request->clr_id" => $request->selvedge_wavy ?? '',
                                "selvedge_wavys->remarks->$request->clr_id" => $request->selvedge_wavy_remarks ?? '',
                            ]);

            foreach($request->defect_points as $val) {
                $inspectionFabricDefect = InspectionFabricDefect::findOrFail($val['fabric_defect_id']);
                $inspectionFabricDefect->solution = $val['solution'];
                $inspectionFabricDefect->save();
            }

            $data['type'] = 'success';
            $data['message'] = 'Insert Successfully';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
