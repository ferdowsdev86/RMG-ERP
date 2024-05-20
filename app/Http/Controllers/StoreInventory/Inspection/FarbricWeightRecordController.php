<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use App\Exceptions\UserDisplayableException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Common\CommonService;
use Illuminate\Support\Facades\DB;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionFabricDefect;
use App\Http\Resources\StoreInventory\FabricRollResource;

class FarbricWeightRecordController extends Controller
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
        return view('store_inventory.inspection.fabric-weight-record');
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
            
            DB::enableQueryLog();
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
                        ->select('f.id','f.roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds', 'f.inv_mtr','f.act_yds', 'f.fabric_length', 'c.clr_id', 'c.clr_name', 'c.clr_code', 'c.clr_addt_name','u.name',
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
            if (!request()->has('challan_no')) {
                throw new UserDisplayableException("Challan information required.");
            }

            if (strlen(request()->challan_no) == 0) {
                throw new UserDisplayableException("Challan information required.");
            }

            $challanNo = request()->challan_no;
        }
        if (!request()->has('clr_id')) {
            throw new UserDisplayableException("Color information required.");
        }

        // if (strlen(request()->clr_id) == 0) {
        //     throw new UserDisplayableException("Color information required.");
        // }
        
        $data['type'] = 'error';
        try {
            $inspection_fabrics = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                                    ->leftJoin('mbm_store_inventory.st_inspection_master as m','f.inspection_id','m.id')
                                    ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
                                    ->leftJoin('mr_style AS s', 'f.stl_id', 's.stl_id')
                                    ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                                    ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
                                    ->leftJoin('uom AS um', 'm.uom', 'um.id')
                                    ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
                                    ->leftJoin('mr_material_color as c','f.clr_id','c.clr_id')
                                    ->leftJoin('users as u','f.inspected_by','u.id')
                                    ->select('f.id','f.inv_width','f.act_width','f.lot_no','f.inv_yds', 'inv_mtr', 'f.act_yds', 'c.clr_id', 'c.clr_name','u.name',
                                    DB::raw("CASE WHEN f.inspection_status = '2' THEN 'Complete'
                                    WHEN f.inspection_status = '1' THEN 'Processing' ELSE '' END AS inspection_status_text"),'f.inspection_status',
                                    'f.total_point','f.avg_point','g.challan_no','g.stl_description','g.construction','m.width','m.weight','h.hr_unit_name',
                                    'g.inv_no','s.stl_no','b.b_shortname','sp.sup_name',DB::raw("CASE WHEN f.result = '1' THEN 'Pass'  WHEN f.result = '0' THEN 'Fail' ELSE '' END AS result_label"),
                                    'm.qty','um.measurement_short_name as uom','g.total_receive_qty','f.comment',
                                    'f.inspection_id','f.inspection_date',
                                    'f.weight_record_prepared_by',
                                    'f.weight_record_date',
                                    'f.fab_weight'
                                    )
                                    ->where('g.challan_no',$challanNo)
                                    ->when(strlen(request()->clr_id) > 0, function($q) {
                                        $q->where('f.clr_id', request()->clr_id); 
                                    })
                                    ->where('f.inspection_status', 1)
                                    ->first();

            $rollDatalist = DB::table('mbm_store_inventory.st_inspection_fabric')
                                ->select('id',
                                        'inspection_id',
                                        'roll_no',
                                        'sup_roll_no',
                                        'fabric_length',
                                        'inv_mtr',
                                        'declaration_weight',
                                        'physical_weight',
                                        'weight',
                                        'fab_weight',
                                        'weight_remarks',
                                        'weight_record_date',
                                        'weight_record_prepared_by',
                                        'file_no'
                                )
                                ->where('inspection_id', $inspection_fabrics->inspection_id)
                                ->where('inspection_status', 1)
                                ->when(strlen(request()->clr_id) > 0, function($q) {
                                    $q->where('clr_id', request()->clr_id); 
                                })
                                ->get();
                                
            if($inspection_fabrics) {
                $inspection_fabrics->rollDatalist = $rollDatalist;
                $data['inspection_fabrics'] = $inspection_fabrics;
                $data['inspection_fabrics']->file_no = $rollDatalist[0]->file_no;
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
        // dd($request->all());
        try {
            // if (!$request->has('clr_id')) {
            //     throw new UserDisplayableException("Color is not defined!");
            // }

            // $clrId = $request->clr_id;

            foreach($request->rollDatalist as $val) {
                // InspectionFabric::updateOrCreate(['id' => $val['id']], [
                //     "declaration_weight" => $val['declaration_weight'],
                //     "physical_weight" => $val['physical_weight'],
                //     "weight" => $val['weight'],
                //     "weight_remarks" => $val['weight_remarks'],
                //     "fab_weight" => $request->fab_weight,
                //     "weight_record_date" => $request->weight_record_date,
                //     "weight_record_prepared_by" => $request->weight_record_prepared_by
                // ]);
                $inspectionFabric = InspectionFabric::findOrFail($val['id']);
                $inspectionFabric->file_no = $request->file_no;
                $inspectionFabric->declaration_weight = $val['declaration_weight'];
                $inspectionFabric->physical_weight = $val['physical_weight'];
                $inspectionFabric->weight = $val['weight'];
                $inspectionFabric->weight_remarks = $val['weight_remarks'];
                $inspectionFabric->fab_weight = $request->fab_weight;
                $inspectionFabric->weight_record_date = $request->weight_record_date;
                $inspectionFabric->weight_record_prepared_by = $request->weight_record_prepared_by;
                $inspectionFabric->save();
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
