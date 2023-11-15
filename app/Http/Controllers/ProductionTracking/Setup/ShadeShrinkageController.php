<?php

namespace App\Http\Controllers\ProductionTracking\Setup;

use DB, Validator;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Http\Controllers\Controller;
use App\Models\ProductionTracking\Setup\ShadeShrinkage;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\PurchaseOrder;

class ShadeShrinkageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

         $data["order_entry"] = PurchaseOrder::select('oe.order_id','oe.order_code')
         ->leftJoin(
            "mr_order_entry as oe",
            "mr_purchase_order.mr_order_entry_order_id",
            "=",
            "oe.order_id"
        )
        ->leftJoin(
            "mr_material_color as mc",
            "mr_purchase_order.clr_id",
            "=",
            "mc.clr_id"
        )
        ->distinct()
        ->orderBy('oe.order_id', 'desc')
        ->get();

        $data["shadeShrinkage"] = ShadeShrinkage::select("mbm_production.pr_shade_shrinkage.*", "po.po_no as po_no", "color.clr_name as color_name")
        ->leftJoin(
            "mr_purchase_order as po",
            "mbm_production.pr_shade_shrinkage.po_id",
            "=",
            "po.po_id"
        )
        ->leftJoin(
            "mr_material_color as color",
            "mbm_production.pr_shade_shrinkage.clr_id",
            "=",
            "color.clr_id"
        )
        ->orderBy("mbm_production.pr_shade_shrinkage.id", "desc")
        ->get();
      
        return view("production.setup.shade_shrinkage", compact("data"));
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
            "order_id" => "required",
            "po_id" => "required",
            "clr_id" => "required",
           
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
            // if (
            //     DB::table("buyer_wise_supplier")
            //         ->where([
            //             ["buyer_id", $request->buyer_id],
            //             ["supplier_id", $request->supplier_id],
            //         ])
            //         ->whereNull("deleted_at")
            //         ->exists()
            // ) {
            //     $data["message"] = "This record already used!";
            //     return $data;
            // }

            $shadeShrinkage = new ShadeShrinkage();
            $shadeShrinkage->po_id = $request->po_id;
            $shadeShrinkage->clr_id = $request->clr_id;
            $shadeShrinkage->shade = $request->shade;
            $shadeShrinkage->total_roll = $request->total_roll;
            $shadeShrinkage->total_yds = $request->total_yds;
            $shadeShrinkage->shrinkage = $request->shrinkage;
            $shadeShrinkage->cutable_width = $request->cutable_width;
            $shadeShrinkage->created_by = auth()->user()->id;
            $shadeShrinkage->created_at = date("Y-m-d H:i:s");
            $shadeShrinkage->save();


            $data["status"] = true;
            $data["message"] = "Data Saved Successfully";
            $data["value"] = ShadeShrinkage::select("mbm_production.pr_shade_shrinkage.*", "po.po_no as po_no", "color.clr_name as color_name")
            ->leftJoin(
                "mr_purchase_order as po",
                "mbm_production.pr_shade_shrinkage.po_id",
                "=",
                "po.po_id"
            )
            ->leftJoin(
                "mr_material_color as color",
                "mbm_production.pr_shade_shrinkage.clr_id",
                "=",
                "color.clr_id"
            )
            ->orderBy("mbm_production.pr_shade_shrinkage.id", "desc")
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
            "po_id" => "required",
            "clr_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        } 
        // else {
        //     if (
        //         DB::table("buyer_wise_supplier")
        //             ->where([
        //                 ["buyer_id", $request->buyer_id],
        //                 ["supplier_id", $request->supplier_id],
        //                 ["id", "<>", $id],
        //             ])
        //             ->whereNull("deleted_at")
        //             ->exists()
        //     ) {
        //         $data["message"] = "This record already used!";
        //         return $data;
        //     }
        // }
        DB::beginTransaction();
        try {
            $shadeShrinkage = ShadeShrinkage::find($id);
            $shadeShrinkage->update(
                collect($request->all())
                    ->except(["id", "index","order_id"])
                    ->merge([
                        "updated_by" => auth()->user()->id,
                        "po_id" => $request->po_id,
                        "clr_id" => $request->clr_id,
                        "shade" => $request->shade,
                        "total_roll" => $request->total_roll,
                        "total_yds" => $request->total_yds,
                        "shrinkage" => $request->shrinkage,
                        "cutable_width" => $request->cutable_width,
                        "updated_at" => date("Y-m-d H:i:s"),
                    ])
                    ->all()
            );


            $data["status"] = true;
            $data["message"] = "Data Update Successfully";
            $data["value"] = ShadeShrinkage::select("mbm_production.pr_shade_shrinkage.*", "po.po_no as po_no", "color.clr_name as color_name")
            ->leftJoin(
                "mr_purchase_order as po",
                "mbm_production.pr_shade_shrinkage.po_id",
                "=",
                "po.po_id"
            )
            ->leftJoin(
                "mr_material_color as color",
                "mbm_production.pr_shade_shrinkage.clr_id",
                "=",
                "color.clr_id"
            )
            ->orderBy("mbm_production.pr_shade_shrinkage.id", "desc")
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
            $shadeShrinkage = ShadeShrinkage::findOrFail($id);
            $shadeShrinkage->delete();
            $shadeShrinkage["type"] = "success";
            $shadeShrinkage["message"] = "Successfully Deleted";
            $shadeShrinkage["value"] = ShadeShrinkage::select("mbm_production.pr_shade_shrinkage.*", "po.po_no as po_no", "color.clr_name as color_name")
            ->leftJoin(
                "mr_purchase_order as po",
                "mbm_production.pr_shade_shrinkage.po_id",
                "=",
                "po.po_id"
            )
            ->leftJoin(
                "mr_material_color as color",
                "mbm_production.pr_shade_shrinkage.clr_id",
                "=",
                "color.clr_id"
            )
            ->orderBy("mbm_production.pr_shade_shrinkage.id", "desc")
            ->get();
           
        } catch (\Exception $e) {
            $shadeShrinkage["message"] = $e->getMessage();
            
        }
        return response($shadeShrinkage);
    }

    public function filter(Request $request)
    {

        DB::beginTransaction();
        try {

       $data['filterData'] =  PurchaseOrder::select('mr_purchase_order.po_id as po_id','mr_purchase_order.po_no as po_no','mr_purchase_order.mr_order_entry_order_id','oe.order_id','oe.order_code','mc.clr_id','mc.clr_name')
                ->leftJoin(
                "mr_order_entry as oe",
                "mr_purchase_order.mr_order_entry_order_id",
                "=",
                "oe.order_id"
            )
            ->leftJoin(
                "mr_material_color as mc",
                "mr_purchase_order.clr_id",
                "=",
                "mc.clr_id"
            )
            ->when($request->order_id, function($query) use($request) {
                return $query->where('mr_purchase_order.mr_order_entry_order_id', $request->order_id);
                })
                ->when($request->po_id,  function($query) use($request) {
                return $query->where('mr_purchase_order.po_id', $request->po_id);
                })
                ->get();

              
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            dd($th->getMessage());
        }
        return response()->json($data);

    }
}
