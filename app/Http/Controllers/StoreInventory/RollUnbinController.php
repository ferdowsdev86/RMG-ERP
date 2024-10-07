<?php

namespace App\Http\Controllers\StoreInventory;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\StStocks;
use App\Packages\QueryExtra\QueryExtra;
use Illuminate\Support\Facades\Storage;
use App\Exports\StoreInventory\RollExcel;
use App\Models\StoreInventory\StInventory;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\GateInDetails;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\StoreInventory\WarehouseInventory;
use App\Exports\StoreInventory\WarehouseInventoryReportExport;

class RollUnbinController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory| \Illuminate\View\View
     */
    public function index()
    {
        if (!request()->wantsJson()) { // normal web response
            $data["unitList"] = DB::table("hr_unit")
                ->select("hr_unit_id", "hr_unit_short_name")
                ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                ->whereIn('hr_unit_id', [1,2,3])
                ->get();
            $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
            
            $data['unit_id'] = '';
            if(in_array(1, $unitIds)){
                $data['unit_id'] = '1';
            }elseif(in_array(2, $unitIds)){
                $data['unit_id'] = '2';
            }elseif(in_array(3, $unitIds)){
                $data['unit_id'] = '3';
            }elseif(in_array(8, $unitIds)){
                $data['unit_id'] = '8';
            }
            // $data['order_extend_status'] = auth()->user()->can('Order Extend');
            
            return view("store_inventory.update_store.roll-unbin", compact('data'));
        }
        
        try {
            if (!request()->has('rolls')) {
                throw new UserDisplayableException('Roll no required!');
            }

            $rolls = DB::table("mbm_store_inventory.st_inventory as i")
                        ->distinct()
                        ->select('s.stl_no',
                                'f.unit_id', 'i.roll', 'g.challan_no', 'g.package', 'o.order_code', 
                                'f.aw_clr_name', 'f.aw_clr_addt_name', 'a.art_name', 'i.remaining_qty',
                                'f.shade', 'f.shrinkage_group', 'f.inv_yds', 'f.lot_no', 'f.roll_no_unique', 'f.avg_shrinkage_length', 'f.avg_shrinkage_width', 'f.sup_roll_no')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'i.roll')
            ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'f.gi_id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'i.order_id')
            ->leftJoin('mr_article as a', 'a.id', 'i.art_id')
            ->leftJoin('mr_style as s', 's.stl_id', 'f.stl_id')
            ->where('i.inspection_type', 'Fabric')
            ->where('f.roll_no', '!=', NULL)
            ->whereIn('i.roll', request()->rolls)
            ->where('f.unit_id', request()->unit_id)
            ->get()->map(function($r) {
                $r->checked = false;
                return $r;
            });

            return response()->json($rolls);

        } catch (Exception $ex) {
            return response()->json(['type' => 'error', 'message' => $ex->getMessage()], 400);
        }
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $rolls = collect($request->rolls)->pluck('roll')->unique()->toArray(); 

            if (DB::table('mbm_store_inventory.st_issue_roll')->whereIn('roll_no', $rolls)->count() > 0) {
                throw new UserDisplayableException("One or more roll already been issued");
            }

            $invs  = DB::table('mbm_store_inventory.st_inventory as i')->whereIn('roll', $rolls)->get();

            $invs->map(function ($inv) {
                DB::insert('insert into mbm_store_inventory.unbin_history (roll_no, order_id, clr_id, art_id, remaining_qty, created_by) values (?, ?, ?, ?, ?, ?)', [$inv->roll, $inv->order_id, $inv->clr_id, $inv->art_id, $inv->remaining_qty, auth()->user()->id]);
            });

            DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $rolls)->delete();

            DB::table('mbm_store_inventory.fabric_color_rolls')->whereIn('roll_no', $rolls)
                ->update(['order_id' => NULL, 'stl_id' => NULL]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Roll unbin Successful!']);
        } catch (Exception $ex) {
            DB::rollBack();

            return  response()->json(['status' => 'error', 'message' => $ex->getMessage()], 400);
        }
    }

    public function rollLookUp(Request $request)
    {
        try {
            if (!$request->has('search_text')) {
                throw new UserDisplayableException("Roll no required");
            }

            if (strlen($request->search_text) < 4) {
                throw new UserDisplayableException("Roll no must be 4 digit in length");
            }

            // DB::enableQueryLog();
            $rolls = DB::table("mbm_store_inventory.st_inventory as i")
                        ->distinct()
                        ->select('i.roll as value', DB::raw("CONCAT_WS(' | ', f.roll_no, g.challan_no, g.package) as label"))
                        ->leftJoin('mbm_store_inventory.fabric_color_rolls as f', 'f.roll_no', 'i.roll')
                        ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'f.gi_id')
                        ->where('i.inspection_type', 'Fabric')
                        ->where('f.roll_no', '!=', NULL)
                        ->where('i.roll', 'LIKE', '%'.$request->search_text.'%')
                        ->where('f.unit_id', request()->unit_id)
                        ->get();
            // dd(DB::getQueryLog());

            return response()->json($rolls);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }
}
