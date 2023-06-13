<?php

namespace App\Http\Controllers\IndustrialEngineering\Style;

use App\Notifications\Merch\NotifyWithEmail;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Style;
use App\User;
use DB;


class StyleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //style smv
        // $mr_style = DB::table('mr_style')->get();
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

        $getBuyer = buyer_by_id();
        $getBrand = brand_by_id();
        $getProductType = product_type_by_id();
        $getSeason = season_by_id();
        $getAgents = agents_by_id();

        $query = DB::table("mr_style as a")
            ->leftJoin('mr_order_entry as b', 'a.stl_id', 'b.mr_style_stl_id')
            ->leftJoin('users as u', 'a.created_by', 'u.id')
            ->whereIn('a.mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->where('a.prd_type_id', '!=', null)
            ->where('a.prd_type_id', '!=', 0)
            ->select(
                "a.stl_id",
                "a.stl_type",
                "a.prd_type_id",
                "a.stl_img_link",
                "a.mr_buyer_b_id",
                "a.mr_brand_br_id",
                // "a.prd_type_id",
                "a.stl_no",
                "a.stl_product_name",
                "a.stl_smv",
                "a.mr_season_se_id",
                "a.stl_year",
                "a.bom_status",
                "a.costing_status",
                "a.local_agent",
                "a.production_smv",
                "b.order_id",
                "u.name as created_by"
            )->orderBy('a.stl_smv', 'asc');

        if (!auth()->user()->hasRole("Super Admin") && !auth()->user()->hasRole("Developer")) {
            $query->where('a.ie_unit_id', auth()->user()->employee->as_unit_id);
        }
        $data = $query->get();
        $stlIds = collect($data)->pluck("stl_id");
        $styleFOB = DB::table("mr_stl_bom_other_costing")
            ->whereIn("mr_style_stl_id", $stlIds)
            ->pluck("agent_fob", "mr_style_stl_id");
        collect($data)->map(function ($q) use ($getBuyer, $getBrand, $getProductType, $getSeason, $styleFOB, $getAgents) {
            $q->stl_img_link = style_picture($q);
            $q->b_name = $getBuyer[$q->mr_buyer_b_id]->b_name ?? "";
            $q->br_name = $getBrand[$q->mr_brand_br_id]->br_name ?? "";
            $q->prd_type_name = $getProductType[$q->prd_type_id]->prd_type_name ?? "";
            $q->se_name = isset($getSeason[$q->mr_season_se_id]) ? $getSeason[$q->mr_season_se_id]->se_name : '' . "-" . $q->stl_year ?? "";
            $q->agent_fob = $styleFOB[$q->stl_id] ?? 0;
            $q->agent_name = $getAgents[$q->local_agent]->agent_name ?? "";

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
        return view('industrial_engineering/style/index', compact('data'));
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

    public function get_operation_wise_smv(Request $request)
    {
        try {
            $operation_and_cost = DB::table('mr_style_operation_n_cost as a')->leftJoin('mr_operation as b', 'a.mr_operation_opr_id', 'b.opr_id')->select('a.*', 'b.opr_name')->where('a.mr_style_stl_id', $request->style_id)->get();
            $style_operation_smv = DB::table('mr_style_operation_smv')->where('mr_style_stl_id', $request->style_id)->get();

            $opr = [];
            $operation = collect($operation_and_cost)->map(function ($q) use ($style_operation_smv) {
                $q->opr_smv = $style_operation_smv->where('mr_operation_opr_id', $q->mr_operation_opr_id)->first()->operation_smv ?? null;
                return $q;
            })->groupBy('opr_type');
            foreach ($operation as $key => $value) {
                foreach ($value as $val) {
                    if ($key == 1 && $val->opr_name != 'Sewing') {
                        continue;
                    }

                    if ($key == 2 && $val->opr_name == 'Wash') {
                        continue;
                    }
                    $opr[$val->opr_name] = $val;
                }
            }

            $data['value'] = $opr;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function store_operation_cost($style_id, Request $request)
    {
        DB::beginTransaction();
        $total_smv = 0;
        try {
            foreach ($request->operation as $opr) {
                $total_smv += $opr['opr_smv'] ?? 0;
                DB::table('mr_style_operation_smv')->updateOrInsert(
                    ['mr_style_stl_id' => $style_id ?? null, 'mr_operation_opr_id' => $opr['mr_operation_opr_id'] ?? null],
                    [
                        'operation_smv' => $opr['opr_smv'] ?? 0,
                    ]
                );
            }

            $stl = Style::findOrFail($style_id);
            $stl->update(['stl_smv' => $total_smv, 'production_smv' => $request->production_smv ?? null]);
            $notifyData["btn_link"] = url("merch/style/style_profile/" . $style_id);

            $notifyData["subject"] = "Style SMV Update. $stl->stl_no";
            $notifyData['body'] = 'This is to inform you that Style No. <b>"' . $stl->stl_no . '"</b> SMV has been Updated by <b>' . auth()->user()->name . '</b>.';
            if (isset($stl->created_by)) {
                $user = User::where("id", $stl->created_by)->first();
                $user->notify(
                    (new NotifyWithEmail($notifyData))->delay(
                        now()->addSeconds(2)
                    )
                );
            }

            DB::commit();

            $data['stl_smv'] = $total_smv;
            $data['production_smv'] = $request->production_smv ?? null;
            $data['message'] = 'Successfully SMV update';
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();

            $data['value'] = [];
            $data['message'] = 'Try Again';
            $data['type'] = 'error';
            return $data;
        }
    }
}
