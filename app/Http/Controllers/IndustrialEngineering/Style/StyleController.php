<?php

namespace App\Http\Controllers\IndustrialEngineering\Style;

use App\User;
use App\Models\Merch\Style;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Notifications\Merch\NotifyWithEmail;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;


class StyleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $zero_prd_type_id = DB::table('mr_style')->where('prd_type_id', 0)->get();
        // $zero_gmt_id = DB::table('mr_style')->where('gmt_id', 0)->get();
        // // dd(DB::table('mr_style')->where('prd_type_id', 0)->get());
        // // dd(DB::table('mr_style')->where('gmt_id', 0)->pluck('stl_id'));
        // dd(DB::table('mr_foc')->whereIn('style_id',$zero_gmt_id->pluck('stl_id'))->get());
        // foreach($zero_gmt_id as $stl){
        //     $style_activity_log = DB::table('activity_log')->where('log_name', 'style')->where('subject_id', $stl->stl_id)->get();
        //     // dump($style_activity_log);
        //     foreach($style_activity_log as $activity){
        //         if(isset(json_decode($activity->properties)->old->gmt_id)){
        //             // $gmt_id = json_decode($activity->properties)->old->gmt_id;
        //             // DB::table('mr_style')->where('stl_id', $stl->stl_id)->update(['gmt_id' => $gmt_id]);
        //         }
        //     }
        //     // dd(DB::table('activity_log')->where('log_name', 'style')->where('subject_id', $stl->stl_id)->get());
        // }
        // dd($stl->stl_id);




        //style smv
        // $mr_style = DB::table('mr_style')->where('stl_img_link', '!=', null)->get();
        // foreach ($mr_style as $style) {
        //     if (substr($style->stl_img_link, 0, 1) != '/') {
        //         DB::table('mr_style')->where('stl_id', $style->stl_id)->update([
        //             'stl_img_link' => '/' . $style->stl_img_link,
        //         ]);
        //     }
        // }
        // $opr_type_swing_mismatch = DB::table('mr_style_operation_n_cost')->whereIn('mr_style_stl_id', $mr_style->pluck('stl_id'))->where('mr_operation_opr_id', 2)->where('opr_type','!=', 1)->orWhereNull('opr_type')->get();
        // foreach($opr_type_swing_mismatch as $opr){
        //     DB::table('mr_style_operation_n_cost')->where('style_op_id', $opr->style_op_id)->update([
        //         'opr_type' => 1
        //     ]);
        // }

        // $mr_style_operation_n_cost = DB::table('mr_style_operation_n_cost')->whereIn('mr_style_stl_id', $mr_style->pluck('stl_id'))->where('mr_operation_opr_id', 2)->get()->keyBy('mr_style_stl_id');
        // dd($mr_style, $mr_style_operation_n_cost, $opr_type_swing_mismatch);
        // collect($mr_style)->map(function ($q) use ($mr_style_operation_n_cost) {
        //     $q->mr_operation_opr_id = $mr_style_operation_n_cost[$q->stl_id]->mr_operation_opr_id ?? null;
        //     return $q;
        // });
        // $null_swing_opr_in_style = $mr_style->where('mr_operation_opr_id', null);
        // foreach ($null_swing_opr_in_style as $opr) {
        //     DB::table('mr_style_operation_n_cost')->insert([
        //         'mr_style_stl_id' => $opr->stl_id,
        //         'mr_operation_opr_id' => 2,
        //         'opr_type' => 1
        //     ]);
        // }
        // $mr_style = DB::table('mr_style')->where('stl_smv', '!=', 0)->get();
        // $mr_style_operation_smv = DB::table('mr_style_operation_smv')->whereIn('mr_style_stl_id', $mr_style->pluck('stl_id'))->get();
        // $mr_style_operation_smv = $mr_style_operation_smv->groupBy('mr_style_stl_id');
        // collect($mr_style)->map(function ($q) use ($mr_style_operation_smv) {
        //     $q->total_operation_smv = isset($mr_style_operation_smv[$q->stl_id]) ? $mr_style_operation_smv[$q->stl_id]->sum('operation_smv') : null;
        //     $q->mismatch_data = $q->stl_smv == $q->total_operation_smv ? 'match' : 'mismatch';
        //     return $q;
        // });
        // $null_opr_entry_style = $mr_style->where('mismatch_data', 'mismatch');
        // dd($null_opr_entry_style);
        // foreach($null_opr_entry_style as $opr){
        //     DB::table('mr_style_operation_smv')->insert(
        //         [
        //             'mr_style_stl_id' => $opr->stl_id,
        //             'mr_operation_opr_id' => 2,
        //             'operation_smv' => $opr->stl_smv,
        //         ]
        //     );
        // }
        $data = [];
        $unitList = DB::table('hr_unit')->get();
        $permittedUnit = auth()->user()->unit_permissions();
        // return view('industrial_engineering/style/index', compact('data'));
        return view('machine_inventory/style/index', compact('data','unitList','permittedUnit'));
    }

    public function list(Request $request)
    {
        $buyer_permission = auth()->user()->buyer_permissions();

        $getBuyer = buyer_by_id()->whereIn('b_id', $buyer_permission);
        $getBrand = brand_by_id();
        $getProductType = product_type_by_id();
        $getSeason = season_by_id();

        $query = DB::table("mr_style as a")
            ->leftJoin('users as u', 'a.created_by', 'u.id')
            ->leftJoin('mr_stl_bom_other_costing as boc', 'a.stl_id', 'boc.mr_style_stl_id')
            ->leftJoin('hr_unit as un', 'a.unit_id', 'un.hr_unit_id')
            ->whereIn('a.mr_buyer_b_id', $buyer_permission)
            ->whereNotNull('a.prd_type_id')
            ->where('a.prd_type_id', '!=', 0)
            ->whereIn('a.ie_status', [1,2])
            ->groupBy('a.stl_id')
            // ->orderBy('a.stl_id', 'desc')
            ->orderBy('a.ie_status', 'asc')
            ->select(
                "a.stl_id",
                "a.stl_type",
                "a.prd_type_id",
                "a.stl_img_link",
                "a.mr_buyer_b_id",
                "a.mr_brand_br_id",
                "a.stl_no",
                "a.stl_product_name",
                "a.stl_smv",
                "a.mr_season_se_id",
                "a.stl_year",
                "a.bom_status",
                "a.costing_status",
                "a.local_agent",
                DB::raw("COALESCE(a.unit_wise_stl_smv, '[]') AS unit_wise_stl_smv"),
                DB::raw("COALESCE(a.unit_wise_production_smv, '[]') AS unit_wise_production_smv"),
                "a.production_smv",
                "u.name as created_by",
                'boc.agent_fob',
                'un.hr_unit_short_name',
            );

        // if (!auth()->user()->hasAnyRole(["Super Admin", "Developer"])) {
        //     $query->where('a.ie_unit_id', auth()->user()->employee->as_unit_id);
        // }

        if ($request->filled('search')) {
            $searchTerm = $request->search;

            $filtered_getBuyer = collect($getBuyer)->filter(function ($item) use ($searchTerm) {
                if (false !== stripos($item->b_name, $searchTerm)) {
                    return true;
                }
                if (false !== stripos($item->b_shortname, $searchTerm)) {
                    return true;
                }
            });
            $filtered_getBrand = collect($getBrand)->filter(function ($item) use ($searchTerm) {
                return false !== stripos($item->br_name, $searchTerm);
            });


            $filtered_getProductType = collect($getProductType)->filter(function ($item) use ($searchTerm) {
                return false !== stripos($item->prd_type_name, $searchTerm);
            });

            $filtered_getSeason = collect($getSeason)->filter(function ($item) use ($searchTerm) {
                return false !== stripos($item->se_name, $searchTerm);
            });

            $query->where(function ($q) use ($searchTerm, $filtered_getProductType, $filtered_getSeason, $filtered_getBuyer, $filtered_getBrand) {
                $q->where('a.stl_no', 'like', "%{$searchTerm}%")
                    ->orWhere('a.stl_product_name', 'like', "%{$searchTerm}%")
                    ->orWhere('a.stl_smv', 'like', "%{$searchTerm}%")
                    ->orWhere('a.stl_year', 'like', "%{$searchTerm}%")
                    ->orWhere('boc.agent_fob', 'like', "%{$searchTerm}%")
                    ->orWhere('u.name', 'like', "%{$searchTerm}%")
                    ->orWhere('a.production_smv', 'like', "%{$searchTerm}%")
                    ->orWhereIn('a.prd_type_id', $filtered_getProductType->pluck('prd_type_id'))
                    ->orWhereIn('a.mr_season_se_id', $filtered_getSeason->pluck('se_id'))
                    ->orWhereIn('a.mr_buyer_b_id', $filtered_getBuyer->pluck('b_id'))
                    ->orWhereIn('a.mr_brand_br_id', $filtered_getBrand->pluck('br_id'));
            });
        }
        if ($request->filled('prd_type_name')) {
            $filter_prd_type_name = $request->prd_type_name;
            $filtered_getProductType = (isset($filtered_getProductType) && $filtered_getProductType->count() > 0) ? $filtered_getProductType : $getProductType;

            $filtered_getProductType = collect($filtered_getProductType)->filter(function ($item) use ($filter_prd_type_name) {
                return false !== stripos($item->prd_type_name, $filter_prd_type_name);
            });
            $query->WhereIn('a.prd_type_id', $filtered_getProductType->pluck('prd_type_id'));
        }
        if ($request->filled('stl_no')) {
            $query->Where('a.stl_no', 'like', "%{$request->stl_no}%");
        }
        if ($request->filled('hr_unit_short_name')) {
            $query->Where('a.unit_id', $request->hr_unit_short_name);
        }
        if ($request->filled('season_or_year')) {
            $filter_season_or_year = $request->season_or_year;
            $filtered_getSeason = (isset($filtered_getSeason) && $filtered_getSeason->count() > 0) ? $filtered_getSeason : $getSeason;

            $filtered_getSeason = collect($filtered_getSeason)->filter(function ($item) use ($filter_season_or_year) {
                return false !== stripos($item->se_name, $filter_season_or_year);
            });
            $query->where(function ($q) use ($filter_season_or_year, $filtered_getSeason) {
                $q->where('a.stl_year', 'like', "%{$filter_season_or_year}%")
                    ->orWhereIn('a.mr_season_se_id', $filtered_getSeason->pluck('se_id'));
            });
        }
        if ($request->filled('buyer')) {
            $filter_buyer = $request->buyer;
            $filtered_getBuyer = (isset($filtered_getBuyer) && $filtered_getBuyer->count() > 0) ? $filtered_getBuyer : $getBuyer;

            $filtered_getBuyer = collect($filtered_getBuyer)->filter(function ($item) use ($filter_buyer) {
                if (false !== stripos($item->b_name, $filter_buyer)) {
                    return true;
                }
                if (false !== stripos($item->b_shortname, $filter_buyer)) {
                    return true;
                }
            });
            $query->WhereIn('a.mr_buyer_b_id', $filtered_getBuyer->pluck('b_id'));
        }
        if ($request->filled('br_name')) {
            $filter_br_name = $request->br_name;
            $filtered_getBrand = (isset($filtered_getBrand) && $filtered_getBrand->count() > 0) ? $filtered_getBrand : $getBrand;

            $filtered_getBrand = collect($filtered_getBrand)->filter(function ($item) use ($filter_br_name) {
                return false !== stripos($item->br_name, $filter_br_name);
            });
            $query->whereIn('a.mr_brand_br_id', $filtered_getBrand->pluck('br_id'));
        }
        if ($request->filled('stl_product_name')) {
            $query->Where('a.stl_product_name', 'like', "%{$request->stl_product_name}%");
        }
        if ($request->filled('stl_smv')) {
            $query->Where('a.stl_smv', 'like', "%{$request->stl_smv}%");
        }
        if ($request->filled('production_smv')) {
            $query->Where('a.production_smv', 'like', "%{$request->production_smv}%");
        }
        if ($request->filled('agent_fob')) {
            $query->Where('boc.agent_fob', 'like', "%{$request->agent_fob}%");
        }
        if ($request->filled('created_by')) {
            $query->Where('u.name', 'like', "%{$request->created_by}%");
        }

        /*if ($request->filled('orderBy') && $request->filled('orderDir')) {
            $orderBy = $request->get('orderBy');
            $orderDir = $request->get('orderDir');
            $query->orderBy($orderBy, $orderDir);
        } else {
            $query->orderBy('a.stl_smv', 'asc');
        }*/

        if ($request->per_page == 'All') {
            $per_page = $query->count() ? $query->count() : 1;
        } else {
            $per_page = $request->per_page;
        }
        $data = $query->paginate($per_page);
        $order = DB::table('mr_order_entry')->whereIn('mr_style_stl_id', $data->pluck('stl_id'))->get();
        $order = $order->groupBy('mr_style_stl_id');
        $data->transform(function ($q) use ($getBuyer, $getBrand, $getProductType, $getSeason, $order) {
            $q->b_name = $getBuyer[$q->mr_buyer_b_id]->b_name ?? null;
            $q->b_shortname = $getBuyer[$q->mr_buyer_b_id]->b_shortname ?? null;
            $q->br_name = $getBrand[$q->mr_brand_br_id]->br_name ?? null;
            $q->prd_type_name = $getProductType[$q->prd_type_id]->prd_type_name ?? null;
            $q->se_name = $getSeason[$q->mr_season_se_id]->se_name??null . '-' . $q->stl_year ?? null;
            $q->order_exist = isset($order[$q->stl_id]) ? true : false;
            if($q->unit_wise_stl_smv == "[]") {
                $q->order_exist = false;
            }

            if (substr($q->stl_img_link, 0, 1) != '/') {
                $q->stl_img_link = '/' . $q->stl_img_link;
            }
            $q->stl_img_link = style_picture($q);
            $q->stl_smv = ($q->stl_smv == 0 || $q->stl_smv == null) ? 0 : $q->stl_smv;
            $q->production_smv = ($q->production_smv == 0 || $q->production_smv == null) ? 0 : $q->production_smv;
            $q->smv_status = $q->stl_smv == 0  ? 'Incomplete' : 'Complete';
            if ($q->bom_status == 1 && $q->costing_status == 2) {
                $q->styleStatus = "Approval Process";
                $q->backgroundColor = "bg-warning";
            } elseif (
                $q->bom_status == 1 &&
                $q->costing_status == 1
            ) {
                $q->styleStatus = "Costing Approved";
                $q->backgroundColor = "bg-success";
            } elseif (
                $q->bom_status == 1 &&
                $q->costing_status == 3
            ) {
                $q->styleStatus = "Costing Rejected";
                $q->backgroundColor = "bg-danger";
            } else {
                $q->styleStatus = "Incomplete";
                $q->backgroundColor = "bg-primary";
            }
            return $q;
        });
        return new QueryBuilderBaseDataTableCollection($data);
    }

    // public function list(Request $request)
    // {
    //     // $getBuyer = buyer_by_id();
    //     // $getBrand = brand_by_id();
    //     // $getProductType = product_type_by_id();
    //     // $getSeason = season_by_id();
    //     // $getAgents = agents_by_id();

    //     $query = DB::table("mr_style as a")
    //         ->leftJoin('mr_order_entry as b', 'a.stl_id', 'b.mr_style_stl_id')
    //         ->leftJoin('users as u', 'a.created_by', 'u.id')
    //         ->leftJoin('mr_product_type as pt', 'a.prd_type_id', 'pt.prd_type_id')
    //         ->leftJoin('mr_season as se', 'a.mr_season_se_id', 'se.se_id')
    //         ->leftJoin('mr_buyer as byr', 'a.mr_buyer_b_id', 'byr.b_id')
    //         ->leftJoin('mr_brand as br', 'a.mr_brand_br_id', 'br.br_id')
    //         ->leftJoin('mr_stl_bom_other_costing as boc', 'a.stl_id', 'boc.mr_style_stl_id')
    //         ->leftJoin('mr_agents as ag', 'a.local_agent', 'ag.id')
    //         ->whereIn('a.mr_buyer_b_id', auth()->user()->buyer_permissions())
    //         ->whereNotNull('a.prd_type_id')
    //         ->where('a.prd_type_id', '!=', 0)
    //         ->groupBy('a.stl_id')
    //         ->select(
    //             "a.stl_id",
    //             "a.stl_type",
    //             "a.prd_type_id",
    //             "a.stl_img_link",
    //             "a.mr_buyer_b_id",
    //             "a.mr_brand_br_id",
    //             "a.stl_no",
    //             "a.stl_product_name",
    //             "a.stl_smv",
    //             "a.mr_season_se_id",
    //             "a.stl_year",
    //             "a.bom_status",
    //             "a.costing_status",
    //             "a.local_agent",
    //             "a.production_smv",
    //             "b.order_id",
    //             "u.name as created_by",
    //             "pt.prd_type_name",
    //             'se.se_name',
    //             'byr.b_name',
    //             'br.br_name',
    //             'boc.agent_fob',
    //             'ag.agent_name',
    //         );

    //     if (!auth()->user()->hasAnyRole(["Super Admin", "Developer"])) {
    //         $query->where('a.ie_unit_id', auth()->user()->employee->as_unit_id);
    //     }

    //     if ($request->filled('search')) {
    //         $searchTerm = $request->search;
    //         $query->where(function ($q) use ($searchTerm) {
    //             $q->where('pt.prd_type_name', 'like', "%{$searchTerm}%")
    //                 ->orWhere('a.stl_no', 'like', "%{$searchTerm}%")
    //                 ->orWhere('se.se_name', 'like', "%{$searchTerm}%")
    //                 ->orWhere('byr.b_name', 'like', "%{$searchTerm}%")
    //                 ->orWhere('br.br_name', 'like', "%{$searchTerm}%")
    //                 ->orWhere('a.stl_product_name', 'like', "%{$searchTerm}%")
    //                 ->orWhere('a.stl_smv', 'like', "%{$searchTerm}%")
    //                 ->orWhere('boc.agent_fob', 'like', "%{$searchTerm}%")
    //                 ->orWhere('ag.agent_name', 'like', "%{$searchTerm}%")
    //                 ->orWhere('a.created_by', 'like', "%{$searchTerm}%");
    //         });
    //     }

    //     if ($request->filled('orderBy') && $request->filled('orderDir')) {
    //         $orderBy = $request->get('orderBy');
    //         $orderDir = $request->get('orderDir');
    //         $query->orderBy($orderBy, $orderDir);
    //     } else {
    //         $query->orderBy('a.stl_smv', 'asc');
    //     }

    //     if ($request->per_page == 'All') {
    //         $per_page = $query->count() ? $query->count() : 1;
    //     } else {
    //         $per_page = $request->per_page;
    //     }

    //     $data = $query->paginate($per_page);
    //     $data->transform(function ($q) {
    //         $q->stl_img_link = style_picture($q);
    //         $q->stl_smv = ($q->stl_smv == 0 || $q->stl_smv == null) ? 0 : $q->stl_smv;
    //         $q->production_smv = ($q->production_smv == 0 || $q->production_smv == null) ? 0 : $q->production_smv;
    //         $q->smv_status = $q->stl_smv == 0  ? 'Incomplete' : 'Complete';
    //         if ($q->bom_status == 1 && $q->costing_status == 2) {
    //             $q->styleStatus = "Approval Process";
    //             $q->backgroundColor = "bg-warning";
    //         } elseif (
    //             $q->bom_status == 1 &&
    //             $q->costing_status == 1
    //         ) {
    //             $q->styleStatus = "Costing Approved";
    //             $q->backgroundColor = "bg-success";
    //         } elseif (
    //             $q->bom_status == 1 &&
    //             $q->costing_status == 3
    //         ) {
    //             $q->styleStatus = "Costing Rejected";
    //             $q->backgroundColor = "bg-danger";
    //         } else {
    //             $q->styleStatus = "Incomplete";
    //             $q->backgroundColor = "bg-primary";
    //         }
    //         return $q;
    //     });
    //     return new QueryBuilderBaseDataTableCollection($data);
    // }

    public function get_operation_wise_smv(Request $request)
    {
        DB::beginTransaction();
        try {
            $operation_and_cost = DB::table('mr_style_operation_n_cost as a')
            ->leftJoin('mr_operation as b', 'a.mr_operation_opr_id', 'b.opr_id')
            ->select('a.*', 'b.opr_name')->where('a.mr_style_stl_id', $request->style_id)->get();
            // return response()->JSON($operation_and_cost);
            $style_operation_smv = DB::table('mr_style_operation_smv')->where('mr_style_stl_id', $request->style_id)->get();

            $opr = [];
            $operation = collect($operation_and_cost)->map(function ($q) use ($style_operation_smv) {
                $q->opr_smv = $style_operation_smv->where('mr_operation_opr_id', $q->mr_operation_opr_id)->first()->operation_smv ?? null;
                $unit_wise_operation_smv = $style_operation_smv->where('mr_operation_opr_id', $q->mr_operation_opr_id)->first()->unit_wise_operation_smv ?? [];
                $q->unit_wise_operation_smv = $unit_wise_operation_smv ? json_decode($unit_wise_operation_smv) : [];
                return $q;
            })->groupBy('opr_type');

            $opr_sewing_found = false;

            $total_opr_smv = 0;
            // dd($operation);
            foreach ($operation as $key => $value) {
                foreach ($value as $val) {
                    if ($key == 1 && $val->opr_name != 'Sewing') {
                        continue;
                    }

                    if ($key == 2 && $val->opr_name == 'Wash') {
                        continue;
                    }
                    if ($val->opr_name == "Sewing") {
                        $opr_sewing_found = true;
                    }
                    $total_opr_smv += isset($val->opr_smv) ? $val->opr_smv : 0;
                    $opr[$val->opr_name] = $val;
                }
            }
            $style = DB::table('mr_style')->where('stl_id', $request->style_id)->first();
            
            if ($style->stl_smv != $total_opr_smv) {
                if (!$opr_sewing_found) {
                    $style_op_id = DB::table('mr_style_operation_n_cost')->insertGetId([
                        'mr_style_stl_id' => $request->style_id,
                        'mr_operation_opr_id' => '2',
                        'opr_type' => '1',
                        'uom' => null,
                        'unit_price' => null,
                    ]);

                    $opr['Sewing'] = (object)[
                        'style_op_id' => $style_op_id,
                        'mr_style_stl_id' => $request->style_id,
                        'mr_operation_opr_id' => '2',
                        'opr_type' => '1',
                        'uom' => null,
                        'unit_price' => null,
                        'opr_name' => "Sewing",
                        'opr_smv' => "0",
                        'opr_smv' => "0",
                    ];
                }
                $opr['Sewing']->opr_smv = $opr['Sewing']->opr_smv + ($style->stl_smv - $total_opr_smv);
                DB::table('mr_style_operation_smv')->updateOrInsert(
                    ['mr_style_stl_id' => $request->style_id ?? null, 'mr_operation_opr_id' => 2],
                    [
                        'operation_smv' => $opr['Sewing']->opr_smv,
                    ]
                );
            }
            DB::commit();
            $data['stl_id'] = $style->stl_id;
            $data['value'] = $opr;
            $data['summary'] = [
                'unit_wise_production_smv' => $style->unit_wise_production_smv ? json_decode($style->unit_wise_production_smv) : [],
                'unit_wise_stl_smv' => $style->unit_wise_stl_smv ? json_decode($style->unit_wise_stl_smv) : [],
            ];
            $data['bulletin_file'] = $style->bulletin_file;
            $data['has_bulletin_file'] = !is_null($style->bulletin_file) ? true : false;
            $data['is_critical'] = (int)$style->is_critical ? true : false;
            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['value'] = [];
            $data['type'] = 'error';

            return $data;
        }
    }

    public function store_operation_cost($style_id, Request $request)
    {   
        // return response()->JSON($request->all());
        DB::beginTransaction();
        $stl = Style::findOrFail($request->style_id);
        // dd($request->all());
        $unitMap = [
            1 => 'mbm',
            2 => 'ceil',
            3 => 'aql',
        ];
        $unit = $unitMap[$stl->ie_unit_id] ?? '';     
        $unitB = $unitMap[$request->total_style_smv_unit] ?? '';
        if($unit == '') {
            $reversedUnitMap = array_flip($unitMap);
            $unit = $reversedUnitMap[$unitB]??1;
        }

        $total_smv = 0;
        try {
            $operations = [];
            if ($request->has('operation')) {
                if (is_array($request->operation)) {
                    $operations = $request->operation;
                } else {
                    $operations = json_decode($request->operation, true);
                }
            }
            $operations = collect($operations)->map(function($opr) {
                return collect($opr)->toArray();
            })->toArray();
            
            foreach ($operations as $opr) {

                $total_smv += $opr['opr_smv'] ?? 0;
                // dump($opr['opr_smv']);
                // if ($stl->ie_unit_id == $request->total_style_smv_unit){
                //     $operation_smv = $opr['unit_wise_operation_smv'][$unitB];
                // } else if ($request->unit_wise_stl_smv[$unit] && $request->unit_wise_stl_smv[$unit] > 0){
                //     $operation_smv = $opr['unit_wise_operation_smv'][$unit];
                // } else {
                //     $operation_smv = $opr['unit_wise_operation_smv'][$unitB];
                // }
                $operation_smv = $opr['unit_wise_operation_smv'][$unitB] ?? 0;
                DB::table('mr_style_operation_smv')->updateOrInsert(
                    ['mr_style_stl_id' => $style_id ?? null, 'mr_operation_opr_id' => $opr['mr_operation_opr_id'] ?? null],
                    [
                        'operation_smv' => $operation_smv,
                        'unit_wise_operation_smv' => json_encode($opr['unit_wise_operation_smv'])
                    ]
                );

            }

            // dd($request->has('bulletin_file'));

            $filePath = NULL;
            $file = $request->file('bulletin_file');
            if (!is_null($file)) {
                if ($stl->bulletin_file) {
                    Storage::disk('public')->delete($stl->bulletin_file);
                }
                // $fileName = $file->getClientOriginalName();
                $filePath = $file->store('uploads', 'public');
                // dd($fileName, $filePath);
            }

            $updateData = [
                'production_smv' => $request->production_smv ?? null,
                'unit_wise_stl_smv' => $this->prepareUnitWiseSMV($request->unit_wise_stl_smv),
                'unit_wise_production_smv' => $this->prepareUnitWiseSMV($request->unit_wise_production_smv),
                'is_critical' => $request->is_critical,
                'bulletin_file' => $filePath,
            ];

            if ((int)$stl->stl_smv == 0) {
                $updateData['stl_smv'] = $request->total_style_smv;
            } else if ($stl->ie_unit_id == $request->total_style_smv_unit){
                $updateData['stl_smv'] = $request->total_style_smv;
            } else if ($request->unit_wise_stl_smv[$unitB] && $request->unit_wise_stl_smv[$unitB] > 0){
                $updateData['stl_smv'] = $request->unit_wise_stl_smv[$unitB];
            }
            if($updateData['stl_smv'] > 0) {
                $updateData['ie_status'] = 2;
            }
            
            $stl->update($updateData);
            
            switch($stl->ie_unit_id) {
                case 1:
                    $ieUnit = 'mbm';
                    break;
                case 2:
                    $ieUnit = 'ceil';
                    break;
                case 3:
                    $ieUnit = 'aql';
                    break;
            }

            if (isset($ieUnit)) {
                $onJsonValue = ((array)json_decode($stl->unit_wise_stl_smv))[$ieUnit];
                if ((float)$onJsonValue > 0 && (float)$stl->stl_smv != (float)$onJsonValue) {
                    $stl->stl_smv = (float)$onJsonValue;
                }

                $onJsonValue = ((array)json_decode($stl->unit_wise_production_smv))[$ieUnit];
                if ((float)$onJsonValue > 0 && (float)$stl->production_smv != (float)$onJsonValue) {
                    $stl->production_smv = (float)$onJsonValue;
                }
                
                $stl->save();
            }

            // dd($stl);
            $notifyData["btn_link"] = url("merch/style/style_profile/" . $style_id);

            $notifyData["subject"] = "Style SMV Update. $stl->stl_no";
            $notifyData['body'] = 'This is to inform you that Style No. <b>"' . $stl->stl_no . '"</b> SMV has been Updated by <b>' . auth()->user()->name . '</b>.';
            if (isset($stl->created_by)) {
                $user = User::where("id", $stl->created_by)->first();
                if($user){
                    $user->notify(
                        (new NotifyWithEmail($notifyData))->delay(
                            now()->addSeconds(2)
                        )
                    );
                }
            }
            // update sample style smv
            if(!empty($request->unit_wise_stl_smv)) {
                foreach($request->unit_wise_stl_smv as $uKey => $stlsmv) {
                    if($stlsmv > 0) {
                        if ($uKey === 'mbm') {
                            $unitId = [1, 10];
                        } elseif ($uKey === 'ceil') {
                            $unitId = [2];
                        } else {
                            $unitId = [3];
                        }

                        // update sample smv
                        DB::table('mr_sample_requisition')
                            ->where('style', $request->style_id)
                            ->whereIn('hr_unit_id', $unitId)
                            ->update([
                                'stl_smv' => $stlsmv
                            ]);
                    }
                }
            }

            DB::commit();

            $data['stl_id'] = $request->style_id;
            $data['stl_smv'] = $total_smv;
            $data['production_smv'] = $request->production_smv ?? null;
            $data['message'] = 'Successfully SMV update';
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['value'] = [];
            $data['message'] = $e->getMessage();
            $data['type'] = 'error';
            return $data;
        }
    }

    private function prepareUnitWiseSMV($data)
    {
        if ($data) {
            $unitWiseSMV = array_map('strval', $data);
            $unitWiseSMV = array_filter($unitWiseSMV, function ($value) {
                return $value !== null;
            }); 
            return $unitWiseSMV ? json_encode($unitWiseSMV) : null;
        }
        return null;
    }

    /**
     * Download Bulletin File
     *
     * @param string $folder
     * @param string $file
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function downloadBulletinFile($folder, $file)
    {
        return Storage::disk('public')->download("$folder/$file");
    }

    /**
     * Delete Bulletin File
     *
     * @param string $folder
     * @param string $file
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function deleteBulletinFile(Style $style)
    {
        try {
            $bulletinFile = $style->bulletin_file;
            Storage::disk('public')->delete($bulletinFile);

            $style->bulletin_file = NULL;
            $style->save();

            return response()->json([], 204);
        } catch (\Exception $exception) {
            return response()->json(['message' => $exception->getMessage()], 400);
        }
    }
}
