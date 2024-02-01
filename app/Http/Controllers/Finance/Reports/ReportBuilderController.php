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
        $data['acc_heads'] = $this->getOraAccHeads();
        $data['acc_child_heads'] = $this->getOraAccChildHeads();
        // dd($oracleDB->table('DAD')->take(15)->get());
        // dd($oracleDB->table('acc_vou_m')->where('from_head','021566')->get(),$oracleDB->table('acc_vou')->where(function($q){
        //     $q->where('from_head','021566')->orWhere('to_head','021566');
        // })->take(5)->get());
        //Opening
        // dd($oracleDB->select(DB::raw("SELECT sum(amnt) AS op_bal FROM MBMACC.trial_balance WHERE head='021566'
        // AND child_code='021566001'")));
    //     dd($oracleDB->select(DB::raw("SELECT sum(amnt) op_bal
    //     FROM MBMACC.trial_balance
    //   WHERE unit = 'MBM'
    //   AND to_char(v_dt,'yyyy-mm-dd') < '2023-03-02'
    //   AND head='021566'
    //   AND child_code='021566001'")));
        //Payment
        // dd($oracleDB->select(DB::raw("SELECT ALL a.V_NO, a.V_DT, a.UNIT, a.CHQNO, a.CHQDATE, b.NAR,  b.FNO fno , b.REF_CODE lc,
        // DECODE(b.TO_HEAD, '021566', b.FROM_HEAD, b.TO_HEAD) acc_head,
        // DECODE(a.FROM_HEAD ||a.child_CODE, '021566'||'021566002', b.TAMNT) dr_amt,
        // b.CHILD_CODE,a.child_code m_code
        // FROM ACC_VOU_M a, ACC_VOU b
        // WHERE ( (b.TO_HEAD ||b.child_code='021566'||'021566002' OR a.FROM_HEAD ||a.CHILD_CODE='021566'||'021566002') AND a.V_DT BETWEEN '2023-02-22' AND '2023-02-28')
        //  AND ((a.V_NO = b.V_NO)
        //  AND (a.V_DT = b.V_DT)
        //  AND (a.UNIT = b.UNIT)
        //  AND DECODE(b.TO_HEAD, '021566', b.FROM_HEAD, b.TO_HEAD)='021566')
        // ORDER BY a.V_DT")));
        // //Received
        // dd($oracleDB->select(DB::raw("SELECT ALL a.V_NO, a.V_DT, a.UNIT, a.CHQNO, a.CHQDATE, b.NAR,  b.FNO fno , b.REF_CODE lc,
        // DECODE(b.TO_HEAD, '021566', b.FROM_HEAD, b.TO_HEAD) acc_head,
        // DECODE(b.TO_HEAD || b.CHILD_CODE, '021566' || '021566001', b.TAMNT) cr_amt,
        // b.CHILD_CODE,a.child_code As m_code
        // FROM ACC_VOU_M a, ACC_VOU b
        // WHERE ( (b.TO_HEAD || b.child_code = '021566' || '021566001' OR a.FROM_HEAD || a.CHILD_CODE= '021566' || '021566001') AND a.V_DT BETWEEN '2023-02-22' AND '2023-02-28')
        // AND ((a.V_NO = b.V_NO)
        // AND (a.V_DT = b.V_DT)
        // AND (a.UNIT = b.UNIT)
        // AND DECODE(b.TO_HEAD, '021566', b.FROM_HEAD, b.TO_HEAD)<>'021566')
        // ORDER BY a.V_DT")));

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
                $result['data']     = $data;

                $result['date_range'] = "";
                if (isset($input['from_date']) && isset($input['to_date'])) {
                    if(!empty($input['from_date']) && !empty($input['to_date']))
                    {
                        $from_date = $input['from_date'];
                        $to_date   = $input['to_date'];
                        $result['date_range'] = date('d-M-y',strtotime($input['from_date'])).' To '.date('d-M-Y',strtotime($input['to_date']));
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
        $master_code        = $input['head_code'];
        $child_code         = isset($input['child_code']) ? $input['child_code'] : [];
        $from_date          = $input['from_date'];
        $to_date            = $input['to_date'];
        $oracleDB           = oracle_db();
        $acc_child_heads    = $oracleDB->table('child_acc_head')->select('child_code','child_name')->where('head_code','021566')->get();
        $data               = [];
        $total_opening = $total_received = $total_paid = $total_received_count = $total_paid_count = 0;

        $transactions = [];
        if(!empty($master_code))
        {
            $child_names = ['021566001'=>'MBM','021566002'=>'CEIL','021566004'=>'AQL','021566003'=>'CEW','021566005' => 'HEAD OFFICE'];
            foreach ($acc_child_heads as $child_head) {
                if(count($child_code) == 0 || in_array($child_head->child_code,$child_code))
                {

                    $sql = "SELECT sum(amnt) op_bal FROM MBMACC.trial_balance
                    WHERE unit = '".$child_names[$child_head->child_code]."'
                    AND to_char(v_dt,'yyyy-mm-dd') < '$from_date'
                    AND head='021566'
                    AND child_code='$child_head->child_code'";

                    $opening_transaction  = $oracleDB->select(DB::raw($sql));
                    $child_total_opening  = collect($opening_transaction)->count() > 0 ? number_format(collect($opening_transaction)->sum('op_bal'),2,'.','') : 0;

                    $received_transaction = $oracleDB->select(DB::raw("SELECT ALL a.V_NO, a.V_DT, a.UNIT, a.CHQNO, a.CHQDATE, b.NAR,  b.FNO fno , b.REF_CODE lc,
                                            DECODE(b.TO_HEAD, '021566', b.FROM_HEAD, b.TO_HEAD) acc_head,
                                            DECODE(b.TO_HEAD || b.CHILD_CODE, '021566' || '$child_head->child_code', b.TAMNT) cr_amt,
                                            b.CHILD_CODE,a.child_code As m_code
                                            FROM ACC_VOU_M a, ACC_VOU b
                                            WHERE ( (b.TO_HEAD || b.child_code = '021566' || '$child_head->child_code' OR a.FROM_HEAD || a.CHILD_CODE= '021566' || '$child_head->child_code') AND a.V_DT BETWEEN '$from_date' AND '$to_date')
                                            AND ((a.V_NO = b.V_NO)
                                            AND (a.V_DT = b.V_DT)
                                            AND (a.UNIT = b.UNIT)
                                            AND DECODE(b.TO_HEAD, '021566', b.FROM_HEAD, b.TO_HEAD)<>'021566')
                                            ORDER BY a.V_DT"));

                    $payment_transaction = $oracleDB->select(DB::raw("SELECT ALL a.V_NO, a.V_DT, a.UNIT, a.CHQNO, a.CHQDATE, b.NAR,  b.FNO fno , b.REF_CODE lc,
                     DECODE(b.TO_HEAD, '021566', b.FROM_HEAD, b.TO_HEAD) acc_head,
                     DECODE(a.FROM_HEAD ||a.child_CODE, '021566'||'$child_head->child_code', b.TAMNT) dr_amt,
                     b.CHILD_CODE,a.child_code m_code
                     FROM ACC_VOU_M a, ACC_VOU b
                     WHERE ( (b.TO_HEAD ||b.child_code='021566'||'$child_head->child_code' OR a.FROM_HEAD ||a.CHILD_CODE='021566'||'$child_head->child_code') AND a.V_DT BETWEEN '$from_date' AND '$to_date')
                      AND ((a.V_NO = b.V_NO)
                      AND (a.V_DT = b.V_DT)
                      AND (a.UNIT = b.UNIT)
                      AND DECODE(b.TO_HEAD, '021566', b.FROM_HEAD, b.TO_HEAD)='021566')
                     ORDER BY a.V_DT"));


                    $child_total_received = collect($received_transaction)->count() > 0 ? number_format(collect($received_transaction)->sum('cr_amt'),2,'.','') : 0;
                    $child_total_paid     = collect($payment_transaction)->count() > 0 ?  number_format(collect($payment_transaction)->sum('dr_amt'),2,'.','') : 0;
                    $received_count = collect($received_transaction)->count();
                    $paid_count = collect($payment_transaction)->count();
                    $total_opening += $child_total_opening;
                    $total_received += $child_total_received;
                    $total_paid     += $child_total_paid;

                    $transactions[$child_head->child_code]['child_name']        = $child_names[$child_head->child_code];
                    $transactions[$child_head->child_code]['child_code']        = $child_head->child_code;
                    $transactions[$child_head->child_code]['opening_balance']   = $child_total_opening;
                    $transactions[$child_head->child_code]['total_received']    = $child_total_received;
                    $transactions[$child_head->child_code]['total_paid']        = $child_total_paid;
                    $transactions[$child_head->child_code]['closing_balance']   = number_format((($child_total_opening + $child_total_received) - $child_total_paid),2,'.','');
                    $transactions[$child_head->child_code]['total_received_count']    = $received_count;
                    $transactions[$child_head->child_code]['total_paid_count']        = $paid_count;
                    $total_received_count += $received_count;
                    $total_paid_count += $paid_count;
                }
            }
            $data['transactions']           = collect($transactions)->values();
            $data['opening_balance']        = number_format($total_opening,2,'.','');
            $data['total_received']         = number_format($total_received,2,'.','');
            $data['total_paid']             = number_format($total_paid,2,'.','');
            $data['closing_balance']        = number_format((($total_opening+$total_received) - $total_paid),2,'.','');
            $data['total_received_count']   = $total_received_count;
            $data['total_paid_count']       = $total_paid_count;

        }
        return $data;
    }

    public function getOraAccHeads($value='')
    {
        try {
            $oracleDB = oracle_db();
        $data['acc_heads'] = $oracleDB->table('acc_head')->select('head_code',DB::raw("CONCAT(head_code,CONCAT(' - ',head_name)) AS head_name"))->where('head_code','021566')->get();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getOraAccChildHeads($value='')
    {
        try {
            $oracleDB = oracle_db();
            return $oracleDB->table('child_acc_head')->select('child_code',DB::raw("CONCAT(child_code,CONCAT(' - ',child_name)) AS child_name"))->where('head_code','021566')->get();
        } catch (\Exception $e) {
            return [];
        }
    }

}
