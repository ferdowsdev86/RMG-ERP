<?php
namespace App\Http\Controllers\StoreInventory;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StStocks;

class ThreadStockDataController extends Controller
{
    public function index()
    {
        if(!auth()->user()->canany(['Thread Stock Data']))
        {
            return $this->backWithError('Unauthorized');
        }
        return view('store_inventory.thread-stock');
    }

    public function reportData(Request $request)
    {
        $stock = DB::table('mbm_store_inventory.st_inventory as si')
        ->leftJoin('mbm_store_inventory.stock_bookings as sb', 'sb.sinv_id', '=', 'si.id')
        ->join('mr_buyer as b','si.buyer_id','b.b_id')
        ->join('mr_supplier as sup','si.sup_id','sup.sup_id')
        ->join('mr_order_entry as o','si.order_id','o.order_id')
        ->join('mr_supplier_shades as s','si.shade_id','s.id')
        ->join('mr_tex_count as t','si.tex_id','t.id')
        ->join('mr_thread_brand as tb','si.thread_brand','tb.id')
        ->join('hr_unit as u','si.unit_id','u.hr_unit_id')
        ->when(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Developer') && !auth()->user()->hasRole('Store Pro User'),function($q){
                $q->where('si.unit_id',auth()->user()->employee->as_unit_id);
            })
        ->where('si.stock_qty','>',0)
        ->selectRaw("si.id,si.shade_id,si.tex_id,si.thread_brand,si.stock_qty as stock,o.order_code,s.shade_name,t.tex_name,t.length,
        tb.name as thread_brand,COALESCE(SUM(sb.booking_qty), 0) as booking_qty,si.buyer_id,b.b_name,sup.sup_name,t.tex_type,u.hr_unit_short_name as unit_name,'1' as status")
        ->groupBy(
            'si.id',
            'si.shade_id',
            'si.tex_id',
            'si.thread_brand',
            'si.buyer_id',
            'si.sup_id',
            'si.unit_id'
        )
        ->orderBy('si.shade_id','asc')
        ->orderBy('si.thread_brand','asc')
        ->orderBy('si.tex_id','asc')
        ->get();
        return response()->json($stock);
    }

    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $data['status'] = 'error';
            $stocks = collect($request->all())->where('status',2)->all();
            $counter = 0;
            foreach ($stocks as $stock) {

                $stInventory = StInventory::findOrFail($stock['id']);
                if($stInventory)
                {
                    $stInventory->stock_qty = $stock['stock'];
                    if($stInventory->save())
                    {
                        $counter++;
                    }
                }
            }
            if(count($stocks) == $counter)
            {
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data saved successfully';
            }else{
                 DB::rollBack();
                $data['message'] = "Failed to save data";
            }

        } catch (\Throwable $th) {
            DB::rollBack();
             $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function bookingInfo($id)
    {
        $data = DB::table('mbm_store_inventory.stock_bookings as sb')
        ->join('mbm_store_inventory.st_inventory as ss','sb.sinv_id','ss.id')
        ->join('mr_booking_details as bd','sb.subject_id','bd.id')
        ->join('mr_booking as b','bd.booking_id','b.id')
        ->join('mr_supplier_shades as s','ss.shade_id','s.id')
        ->join('mr_tex_count as t','ss.tex_id','t.id')
        ->join('mr_thread_brand as tb','ss.thread_brand','tb.id')
        ->join('users as u','sb.created_by','u.id')
        ->join('mr_order_entry as o','sb.order_id','o.order_id')
        ->where('sb.sinv_id',$id)
        ->selectRaw("s.shade_name,t.tex_name,t.length,
        tb.name as thread_brand,b.mr_booking_id,u.name,sb.booking_qty,o.order_code,sb.created_at")
        ->orderBy('sb.id','desc')
        ->get();

        return response()->json($data);
    }
}
