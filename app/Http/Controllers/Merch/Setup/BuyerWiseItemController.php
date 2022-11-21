<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Validator;
use App\Models\Merch\BuyerWiseItem;
use App\Models\Merch\Buyer;
use App\Models\Merch\McatItem;

class BuyerWiseItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data["buyerWiseItem"] = BuyerWiseItem::with("buyer", "item")->get();
        $data["buyer"] = Buyer::get();
        $data["item"] = McatItem::where("mcat_id", "<>", 1)
            ->where("item_name", "<>", "Zipper")
            ->where("item_name", "<>", "Thread")
            ->get();

        return view("merch.setup.buyer_wise_item", compact("data"));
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

        $input = $request->all();

        $data["status"] = false;

        $validator = Validator::make($request->all(), [
            "buyer_id" => "required",
            "item_id" => "required",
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
                DB::table("mr_buyer_items")
                    ->where([
                        ["buyer_id", $request->buyer_id],
                        ["item_id", $request->item_id],
                    ])
                    ->whereNull("deleted_at")
                    ->exists()
            ) {
                $data["message"] = "This record already used!";
                return $data;
            }

            $buyerWiseItem = new BuyerWiseItem();
            $buyerWiseItem->buyer_id = $request->buyer_id;
            $buyerWiseItem->item_id = $request->item_id;
            $buyerWiseItem->qty_seg = json_encode($request->qtySeg);
            $buyerWiseItem->created_by = auth()->user()->id;
            $buyerWiseItem->created_at = date("Y-m-d H:i:s");

            $buyerWiseItem->save();

            $data["status"] = true;
            $data["message"] = "Data Saved Successfully";
            $data["value"] = BuyerWiseItem::with("buyer", "item")
                ->where("id", $buyerWiseItem->id)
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
        //
        $input = $request->all();
        $data["status"] = false;

        $validator = Validator::make($request->all(), [
            "buyer_id" => "required",
            "item_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        } else {
            if (
                DB::table("mr_buyer_items")
                    ->where([
                        ["buyer_id", $request->buyer_id],
                        ["item_id", $request->item_id],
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
            $buyerWiseItem = BuyerWiseItem::find($id);
            $buyerWiseItem->update(
                collect($request->all())
                    ->except(["id", "index", "qtySeg"])
                    ->merge([
                        "updated_by" => auth()->user()->id,
                        "qty_seg" => json_encode($request->qtySeg),
                    ])
                    ->all()
            );
            $data["status"] = true;
            $data["message"] = "Data Update Successfully";
            $data["value"] = BuyerWiseItem::with("buyer", "item")->findOrFail(
                $buyerWiseItem->id
            );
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
        $buyerWiseItem["type"] = "error";
        try {
            $buyerWiseItem = BuyerWiseItem::findOrFail($id);
            $buyerWiseItem->delete();
            $buyerWiseItem["type"] = "success";
            $buyerWiseItem["message"] = "Successfully Deleted";
            return response($buyerWiseItem);
        } catch (\Exception $e) {
            $file["message"] = $e->getMessage();
            return response($buyerWiseItem);
        }
    }
}
