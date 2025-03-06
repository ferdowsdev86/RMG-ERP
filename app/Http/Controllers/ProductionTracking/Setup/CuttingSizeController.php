<?php

namespace App\Http\Controllers\ProductionTracking\Setup;

use DB, Validator;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Http\Controllers\Controller;
use App\Models\ProductionTracking\Setup\CuttingSize;

class CuttingSizeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data["buyer"] = DB::table("mr_buyer")
            ->select("b_id", "b_name", "b_shortname")
            ->orderBy("b_id", "asc")
            ->get();

        $data["country"] = DB::table("mr_country")
            ->select("cnt_id", "cnt_name")
            ->whereNull("deleted_at")
            ->orderBy("cnt_id", "asc")
            ->get();
        // $data['gender_list'] = ["Men's", "Women's", "Men's & Women's"];
        $data['gender_list'] = ["Men's", "Women's"];
        $data['self_id'] = auth()->user()->id;
        $data['manage_access'] = auth()->user()->can('Cutting Size Manage');
        $data["cuttingSize"] = CuttingSize::select("mbm_production.pr_cutting_size.*", "cnt.cnt_name as country_name", "buyer.b_shortname as buyer_name", "u.name as creator")
            ->leftJoin(
                "mr_country as cnt",
                "mbm_production.pr_cutting_size.country_id",
                "=",
                "cnt.cnt_id"
            )
            ->leftJoin(
                "mr_buyer as buyer",
                "mbm_production.pr_cutting_size.buyer_id",
                "=",
                "buyer.b_id"
            )
            ->leftJoin(
                "users as u",
                "mbm_production.pr_cutting_size.created_by",
                "=",
                "u.id"
            )
            ->orderBy("mbm_production.pr_cutting_size.id", "desc")
            ->get();
            // dd($data);
        return view("production.setup.cutting_size", compact("data"));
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
        $data["status"] = false;

        $validator = Validator::make($request->all(), [
            "buyer_id" => "required",
            "country_id" => "required",
            "ref_size" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
            if (
                DB::table("mbm_production.pr_cutting_size")
                    ->where([
                        ["buyer_id", $request->buyer_id],
                        ["country_id", $request->country_id],
                        ["ref_size", $request->ref_size],
                        ["gender", $request->gender],
                    ])
                    ->whereNull("deleted_at")
                    ->exists()
            ) {
                $data["message"] = "This record already used!";
                return $data;
            }

            $cuttingSize = new CuttingSize();
            $cuttingSize->buyer_id = $request->buyer_id;
            $cuttingSize->country_id = $request->country_id;
            $cuttingSize->ref_size = $request->ref_size;
            $cuttingSize->digit_size = $request->digit_size;
            $cuttingSize->text_size = $request->text_size;
            $cuttingSize->gender = $request->gender;
            $cuttingSize->created_by = auth()->user()->id;
            $cuttingSize->created_at = date("Y-m-d H:i:s");
            $cuttingSize->save();

            $data["status"] = true;
            $data["message"] = "Data Saved Successfully";
            $data["value"] = CuttingSize::select("mbm_production.pr_cutting_size.*", "cnt.cnt_name as country_name", "buyer.b_shortname as buyer_name", "u.name as creator")
            ->leftJoin(
                "mr_country as cnt",
                "mbm_production.pr_cutting_size.country_id",
                "=",
                "cnt.cnt_id"
            )
            ->leftJoin(
                "mr_buyer as buyer",
                "mbm_production.pr_cutting_size.buyer_id",
                "=",
                "buyer.b_id"
            )
            ->leftJoin(
                "users as u",
                "mbm_production.pr_cutting_size.created_by",
                "=",
                "u.id"
            )
            ->orderBy("mbm_production.pr_cutting_size.id", "desc")
            ->get();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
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
        $data["status"] = false;
        $validator = Validator::make($request->all(), [
            "buyer_id" => "required",
            "country_id" => "required",
            "ref_size" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        } else {
            if (
                DB::table("mbm_production.pr_cutting_size")
                    ->where([
                        ["buyer_id", $request->buyer_id],
                        ["country_id", $request->country_id],
                        ["ref_size", $request->ref_size],
                        ["gender", $request->gender],
                        ["id", "<>", $id],
                    ])
                    ->whereNull("deleted_at")
                    ->exists()
            ) {
                $data["message"] = "This record already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $cuttingSize = CuttingSize::find($id);
            $cuttingSize->update(
                collect($request->all())
                    ->except(["id", "index"])
                    ->merge([
                        "updated_by" => auth()->user()->id,
                        "buyer_id" => $request->buyer_id,
                        "country_id" => $request->country_id,
                        "ref_size" => $request->ref_size,
                        "digit_size" => $request->digit_size,
                        "text_size" => $request->text_size,
                        "gender" => $request->gender,
                        "updated_at" => date("Y-m-d H:i:s"),
                    ])
                    ->all()
            );
            $data["status"] = true;
            $data["message"] = "Data Update Successfully";
            $data["value"] = CuttingSize::select("mbm_production.pr_cutting_size.*", "cnt.cnt_name as country_name", "buyer.b_shortname as buyer_name", "u.name as creator")
            ->leftJoin(
                "mr_country as cnt",
                "mbm_production.pr_cutting_size.country_id",
                "=",
                "cnt.cnt_id"
            )
            ->leftJoin(
                "mr_buyer as buyer",
                "mbm_production.pr_cutting_size.buyer_id",
                "=",
                "buyer.b_id"
            )
            ->leftJoin(
                "users as u",
                "mbm_production.pr_cutting_size.created_by",
                "=",
                "u.id"
            )
            ->orderBy("mbm_production.pr_cutting_size.id", "desc")
            ->get();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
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
        $cuttingSize["type"] = "error";
        DB::beginTransaction();
        try {
            $cuttingSize = CuttingSize::findOrFail($id);
            $cuttingSize->delete();
            $cuttingSize["type"] = "success";
            $cuttingSize["message"] = "Successfully Deleted";
            $cuttingSize["value"] = CuttingSize::select("mbm_production.pr_cutting_size.*", "cnt.cnt_name as country_name", "buyer.b_shortname as buyer_name", "u.name as creator")
            ->leftJoin(
                "mr_country as cnt",
                "mbm_production.pr_cutting_size.country_id",
                "=",
                "cnt.cnt_id"
            )
            ->leftJoin(
                "mr_buyer as buyer",
                "mbm_production.pr_cutting_size.buyer_id",
                "=",
                "buyer.b_id"
            )
            ->leftJoin(
                "users as u",
                "mbm_production.pr_cutting_size.created_by",
                "=",
                "u.id"
            )
            ->orderBy("mbm_production.pr_cutting_size.id", "desc")
            ->get();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $cuttingSize["message"] = $e->getMessage();  
        }
        return response($cuttingSize);
    }
}
