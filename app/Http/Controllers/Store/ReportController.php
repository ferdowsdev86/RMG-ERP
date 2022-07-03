<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\RequisitionDetails;
use Illuminate\Http\Request;
use App\Exports\Store\ChemicalReportExport;
use Excel;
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

            if ($input['report_type'] != '' && $input['from_date'] != '' && $input['to_date'] != '') {
                if ($input['report_type'] == 'Item' || $input['report_type'] == 'Machine') {
                    $data = $this->consumpTionReport($input);
                } elseif (['report_type'] == 'Receive') {
                    $data = $this->consumpTionReport($input);
                }

            }
            $getData = $this->filterReport($input, $data);
            $urldata = http_build_query($input) . "\n";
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

        // if ($input['report_type'] == 'Item' || $input['report_type'] == 'Machine') {

        //     $from_date = $input['from_date'];
        //     $to_date = $input['to_date'];
        //     $collection = collect($collection)->whereBetween('del_date', [$from_date, $to_date]);

        // }

        return $collection;

    }

    public function consumpTionReport($params)
    {

        $requisition = RequisitionDetails::getConsumption($params);
        return $requisition;

    }
}
