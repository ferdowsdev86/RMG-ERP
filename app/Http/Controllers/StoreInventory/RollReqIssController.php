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
use App\Exports\StoreInventory\ExportRollReqIssRecordOrderWise;

class RollReqIssController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        if (!request()->has('order')) { // normal web response
            $data["unitList"] = DB::table("hr_unit")
                ->select("hr_unit_id", "hr_unit_short_name")
                ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                ->whereIn('hr_unit_id', [1,2,3])
                ->get();
            $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
            
            $data['unit_id'] = '';
            if (in_array(1, $unitIds)) {
                $data['unit_id'] = '1';
            } elseif(in_array(2, $unitIds)) {
                $data['unit_id'] = '2';
            } elseif(in_array(3, $unitIds)) {
                $data['unit_id'] = '3';
            } elseif(in_array(8, $unitIds)) {
                $data['unit_id'] = '8';
            }
            
            return view("store_inventory.reports.owrni-rolls", compact('data'));
        }
        
        try {
            if (!request()->has('order')) {
                throw new UserDisplayableException('Order no required!');
            }

            $order = request()->order;
            $res = DB::table("mbm_store_inventory.st_issue as i")
                ->select('sr.requisition_no', 'sr.requisition_date', 'srd.total_require_qty', 'srd.qty_seg as req_qty_seg', 'sid.qty_seg as iss_qty_seg', 'i.issue_qty', 'i.*')
                ->leftJoin("mbm_store_inventory.st_requisition as sr", 'sr.id', 'i.requisition_id')
                ->leftJoin('mbm_store_inventory.st_requisition_details as srd', 'srd.requisition_id', "sr.id")
                ->leftJoin('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'i.id')
                ->where('order_no', $order)->get()->groupBy('requisition_no');

            $data = [];
            $res->map(function ($_reqData) use (&$data) {
                $requisition = $_reqData->first();

                $data[] = [
                    'requisition_no' => $requisition->requisition_no,
                    'requisition_date' => $requisition->requisition_date,
                    'style' => $requisition->style_no,
                    'order' => $requisition->order_no,
                    'total_require_qty' => $requisition->total_require_qty,
                    'issue_date' => $requisition->issue_date,
                    'issue_no' => $requisition->issue_no,
                    'requisition_rolls' => collect(json_decode($requisition->req_qty_seg, true))->map(function($r) {
                        return [
                            'roll' => $r['roll']??'',
                            'shrinkage_group' => $r['shrinkage_group']??'',
                            'fab_width' => $r['fab_width']??'',
                            // 'fab_yds' => $_r['fab_yds']??'',
                            'remaining_qty' => $r['remaining_qty']??'',
                            // 'qty' => $_r['qty']??'',
                            'shade' => $r['shade']??''
                        ];
                    })->values()->toArray(),
                    'issue_rolls' => collect(json_decode($requisition->iss_qty_seg, true))->map(function($i) {
                        return [
                            'roll' => $i['roll']??'',
                            'shrinkage_group' => $i['shrinkage_group']??'',
                            'fab_width' => $i['fab_width']??'',
                            // 'fab_yds' => $_r['fab_yds']??'',
                            'remaining_qty' => $i['remaining_qty']??'',
                            // 'qty' => $_r['qty']??'',
                            'shade' => $i['shade']??''
                        ];
                    })->values()->toArray(),
                ];
            });

            return Excel::download(new ExportRollReqIssRecordOrderWise($data), "$order-requisition-issue-record.xlsx");
        } catch (Exception $ex) {
            return response()->json(['type' => 'error', 'message' => $ex->getMessage()], 400);
        }
        
    }
}
