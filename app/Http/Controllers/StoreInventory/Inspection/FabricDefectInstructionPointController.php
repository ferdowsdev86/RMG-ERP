<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Common\CommonService;
use Illuminate\Support\Facades\DB;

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
     * @return \Illuminate\Http\Response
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
            ->leftJoin('mr_material_color as c','f.clr_id','c.clr_id')
            ->leftJoin('users as u','f.inspected_by','u.id')
            ->when($challan_no,function($q) use ($challan_no){
                $q->where('g.id',$challan_no);
            })
            ->when($roll_no,function($q) use ($roll_no){
                $q->where('f.roll_no','LIKE',"%{$roll_no}%");
            })
            ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                $q->whereBetween('f.inspection_date',[$from_date,$to_date]);
            })
            ->select('f.id','f.roll_no','f.inv_width','f.act_width','f.lot_no','f.inv_yds','f.act_yds','c.clr_name','u.name',
            DB::raw("CASE WHEN f.inspection_status = '1' THEN 'Done' ELSE '' END AS inspection_status_label"),
            DB::raw("CASE WHEN f.result = '1' THEN 'Pass'  WHEN f.result = '0' THEN 'Fail' ELSE '' END AS result_label"),
            DB::raw("CASE WHEN f.result = '1' THEN 'bg-success'  WHEN f.result = '0' THEN 'bg-danger' ELSE '' END AS result_bg"),
            'f.inspection_status','f.total_point','f.avg_point','g.challan_no',DB::raw('DATE_FORMAT(f.inspection_date,"%d-%b-%Y") AS inspection_date'))
            ->orderByDesc('f.id');

            if($limit == -1)
            {
                $limit = $query->count();
            }
            // dd($query->get());
            $query = $query->paginate($limit);
            return FabricRollResource::collection($query);
        }catch (\Throwable $th) {
            $data['message'] = $th->getMessage();     
            return response()->json($data);
        }
        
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
}
