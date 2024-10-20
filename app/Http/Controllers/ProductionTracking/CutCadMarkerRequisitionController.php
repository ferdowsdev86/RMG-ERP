<?php
namespace App\Http\Controllers\ProductionTracking;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\ProductionTracking\CutCadMarkerRequistion;
use App\Models\ProductionTracking\CutPlanMarkerStatement;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class CutCadMarkerRequisitionController extends Controller
{
    public function index()
    {
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_name')->get();
        $data['tables'] = DB::table('mbm_production.cut_plan_tables')->select('id','type','width','unit_id')->get()->groupBy('unit_id');
        $data['percentages'] = collect(DB::table('mbm_production.cut_plan_percentage')->get())->groupBy('percentage')->all();
        $data['current_date'] = date('Y-m-d');
        return view('production.cut-cad-marker-requistion.index',compact('data'));
    }
    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_production.cut_cad_marker_requisition as ccmr')
        ->leftJoin('mbm_production.cut_plan_master as cpm','ccmr.cpm_id','cpm.id')
        ->leftJoin('mbm_production.cut_plan_marker as cpmr','ccmr.cp_marker_id','cpmr.id')
        ->leftJoin('mr_style as ms','cpm.stl_id','ms.stl_id')
        ->leftJoin('mr_season as mse','ms.mr_season_se_id','mse.se_id')
        ->leftJoin('hr_unit as u','cpm.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as mb','cpm.b_id','mb.b_id')
        ->selectRaw("ccmr.id as ccmr_id,cpm.*,ccmr.cp_marker_id,ms.stl_no,mb.b_shortname as b_name,mse.se_name,u.hr_unit_name,ccmr.cp_marker_statements,ccmr.status,cpmr.marker_no")
        ->whereIn('cpm.unit_id', auth()->user()->unit_permissions())
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('ms.stl_no', 'like', "%{$request->search}%")
                ->orWhere('mb.b_name', 'like', "%{$request->search}%")
                ->orWhere('mse.se_name', 'like', "%{$request->search}%")
                ->orWhere('cpm.order_data', 'like', "%{$request->search}%")
                ->orWhere('cpm.clr_data', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('ccmr.id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function cutCcadMarkerRequisition(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $statements = DB::table('mbm_production.cut_plan_marker_statement as cpms')
            ->join('mbm_production.cut_plan_marker as cpm','cpms.cp_marker_id','cpm.id')
            ->whereIn('cpms.id',$request->statement_id)
            ->selectRaw("cpms.id,cpms.cp_marker_id,CONCAT_WS('',cpm.cut_no,cpms.st_marker_no) as st_marker_no")
            ->get();

            CutPlanMarkerStatement::whereIn('id',$request->statement_id)->get();
            $flag = false;
            if(!$statements->isEmpty())
            {
                $marker_id = collect($statements)->first()->cp_marker_id;
                if($marker_id)
                {
                    $cad_marker = CutCadMarkerRequistion::where([['cpm_id',$request->cpm_id],['cp_marker_id',$marker_id]])->first();
                    if($cad_marker)
                    {
                        $cp_marker_statements =  json_decode($cad_marker->cp_marker_statements) ?? [];
                        foreach ($statements as $key => $value)
                        {
                            $cp_marker_statements[] = (Object)[
                                'id' => $value->id,
                                'st_marker_no' => $value->st_marker_no
                            ];
                        }
                       $cad_marker->cp_marker_statements = json_encode($cp_marker_statements);
                       $cad_marker->status = 1;
                       $cad_marker->created_by = auth()->user()->id;
                       $cad_marker->update();
                    }else{
                        $cp_marker_statements = [];
                        foreach ($statements as $key => $value) {
                            $cp_marker_statements[] = (Object)[
                                'id' => $value->id,
                                'st_marker_no' => $value->st_marker_no
                            ];
                        }
                        $cad_marker = CutCadMarkerRequistion::create([
                            'cpm_id' => $request->cpm_id,
                            'cp_marker_id' => $marker_id,
                            'cp_marker_statements' => json_encode($cp_marker_statements),
                            'status' => 1,
                            'created_by' => auth()->user()->id,
                        ]);
                    }

                    if($cad_marker)
                    {
                        CutPlanMarkerStatement::whereIn('id',$request->statement_id)->update([
                            'cad_status' => 1,
                            'ccmr_id' => $cad_marker->id,
                        ]);
                        DB::commit();
                        $flag = true;
                    }
                }
            }
            if($flag)
            {
                $data['status'] = 'success';
                $data['message'] = 'Sent to CAD Successfully';
            }else{
                $data['message'] = "Failed to send";
            }
        } catch (\Exception $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $ccmr = CutCadMarkerRequistion::find($request->ccmr_id);
            $history = $ccmr->history ? json_decode($ccmr->history) : [];
            $markerStatements = collect($request->markers)
            ->pluck('statements')
            ->flatten(1)
            ->whereNotNull('st_marker_cw')
            ->where('cad_status', '<>', 2)
            ->toArray();

            if(count($markerStatements) > 0)
            {
                foreach ($markerStatements as $key => $value) {
                    $statement = CutPlanMarkerStatement::find($value['id']);
                    if($statement)
                    {
                        $statement->update(collect($value)->only([
                            "st_marker_cw","st_yds","st_inches","st_net_yds",
                            "st_net_yds_extra","st_m_eff","st_pattern","parimeter"
                        ])->merge(['cad_status'=>2])->all());
                        $history[] = collect($value)->only([
                            "id","st_marker_cw","st_yds","st_inches","st_net_yds",
                            "st_net_yds_extra","st_m_eff","st_pattern","parimeter"
                        ])->merge(['cad_status'=>2])->all();
                    }
                }
            }

            $ccmr_statements = CutPlanMarkerStatement::where('ccmr_id',$ccmr->id)->get();
            $total_ccmr_statements = count($ccmr_statements);
            $total_ccmr_statement_complete = collect($ccmr_statements)->where('cad_status',2)->count();
            if($total_ccmr_statement_complete > 0)
            {
                $ccmr->status = $total_ccmr_statements == $total_ccmr_statement_complete ? 3  : 2;
                $ccmr->history = json_encode($history);
                $ccmr->updated_by = auth()->user()->id;
                if($ccmr->update())
                {
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Data has been saved';
                }else{
                    DB::rollBack();
                    $data['message'] = 'Failed to save data';
                }
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['status'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
