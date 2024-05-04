<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use App\Exceptions\UserDisplayableException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Common\CommonService;
use Illuminate\Support\Facades\DB;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionFabricSubsidiary;
use App\Http\Resources\StoreInventory\FabricRollResource;


class FarbricInspectionSubsidiaryController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response | \Illuminate\Contracts\View\Factory | \Illuminate\View\View
     */
    public function index()
    {
        //
        return view('store_inventory.inspection.fabric-inspection-report');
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
                        ->select('f.id','f.roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds', 'f.fabric_length','c.clr_id','c.clr_name','c.clr_code', 'c.clr_addt_name','u.name',
                        DB::raw("CASE WHEN f.inspection_status = '1' THEN 'Done' ELSE '' END AS inspection_status_label"),
                        // DB::raw("CASE WHEN f.result = '1' THEN 'Pass'  WHEN f.result = '0' THEN 'Fail' ELSE '' END AS result_label"),
                        // DB::raw("CASE WHEN f.result = '1' THEN 'bg-success'  WHEN f.result = '0' THEN 'bg-danger' ELSE '' END AS result_bg"),
                        'f.inspection_status','f.sup_roll_no','f.total_point','f.avg_point','g.challan_no',DB::raw('DATE_FORMAT(f.inspection_date,"%d-%b-%Y") AS inspection_date'), 
                        DB::raw("CASE WHEN r.is_passed = '1' THEN 'Pass' WHEN r.is_passed = '0' THEN 'Fail' ELSE 'Pending' END AS result"),
                        DB::raw("CASE WHEN r.is_passed = '1' THEN 'bg-success'  WHEN r.is_passed = '0' THEN 'bg-danger' ELSE '' END AS result_bg")
                        )
                        ->where('f.inspection_status',1)
                        ->groupBy(['r.clr_id', 'g.id'])
                        ->orderByDesc('f.id');

            if($limit == -1)
            {
                $limit = $query->count();
            }
            // dd($query->get());
            $query = $query->paginate($limit);

            return FabricRollResource::collection($query);
        } catch (\Throwable $th) {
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

        $data['type'] = 'error';
        try {
            if (!request()->has('clr_id')) {
                throw new UserDisplayableException("Color doesn't defined.");
            }

            $clrId = request()->clr_id;

            $colorCount = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                                ->leftJoin('mbm_store_inventory.st_inspection_master as m','f.inspection_id','m.id')
                                ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
                                ->where('g.challan_no', $challanNo)
                                ->when(strlen(request()->clr_id) > 0, function ($q) {
                                    $q->where('f.clr_id', request()->clr_id);
                                })
                                ->where('f.inspection_status', 1)
                                ->get()->count();

            $inspection_fabrics = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                                    ->leftJoin('mbm_store_inventory.st_inspection_master as m','f.inspection_id','m.id')
                                    ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
                                    ->leftJoin('mbm_store_inventory.fabric_inspection_report_subsidiary as fsub','f.inspection_id', 'fsub.inspection_id')
                                    ->leftJoin('mr_style AS s', 'f.stl_id', 's.stl_id')
                                    ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                                    ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
                                    ->leftJoin('uom AS um', 'm.uom', 'um.id')
                                    ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
                                    ->leftJoin('mr_material_color as c','f.clr_id','c.clr_id')
                                    ->leftJoin('users as u','f.inspected_by','u.id')
                                    ->select('f.id','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','c.clr_name', 'c.clr_id','u.name',
                                    DB::raw("CASE WHEN f.inspection_status = '2' THEN 'Complete'
                                        WHEN f.inspection_status = '1' THEN 'Processing' ELSE '' END AS inspection_status_text"),'f.inspection_status',
                                        'f.total_point','f.avg_point','g.challan_no','g.stl_description','g.construction','m.width','m.weight','h.hr_unit_name',
                                        'g.inv_no','s.stl_no','b.b_shortname','sp.sup_name',DB::raw("CASE WHEN f.result = '1' THEN 'Pass'  WHEN f.result = '0' THEN 'Fail' ELSE '' END AS result_label"),
                                        'm.qty','um.measurement_short_name as uom','g.total_receive_qty','f.comment',
                                        'f.inspection_id','f.inspection_date',
                                        // 'fsub.selvedge_center_shading_roll_check',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.selvedge_center_shading_roll_checks, '$.$clrId')) as selvedge_center_shading_roll_check"),
                                        // 'fsub.selvedge_center_shading_defective_roll',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.selvedge_center_shading_defective_rolls, '$.$clrId')) as selvedge_center_shading_defective_roll"),
                                        // 'fsub.running_shading_defective_roll',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.running_shading_defective_rolls, '$.$clrId')) as running_shading_defective_roll"),
                                        // 'fsub.running_shading_roll_check',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.running_shading_roll_checks, '$.$clrId')) as running_shading_roll_check"),
                                        // 'fsub.print_check_bowing_defective_roll',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.print_check_bowing_defective_rolls, '$.$clrId')) as print_check_bowing_defective_roll"),
                                        // 'fsub.print_check_bowing_roll_check',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.print_check_bowing_roll_checks, '$.$clrId')) as print_check_bowing_roll_check"),
                                        // 'fsub.selvedge_wavy_defective_roll',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.selvedge_wavy_defective_rolls, '$.$clrId')) as selvedge_wavy_defective_roll"),
                                        // 'fsub.selvedge_wavy_roll_check',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.selvedge_wavy_roll_checks, '$.$clrId')) as selvedge_wavy_roll_check"),
                                        'fsub.id as fsub_id',
                                        // 'fsub.inspection_report_date as inspection_report_date',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.inspection_report_dates, '$.$clrId')) as inspection_report_date"),
                                        // 'fsub.prepared_by as prepared_by',
                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(fsub.prepared_bys, '$.$clrId')) as prepared_by")
                                    )
                                    ->where('g.challan_no', $challanNo)
                                    ->when(strlen(request()->clr_id) > 0, function ($q) {
                                        $q->where('f.clr_id', request()->clr_id);
                                    })
                                    ->where('f.inspection_status', 1)
                                    ->first();

            if($inspection_fabrics) {
                $data['inspection_fabrics'] = $inspection_fabrics;
                $data['color_count'] = $colorCount;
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
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            if (!$request->has('clr_id')) {
                throw new UserDisplayableException('Color is not defined!');
            }

            $s = InspectionFabricSubsidiary::updateOrCreate(['id' => $request->fsub_id],[
                'inspection_id' => $request->inspection_id,
                'ins_fab_id' => $request->id,
                'selvedge_center_shading_roll_check' => $request->selvedge_center_shading_roll_check,
                'selvedge_center_shading_defective_roll' => $request->selvedge_center_shading_defective_roll,
                'running_shading_defective_roll' => $request->running_shading_defective_roll,
                'running_shading_roll_check' => $request->running_shading_roll_check,
                'print_check_bowing_roll_check' => $request->print_check_bowing_roll_check,
                'print_check_bowing_defective_roll' => $request->print_check_bowing_defective_roll,
                'selvedge_wavy_defective_roll' => $request->selvedge_wavy_defective_roll,
                'selvedge_wavy_roll_check' => $request->selvedge_wavy_roll_check,
                'inspection_report_date' => $request->inspection_report_date,
                'prepared_by' => $request->prepared_by,

                "selvedge_center_shading_roll_checks->$request->clr_id" => $request->selvedge_center_shading_roll_check,
                "selvedge_center_shading_defective_rolls->$request->clr_id" => $request->selvedge_center_shading_defective_roll,
                "running_shading_defective_rolls->$request->clr_id" => $request->running_shading_defective_roll,
                "running_shading_roll_checks->$request->clr_id" => $request->running_shading_roll_check,
                "print_check_bowing_roll_checks->$request->clr_id" => $request->print_check_bowing_roll_check,
                "print_check_bowing_defective_rolls->$request->clr_id" => $request->print_check_bowing_defective_roll,
                "selvedge_wavy_defective_rolls->$request->clr_id" => $request->selvedge_wavy_defective_roll,
                "selvedge_wavy_roll_checks->$request->clr_id" => $request->selvedge_wavy_roll_check,
                "inspection_report_dates->$request->clr_id" => $request->inspection_report_date,
                "prepared_bys->$request->clr_id" => $request->prepared_by
            ]);
  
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
