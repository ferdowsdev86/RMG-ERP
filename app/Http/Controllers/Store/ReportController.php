<?php

namespace App\Http\Controllers\Store;

use App\Exports\Store\ChemicalReportExport;
use App\Http\Controllers\Controller;
use App\Models\Store\CompanyLoan;
use App\Models\Store\ReceiveDetails;
use App\Models\Store\RequisitionDetails;
use App\Models\Store\Stocks;
use App\Models\Store\StoreIssue;
use App\Models\Store\StoreReceive;
use Excel;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $data['from_date'] = date('Y-m-d');
        $data['to_date'] = date('Y-m-d');
        return view('store.reports.index', compact('data'));
    }

    // public function consumption(Request $request){
    //     try {
    //         $input = $request->all();
    //         $data = [];
    //         $result['data'] = [];
    //         $result['type'] = 'error';
    //         if($input['report_type'] != '' && $input['from_date'] != '' &&  $input['to_date'] != ''){
    //             if($input['report_type'] != ''){
    //                 $params['from_date'] = $input['from_date'];
    //                 $params['to_date'] = $input['to_date'];
    //                 $params['report_type'] = $input['report_type'];
    //                 $result['data']= RequisitionDetails::getConsumption($params);

    //                 $result['type'] = 'success';
    //             }
    //         }
    //         return response()->json($result);

    //     } catch (\Exception $e) {
    //         $result['type'] = 'error';
    //         $result['message'] = $e->getMessage();
    //         return response()->json($result);
    //     }

    // }

    public function reportData(Request $request)
    {

        $result['type'] = 'success';
        $input = $request->all();
        // dd($input);
        try {
            $uom = uom_by_id();
            if ($input['report_type'] != '' && $input['from_date'] != '' && $input['to_date'] != '') {
                if ($input['report_type'] == 'Item' || $input['report_type'] == 'Machine') {
                    $data = $this->consumpTionReport($input);
                } elseif ($input['report_type'] == 'Receive') {
                    $data = StoreReceive::with(['unit', 'supplier'])->where('type', 0)->orderBy('id', 'desc')->get();
                } elseif ($input['report_type'] == 'Issue') {
                    $data = StoreIssue::with(['unit', 'department'])->where('type', 0)->orderBy('id', 'desc')->get();
                } elseif ($input['report_type'] == 'Loan Issue') {
                    $data = StoreIssue::with(['unit', 'department'])->where('type', 1)->orderBy('id', 'desc')->get();
                } elseif ($input['report_type'] == 'Loan Receive') {
                    $data = StoreReceive::with(['unit', 'supplier'])->where('type', 1)->orderBy('id', 'desc')->get();
                } elseif ($input['report_type'] == 'Stock' || $input['report_type'] == 'Low Stock') {
                    $getSotck = Stocks::orderBy('id', 'desc')->get();
                    $item = store_item_by_id();
                    $rack = store_rack_by_id();

                    $getSotck = collect($getSotck)->map(function ($q) use ($uom,$item,$rack) {
                        $q->item_name = $item[$q->item_id]->item_name??'';
                        $q->rack_name = $rack[$q->rack_id]->rack_name??'';
                        $q->uom_name = $uom[$q->uom_id]->measurement_name ?? '';
                        return $q;
                    });
                    if ($input['report_type'] == 'Stock') {
                        $data = $getSotck;
                    }
                    if ($input['report_type'] == 'Low Stock') {
                        $data = collect($getSotck)->where('total_qty', '<', 10)->values();
                    }

                } elseif ($input['report_type'] == 'Loan Stock') {
                    $stock_data = CompanyLoan::with(['company', 'item'])->where('loan_qty', '!=', 0)->orderBy('company_id', 'asc')->get();
                    $data = collect($stock_data)->map(function ($q) {
                        $q->advance_qty = 0;
                        $q->due_qty = 0;
                        $q->item_name = $q->item == null ? '' : $q->item->item_name;
                        if ($q->loan_qty > 0) {
                            $q->advance_qty = $q->loan_qty;
                        }
                        if ($q->loan_qty < 0) {
                            $q->due_qty = abs($q->loan_qty);
                        }
                        return $q;
                    });
                } elseif ($input['report_type'] == 'Item Expiry') {
                    $item = store_item_by_id();
                    $rack = store_rack_by_id();
                    $currentDate = date("Y-m-d");
                    $toDate = date('Y-m-d', strtotime('+15 days'));

                    $get_data = ReceiveDetails::with(['receive'])->whereBetween('expire_date', [$currentDate, $toDate])
                        ->get();

                    $d = $get_data->groupBy(function ($item, $key) {
                        return $item["item_id"] . "&" . $item["expire_date"];
                    });
                    $data = collect($d)->map(function ($q) use ($item, $rack) {
                        $p = (object) [];
                        $p = $q[0];
                        $p->remaining_qty = collect($q)->sum('remaining_qty') ?? 0;

                        $p->item_name = $item[$p->item_id]->item_name ?? '';
                        $p->rack_name = $rack[$p->rack_id]['rack_name'] ?? '';
                        return $p;
                    })->values();
                    // dd($data);
                    // $data = collect($get_data)->map(function($q) use($item,$rack){
                    //     $q->item_name = $item[$q->item_id]->item_name??'';
                    //     $q->rack_name = $rack[$q->rack_id]['rack_name']??'';
                    //     return $q;
                    // });
                }

            }

            $getData = $this->filterReport($input, $data);
            $urldata = http_build_query($input);
            $result['data'] = $getData;
            $result['input'] = $input;
            $result['url_data'] = url("/store/reports/builder/get-report?$urldata&export=excel");

            if (isset($input['export']) && $input['export'] == 'excel') {

                $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                $filename .= '.xlsx';
                return Excel::download(new ChemicalReportExport($result), $filename);
            }
            return response()->json($result);

        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }

    public function filterReport($input, $dataRow)
    {

        $collection = collect($dataRow);

        if ($input['report_type'] == 'Receive' || $input['report_type'] == 'Loan Receive') {
            $from_date = $input['from_date'];
            $to_date = $input['to_date'];
            $collection = collect($collection)->whereBetween('invoice_date', [$from_date, $to_date]);
        }

        if ($input['report_type'] == 'Issue' || $input['report_type'] == 'Loan Issue') {
            $from_date = $input['from_date'];
            $to_date = $input['to_date'];
            $collection = collect($collection)->whereBetween('issue_date', [$from_date, $to_date]);
        }

        return $collection;

    }

    public function consumpTionReport($params)
    {
        $requisition = RequisitionDetails::getConsumption($params);
        return $requisition;

    }
}
