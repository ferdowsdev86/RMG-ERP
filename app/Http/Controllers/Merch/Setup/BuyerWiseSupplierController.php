<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\BuyerWiseSupplier;
use DB, Validator;
use App\Models\Merch\Supplier;

class BuyerWiseSupplierController extends Controller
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
        $data["supplier"] = Supplier::query()
            ->select("sup_id", "sup_name")
            ->where("status", 1)
            ->orderBy("sup_id", "desc")
            ->get();

        $data["buyerWiseSupplier"] = BuyerWiseSupplier::query()
            ->select("buyer_wise_supplier.*", "sup.sup_name", "buyer.b_name")
            ->leftJoin(
                "mr_supplier as sup",
                "buyer_wise_supplier.supplier_id",
                "=",
                "sup.sup_id"
            )
            ->leftJoin(
                "mr_buyer as buyer",
                "buyer_wise_supplier.buyer_id",
                "=",
                "buyer.b_id"
            )
            ->orderBy("buyer_wise_supplier.id", "desc")
            ->get();

        return view("merch.setup.buyer_wise_supplier", compact("data"));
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
            "supplier_id" => "required",
            "assign_supplier_name" => "required",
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
                DB::table("buyer_wise_supplier")
                    ->where([
                        ["buyer_id", $request->buyer_id],
                        ["supplier_id", $request->supplier_id],
                    ])
                    ->whereNull("deleted_at")
                    ->exists()
            ) {
                $data["message"] = "This record already used!";
                return $data;
            }

            $buyerWiseSupplier = new BuyerWiseSupplier();
            $buyerWiseSupplier->buyer_id = $request->buyer_id;
            $buyerWiseSupplier->supplier_id = $request->supplier_id;
            $buyerWiseSupplier->assign_supplier_name = $request->assign_supplier_name;
            $buyerWiseSupplier->created_by = auth()->user()->id;
            $buyerWiseSupplier->created_at = date("Y-m-d H:i:s");
            $buyerWiseSupplier->save();

            $data["status"] = true;
            $data["message"] = "Data Saved Successfully";
            $data["value"] = BuyerWiseSupplier::query()
                ->select(
                    "buyer_wise_supplier.*",
                    "sup.sup_name",
                    "buyer.b_name"
                )
                ->leftJoin(
                    "mr_supplier as sup",
                    "buyer_wise_supplier.supplier_id",
                    "=",
                    "sup.sup_id"
                )
                ->leftJoin(
                    "mr_buyer as buyer",
                    "buyer_wise_supplier.buyer_id",
                    "=",
                    "buyer.b_id"
                )
                ->orderBy("buyer_wise_supplier.id", "desc")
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
            "supplier_id" => "required",
            "assign_supplier_name" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        } else {
            if (
                DB::table("buyer_wise_supplier")
                    ->where([
                        ["buyer_id", $request->buyer_id],
                        ["supplier_id", $request->supplier_id],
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
            $buyerWiseSupplier = BuyerWiseSupplier::find($id);
            $buyerWiseSupplier->update(
                collect($request->all())
                    ->except(["id", "index"])
                    ->merge([
                        "updated_by" => auth()->user()->id,
                        "buyer_id" => $request->buyer_id,
                        "supplier_id" => $request->supplier_id,
                        "assign_supplier_name" =>
                            $request->assign_supplier_name,
                        "updated_at" => date("Y-m-d H:i:s"),
                    ])
                    ->all()
            );
            $data["status"] = true;
            $data["message"] = "Data Update Successfully";
            $data["value"] = BuyerWiseSupplier::query()
                ->select(
                    "buyer_wise_supplier.*",
                    "sup.sup_name",
                    "buyer.b_name"
                )
                ->leftJoin(
                    "mr_supplier as sup",
                    "buyer_wise_supplier.supplier_id",
                    "=",
                    "sup.sup_id"
                )
                ->leftJoin(
                    "mr_buyer as buyer",
                    "buyer_wise_supplier.buyer_id",
                    "=",
                    "buyer.b_id"
                )
                ->orderBy("buyer_wise_supplier.id", "desc")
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
        $buyerWiseSupplier["type"] = "error";
        try {
            $buyerWiseSupplier = BuyerWiseSupplier::findOrFail($id);
            $buyerWiseSupplier->delete();
            $buyerWiseSupplier["type"] = "success";
            $buyerWiseSupplier["message"] = "Successfully Deleted";
            $buyerWiseSupplier["value"] = BuyerWiseSupplier::query()
                ->select(
                    "buyer_wise_supplier.*",
                    "sup.sup_name",
                    "buyer.b_name"
                )
                ->leftJoin(
                    "mr_supplier as sup",
                    "buyer_wise_supplier.supplier_id",
                    "=",
                    "sup.sup_id"
                )
                ->leftJoin(
                    "mr_buyer as buyer",
                    "buyer_wise_supplier.buyer_id",
                    "=",
                    "buyer.b_id"
                )
                ->orderBy("buyer_wise_supplier.id", "desc")
                ->get();
            return response($buyerWiseSupplier);
        } catch (\Exception $e) {
            $file["message"] = $e->getMessage();
            return response($buyerWiseSupplier);
        }
    }
}
