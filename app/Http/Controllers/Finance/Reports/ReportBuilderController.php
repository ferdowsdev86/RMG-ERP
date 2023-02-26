<?php
namespace App\Http\Controllers\Finance\Reports;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB, Excel, DateTime, DatePeriod, DateInterval, stdClass, PDF;

class ReportBuilderController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        // ini_set('max_execution_time', 800);
    }

    public function index(Request $request)
    {


        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $data['input'] = $request->all();
        $data['current_date'] = date('Y-m-d');
        $oracleDB = oracle_db();
        $data['acc_heads'] = $oracleDB->table('acc_head')->select('head_code',DB::raw("CONCAT(head_code,CONCAT(' - ',head_name)) AS head_name"))->where('head_code','021566')->get();
        $data['acc_child_heads'] = $oracleDB->table('child_acc_head')->select('child_code',DB::raw("CONCAT(child_code,CONCAT(' - ',child_name)) AS child_name"))->where('head_code','021566')->get();
        // dd($oracleDB->table('DAD')->take(15)->get());
        // dd($oracleDB->table('acc_vou_m')->where('from_head','021566')->get(),$oracleDB->table('acc_vou')->where(function($q){
        //     $q->where('from_head','021566')->orWhere('to_head','021566');
        // })->take(5)->get());
        return view('finance.reports.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        try {
            if ($input['report_type'] == 'cash_point')
            {
                $data = $this->cash_point($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['total_value']     = number_format(collect($data)->sum('value'),2,'.',',');
                $result['date_range'] = "";
                if (isset($input['from_date']) && isset($input['to_date'])) {
                    if(!empty($input['from_date']) && !empty($input['to_date']))
                    {
                        $from_date = $input['from_date'];
                        $to_date   = $input['to_date'];
                        $result['date_range'] = date('d-m-Y',strtotime($input['from_date'])).' To '.date('d-m-Y',strtotime($input['to_date']));
                    }
                }
                // dd($result['total_value'],$result['date_range']);
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            }

            $getData = $this->getFilterAll($input, $data);
            $urldata = http_build_query($input) . "\n";
            $input['columns']  = collect($input['columns'])->sortBy('sl');
            $result['data']     = $getData;
            $result['input']    = $input;
            $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                $filename .= '.xlsx';
                return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    private function cash_point($input)
    {

    }

}
