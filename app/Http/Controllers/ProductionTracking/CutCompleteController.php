<?php
namespace App\Http\Controllers\ProductionTracking;

use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Merch\MrPurchaseOrder;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\StInventory;
use App\Models\ProductionTracking\CutComplete;
use App\Exports\DailyProduction\CutCompleteExport;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class CutCompleteController extends Controller
{
    public function index()
    {
        $data['permission'] = auth()->user()->canany(['Cut Complete Status']);
        $data['units'] = unit_by_id();
        return view('production.cut-complete.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_store_inventory.st_issue as si')
        ->join('mbm_store_inventory.st_issue_details as sid','si.id','sid.issue_id')
        ->join('mr_order_entry as o','si.ref_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->join('mr_material_color as c','sid.clr_id','c.clr_id')
        ->join('hr_unit as u','si.unit_id','u.hr_unit_id')
        // ->join('mr_purchase_order as po','c.clr_id','po.clr_id')
        ->selectRaw("o.order_id,o.order_code,o.order_qty,o.order_delivery_date,s.stl_no,b.b_name,c.clr_id,si.unit_id,u.hr_unit_short_name as unit,
        CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,
        (SELECT SUM(prod_qty) FROM daily_productions as dp WHERE dp.order_id = o.order_id AND dp.clr_id = c.clr_id AND mr_operation_type_id = 1) as cut_qty,
       (
            CASE
                WHEN EXISTS (
                    SELECT 1
                    FROM mbm_production.cut_complete as cc
                    WHERE cc.order_id = o.order_id
                    AND cc.clr_id = c.clr_id
                )
                THEN '1'
                ELSE '2'
            END
        ) as cut_status")
         ->where('o.order_qty','>',0)
         ->where('si.issue_date','>=','2024-09-01')
         ->whereIn('si.unit_id',collect(unit_by_id())->pluck('hr_unit_id')->all())
        ->orderBy('si.id', 'desc')
        ->orderBy('c.clr_id', 'asc')
        ->orderBy('o.order_delivery_date', 'desc')
        ->groupBy(['o.order_id','c.clr_id'])
        ->when(isset($request->search) && !empty($request->search), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('s.stl_no', 'like', "%{$request->search}%")
                ->orWhere('o.order_code', 'like', "%{$request->search}%")
                ->orWhere(function($c) use ($request){
                    $c->where('c.clr_name', 'like',"%{$request->search}%")->orWhere('c.clr_addt_name', 'like',"%{$request->search}%");
                })
                ->orWhere('b.b_name', 'like', "%{$request->search}%")
                ->orWhere('o.order_qty', 'like', "%{$request->search}%");
            });
        })
        ->when(isset($request->order_code) && !empty($request->order_code), function ($q) use ($request) {
            $q->where('o.order_code', 'like', "%{$request->order_code}%");
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id), function ($q) use ($request) {
            $q->where('si.unit_id', $request->unit_id);
        })
        ->when(isset($request->b_name) && !empty($request->b_name), function ($q) use ($request) {
            $q->where('b.b_name', 'like', "%{$request->b_name}%");
        })
        ->when(isset($request->stl_no) && !empty($request->stl_no), function ($q) use ($request) {
            $q->where('s.stl_no', 'like', "%{$request->stl_no}%");
        })
        ->when(isset($request->order_qty) && !empty($request->order_qty), function ($q) use ($request) {
            $q->where('o.order_qty', 'like', "%{$request->order_qty}%");
        })
        ->when(isset($request->clr_name) && !empty($request->clr_name), function ($q) use ($request) {
            $q->where('c.clr_name', 'like',"%{$request->clr_name}%")->orWhere('c.clr_addt_name', 'like',"%{$request->clr_name}%");
        })
        ->when(isset($request->cut_status) && !empty($request->cut_status), function ($q) use ($request) {
            $q->having('cut_status', $request->cut_status);
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        });

        if (isset($request->excel) && $request->excel == true) {
            $data = $query->get();
            return Excel::download(new CutCompleteExport($data), 'cut-complete.xlsx');
        }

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

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $userId = auth()->user()->id;
            $counter = 0;
            if ($request->type == 1) {
                foreach ($request->order_colors as $value) {
                    // Move inventory to stock
                    // Shared filters
                    $filters = [
                        'unit_id' => $value['unit_id'],
                        'order_id' => $value['order_id'],
                        'clr_id' => $value['clr_id'],
                    ];
                    $itemIds = [23, 227];

                    // Get sum of StInventory.remaining_qty
                    $inventorySum = StInventory::where($filters)
                        ->whereIn('item_id', $itemIds)
                        ->sum('remaining_qty');

                    // Get sum of StStocks.qty
                    $stockSum = StStocks::where($filters)
                        ->whereIn('item_id', $itemIds)
                        ->sum('qty');

                    // Compare and update if they match
                    if ((float) $stockSum === (float) $inventorySum) {
                        throw new UserDisplayableException("Stock and inventory quantity does not match.");
                    }
                   
                    // 1. Update StStocks: move qty → stock, reset qty
                    StStocks::where($filters)
                        ->whereIn('item_id', $itemIds)
                        ->update([
                            'stock' => DB::raw('qty'),
                            'qty' => 0,
                        ]);

                    // 2. Update StInventory: update roll_stage where remaining_qty > 0
                    StInventory::where($filters)
                        ->whereIn('item_id', $itemIds)
                        ->where('remaining_qty', '>', 0)
                        ->update([
                            'roll_stage' => StInventory::ROLL_STAGE_STOCK,
                        ]);

                    $result = CutComplete::updateOrCreate(['order_id' => $value['order_id'],'clr_id' => $value['clr_id']],collect($value)->merge(['created_by' => $userId])->all());
                    if ($result) {
                        MrPurchaseOrder::where(['mr_order_entry_order_id' => $value['order_id'],'clr_id' => $value['clr_id']])->update(['cutting_close_status' => 1]);
                        $counter++;
                    }
                }
            } else {
                foreach ($request->order_colors as $value) {
                    $result = CutComplete::where(['order_id' => $value['order_id'],'clr_id' => $value['clr_id']])->delete();
                    if ($result) {
                        MrPurchaseOrder::where(['mr_order_entry_order_id' => $value['order_id'],'clr_id' => $value['clr_id']])->update(['cutting_close_status' => 0]);
                        $counter++;
                    }
                }
            }

            if ($counter == count($request->order_colors)) {
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Status changed successfully';

                return response()->json($data, 200);
            } else {
                DB::rollBack();
                $data['message'] = 'Failed to change status';

                return response()->json($data, 400);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
            
            return response()->json($data, 400);
        }
    }
}
