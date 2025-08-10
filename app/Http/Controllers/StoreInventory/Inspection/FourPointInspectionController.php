<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use TableActivityLog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionResult;
use App\Models\StoreInventory\FabricFourPointDefect;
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
            $myUnitPermissions = auth()->user()->unit_permissions();
            $limit = 15;
            if ($request->has('limit') && !empty($request->limit)) {
                $limit = $request->limit == "All" ? -1 : $request->limit;
            }
            $from_date = $to_date = "";
            $challan_no = $request->has('challan_no') && !empty($request->challan_no) ? $request->challan_no : '';
            $lot_no = $request->has('lot_no') && !empty($request->lot_no) ? $request->lot_no : '';
            $roll_no = $request->has('roll_no') && !empty($request->roll_no) ? $request->roll_no : '';
            $pi_no = $request->has('pi_no') && !empty($request->pi_no) ? $request->pi_no : '';
            if ($request->has('from_date') && $request->has('to_date')) {
                if (!empty($request->from_date) && !empty($request->to_date)) {
                    $from_date = $request->from_date;
                    $to_date = $request->to_date;
                }
            }

            $query = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->leftJoin('mbm_store_inventory.fabric_colors as m', 'f.fc_id', 'm.id')
                ->leftJoin('mbm_store_inventory.gate_in as g', 'f.gi_id', 'g.id')
                ->leftJoin('users as u', 'f.fp_by', 'u.id')
                ->leftJoin('mr_article as a', 'm.art_id', 'a.id')
                ->leftJoin('hr_unit as h', 'f.unit_id', 'h.hr_unit_id')
                ->leftJoin('mbm_store_inventory.inspection_results as r', 'r.id', 'f.inspection_result_id')
                ->where('g.packing_status', 2)
                ->when($challan_no, function ($q) use ($challan_no) {
                    $q->where('g.id', $challan_no);
                })
                ->when($roll_no, function ($q) use ($roll_no) {
                    $q->where('f.roll_no', 'LIKE', "%{$roll_no}%");
                })
                ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                    $q->whereBetween('f.fp_date', [$from_date, $to_date]);
                })
                ->where(function ($q) use ($myUnitPermissions) {
                    return $q->whereIn('f.unit_id', $myUnitPermissions);
                })
                ->when($pi_no, function ($q) use ($pi_no) {
                    $q->where(function ($subQuery) use ($pi_no) {
                        $subQuery->whereRaw("
                                    CASE
                                        WHEN g.direct_status = 1 THEN (
                                            SELECT GROUP_CONCAT(pi.pi_no SEPARATOR ', ')
                                            FROM mbm_store_inventory.direct_gate_in_child as dgc
                                            INNER JOIN cm_pi_master as pi ON dgc.pi_id = pi.id
                                            WHERE dgc.gate_in_id = g.id
                                        )
                                        ELSE (
                                            SELECT GROUP_CONCAT(pi.pi_no SEPARATOR ', ')
                                            FROM mbmcomm.import_child as dgc
                                            INNER JOIN cm_pi_master as pi ON dgc.cm_pi_master_id = pi.id
                                            WHERE dgc.import_id = g.import_master_id
                                        )
                                    END LIKE ?
                                ", ["%{$pi_no}%"]);
                    });
                })
                ->select(
                    'f.id',
                    'f.roll_no',
                    'f.sup_roll_no',
                    'f.inv_width',
                    'f.act_width',
                    'f.lot_no',
                    'f.inv_yds',
                    'f.act_yds',
                    'a.art_name',
                    'm.pm_clr_id as clr_id',
                    DB::raw("CASE WHEN m.pm_clr_addt_name IS NOT NULL THEN CONCAT(m.pm_clr_name, ' (', m.pm_clr_addt_name, ')') ELSE m.pm_clr_name END as clr_name"),
                    'u.name',
                    "f.fabric_length",
                    'h.hr_unit_short_name as unit',
                    'g.package',
                    DB::raw("CASE WHEN f.fp_status = '1' THEN 'Done' ELSE 'Pending' END AS inspection_status_label"),
                    'f.fp_status',
                    'f.total_point',
                    'f.avg_point',
                    'g.challan_no',
                    DB::raw('DATE_FORMAT(f.fp_date,"%d-%b-%Y") AS inspection_date'),
                    DB::raw("CASE WHEN r.fp_passed = '1' THEN 'Pass' WHEN r.fp_passed = '0' THEN 'Fail' ELSE 'Pending' END AS result"),
                    DB::raw("CASE WHEN r.fp_passed = '1' THEN 'bg-success'  WHEN r.fp_passed = '0' THEN 'bg-danger' ELSE '' END AS result_bg"),
                    DB::raw("(
                            CASE
                                WHEN g.direct_status = 1 THEN (
                                    SELECT GROUP_CONCAT(pi.pi_no SEPARATOR ', ')
                                    FROM mbm_store_inventory.direct_gate_in_child as dgc
                                    INNER JOIN cm_pi_master as pi ON dgc.pi_id = pi.id
                                    WHERE dgc.gate_in_id = g.id
                                )
                                ELSE (
                                    SELECT GROUP_CONCAT(pi.pi_no SEPARATOR ', ')
                                    FROM mbmcomm.import_child as dgc
                                    INNER JOIN cm_pi_master as pi ON dgc.cm_pi_master_id = pi.id
                                    WHERE dgc.import_id = g.import_master_id
                                )
                            END
                        ) as pi_no")

                );

            if ($request->has('clr_name')) {
                $query->where(function ($q) use ($request) {
                    $q->where('m.pm_clr_name', 'like', '%' . $request->clr_name . '%')->orWhere('m.pm_clr_addt_name', 'like', '%' . $request->clr_name . '%');
                });
            }
            if ($request->has('art_name')) {
                $query->where('a.art_name', 'like', '%' . $request->art_name . '%');
            }
            if ($request->has('unit')) {
                $query->where('h.hr_unit_short_name', 'like', '%' . $request->unit . '%');
            }
            if ($request->has('lot_no')) {
                $query->where('f.lot_no', 'like', '%' . $request->lot_no . '%');
            }
            if ($request->has('sup_roll_no')) {
                $query->where('f.sup_roll_no', 'like', '%' . $request->sup_roll_no . '%');
            }
            if ($request->has('package')) {
                $query->where('g.package', 'like', '%' . $request->package . '%');
            }
            if ($request->has('act_yds')) {
                $query->where('f.act_yds', 'like', '%' . $request->act_yds . '%');
            }
            if ($request->has('inv_width')) {
                $query->where('f.inv_width', 'like', '%' . $request->inv_width . '%');
            }
            if ($request->has('act_width')) {
                $query->where('f.fabric_length', 'like', '%' . $request->act_width . '%');
            }
            if ($request->has('inspection_status_label')) {
                if ($request->inspection_status_label == 2) {
                    $query->where('f.fp_status', '<>', 1);
                } else {
                    $query->where('f.fp_status', $request->inspection_status_label);
                }
            }
            if ($request->has('result_label')) {
                if ($request->result_label == 1) {
                    $query->where('r.fp_passed', $request->result_label);
                } else if ($request->result_label == 0) {
                    $query->where('r.fp_passed', $request->result_label);
                } else if ($request->result_label == 2) {
                    $query->where('r.fp_passed', null);
                }
            }

            
            $query->whereIn('roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE]);

            $query->orderByDesc('f.id');

            if ($limit == -1) {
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
            // $isClaimed = FabricColorRoll::select('roll_type')->where('roll_no', $barcode)->where('roll_type', FabricColorRoll::FABRIC_CLAIMED)->exists();

            // if ($isClaimed) {
            //     throw new UserDisplayableException("The roll is already been claimed.");
            // }

            $inspection_fabrics = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->leftJoin('mbm_store_inventory.fabric_colors as m', 'f.fc_id', 'm.id')
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'f.gi_id', 'g.id')
                ->leftJoin('mr_order_entry AS o', 'f.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order AS po', 'f.po_id', 'po.po_id')
                ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
                ->leftJoin('uom AS um', 'g.pkg_uom_id', 'um.id')
                ->leftJoin('hr_unit AS h', 'f.unit_id', 'h.hr_unit_id')
                ->leftJoin('users as u', 'f.fp_by', 'u.id')
                ->select(
                    'f.id',
                    'f.roll_no',
                    'f.sup_roll_no',
                    'f.inv_width',
                    'f.act_width',
                    'f.lot_no',
                    'f.inv_yds',
                    'f.act_yds',
                    'u.name',
                    DB::raw("CASE WHEN f.fp_status = '1' THEN 'Complete' ELSE 'Pending' END AS inspection_status_text"),
                    'f.fp_status',
                    'b.b_shortname',
                    'sp.sup_name',
                    'h.hr_unit_name',
                    DB::raw("CASE WHEN m.pm_clr_addt_name IS NOT NULL THEN CONCAT(m.pm_clr_name, ' (', m.pm_clr_addt_name, ')') ELSE m.pm_clr_name END as clr_name"),
                    'um.measurement_short_name as uom',
                    'f.total_point',
                    'f.avg_point',
                    'g.challan_no',
                    'g.mr_buyer_b_id',
                    'g.mr_supplier_id',
                    'g.stl_description',
                    'g.construction',
                    'f.unit_id',
                    'g.pkg_uom_id',
                    'g.id as gi_id',
                    'g.direct_status',
                    'g.import_master_id',
                    // 'm.width','m.weight',
                    'g.inv_no',
                    'g.mr_style_stl_id',
                    'f.stl_id',
                    'o.order_code',
                    'po.po_no',
                    'po.remarks',
                    DB::raw("CASE WHEN f.fp_result = '1' THEN 'Pass'  WHEN f.fp_result = '0' THEN 'Fail' ELSE '' END AS result_label"),
                    'm.total_roll',
                    'g.total_receive_qty',
                    'f.fp_comment',
                    'f.fc_id',
                    'f.fp_date',
                    'f.fabric_length',
                    'f.total_first_pt',
                    'f.total_second_pt',
                    'f.total_third_pt',
                    'f.total_fourth_pt',
                    'f.fabric_width',
                    'f.fabric_width_first',
                    'f.fabric_width_middle',
                    'f.fabric_width_last',
                    'm.pm_clr_id',
                    'f.gi_id'
                )
                ->where('f.roll_no', $barcode)
                ->first();

            if ($inspection_fabrics) {
                // style info
                // if($inspection_fabrics->stl_id != 0 && $inspection_fabrics->stl_id != ''){
                //     $inspection_fabrics->stl_id = $inspection_fabrics->stl_id;
                // }else{
                //     $inspection_fabrics->stl_id = $inspection_fabrics->mr_style_stl_id;
                // }

                if ($inspection_fabrics->direct_status == 1) {
                    $pi_data = DB::table('mbm_store_inventory.direct_gate_in_child as dgc')
                        ->join('cm_pi_master as pi', 'dgc.pi_id', 'pi.id')
                        ->join('cm_pi_details as pid', 'pi.id', 'pid.pi_id')
                        ->join('mr_order_entry as o', 'pid.order_id', 'o.order_id')
                        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                        ->where('dgc.gate_in_id', $inspection_fabrics->gi_id)
                        ->select('s.stl_no', 'o.order_code')
                        ->get();
                } else {
                    $pi_data = DB::table('mbmcomm.import_child as ic')
                        ->join('cm_pi_master as pi', 'ic.cm_pi_master_id', 'pi.id')
                        ->join('cm_pi_details as pid', 'pi.id', 'pid.pi_id')
                        ->join('mr_order_entry as o', 'pid.order_id', 'o.order_id')
                        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                        ->where('ic.import_id', $inspection_fabrics->import_master_id)
                        ->select('s.stl_no', 'o.order_code')
                        ->get();
                }

                $inspection_fabrics->stl_no = count($pi_data) > 0 ? implode(', ', collect($pi_data)->pluck('stl_no')->unique()->filter()->all()) : '';
                $inspection_fabrics->order_code = count($pi_data) > 0 ? implode(', ', collect($pi_data)->pluck('order_code')->unique()->filter()->all()) : '';

                // $inspection_fabrics->stl_no = DB::table('mr_style')->where('stl_id', $inspection_fabrics->stl_id)->pluck('stl_no')->first()??'';

                $inspection_fabrics->inspection_date = $inspection_fabrics->fp_date ?? date('Y-m-d');

                $fabric_defects = DB::table('mbm_store_inventory.fabric_four_point_defects')
                    ->selectRaw('id, gi_id, fcr_id, defect_point_id, first_point, second_point, third_point, fourth_point')
                    ->where('fcr_id', $inspection_fabrics->id)
                    ->get();

                $fabric_defects = !$fabric_defects->isEmpty() ? collect($fabric_defects)->groupBy('defect_point_id')->all() : [];

                $inspection_fabrics->defect_points = collect(DB::table('mbm_store_inventory.st_defect_point')->select('id', 'name')->where('status', 1)
                    ->where('unit_id', 'LIKE', "%" . auth()->user()->employee->as_unit_id . "%")->orderBy('serial', 'asc')->get())
                    ->map(function ($q) use ($fabric_defects, $inspection_fabrics) {
                        $fd = (object)[];
                        $fd->defect_name = $q->name;
                        $fd->id = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->id : '';
                        $fd->gi_id = $inspection_fabrics->gi_id;
                        $fd->fcr_id = $inspection_fabrics->id;
                        $fd->defect_point_id = $q->id;
                        $fd->first_point = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->first_point : 0;
                        $fd->second_point = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->second_point : 0;
                        $fd->third_point = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->third_point : 0;
                        $fd->fourth_point = isset($fabric_defects[$q->id]) ? $fabric_defects[$q->id][0]->fourth_point : 0;
                        return $fd;
                    });

                $data['inspection_fabrics'] = $inspection_fabrics;
                $data['type'] = 'success';
            } else {
                throw new UserDisplayableException("No Data Found");
            }

            return response()->json($data, 200);
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();

            return response()->json($data, 400);
        }
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            // $isClaimed = FabricColorRoll::select('roll_type')->where('id', $request->id)->where('roll_type', FabricColorRoll::FABRIC_CLAIMED)->exists();

            // if ($isClaimed) {
            //     throw new UserDisplayableException("The roll is already been claimed.");
            // }

            $inspected_fabric = FabricColorRoll::with('defect_points')->findOrFail($request->id);
            if ($inspected_fabric) {
                $result = 1;
                $comment = $inspected_fabric->fp_comment;
                if ($request->avg_point > 24) {
                    $result = 0;
                    $four_points = [
                        'first_point' => $request->total_first_pt,
                        'second_point' => $request->total_second_pt,
                        'third_point' => $request->total_third_pt,
                        'fourth_point' =>  $request->total_fourth_pt,
                    ];
                    $highest_point =  array_keys($four_points, max($four_points));
                    $defect_names  = rtrim(implode(', ', collect($request->defect_points)->where($highest_point[0], '<>', 0)->pluck('defect_name')->all()), ',');

                    $comment = "As per four point inspection system fail because of $defect_names defect problem";
                } else {
                    $comment = "As per four point inspection system pass";
                }

                // INITIAL ROLL INFO
                $initialRollInfo = DB::table("mbm_store_inventory.fabric_color_rolls")->select("*")->where('roll_no', $request->roll_no)->get()->keyBy('roll_no');
                
                $four_point_updated = $inspected_fabric->update(
                    collect($request->all())->only([
                        'total_point',
                        'avg_point',
                        'fabric_length',
                        'total_first_pt',
                        'total_second_pt',
                        'total_third_pt',
                        'total_fourth_pt',
                        'fabric_width_first',
                        'fabric_width_middle',
                        'fabric_width_last',
                        'fabric_width'
                    ])->merge(['fp_status' => 1, 'fp_result' => $result, 'fp_comment' => $comment, 'fp_by' => auth()->user()->id, 'fp_date' => $request->inspection_date])->all()
                );

                // INITIAL FABRIC FOUR POINT DEFECTS
                $initialFabricFourPointDefects = DB::table('mbm_store_inventory.fabric_four_point_defects')->select('*')->where('fcr_id', $initialRollInfo->first()->id)->get()->keyBy('id');

                if ($four_point_updated) {
                    $fabric_defects = [];
                    foreach ($request->defect_points as $key => $value) {
                        if (!$value['first_point'] == 0 || !$value['second_point'] == 0 || !$value['third_point'] == 0 || !$value['fourth_point'] == 0) {
                            $fabric_defects[$value['defect_point_id']] = collect($value)->except(['id', 'defect_point_id', 'defect_name'])->all();
                        }
                    }
                    // dd($fabric_defects);
                    // if (count($fabric_defects) > 0) {
                        $inspected_fabric->defect_points()->sync($fabric_defects);
                    // }

                    if (count($fabric_defects) == 0) {
                        $inspected_fabric->update(
                            collect($request->all())->only([
                                'total_point',
                                'avg_point',
                                'fabric_length',
                                'total_first_pt',
                                'total_second_pt',
                                'total_third_pt',
                                'total_fourth_pt',
                                'fabric_width_first',
                                'fabric_width_middle',
                                'fabric_width_last',
                                'fabric_width'
                            ])->merge(['fp_status' => 0, 'fp_result' => NULL, 'fp_comment' => NULL, 'fp_by' => NULL, 'fp_date' => NULL])->all()
                        );
                    }

                    $data['type'] = 'success';
                    $data['message'] = 'Data has been saved successfully';
                } else {
                    throw new UserDisplayableException("Failed to save data!");
                }

                // MUTATE ROLL INFO
                $mutateRollInfo = DB::table("mbm_store_inventory.fabric_color_rolls")->select("*")->where('roll_no', $request->roll_no)->get()->keyBy('roll_no');
                
                // LOG ROLL INFO CHANGE
                TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateRollInfo, $initialRollInfo, 'roll_no', ['description' => 'Log from 4 point operation.']);

                
                // MUTATE FABRIC FOUR POINT DEFECTS
                $mutateFabricFourPointDefects = DB::table('mbm_store_inventory.fabric_four_point_defects')->select('*')->where('fcr_id', $initialRollInfo->first()->id)->get()->keyBy('id');

                // LOG STOCK CHANGE
                TableActivityLog::createLog($operationId, FabricFourPointDefect::class, 'Defect', 'Roll', $mutateFabricFourPointDefects, $initialFabricFourPointDefects, 'id', ['description' => 'Log from 4 point operation.']);
            } else {
                throw new UserDisplayableException("Failed to save data!");
            }
            DB::commit();

            return response()->json($data, 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();

            return response()->json($data, 400);
        }
    }

    public function commentUpdate(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $roll_fp_comment_update = FabricColorRoll::where([['gi_id', $request->gi_id], ['unit_id', $request->unit_id]])->update(['fp_comment' => $request->remarks]);
            $inspection_result_note_update = InspectionResult::where([['gi_id', $request->gi_id], ['unit_id', $request->unit_id]])->update(['notes' => $request->remarks]);
            if ($roll_fp_comment_update && $inspection_result_note_update) {
                DB::commit();
                $data['type'] = 'success';
                $data['message'] = 'Comment updated successfully';
            } else {
                DB::rollBack();
                $data['message'] = 'Failed to update comment';
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
