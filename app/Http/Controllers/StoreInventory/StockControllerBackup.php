<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Models\StoreInventory\StStocks;
use Illuminate\Http\Request;
use App\Models\StoreInventory\StoreInventoryStocks;
use DB;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\Setup\Bin;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class StockControllerBackup extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    //     $uom = uom_by_id();
    //     $item = item_by_id();

    //   $getSotck = StoreInventoryStocks::select('item_id', 'order_id', DB::raw("SUM(qty) as qty"), 'item_type')->orderBy('id', 'desc')->groupBy('order_id', 'item_id')->get();
    //   $getStockInventory = StInventory::query()->where('inspection_type', 'Fabric')->get();

    //     $getSotck = collect($getSotck)->map(function($q)use($uom,$item, $getStockInventory){

    //         $q->total_roll = $getStockInventory->where('item_id', $q->item_id)->where('order_id', $q->order_id)->count();
    //         $q->item_type = $q->item_type;
    //         $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
    //         $q->item_name = $item[$q->item_id]->item_name??'';

    //         $getData = DB::table("mr_order_entry as me")
    //         ->leftJoin("mr_buyer as mb", "mb.b_id", "me.mr_buyer_b_id")
    //         ->leftJoin("mr_style as ms", "ms.stl_id", "me.mr_style_stl_id")
    //         ->where("order_id", $q->order_id)
    //         ->first();

    //         $q->b_name = $getData->b_name;
    //         $q->stl_no = $getData->stl_no;
    //         $q->order_code = $getData->order_code;



    //         return $q;
    //     });
    //    // dd($getSotck);
    //     $stock_data['regular'] = $getSotck;

        $stock_data['regular'] = [];

        return view("store_inventory.stock.list", compact("stock_data"));
    }

    public function dataTable(Request $request)
    {
        $uom = uom_by_id();
        $item = item_by_id();

      $getSotck = StoreInventoryStocks::select('item_id', 'order_id', DB::raw("SUM(qty) as qty"), 'item_type')->orderBy('id', 'desc')->groupBy('order_id', 'item_id')->get();
      $getStockInventory = StInventory::query()->where('inspection_type', 'Fabric')->get();

      $orderData = DB::table("mr_order_entry as me")
      ->leftJoin("mr_buyer as mb", "mb.b_id", "me.mr_buyer_b_id")
      ->leftJoin("mr_style as ms", "ms.stl_id", "me.mr_style_stl_id")
      ->get()
      ->keyBy('order_id');

        $query = collect($getSotck)->map(function($q)use($uom,$item, $getStockInventory,$orderData){
        $q->total_roll = $getStockInventory->where('item_id', $q->item_id)->where('order_id', $q->order_id)->count();
        $q->item_type = $q->item_type;
        $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
        $q->item_name = $item[$q->item_id]->item_name??'';
        $getData = $orderData[$q->order_id];
        $q->b_name = $getData->b_name;
        $q->stl_no = $getData->stl_no;
        $q->order_code = $getData->order_code;
        return $q;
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
        $data['value']  = DB::table('mbm_store_inventory.st_inventory as a')
            ->leftJoin('mbm_store_inventory.st_warehouse as b', 'a.ware_house_id', 'b.id')
            ->leftJoin('mbm_store_inventory.st_bin as c', 'a.bin_id', 'c.id')
            ->leftJoin('mbm_store_inventory.st_inspection_fabric as d', 'a.roll', 'd.roll_no')
            ->leftJoin('mr_material_color as e', 'a.clr_id', 'e.clr_id')
            ->leftJoin('mr_supplier_shades as s_sd', 'a.shade_id', 's_sd.id')
            ->leftJoin('mr_tex_count as m_tex', 'a.tex_id', 'm_tex.id')
            ->leftJoin('mr_product_size as siz', 'a.size_id', 'siz.id')
            ->where('a.order_id',$request->order_id)
            ->where('a.item_id',$request->item_id)
            ->where('a.remaining_qty', '<>' , 0)
            ->where('a.remaining_qty', '<>' , null)
            ->select('a.*', 'b.name as warehouse_name', 'm_tex.tex_name', 's_sd.shade_name', 'c.name as bin_name','e.clr_name', 'd.sup_roll_no', 'siz.mr_product_pallete_name')
            ->get();

        /*if ($request->item_id == '167'){
            $stock = StStocks::query()
                ->with(['shade','tex'])
                ->where(['order_id' => $request->order_id, 'item_id' => $request->item_id,])
                ->whereIn('clr_id', $data['value']->pluck('clr_id'))
                ->get(['shade_id', 'tex_id'])
                ->toArray();

            $data['value'] = $data['value']->map(function ($item, $index) use ($stock){
                return array_merge((array)$item, $stock[$index]);
            });
        }*/

        $data['sum']= $data['value']->sum('remaining_qty');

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
