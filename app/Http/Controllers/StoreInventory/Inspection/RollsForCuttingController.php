<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Packages\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\FabricColorRoll;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StoreInventory\FabricWashShrinkage;
use App\Exports\StoreInventory\ExportRollsForCutting;
use App\Exports\StoreInventory\ExportFabricInspectionNew;
use App\Exports\StoreInventory\ExportFabricInspectionMultiNew;
use App\Exports\StoreInventory\ExportFabricInspectionCutMultiNew;

class RollsForCuttingController extends Controller
{
    

    public function index(Request $request)
    {
        $data['type'] = 'error';
        try {
            if (!$request->has('unit_id') || is_null($request->unit_id) || strlen($request->unit_id) == 0) {
                throw new UserDisplayableException('Please select at least one.');
            }

            $gateIns = request()->challan_id;
            $clrIds = request()->color_id;
            $articles = request()->article_id;
            $unit = request()->unit_id;

            $referenceClrIds = $clrIds;

            $query = DB::table('mbm_store_inventory.fabric_color_rolls AS f')
                ->select('f.roll_no', 'f.sup_roll_no', 's.stl_no', 'o.order_code', 'f.aw_clr_name', 'f.aw_clr_addt_name', 'f.inv_mtr', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'f.cutable_width',DB::raw("GREATEST(0,si.laysheet_remaining_qty) as end_bit"),
                DB::raw("GROUP_CONCAT(IFNULL(lr.used_qty, 0) SEPARATOR ', ') as used_qty"),
                DB::raw("GROUP_CONCAT(IFNULL(lr.remaining_qty, 0) SEPARATOR ', ') as remaining_qty"),
                DB::raw("GROUP_CONCAT(DISTINCT IFNULL(cm.marker_no, '-') SEPARATOR ', ') as marker_no"),
                DB::raw("GROUP_CONCAT(DISTINCT IFNULL(cm.cut_no, '-') SEPARATOR ', ') as cut_no"))
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'f.gi_id', 'g.id')
                ->leftJoin('mbm_store_inventory.st_inventory AS si', 'f.roll_no', 'si.roll')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'f.order_id')
                ->leftJoin('mr_style AS s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mbm_production.laysheet_rolls AS lr', 'lr.roll_no', '=', 'f.roll_no')
                ->leftJoin('mbm_production.laysheet AS ls', 'lr.ls_id', '=', 'ls.id')
                ->leftJoin('mbm_production.cut_plan_marker AS cm', 'ls.cp_marker_id', '=', 'cm.id')
                ->where('f.unit_id', $unit)
                ->whereIn('f.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE]);

            if (!is_null($referenceClrIds) && count($referenceClrIds) > 0) {
                $query = $query->whereIn('f.aw_clr_id', $referenceClrIds);
            }

            if (count($gateIns) > 0) {
                $query = $query->whereIn('g.id', $gateIns);
            }

            if (!is_null($articles) && count($articles) > 0) {
                $query = $query->whereIn('f.art_id', $articles);
            }

            if (isset(request()->order_id)) {
                $query = $query->whereIn('f.order_id', request()->order_id);
            }

            // $data= [];

            $data['inspection_data'] = $query->groupBy(
                'f.roll_no',
                'f.sup_roll_no',
                'o.order_code',
                's.stl_no',
                'f.inv_mtr',
                'f.inv_yds',
                'f.shade',
                'f.shrinkage_group',
                'f.cutable_width'
            )->get();

            $title = 'Style-' . implode(', ', $data['inspection_data']->pluck('stl_no')->unique()->toArray());
            $title .= ', Color-' . implode(', ', $data['inspection_data']->pluck('aw_clr_addt_name')->unique()->toArray());
            $title .= ', ERP-' . implode(', ', $data['inspection_data']->pluck('order_code')->unique()->toArray());

                $filename = Str::slug($title) . '.xlsx';
            // dd($title, $filename, $data['inspection_data']);

            $data['title'] = $title;
            
            return Excel::download(new ExportRollsForCutting($data), $filename);
            
        } catch (Exception $e) {
            unset($data);

            $data['status'] = 'error';
            $data['message'] = $e->getMessage();

            return abort(403, $e->getMessage());
        }
    }

}
