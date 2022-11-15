<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StoreInventory\StoreInventoryStocks;
use DB;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\Setup\Bin;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $uom = uom_by_id();
        $item = item_by_id();
       
      $getSotck = StoreInventoryStocks::select('item_id', 'order_id', DB::raw("SUM(qty) as qty"))->orderBy('id', 'desc')->groupBy('order_id', 'item_id')->get();
       
        $getSotck = collect($getSotck)->map(function($q)use($uom,$item){
            $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
            $q->item_name = $item[$q->item_id]->item_name??'';
           
            $getData = DB::table("mr_order_entry as me")
            ->leftJoin("mr_buyer as mb", "mb.b_id", "me.mr_buyer_b_id")
            ->leftJoin("mr_style as ms", "ms.stl_id", "me.mr_style_stl_id")
            ->where("order_id", $q->order_id)
            ->first();
         
            $q->b_name = $getData->b_name;
            $q->stl_no = $getData->stl_no;
            $q->order_code = $getData->order_code;
         
            

            return $q;
        });
       // dd($getSotck);
        $stock_data['regular'] = $getSotck;
       
    
        return view("store_inventory.stock.list", compact("stock_data"));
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
    public function stockQty(Request $request)
    {
        //
       // dd($request->order_id,$request->item_id);
       $collection  =StInventory::where('order_id',$request->order_id)
        ->where('item_id',$request->item_id)
        ->where('remaining_qty', '<>' , 0)
        ->where('remaining_qty', '<>' , null);
      
        $data['sum']= $collection->sum('remaining_qty');
        $collection = $collection->get();

        $data['value'] = $collection->map(function ($item, $key) { 
          
            $bin = Bin::pluck("name", "id");
            $item->bin_name = $item->bin_id ? $bin[(int) $item->bin_id]: "";
            $item->bin_sum = $item->bin_id ? $bin[(int) $item->bin_id]: "";
            return $item;
        });
       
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
