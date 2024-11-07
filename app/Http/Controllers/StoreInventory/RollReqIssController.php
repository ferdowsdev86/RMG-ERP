<?php

namespace App\Http\Controllers\StoreInventory;

use Exception;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Response;
use App\Exceptions\UserDisplayableException;
use App\Exports\StoreInventory\ExportRollReqIssRecordOrderWise;

class RollReqIssController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\View\View|\Illuminate\Contracts\View\Factory|\Symfony\Component\HttpFoundation\StreamedResponse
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
            // DB::enableQueryLog();
            // $res = DB::table("mbm_store_inventory.st_issue as i")
            //     ->select('srd.id as req_details_id', 'sr.requisition_no', 'sr.requisition_date', 'srd.total_require_qty', 'srd.qty_seg as req_qty_seg', 'sid.qty_seg as iss_qty_seg', 'i.issue_qty', 'i.*')
            //     ->leftJoin("mbm_store_inventory.st_requisition as sr", 'sr.id', 'i.requisition_id')
            //     ->leftJoin('mbm_store_inventory.st_requisition_details as srd', 'srd.requisition_id', "sr.id")
            //     ->leftJoin('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'i.id')
            //     ->where('order_no', $order)->get()->groupBy('requisition_no');

            $res = DB::table("mbm_store_inventory.st_requisition as r")
                    ->select("i.id as i_id",'rd.id as req_details_id', 'r.requisition_no', 'r.requisition_date', 'rd.total_require_qty', 'rd.qty_seg as req_qty_seg', 'id.qty_seg as iss_qty_seg', 'i.issue_qty', 'i.*')
                    ->leftJoin('mr_order_entry as o', 'o.order_id', 'r.order_id')
                    ->leftJoin('mbm_store_inventory.st_requisition_details as rd', 'rd.requisition_id', 'r.id')
                    ->leftJoin('mbm_store_inventory.st_issue as i', 'i.requisition_id', 'r.id')
                    ->leftJoin('mbm_store_inventory.st_issue_details as id', 'id.issue_id', 'i.id')
                    ->where('o.order_code', $order)
                    // ->limit(20)
                    // ->where('i.id', '3282')
                    ->get();
                    
            $res = $res->groupBy('requisition_no');
            $data = [];

            $rolls = [];
            $res->map(function ($_reqData) use (&$data, &$rolls) {
                $_reqData->map(function ($d) use (&$data, &$rolls) {
                    $d->style = $d->style_no;
                    $d->order = $d->order_no;

                    $d->requisition_rolls = collect(json_decode($d->req_qty_seg, true))->map(function($r) {
                        return [
                            'roll' => $r['roll']??'',
                            'shrinkage_group' => $r['shrinkage_group']??'',
                            'fab_width' => $r['fab_width']??'',
                            'remaining_qty' => $r['remaining_qty']??'',
                            'shade' => $r['shade']??''
                        ];
                    })->values()->toArray();

                    $d->issue_rolls = collect(json_decode($d->iss_qty_seg, true))->map(function($r) use (&$rolls) {
                        $rolls[] = $r['roll'];
                        return [
                            'roll' => $r['roll']??'',
                            'shrinkage_group' => $r['shrinkage_group']??'',
                            'fab_width' => $r['fab_width']??'',
                            'remaining_qty' => $r['remaining_qty']??'',
                            'shade' => $r['shade']??''
                        ];
                    })->values()->toArray();

                    $data[] = $d;
                });
                // // dump($_reqData);
                // $item = $_reqData->first();
                // // dd($_reqData);
                // // $_reqData->requisition_no = $_reqData->requisition_no;
                // // $_reqData->requisition_date = $_reqData->requisition_date;
                // $item->style = $item->style_no;
                // $item->order = $item->order_no;
                // // $_reqData->total_require_qty = $_reqData->total_require_qty;
                // // $_reqData->issue_date = $_reqData->issue_date;
                // // $_reqData->issue_no = $_reqData->issue_no;
                // $item->requisition_rolls = collect(json_decode($item->req_qty_seg, true))->map(function($r) {
                //     return [
                //         'roll' => $r['roll']??'',
                //         'shrinkage_group' => $r['shrinkage_group']??'',
                //         'fab_width' => $r['fab_width']??'',
                //         // 'fab_yds' => $_r['fab_yds']??'',
                //         'remaining_qty' => $r['remaining_qty']??'',
                //         // 'qty' => $_r['qty']??'',
                //         'shade' => $r['shade']??''
                //     ];
                // })->values()->toArray();

                // $item->issue_rolls = collect(json_decode($item->iss_qty_seg, true))->map(function($r) use (&$rolls) {
                //     $rolls[] = $r['roll'];
                //     return [
                //         'roll' => $r['roll']??'',
                //         'shrinkage_group' => $r['shrinkage_group']??'',
                //         'fab_width' => $r['fab_width']??'',
                //         // 'fab_yds' => $_r['fab_yds']??'',
                //         'remaining_qty' => $r['remaining_qty']??'',
                //         // 'qty' => $_r['qty']??'',
                //         'shade' => $r['shade']??''
                //     ];
                // })->values()->toArray();
                // // dump($item->issue_rolls);
                // // dd($_reqData);
                // // $requisition = $_reqData->first();

                // // $_reqData->groupBy('req_details_id')->map(function ($_data) use (&$data) {
                // //     $requisition = $_data->first();

                // //     $data[] = [
                // //         'requisition_no' => $requisition->requisition_no,
                // //         'requisition_date' => $requisition->requisition_date,
                // //         'style' => $requisition->style_no,
                // //         'order' => $requisition->order_no,
                // //         'total_require_qty' => $requisition->total_require_qty,
                // //         'issue_date' => $requisition->issue_date,
                // //         'issue_no' => $requisition->issue_no,
                // //         'requisition_rolls' => collect(json_decode($requisition->req_qty_seg, true))->map(function($r) {
                // //             return [
                // //                 'roll' => $r['roll']??'',
                // //                 'shrinkage_group' => $r['shrinkage_group']??'',
                // //                 'fab_width' => $r['fab_width']??'',
                // //                 // 'fab_yds' => $_r['fab_yds']??'',
                // //                 'remaining_qty' => $r['remaining_qty']??'',
                // //                 // 'qty' => $_r['qty']??'',
                // //                 'shade' => $r['shade']??''
                // //             ];
                // //         })->values()->toArray(),
                // //         'issue_rolls' => collect(json_decode($requisition->iss_qty_seg, true))->map(function($i) {
                // //             return [
                // //                 'roll' => $i['roll']??'',
                // //                 'shrinkage_group' => $i['shrinkage_group']??'',
                // //                 'fab_width' => $i['fab_width']??'',
                // //                 // 'fab_yds' => $_r['fab_yds']??'',
                // //                 'remaining_qty' => $i['remaining_qty']??'',
                // //                 // 'qty' => $_r['qty']??'',
                // //                 'shade' => $i['shade']??''
                // //             ];
                // //         })->values()->toArray(),
                // //     ];
                // // });
                // $data[] = $item;
            });

            $_data = [
                ["REQ. NO.", "REQ. DATE", "STYLE", "ORDER", "REQ. QTY", "ISS. NO.", "ISS. DATE", "REQ. ROLL", "REQ. SHADE", "REQ. SHRINKAGE", "REQ. QTY.", "ISS. ROLL", "ISS. SHADE", "ISS. SHRINKAGE", "ISS. QTY."],
            ];

            $serial = 0;
            foreach ($data as $k => $d) {
                $rowSpan = count($d->requisition_rolls);

                if (count($d->issue_rolls) > $rowSpan) {
                    $rowSpan = count($d->issue_rolls);
                }

                for ($i = 0; $i <= $rowSpan - 1; $i++) {
                    $u_key = $d->requisition_no . '-' . $d->issue_no . '-' . (isset($d->requisition_rolls[$i]['roll']) ? $d->requisition_rolls[$i]['roll'] : 'x') . '-' . (isset($d->issue_rolls[$i]['roll']) ? $d->issue_rolls[$i]['roll'] : 'x');
                    $_data[$u_key] = [
                        // $serial,
                        $d->requisition_no,
                        $d->requisition_date,
                        $d->style,
                        $d->order,
                        $d->total_require_qty,
                        $d->issue_no,
                        $d->issue_date,
                        $d->requisition_rolls[$i]['roll']??'',
                        $d->requisition_rolls[$i]['shade']??'',
                        $d->requisition_rolls[$i]['shrinkage_group']??'',
                        $d->requisition_rolls[$i]['remaining_qty']??'',
                        $d->issue_rolls[$i]['roll']??'',
                        $d->issue_rolls[$i]['shade']??'',
                        $d->issue_rolls[$i]['shrinkage_group']??'',
                        $d->issue_rolls[$i]['remaining_qty']??'',
                    ];
                    $serial++;
                }
            }

            // Open a memory "file" for read/write... no need for temp files.
            $handle = fopen('php://memory', 'w');
        
            // Add the data to the CSV file
            foreach ($_data as $row) {
                fputcsv($handle, $row);
            }
        
            // Reset the file pointer to the start of the memory "file"
            fseek($handle, 0);
        
            // Define the response with headers to trigger download
            $headers = [
                "Content-Type" => "text/csv",
                "Content-Disposition" => "attachment; filename=" . request()->order . '-order-requisition-details.csv',
            ];
        
            // Return the response stream
            return Response::stream(function() use ($handle) {
                fpassthru($handle);
            }, 200, $headers);

            // $data = collect($data)->groupBy('requisition_no')->toArray();

            // return Excel::download(new ExportRollReqIssRecordOrderWise($data), "$order-requisition-issue-record.xlsx");
        } catch (Exception $ex) {
            return response()->json(['type' => 'error', 'message' => $ex->getMessage()], 400);
        }
        
    }
}
