<?php
namespace App\Http\Controllers\Commercial\Reports;

use App\Exports\Commercial\CommercialManagementReportExport;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\SalesContract;
use App\Models\History\MonthlyReceivableHistory;
use DB, Excel, DateTime, DatePeriod, DateInterval, stdClass;
use Illuminate\Http\Request;
use Illuminate\Support\LazyCollection;
use Rap2hpoutre\FastExcel\FastExcel;

class ManagementReportBuilderController extends Controller
{
    protected $unit_id = null;
    protected $unit_type = null;
    protected $bank_id = [];
    protected $buyers = [];
    protected $type = null;
    protected $year = null;
    protected $from_date = null;
    protected $to_date = null;
    protected $current_date = null;
    protected $from_month = null;
    protected $to_month = null;
    protected $startDate = null;
    protected $sixMonthAgoStartDate = null;
    protected $units = [];
    protected $banks = [];
    protected $order_types = [];
    protected $overdue_po_invoice = [];
    protected $export_ids = [];

    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }

    public function index(Request $request)
    {
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $data['input'] = $request->all();
        $data['units'] = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,9])->selectRaw("hr_unit_id,CASE WHEN hr_unit_id = 9 THEN 'FCL' ELSE hr_unit_short_name END as hr_unit_short_name")->orderBy('hr_unit_id','asc')->get();
        $data['erp_banks'] = DB::table('bank')->select('id','short_code')->where('type',1)->get();
        $data['banks'] = DB::table('bank')->select('id',DB::raw("(CASE WHEN short_code='DBL' THEN 'DBM' WHEN short_code='HSBC'
        THEN 'HBC' WHEN short_code='CITI' THEN 'CTB' ELSE short_code END) as bank"))->get();
        $data['erp_files'] = DB::table('cm_file')->select('id','file_no')->where('type',1)->orderBy('file_no','asc')->get();
        $data['buyers'] = buyer_by_id();
        $data['suppliers'] = supplier_by_id();
        $data['generator_name'] = auth()->user()->name;
        $data['from_date'] = date('Y-m-01');
        $data['to_date'] = date('Y-m-t');
        $data['current_date'] = date('Y-m-d');
        $data['months'] = [
            'Jan-'.date('Y'),
            'Feb-'.date('Y'),
            'Mar-'.date('Y'),
            'Apr-'.date('Y'),
            'Jun-'.date('Y'),
            'Jul-'.date('Y'),
            'Aug-'.date('Y'),
            'Sep-'.date('Y'),
            'Oct-'.date('Y'),
            'Nov-'.date('Y'),
            'Dec-'.date('Y'),
        ];
        // $data['oracle_files'] = $this->getOraFiles();
        $data['oracle_files'] = [];
        $data['files'] = array_unique(array_merge($data['oracle_files'],collect($data['erp_files'])->pluck('file_no')->all()), SORT_REGULAR);
        // dd($oracleDB->table('DAD')->select('bnk')->whereNotNull('bnk')->distinct('bnk')->get());
        $data['current_month'] = date('M-Y');
        return view('commercial.reports.management.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        try {
            if ($input['report_type'] == 'sales_contract_monitoring') {
                $data = $this->sales_contract_monitoring_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }

            if ($input['report_type'] == 'monthly_payable_monitoring') {
                $data = $this->monthly_payable_monitoring_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'import_payment_history') {
                $data = $this->import_payment_history($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'monthly_receivable_monitoring') {
                $data = $this->monthly_receivable_monitoring_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'cash_incentive_monitoring') {
                $data = $this->cash_incentive_monitoring_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'fund_position_summary') {
                $data = $this->fund_position_summary($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'overdue_monitoring') {
                $data = $this->overdue_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'monthly_plan') {
                $data = $this->monthly_plan_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }

            if ($input['report_type'] == 'fund_position_forecasting_report'){
                $data = $this->fund_position_forecasting_report($input);
                $urldata = http_build_query($input) . "\n";
                $result['input']    = $input;
                $result['data']     = $data;
                return response()->json($result);
            }

            if ($input['report_type'] == 'monthly_receivable_as_per_plan') {
                $data = $this->monthly_receivable_as_per_plan_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'monthly_receivable_payable') {
                $data = $this->monthly_receivable_payable_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'export_challan_vs_invoice') {
                $data = $this->export_challan_vs_invoice_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'receivable_vs_shipped') {
                $data = $this->receivable_vs_shipped_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'file_wise_bank_account') {
                $data = $this->file_wise_bank_account_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/management-reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new CommercialManagementReportExport($result), $filename);
                }
                return response()->json($result);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();

        }
        return response()->json($result);
    }

    public function sales_contract_monitoring_report($input)
    {
        $unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        $buyer_ids = isset($input['buyers']) ? $input['buyers'] : [];
        $erp_files = collect(DB::select("SELECT f.id,f.file_no as fno,
        (SELECT  (CASE WHEN b.short_code = 'DBL' THEN 'DBM' WHEN b.short_code = 'HSBC' THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END)
         FROM cm_sales_contract as sc INNER JOIN bank as b ON sc.lc_open_bank_id = b.id WHERE sc.file_no_id = f.id LIMIT 1) as bnk FROM cm_file as f WHERE f.type=1 AND f.close_date IS NULL"))
         ->whereNotNull('bnk')->groupBy('id')->map(function($q){ return collect($q)->first();})->all();

        $sales_contracts = SalesContract::with('last_locked_amend')
        ->when($unit_id != '',function($q) use ($unit_id){
            $q->where('hr_unit_id',$unit_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('mr_buyer_b_id',$buyer_ids);
        })
        // ->whereNull('close_date')
        ->orderBy('hr_unit_id','asc')
        ->orderBy('mr_buyer_b_id','asc')
        ->orderBy('id','asc')
        ->get();


        //BTB
        $cm_pi = DB::table("cm_pi_master")
        ->whereIn('contract_id',collect($sales_contracts)->pluck('id')->all())
        ->where('btb_status',1)
        ->get();

        $ref_pi_id = collect($cm_pi)->whereNotNull('ref_pi_id')->pluck('ref_pi_id')->all();
        $btb_pi = collect($cm_pi)->map(function($q){
            $q->pi_value = $q->revision_status == 1 ?  $q->pi_revision_value :  $q->total_pi_value;//pi value only for showing
            $q->total_pi_value = $q->ref_pi_id ? number_format($q->pi_value - $q->ref_pi_value,2,'.','') : $q->pi_value;
            return $q;
        });
        if(count($ref_pi_id) > 0)
        {
            $contract_btb_value = collect($btb_pi)->whereNotIn('ref_pi_id',$ref_pi_id)->groupBy('contract_id')->map(function($q){
                return number_format(collect($q)->sum('total_pi_value'),2,'.','');
            });
        }else{
            $contract_btb_value = collect($btb_pi)->groupBy('contract_id')->map(function($q){
                return number_format(collect($q)->sum('total_pi_value'),2,'.','');
            });
        }

        $cm_pi_acceptance = collect(DB::table("mbmcomm.import_child_pi as icp")
        ->join('cm_pi_master as cpm','icp.cm_pi_master_id','cpm.id')
        ->select("cpm.contract_id","icp.imp_value")
        ->whereIn('cpm.contract_id',collect($sales_contracts)->pluck('id')->all())
        ->get())->groupBy('contract_id')->map(function($q){
            return number_format(collect($q)->sum('imp_value'),2,'.','');
        });

        $cm_pi_paid = collect(DB::table("mbmcomm.import_child_pi as icp")
        ->join('cm_pi_master as cpm','icp.cm_pi_master_id','cpm.id')
        ->join('mbmcomm.import_child as ic','icp.import_child_id','ic.id')
        ->join('mbmcomm.import_master as im','ic.import_id','im.id')
        ->select("cpm.contract_id","icp.imp_value")
        ->whereNotNull('im.cm_bank_acpt_id')
        ->whereIn('cpm.contract_id',collect($sales_contracts)->pluck('id')->all())
        ->get())->groupBy('contract_id')->map(function($q){
            return number_format(collect($q)->sum('imp_value'),2,'.','');
        });
        $default_db = env('DB_DATABASE');
        $sc_po_qty = collect(DB::select("SELECT sca.cm_sales_contract_id,MAX(sca.id) as sc_amend_id,(
            SELECT SUM(po.po_qty) FROM $default_db.mr_purchase_order as po
            INNER JOIN $default_db.cm_sales_contract_order as sco ON
            po.mr_order_entry_order_id = sco.mr_order_entry_order_id WHERE
            sco.cm_sales_contract_amend_id = max(sca.id)) as contract_qty
         FROM $default_db.cm_sales_contract_amend as sca WHERE sca.lock_status='1'
         GROUP BY sca.cm_sales_contract_id"))->pluck('contract_qty','cm_sales_contract_id')->filter()->all();

        //Exports
        $exports = collect(DB::table('mbmcomm.export_master as e')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id','elc.id')
        ->leftJoin('contract_pi as cpi', 'elc.id','cpi.elc_id')
        ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
        ->select('e.total_invoice_value',DB::raw("IFNULL(ba.rim_value,0) as rim_value"),
        DB::raw("CASE WHEN IFNULL(ba.rim_value,0) > 0 THEN 0 ELSE e.total_invoice_value END as due_value"),
        DB::raw("(CASE WHEN e.cm_sales_contract_id = 0 THEN cpi.cm_sales_contract_id ELSE e.cm_sales_contract_id END) as contract_id"),'e.total_invoice_qty')
        // ->whereIn('e.lc_type',[1,2])
        ->get())->groupBy('contract_id')->map(function($q){
            $sc = (object)[];
            $sc->invoice_value = number_format(collect($q)->sum('total_invoice_value'),2,'.','');
            $sc->rim_value = number_format(collect($q)->sum('rim_value'),2,'.','');
            $sc->due_value =  number_format(collect($q)->sum('due_value'),2,'.','');
            $sc->export_qty =  collect($q)->sum('total_invoice_qty');
            return $sc;
        });


        $data['sales_contracts'] = collect($sales_contracts)->groupBy('hr_unit_id')->map(function($u,$unit_id) use ($contract_btb_value,$exports,$cm_pi_acceptance,$cm_pi_paid,$sc_po_qty,$erp_files){
            $unit = (object)[];
            $unit->id = $unit_id;
            $unit->name = unit_by_id()[$unit_id]['hr_unit_short_name'];
            $unit->buyers = collect($u)->groupBy('mr_buyer_b_id')->map(function($b,$buyer_id) use ($contract_btb_value,$exports,$cm_pi_acceptance,$cm_pi_paid,$sc_po_qty,$erp_files){
                $buyer = (object)[];
                $buyer->id = $buyer_id;
                $buyer->name = buyer_by_id()[$buyer_id]->b_shortname;
                $buyer->contracts = collect($b)->map(function($s) use ($contract_btb_value,$exports,$cm_pi_acceptance,$cm_pi_paid,$sc_po_qty,$erp_files){
                    $sc = (object)[];
                    $sc->sc_no = $s->lc_contract_no;
                    $sc->fno =  isset($erp_files[$s->file_no_id]) ? $erp_files[$s->file_no_id]->fno : '';
                    $sc->bnk =  isset($erp_files[$s->file_no_id]) ? $erp_files[$s->file_no_id]->bnk : '';
                    $sc->sc_value = number_format(optional($s->last_locked_amend)->contract_value,2,'.','');
                    $sc->imp_value = number_format(isset($contract_btb_value[$s->id]) ? $contract_btb_value[$s->id] : 0,2,'.','');
                    $sc->imp_due = number_format((($sc->sc_value * 0.75) - $sc->imp_value),2,'.','');
                    $sc->sc_percentage = number_format((($sc->sc_value > 0 ? $sc->imp_value/$sc->sc_value : 0 ) * 100),2,'.','');
                    $sc->accpt_value = number_format(isset($cm_pi_acceptance[$s->id]) ? $cm_pi_acceptance[$s->id] : 0,2,'.','');
                    $sc->paid_value = number_format(isset($cm_pi_paid[$s->id]) ? $cm_pi_paid[$s->id] : 0,2,'.','');
                    $sc->payment_due_value = number_format(($sc->accpt_value - $sc->paid_value),2,'.','');
                    $sc->exp_value = number_format(isset($exports[$s->id]) ? $exports[$s->id]->invoice_value : 0,2,'.','');
                    $sc->exp_rim_value = number_format(isset($exports[$s->id]) ? $exports[$s->id]->rim_value : 0,2,'.','');
                    $sc->exp_due_value = number_format(isset($exports[$s->id]) ? $exports[$s->id]->due_value : 0,2,'.','');
                    $sc->sc_po_qty = isset($sc_po_qty[$s->id]) ? $sc_po_qty[$s->id] : 0;
                    $sc->exp_po_qty = isset($exports[$s->id]) ? $exports[$s->id]->export_qty : 0;
                    return $sc;
                })->values();
                $buyer->sc_value = number_format(collect($buyer->contracts)->sum('sc_value'),2,'.','');
                $buyer->imp_due = number_format(collect($buyer->contracts)->sum('imp_due'),2,'.','');
                $buyer->imp_value = number_format(collect($buyer->contracts)->sum('imp_value'),2,'.','');
                $buyer->accpt_value = number_format(collect($buyer->contracts)->sum('accpt_value'),2,'.','');
                $buyer->paid_value = number_format(collect($buyer->contracts)->sum('paid_value'),2,'.','');
                $buyer->payment_due_value = number_format(collect($buyer->contracts)->sum('payment_due_value'),2,'.','');
                $buyer->exp_value = number_format(collect($buyer->contracts)->sum('exp_value'),2,'.','');
                $buyer->exp_rim_value = number_format(collect($buyer->contracts)->sum('exp_rim_value'),2,'.','');
                $buyer->exp_due_value = number_format(collect($buyer->contracts)->sum('exp_due_value'),2,'.','');
                $buyer->sc_po_qty = collect($buyer->contracts)->sum('sc_po_qty');
                $buyer->exp_po_qty = collect($buyer->contracts)->sum('exp_po_qty');
                $buyer->rows = count($buyer->contracts);
                return $buyer;
            })->values();
            $unit->sc_value = number_format(collect($unit->buyers)->sum('sc_value'),2,'.','');
            $unit->imp_due = number_format(collect($unit->buyers)->sum('imp_due'),2,'.','');
            $unit->imp_value = number_format(collect($unit->buyers)->sum('imp_value'),2,'.','');
            $unit->accpt_value = number_format(collect($unit->buyers)->sum('accpt_value'),2,'.','');
            $unit->paid_value = number_format(collect($unit->buyers)->sum('paid_value'),2,'.','');
            $unit->payment_due_value = number_format(collect($unit->buyers)->sum('payment_due_value'),2,'.','');
            $unit->exp_value = number_format(collect($unit->buyers)->sum('exp_value'),2,'.','');
            $unit->exp_rim_value = number_format(collect($unit->buyers)->sum('exp_rim_value'),2,'.','');
            $unit->exp_due_value = number_format(collect($unit->buyers)->sum('exp_due_value'),2,'.','');
            $unit->sc_po_qty = collect($unit->buyers)->sum('sc_po_qty');
            $unit->exp_po_qty = collect($unit->buyers)->sum('exp_po_qty');
            return $unit;
        })->values();

        $data['sc_value'] = number_format(collect($data['sales_contracts'])->sum('sc_value'),2,'.','');
        $data['imp_due'] = number_format(collect($data['sales_contracts'])->sum('imp_due'),2,'.','');
        $data['imp_value'] = number_format(collect($data['sales_contracts'])->sum('imp_value'),2,'.','');
        $data['accpt_value'] = number_format(collect($data['sales_contracts'])->sum('accpt_value'),2,'.','');
        $data['paid_value'] = number_format(collect($data['sales_contracts'])->sum('paid_value'),2,'.','');
        $data['payment_due_value'] = number_format(collect($data['sales_contracts'])->sum('payment_due_value'),2,'.','');
        $data['exp_value'] = number_format(collect($data['sales_contracts'])->sum('exp_value'),2,'.','');
        $data['exp_rim_value'] = number_format(collect($data['sales_contracts'])->sum('exp_rim_value'),2,'.','');
        $data['exp_due_value'] = number_format(collect($data['sales_contracts'])->sum('exp_due_value'),2,'.','');
        $data['sc_po_qty'] = collect($data['sales_contracts'])->sum('sc_po_qty');
        $data['exp_po_qty'] = collect($data['sales_contracts'])->sum('exp_po_qty');
        $data['run_time'] = date('l, F d Y').' '.date('h:i A');
        return $data;
    }

    public function monthly_payable_monitoring_report($input)
    {
        $start = isset($input['month']) ? date('Y-m-d',strtotime($input['month'])) : date('Y-m-01');
        $end   = isset($input['month']) ? date("Y-m-t", strtotime($input['month'])) : date('Y-m-t');
        $unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        $supplier_ids = isset($input['suppliers']) ? $input['suppliers'] : [];
        $bank_acceptances = collect(DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
        ->select('acc.*','f.file_no','btb.lc_number','btb.total_amend_amount as lc_value',
        's.sup_name','u.hr_unit_short_name as unit','b.short_code as bank',
        DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"),
        DB::raw("DATE_ADD(acc.acceptance_date, INTERVAL IFNULL(acc.days,0) DAY) as payable_date"))
        ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
        ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->join('bank as b','btb.bank_id','=','b.id')
        ->join('cm_file as f','btb.file_id','=','f.id')
        ->join('hr_unit as u','f.hr_unit','=','u.hr_unit_id')
        ->whereRaw("DATE_ADD(acc.acceptance_date, INTERVAL IFNULL(acc.days,0) DAY) BETWEEN ? AND ?",[$start,$end])
        ->whereNotNull('acc.acceptance_date')
        ->when($unit_id != '',function($q) use ($unit_id){
            $q->where('f.hr_unit',$unit_id);
        })
        ->when(count($supplier_ids) > 0,function($q) use ($supplier_ids){
            $q->whereIn('btb.mr_supplier_id',$supplier_ids);
        })
        ->orderBy('u.hr_unit_id')
        ->orderBy('s.sup_name')
        // ->whereNull('acc.dad_date')
        ->get())->groupBy('unit')->map(function($u,$unit_name) use ($start,$end){
            $unit = (object)[];
            $unit->name = $unit_name;
            $unit->banks = collect($u)->groupBy('bank')->map(function($b,$bank_name) use ($start,$end){
                $bank = (object)[];
                $bank->name = $bank_name;
                $bank->files = collect($b)->groupBy('file_no')->map(function($f,$file_no) use ($start,$end){
                    $file = (object)[];
                    $file->file_no = $file_no;
                    $file->suppliers = collect($f)->groupBy('sup_name')->map(function($s,$sup_name) use ($start,$end){
                        $sup = (object)[];
                        $sup->name = $sup_name;
                        $sup->imports = collect($s)->groupBy('lc_number')->map(function($btb,$lc_number) use ($start,$end){
                            $imp = (object)[];
                            $imp->lc_no = $lc_number;
                            $imp->lc_value = collect($btb)->first()->lc_value;
                            $imp->payable_amount = number_format(collect($btb)->sum('value'),2,'.','');
                            $imp->paid_amount = number_format(collect($btb)->whereNotNull('dad_date')->whereBetween('dad_date',[$start,$end])->sum('value'),2,'.','');
                            $imp->due_amount = number_format($imp->payable_amount - $imp->paid_amount,2,'.','');
                            return $imp->due_amount > 0 ? $imp : null;
                        })->filter()->values();
                        $sup->lc_value = number_format(collect($sup->imports)->sum('lc_value'),2,'.','');
                        $sup->payable_amount = number_format(collect($sup->imports)->sum('payable_amount'),2,'.','');
                        $sup->paid_amount = number_format(collect($sup->imports)->sum('paid_amount'),2,'.','');
                        $sup->due_amount = number_format($sup->payable_amount - $sup->paid_amount,2,'.','');
                        $sup->rows = collect($sup->imports)->count();
                        return $sup->due_amount > 0 ? $sup : null;
                    })->filter()->values();
                    $file->lc_value = number_format(collect($file->suppliers)->sum('lc_value'),2,'.','');
                    $file->payable_amount = number_format(collect($file->suppliers)->sum('payable_amount'),2,'.','');
                    $file->paid_amount = number_format(collect($file->suppliers)->sum('paid_amount'),2,'.','');
                    $file->due_amount = number_format($file->payable_amount - $file->paid_amount,2,'.','');
                    $file->rows = collect($file->suppliers)->sum('rows');
                    return $file->due_amount > 0 ? $file : null;
                })->filter()->values();
                $bank->lc_value = number_format(collect($bank->files)->sum('lc_value'),2,'.','');
                $bank->payable_amount = number_format(collect($bank->files)->sum('payable_amount'),2,'.','');
                $bank->paid_amount = number_format(collect($bank->files)->sum('paid_amount'),2,'.','');
                $bank->due_amount = number_format($bank->payable_amount - $bank->paid_amount,2,'.','');
                $bank->rows = collect($bank->files)->sum('rows');
                return $bank->due_amount > 0 ? $bank : null;
            })->filter()->values();
            $unit->lc_value = number_format(collect($unit->banks)->sum('lc_value'),2,'.','');
            $unit->payable_amount = number_format(collect($unit->banks)->sum('payable_amount'),2,'.','');
            $unit->paid_amount = number_format(collect($unit->banks)->sum('paid_amount'),2,'.','');
            $unit->due_amount = number_format($unit->payable_amount - $unit->paid_amount,2,'.','');
            return $unit->due_amount > 0 ? $unit : null;
        })->filter()->values();
        $data['bank_acceptances'] = $bank_acceptances;
        $data['lc_value'] = number_format(collect($bank_acceptances)->sum('lc_value'),2,'.','');
        $data['payable_amount'] = number_format(collect($bank_acceptances)->sum('payable_amount'),2,'.','');
        $data['paid_amount'] = number_format(collect($bank_acceptances)->sum('paid_amount'),2,'.','');
        $data['due_amount'] = number_format(($data['payable_amount'] - $data['paid_amount']),2,'.','');
        $data['month'] = isset($input['month']) ? $input['month'] : date('M-Y');
        $data['run_time'] = date('l, F d Y').' '.date('h:i A');
        return $data;
    }

    public function import_payment_history($input)
    {

        $start = isset($input['from_date']) ? $input['from_date'] : '';
        $end   = isset($input['to_date']) ? $input['to_date'] : '';
        $unit_ids = isset($input['units']) ? $input['units'] : [];
        $supplier_ids = isset($input['suppliers']) ? $input['suppliers'] : [];
        $file_ids = isset($input['file_id']) ? $input['file_id'] : [];
        $bank_ids = isset($input['bank_id']) ? $input['bank_id'] : [];

        $imports = DB::table('mbmcomm.import_master as im')
            ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
            ->leftJoin('cm_file as f','btb.file_id','f.id')
            ->leftJoin('hr_unit as u','f.hr_unit','u.hr_unit_id')
            ->leftJoin('bank as b','btb.bank_id','b.id')
            ->leftJoin('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
            ->leftJoin('mbmcomm.cm_bank_acceptance_imp as ba','im.cm_bank_acpt_id','ba.id')
            ->leftJoin('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
            ->leftJoin('currencies as c','ba.currency_id','=','c.id')
            ->select('im.id','f.file_no as fno','u.hr_unit_short_name','btb.lc_number as ilc_nbr',
            "b.short_code as bnk",
            'btb.mr_cat_id',
            DB::raw('null as cod'),'s.sup_name as supp_name','s.sup_code as supplier',
            DB::raw("(CASE WHEN btb.lc_status = 'Local' THEN 'L' ELSE 'F' END) as fol"),
            'l.lc_type_name as lc_type',DB::raw("'U' as pay_trm"),DB::raw("CASE WHEN btb.interest_type = '1' THEN 'Y' ELSE 'N' END AS interest"),
            'im.transp_doc_no1 as tdno1','im.transp_doc_date as tdd',DB::raw("REPLACE(FORMAT(im.pkg_value,2),',','') as value"),
            'ba.acceptance_date as acpdt',DB::raw("REPLACE(FORMAT(IFNULL(ba.dad_amount,0),2),',','') as amt_pd"),
            'ba.dad_date as pmtdt',
            'ba.supplier_due_date as duedt',DB::raw("'MCN' as xx"),
            // DB::raw("(CASE WHEN btb.mr_cat_id = '1' THEN 'FAB' WHEN btb.mr_cat_id = '2' THEN 'ACC' btb.mr_cat_id = '1,2' THEN 'FAB_ACC' ELSE 'ACC' END) as xx1"),
            'c.currency_name as currency',DB::raw("IFNULL(ba.interest_amount,0) as dpi"),DB::raw("IFNULL(ba.exchange_rate,0) as exrate"),
            DB::raw("null as mother_vasail_name"),DB::raw("null as voice_number"),DB::raw("'TRUCK' as vsl_m"),'im.cm_bank_acpt_id'
            )
            ->where([['im.bank_acceptance_status','1']])
            ->when($start && $end,function($q) use ($start,$end){
                $q->whereBetween('ba.dad_date',[$start,$end]);
            })
            ->when(count($unit_ids) > 0,function($q) use ($unit_ids){
                $q->whereIn('f.hr_unit',$unit_ids);
            })
            ->when(count($supplier_ids) > 0,function($q) use ($supplier_ids){
                $q->whereIn('btb.mr_supplier_id',$supplier_ids);
            })
            ->when(count($file_ids) > 0,function($q) use ($file_ids){
                $q->whereIn('btb.file_id',$file_ids);
            })
            ->when(count($bank_ids) > 0,function($q) use ($bank_ids){
                $q->whereIn('btb.bank_id',$bank_ids);
            })

            ->get();

        collect($imports)->map(function($q){
            if($q->mr_cat_id == '1')
            {
                $q->item = 'FAB';
                $q->xx1 = 'FAB';
            }elseif ($q->mr_cat_id == '2') {
                $q->item = 'ACC';
                $q->xx1 = 'ACC';
            }elseif ($q->mr_cat_id == '2,3') {
                $q->item = 'ACC';
                $q->xx1 = 'ACC';
            }else{
                $q->item = 'FAB_ACC';
                $q->xx1 = 'FAB_ACC';
            }
            return $q;
        });
        $imports = collect($imports)->groupBy('cm_bank_acpt_id')->map(function($q){
            $data = collect($q)->sortByDesc('tdd')->first();
            $data->tdno1 = implode(', ',collect($q)->pluck('tdno1')->all());
            $data->value = number_format(collect($q)->sum('value'),2,'.','');
            return $data;
        })->where('amt_pd','>',0);
        $imports_tt = DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
        ->leftJoin('cm_file as f','btb.file_id','f.id')
        ->leftJoin('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->leftJoin('bank as b','btb.bank_id','b.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
        ->leftJoin('mbmcomm.cm_erq as ba','btb.id','ba.btb_master_id')
        ->leftJoin('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
        // ->leftJoin('currencies as c','ba.currency_id','=','c.id')
        ->select('im.id','f.file_no as fno','u.hr_unit_short_name','btb.lc_number as ilc_nbr',
        "b.short_code as bnk",
        'btb.mr_cat_id',
        DB::raw('null as cod'),'s.sup_name as supp_name','s.sup_code as supplier',
        DB::raw("(CASE WHEN btb.lc_status = 'Local' THEN 'L' ELSE 'F' END) as fol"),
        'l.lc_type_name as lc_type',DB::raw("'U' as pay_trm"),DB::raw("CASE WHEN btb.interest_type = '1' THEN 'Y' ELSE 'N' END AS interest"),
        'im.transp_doc_no1 as tdno1','im.transp_doc_date as tdd',DB::raw("REPLACE(FORMAT(im.pkg_value,2),',','') as value"),
        'ba.transaction_date as acpdt',DB::raw("REPLACE(FORMAT(IFNULL(ba.grand_total,0),2),',','') as amt_pd"),
        'ba.transaction_date as pmtdt',
        'ba.transaction_date as duedt',DB::raw("'MCN' as xx"),
        // DB::raw("(CASE WHEN btb.mr_cat_id = '1' THEN 'FAB' WHEN btb.mr_cat_id = '2' THEN 'ACC' btb.mr_cat_id = '1,2' THEN 'FAB_ACC' ELSE 'ACC' END) as xx1"),
        'btb.lc_currency as currency',DB::raw("IFNULL(ba.bank_charge,0) as dpi"),DB::raw("0 as exrate"),
        DB::raw("null as mother_vasail_name"),DB::raw("null as voice_number"),DB::raw("'TRUCK' as vsl_m"),'ba.id as cm_bank_acpt_id'
        )
        ->where([['btb.erq_status','1']])
        ->when($start && $end,function($q) use ($start,$end){
            $q->whereBetween('ba.transaction_date',[$start,$end]);
        })
        ->when(count($unit_ids) > 0,function($q) use ($unit_ids){
            $q->whereIn('f.hr_unit',$unit_ids);
        })
        ->when(count($supplier_ids) > 0,function($q) use ($supplier_ids){
            $q->whereIn('btb.mr_supplier_id',$supplier_ids);
        })
        ->when(count($file_ids) > 0,function($q) use ($file_ids){
            $q->whereIn('btb.file_id',$file_ids);
        })
        ->when(count($bank_ids) > 0,function($q) use ($bank_ids){
            $q->whereIn('btb.bank_id',$bank_ids);
        })
        ->get();
        collect($imports_tt)->map(function($q){
            if($q->mr_cat_id == '1')
            {
                $q->item = 'FAB';
                $q->xx1 = 'FAB';
            }elseif ($q->mr_cat_id == '2') {
                $q->item = 'ACC';
                $q->xx1 = 'ACC';
            }elseif ($q->mr_cat_id == '2,3') {
                $q->item = 'ACC';
                $q->xx1 = 'ACC';
            }else{
                $q->item = 'FAB_ACC';
                $q->xx1 = 'FAB_ACC';
            }
            return $q;
        })->where('amt_pd','>',0);

        $data['imports'] = collect($imports)->merge($imports_tt)->where('amt_pd','>',0)->values()->sortBy('pmtdt');
        $data['date_range'] = $start && $end ? date('d-M-y',strtotime($start)).' To '.date('d-M-y',strtotime($end)) : '';
        $data['run_time'] = date('l, F d Y').' '.date('h:i A');
        return $data;
    }

    public function monthly_receivable_monitoring_report($input)
    {
        $start = isset($input['month']) ? date('Y-m-d',strtotime($input['month'])) : date('Y-m-01');
        $end   = isset($input['month']) ? date("Y-m-t", strtotime($input['month'])) : date('Y-m-t');
        $unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        $unit_name = isset($input['unit_id']) ? unit_by_id()[$input['unit_id']]['hr_unit_short_name'] : null;
        if($unit_name == 'CEIL')
        {
            $unit_name = 'CEG';
        }
        $buyer_ids = isset($input['buyers']) ? $input['buyers'] : [];

        if(count($buyer_ids) > 0)
        {
            $buyer_names = DB::table('mr_buyer')->whereIn('b_id',$buyer_ids)->select(DB::raw("(CASE WHEN b_shortname = 'LEVIS' THEN 'LVI'
            WHEN b_shortname = 'H&M' THEN 'HNM'
            WHEN b_shortname = 'G-STAR' THEN 'GST'
            WHEN b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN b_shortname = 'SANMAR' THEN 'SMR'
            WHEN b_shortname = 'JAAGO' THEN 'JGO'
            WHEN b_shortname = 'Next' THEN 'NXT'
             ELSE b_shortname END) as b_shortname"))->pluck('b_shortname')->toArray();
        }else{
            $buyer_names = [];
        }
        $oracleDB = oracle_db();
        $oracle_not_received_yet = $oracleDB->table('EXPORT123_ERP_INT')
            ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
            ->select('EXPORT123_ERP_INT.fno',
            DB::raw("CASE WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN 'CEIL' ELSE EXPORT123_ERP_INT.unit END as unit_name"),
            DB::raw("CASE
            WHEN EXPORT123_ERP_INT.unit = 'MBM' THEN '1'
            WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN '2'
            WHEN EXPORT123_ERP_INT.unit = 'CEIL' THEN '2'
            WHEN EXPORT123_ERP_INT.unit = 'AQL' THEN '3'
            WHEN EXPORT123_ERP_INT.unit = 'CEW' THEN '4'
            WHEN EXPORT123_ERP_INT.unit = 'FCL' THEN '5'
            WHEN EXPORT123_ERP_INT.unit = 'GSL' THEN '6'
            ELSE '7' END as sorting"),
            'EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
            'EXPORT123_ERP_INT.vsl_sail','EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invdt','EXPORT123_ERP_INT.invno',DB::raw("'2' as status"),
            DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
            OR EXPORT123_ERP_INT.dest = 'BRAZIL'
            OR EXPORT123_ERP_INT.dest = 'EGYPT'
            OR EXPORT123_ERP_INT.dest = 'LEBANON'
            OR EXPORT123_ERP_INT.dest = 'MONACO'
            OR EXPORT123_ERP_INT.dest = 'CHINA'
            OR EXPORT123_ERP_INT.dest = 'ALGERIA'
            OR EXPORT123_ERP_INT.dest = 'UAE'
            OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
            OR EXPORT123_ERP_INT.dest = 'GUAM'
            OR EXPORT123_ERP_INT.dest = 'LYBIA'
            OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
            OR EXPORT123_ERP_INT.dest = 'VIETNAM'
            OR EXPORT123_ERP_INT.dest = 'QATAR'
            OR EXPORT123_ERP_INT.dest = 'IRAQ'
            ) THEN to_char(EXPORT123_ERP_INT.vsl_sail + 90,'yyyy-mm-dd')
            WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
            OR EXPORT123_ERP_INT.dest = 'TAIWAN'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
            OR EXPORT123_ERP_INT.dest = 'SERBIA'
            OR EXPORT123_ERP_INT.dest = 'PERU'
            OR EXPORT123_ERP_INT.dest = 'KOREA'
            OR EXPORT123_ERP_INT.dest = 'CANADA'
            ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.vsl_sail + 63),'yyyy-mm-dd')
            ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_dt"),
            DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                OR EXPORT123_ERP_INT.dest = 'INDIA'
                OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                OR EXPORT123_ERP_INT.dest = 'EGYPT'
                OR EXPORT123_ERP_INT.dest = 'LEBANON'
                OR EXPORT123_ERP_INT.dest = 'MONACO'
                OR EXPORT123_ERP_INT.dest = 'CHINA'
                OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                OR EXPORT123_ERP_INT.dest = 'UAE'
                OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                OR EXPORT123_ERP_INT.dest = 'GUAM'
                OR EXPORT123_ERP_INT.dest = 'LYBIA'
                OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                OR EXPORT123_ERP_INT.dest = 'QATAR'
                OR EXPORT123_ERP_INT.dest = 'IRAQ'
                ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                OR EXPORT123_ERP_INT.dest = 'INDIA'
                OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                OR EXPORT123_ERP_INT.dest = 'SERBIA'
                OR EXPORT123_ERP_INT.dest = 'PERU'
                OR EXPORT123_ERP_INT.dest = 'KOREA'
                OR EXPORT123_ERP_INT.dest = 'CANADA'
                ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as exp_fty_date"),
            DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt")
            )
            ->whereNotIn('EXPORT123_ERP_INT.byr',['DBN'])
            ->whereNotNull('EXPORT123_ERP_INT.vsl_sail')
            ->whereNull('EXPORT123_ERP_INT.rdt')
            ->when($unit_name != '',function($q) use ($unit_name){
                $q->where('EXPORT123_ERP_INT.unit',$unit_name);
            })
            ->when(count($buyer_names),function($q) use ($buyer_names){
                $q->where('EXPORT123_ERP_INT.byr',$buyer_names);
            })
            ->whereRaw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
            OR EXPORT123_ERP_INT.dest = 'BRAZIL'
            OR EXPORT123_ERP_INT.dest = 'EGYPT'
            OR EXPORT123_ERP_INT.dest = 'LEBANON'
            OR EXPORT123_ERP_INT.dest = 'MONACO'
            OR EXPORT123_ERP_INT.dest = 'CHINA'
            OR EXPORT123_ERP_INT.dest = 'ALGERIA'
            OR EXPORT123_ERP_INT.dest = 'UAE'
            OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
            OR EXPORT123_ERP_INT.dest = 'GUAM'
            OR EXPORT123_ERP_INT.dest = 'LYBIA'
            OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
            OR EXPORT123_ERP_INT.dest = 'VIETNAM'
            OR EXPORT123_ERP_INT.dest = 'QATAR'
            OR EXPORT123_ERP_INT.dest = 'IRAQ'
            ) THEN to_char(EXPORT123_ERP_INT.vsl_sail + 90,'yyyy-mm-dd')
            WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
            OR EXPORT123_ERP_INT.dest = 'TAIWAN'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
            OR EXPORT123_ERP_INT.dest = 'SERBIA'
            OR EXPORT123_ERP_INT.dest = 'PERU'
            OR EXPORT123_ERP_INT.dest = 'KOREA'
            OR EXPORT123_ERP_INT.dest = 'CANADA'
            ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.vsl_sail + 63),'yyyy-mm-dd')
            ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",['2022-01-01',date('Y-m-d',strtotime('-1 day', strtotime($start)))])
            ->get();

        $erp_not_received_yet = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
            ->leftJoin('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name',
            DB::raw("CASE
            WHEN h.hr_unit_short_name = 'MBM' THEN '1'
            WHEN h.hr_unit_short_name = 'CEG' THEN '2'
            WHEN h.hr_unit_short_name = 'CEIL' THEN '2'
            WHEN h.hr_unit_short_name = 'AQL' THEN '3'
            WHEN h.hr_unit_short_name = 'CEW' THEN '4'
            WHEN h.hr_unit_short_name = 'FCL' THEN '5'
            WHEN h.hr_unit_short_name = 'GSL' THEN '6'
            ELSE '7' END as sorting"),
            'e.invoice_no as invno','e.invoice_date as invdt',DB::raw("'2' as status"),
            DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
            DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN mr_buyer.b_shortname = 'H&M' THEN 'HNM'
            WHEN mr_buyer.b_shortname = 'G-STAR' THEN 'GST'
            WHEN mr_buyer.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN mr_buyer.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN mr_buyer.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN mr_buyer.b_shortname = 'Next' THEN 'NXT'
             ELSE mr_buyer.b_shortname END) as byr"),
             DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
            DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
            'e.ex_factory_date as ex_fty',
            'e.vessel_sail as vsl_sail','e.vessel_sail as exp_vsl_sail_date',
            'e.bank_sub_date as bsd',
           'ba.rdt',
           'ba.rim_value as ram',
           DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
           OR des.cnt_name = 'India'
           OR des.cnt_name = 'Pakistan'
           OR des.cnt_name = 'Brazil'
           OR des.cnt_name = 'Egypt'
           OR des.cnt_name = 'Lebanon'
           OR des.cnt_name = 'Monaco'
           OR des.cnt_name = 'China'
           OR des.cnt_name = 'Algeria'
           OR des.cnt_name = 'United Arab Emirates'
           OR des.cnt_name = 'Saudi Arabia'
           OR des.cnt_name = 'Guam'
           OR des.cnt_name = 'Libya'
           OR des.cnt_name = 'Singapore'
           OR des.cnt_name = 'Vietnam'
           OR des.cnt_name = 'Qatar'
           OR des.cnt_name = 'Iraq'
           ) THEN DATE_ADD(e.vessel_sail,INTERVAL 90 DAY)
           WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
           OR des.cnt_name = 'Taiwan'
           OR des.cnt_name = 'India'
           OR des.cnt_name = 'Philippines'
           OR des.cnt_name = 'Serbia'
           OR des.cnt_name = 'Peru'
           OR des.cnt_name = 'Korea'
           OR des.cnt_name = 'Canada'
           ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
           ELSE DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) END) as expected_dt"),
           DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
           OR des.cnt_name = 'India'
           OR des.cnt_name = 'Pakistan'
           OR des.cnt_name = 'Brazil'
           OR des.cnt_name = 'Egypt'
           OR des.cnt_name = 'Lebanon'
           OR des.cnt_name = 'Monaco'
           OR des.cnt_name = 'China'
           OR des.cnt_name = 'Algeria'
           OR des.cnt_name = 'United Arab Emirates'
           OR des.cnt_name = 'Saudi Arabia'
           OR des.cnt_name = 'Guam'
           OR des.cnt_name = 'Libya'
           OR des.cnt_name = 'Singapore'
           OR des.cnt_name = 'Vietnam'
           OR des.cnt_name = 'Qatar'
           OR des.cnt_name = 'Iraq'
           ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
           WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
           OR des.cnt_name = 'Taiwan'
           OR des.cnt_name = 'India'
           OR des.cnt_name = 'Philippines'
           OR des.cnt_name = 'Serbia'
           OR des.cnt_name = 'Peru'
           OR des.cnt_name = 'Korea'
           OR des.cnt_name = 'Canada'
           ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
           ELSE DATE_ADD(e.ex_factory_date, INTERVAL 10 DAY) END) as exp_fty_date")
            )
            ->whereNotNull('e.vessel_sail')
            ->whereNotNull('e.ex_factory_date')
            ->whereIn('e.lc_type',[1,2])
            ->where('e.dad_status',2)
            ->when($unit_id != '',function($q) use ($unit_id){
                $q->where('f.hr_unit',$unit_id);
            })
            ->when(count($buyer_ids),function($q) use ($buyer_ids){
                $q->where('e.buyer_id',$buyer_ids);
            })
            ->whereRaw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq'
            ) THEN DATE_ADD(e.vessel_sail,INTERVAL 90 DAY)
            WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
            ELSE DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) END) < ?",[$start])
            ->orderBy('e.id','asc')
            ->get();
        $not_received_yet = collect($oracle_not_received_yet)->merge($erp_not_received_yet);

        $oracle_receivable = $oracleDB->table('EXPORT123_ERP_INT')
            ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
            ->select('EXPORT123_ERP_INT.fno',DB::raw("CASE WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN 'CEIL' ELSE EXPORT123_ERP_INT.unit END as unit_name"),
            DB::raw("CASE
                WHEN EXPORT123_ERP_INT.unit = 'MBM' THEN '1'
                WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN '2'
                WHEN EXPORT123_ERP_INT.unit = 'CEIL' THEN '2'
                WHEN EXPORT123_ERP_INT.unit = 'AQL' THEN '3'
                WHEN EXPORT123_ERP_INT.unit = 'CEW' THEN '4'
                WHEN EXPORT123_ERP_INT.unit = 'FCL' THEN '5'
                WHEN EXPORT123_ERP_INT.unit = 'GSL' THEN '6'
                ELSE '7' END as sorting"),
            'EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
            'EXPORT123_ERP_INT.vsl_sail','EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invdt','EXPORT123_ERP_INT.invno',DB::raw("'1' as status"),
            DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
            OR EXPORT123_ERP_INT.dest = 'BRAZIL'
            OR EXPORT123_ERP_INT.dest = 'EGYPT'
            OR EXPORT123_ERP_INT.dest = 'LEBANON'
            OR EXPORT123_ERP_INT.dest = 'MONACO'
            OR EXPORT123_ERP_INT.dest = 'CHINA'
            OR EXPORT123_ERP_INT.dest = 'ALGERIA'
            OR EXPORT123_ERP_INT.dest = 'UAE'
            OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
            OR EXPORT123_ERP_INT.dest = 'GUAM'
            OR EXPORT123_ERP_INT.dest = 'LYBIA'
            OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
            OR EXPORT123_ERP_INT.dest = 'VIETNAM'
            OR EXPORT123_ERP_INT.dest = 'QATAR'
            OR EXPORT123_ERP_INT.dest = 'IRAQ'
            ) THEN to_char(EXPORT123_ERP_INT.vsl_sail + 90,'yyyy-mm-dd')
            WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
            OR EXPORT123_ERP_INT.dest = 'TAIWAN'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
            OR EXPORT123_ERP_INT.dest = 'SERBIA'
            OR EXPORT123_ERP_INT.dest = 'PERU'
            OR EXPORT123_ERP_INT.dest = 'KOREA'
            OR EXPORT123_ERP_INT.dest = 'CANADA'
            ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.vsl_sail + 63),'yyyy-mm-dd')
            ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_dt"),
            DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                OR EXPORT123_ERP_INT.dest = 'INDIA'
                OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                OR EXPORT123_ERP_INT.dest = 'EGYPT'
                OR EXPORT123_ERP_INT.dest = 'LEBANON'
                OR EXPORT123_ERP_INT.dest = 'MONACO'
                OR EXPORT123_ERP_INT.dest = 'CHINA'
                OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                OR EXPORT123_ERP_INT.dest = 'UAE'
                OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                OR EXPORT123_ERP_INT.dest = 'GUAM'
                OR EXPORT123_ERP_INT.dest = 'LYBIA'
                OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                OR EXPORT123_ERP_INT.dest = 'QATAR'
                OR EXPORT123_ERP_INT.dest = 'IRAQ'
                ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                OR EXPORT123_ERP_INT.dest = 'INDIA'
                OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                OR EXPORT123_ERP_INT.dest = 'SERBIA'
                OR EXPORT123_ERP_INT.dest = 'PERU'
                OR EXPORT123_ERP_INT.dest = 'KOREA'
                OR EXPORT123_ERP_INT.dest = 'CANADA'
                ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as exp_fty_date"),
            DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt")
            )
            ->whereNotNull('EXPORT123_ERP_INT.vsl_sail')
            ->whereNull('EXPORT123_ERP_INT.rdt')
            ->when($unit_name != '',function($q) use ($unit_name){
                $q->where('EXPORT123_ERP_INT.unit',$unit_name);
            })
            ->when(count($buyer_names),function($q) use ($buyer_names){
                $q->where('EXPORT123_ERP_INT.byr',$buyer_names);
            })
            ->whereRaw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
            OR EXPORT123_ERP_INT.dest = 'BRAZIL'
            OR EXPORT123_ERP_INT.dest = 'EGYPT'
            OR EXPORT123_ERP_INT.dest = 'LEBANON'
            OR EXPORT123_ERP_INT.dest = 'MONACO'
            OR EXPORT123_ERP_INT.dest = 'CHINA'
            OR EXPORT123_ERP_INT.dest = 'ALGERIA'
            OR EXPORT123_ERP_INT.dest = 'UAE'
            OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
            OR EXPORT123_ERP_INT.dest = 'GUAM'
            OR EXPORT123_ERP_INT.dest = 'LYBIA'
            OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
            OR EXPORT123_ERP_INT.dest = 'VIETNAM'
            OR EXPORT123_ERP_INT.dest = 'QATAR'
            OR EXPORT123_ERP_INT.dest = 'IRAQ'
            ) THEN to_char(EXPORT123_ERP_INT.vsl_sail + 90,'yyyy-mm-dd')
            WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
            OR EXPORT123_ERP_INT.dest = 'TAIWAN'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
            OR EXPORT123_ERP_INT.dest = 'SERBIA'
            OR EXPORT123_ERP_INT.dest = 'PERU'
            OR EXPORT123_ERP_INT.dest = 'KOREA'
            OR EXPORT123_ERP_INT.dest = 'CANADA'
            ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.vsl_sail + 63),'yyyy-mm-dd')
            ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",[$start,$end])
            ->get();

        $erp_receivable = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
                ->leftJoin('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name',
                DB::raw("CASE
                WHEN h.hr_unit_short_name = 'MBM' THEN '1'
                WHEN h.hr_unit_short_name = 'CEG' THEN '2'
                WHEN h.hr_unit_short_name = 'CEIL' THEN '2'
                WHEN h.hr_unit_short_name = 'AQL' THEN '3'
                WHEN h.hr_unit_short_name = 'CEW' THEN '4'
                WHEN h.hr_unit_short_name = 'FCL' THEN '5'
                WHEN h.hr_unit_short_name = 'GSL' THEN '6'
                ELSE '7' END as sorting"),
                'e.invoice_no as invno','e.invoice_date as invdt',DB::raw("'1' as status"),
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' THEN 'LVI'
                WHEN mr_buyer.b_shortname = 'H&M' THEN 'HNM'
                WHEN mr_buyer.b_shortname = 'G-STAR' THEN 'GST'
                WHEN mr_buyer.b_shortname = 'TOPTEN' THEN 'TEN'
                WHEN mr_buyer.b_shortname = 'SANMAR' THEN 'SMR'
                WHEN mr_buyer.b_shortname = 'JAAGO' THEN 'JGO'
                WHEN mr_buyer.b_shortname = 'Next' THEN 'NXT'
                ELSE mr_buyer.b_shortname END) as byr"),
                DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                // 'e.ex_factory_date as exp_fty_date',
                'e.vessel_sail as vsl_sail','e.vessel_sail as exp_vsl_sail_date',
                'e.bank_sub_date as bsd',
            'ba.rdt',

            'ba.rim_value as ram',
            DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq'
            ) THEN DATE_ADD(e.vessel_sail,INTERVAL 90 DAY)
            WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
            ELSE DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) END) as expected_dt"),
            DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq'
            ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
            WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
            ELSE DATE_ADD(e.ex_factory_date, INTERVAL 10 DAY) END) as exp_fty_date")
                )
                ->whereNotNull('e.vessel_sail')
                ->whereNotNull('e.ex_factory_date')
                ->where('e.dad_status',2)
                ->whereIn('e.lc_type',[1,2])
                ->when($unit_id != '',function($q) use ($unit_id){
                    $q->where('f.hr_unit',$unit_id);
                })
                ->when(count($buyer_ids),function($q) use ($buyer_ids){
                    $q->where('e.buyer_id',$buyer_ids);
                })
                // ->whereBetween('e.vessel_sail',[$start,$end])
                ->whereRaw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq'
                ) THEN DATE_ADD(e.vessel_sail,INTERVAL 90 DAY)
                WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) END) BETWEEN ? AND ?",[$start,$end])
            ->orderBy('e.id','asc')
            ->get();
        $receiveable = collect($oracle_receivable)->merge($erp_receivable);


        $oracle_expected = $oracleDB->table('EXPORT123_ERP_INT')
            ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
            ->select('EXPORT123_ERP_INT.fno',DB::raw("CASE WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN 'CEIL' ELSE EXPORT123_ERP_INT.unit END as unit_name"),
            DB::raw("CASE
                WHEN EXPORT123_ERP_INT.unit = 'MBM' THEN '1'
                WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN '2'
                WHEN EXPORT123_ERP_INT.unit = 'CEIL' THEN '2'
                WHEN EXPORT123_ERP_INT.unit = 'AQL' THEN '3'
                WHEN EXPORT123_ERP_INT.unit = 'CEW' THEN '4'
                WHEN EXPORT123_ERP_INT.unit = 'FCL' THEN '5'
                WHEN EXPORT123_ERP_INT.unit = 'GSL' THEN '6'
                ELSE '7' END as sorting"),DB::raw("'3' as status"),
            'EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.dest','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
            'EXPORT123_ERP_INT.vsl_sail','EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invdt','EXPORT123_ERP_INT.invno',
            DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') as exp_vsl_sail_date"),
            DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
            OR EXPORT123_ERP_INT.dest = 'BRAZIL'
            OR EXPORT123_ERP_INT.dest = 'EGYPT'
            OR EXPORT123_ERP_INT.dest = 'LEBANON'
            OR EXPORT123_ERP_INT.dest = 'MONACO'
            OR EXPORT123_ERP_INT.dest = 'CHINA'
            OR EXPORT123_ERP_INT.dest = 'ALGERIA'
            OR EXPORT123_ERP_INT.dest = 'UAE'
            OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
            OR EXPORT123_ERP_INT.dest = 'GUAM'
            OR EXPORT123_ERP_INT.dest = 'LYBIA'
            OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
            OR EXPORT123_ERP_INT.dest = 'VIETNAM'
            OR EXPORT123_ERP_INT.dest = 'QATAR'
            OR EXPORT123_ERP_INT.dest = 'IRAQ'
            ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
            WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
            OR EXPORT123_ERP_INT.dest = 'TAIWAN'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
            OR EXPORT123_ERP_INT.dest = 'SERBIA'
            OR EXPORT123_ERP_INT.dest = 'PERU'
            OR EXPORT123_ERP_INT.dest = 'KOREA'
            OR EXPORT123_ERP_INT.dest = 'CANADA'
            ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
            ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_dt"),
            DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt")
            )
            ->whereNotNull('EXPORT123_ERP_INT.ex_fty')
            ->whereNotNull('EXPORT123_ERP_INT.invdt')
            ->whereNull('EXPORT123_ERP_INT.vsl_sail')
            ->whereRaw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
            OR EXPORT123_ERP_INT.dest = 'BRAZIL'
            OR EXPORT123_ERP_INT.dest = 'EGYPT'
            OR EXPORT123_ERP_INT.dest = 'LEBANON'
            OR EXPORT123_ERP_INT.dest = 'MONACO'
            OR EXPORT123_ERP_INT.dest = 'CHINA'
            OR EXPORT123_ERP_INT.dest = 'ALGERIA'
            OR EXPORT123_ERP_INT.dest = 'UAE'
            OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
            OR EXPORT123_ERP_INT.dest = 'GUAM'
            OR EXPORT123_ERP_INT.dest = 'LYBIA'
            OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
            OR EXPORT123_ERP_INT.dest = 'VIETNAM'
            OR EXPORT123_ERP_INT.dest = 'QATAR'
            OR EXPORT123_ERP_INT.dest = 'IRAQ'
            ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
            WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
            OR EXPORT123_ERP_INT.dest = 'TAIWAN'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
            OR EXPORT123_ERP_INT.dest = 'SERBIA'
            OR EXPORT123_ERP_INT.dest = 'PERU'
            OR EXPORT123_ERP_INT.dest = 'KOREA'
            OR EXPORT123_ERP_INT.dest = 'CANADA'
            ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
            ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",[$start,$end])
            ->get();

        $erp_expected_exports = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
            ->leftJoin('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name',
            DB::raw("CASE
            WHEN h.hr_unit_short_name = 'MBM' THEN '1'
            WHEN h.hr_unit_short_name = 'CEG' THEN '2'
            WHEN h.hr_unit_short_name = 'CEIL' THEN '2'
            WHEN h.hr_unit_short_name = 'AQL' THEN '3'
            WHEN h.hr_unit_short_name = 'CEW' THEN '4'
            WHEN h.hr_unit_short_name = 'FCL' THEN '5'
            WHEN h.hr_unit_short_name = 'GSL' THEN '6'
            ELSE '7' END as sorting"),DB::raw("'3' as status"),
            'e.invoice_no as invno','e.invoice_date as invdt',
            DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
            DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN mr_buyer.b_shortname = 'H&M' THEN 'HNM'
            WHEN mr_buyer.b_shortname = 'G-STAR' THEN 'GST'
            WHEN mr_buyer.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN mr_buyer.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN mr_buyer.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN mr_buyer.b_shortname = 'Next' THEN 'NXT'
                ELSE mr_buyer.b_shortname END) as byr"),
            DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
            DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
            'e.ex_factory_date as ex_fty',
            'e.ex_factory_date as exp_fty_date',
            'e.vessel_sail as vsl_sail',
            DB::raw("DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) as exp_vsl_sail_date"),
            'e.bank_sub_date as bsd',
            'ba.rdt',
            'ba.rim_value as ram',
            DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq'
            ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
            WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
            ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mr_buyer.ageing) DAY) END) as expected_dt")
                )
                ->whereNotNull('e.ex_factory_date')
                ->whereNotNull('e.invoice_date')
                ->whereNull('e.vessel_sail')
                ->whereIn('e.lc_type',[1,2])
                ->whereRaw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq'
                ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
                WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mr_buyer.ageing) DAY) END) BETWEEN ? AND ?",[$start,$end])
                ->orderBy('e.id','asc')
                ->get();
        $expected = collect($oracle_expected)->merge($erp_expected_exports);


        $oracle_received = $oracleDB->table('EXPORT123_ERP_INT')
            ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
            ->select('EXPORT123_ERP_INT.fno',DB::raw("CASE WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN 'CEIL' ELSE EXPORT123_ERP_INT.unit END as unit_name"),
            DB::raw("CASE
                WHEN EXPORT123_ERP_INT.unit = 'MBM' THEN '1'
                WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN '2'
                WHEN EXPORT123_ERP_INT.unit = 'CEIL' THEN '2'
                WHEN EXPORT123_ERP_INT.unit = 'AQL' THEN '3'
                WHEN EXPORT123_ERP_INT.unit = 'CEW' THEN '4'
                WHEN EXPORT123_ERP_INT.unit = 'FCL' THEN '5'
                WHEN EXPORT123_ERP_INT.unit = 'GSL' THEN '6'
                ELSE '7' END as sorting"),
            'EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
            'EXPORT123_ERP_INT.vsl_sail','EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invdt',
            'EXPORT123_ERP_INT.invno',DB::raw("'4' as status"),
            DB::raw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') AS expected_dt"),
            DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') as exp_vsl_sail_date"),
            DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
            OR EXPORT123_ERP_INT.dest = 'BRAZIL'
            OR EXPORT123_ERP_INT.dest = 'EGYPT'
            OR EXPORT123_ERP_INT.dest = 'LEBANON'
            OR EXPORT123_ERP_INT.dest = 'MONACO'
            OR EXPORT123_ERP_INT.dest = 'CHINA'
            OR EXPORT123_ERP_INT.dest = 'ALGERIA'
            OR EXPORT123_ERP_INT.dest = 'UAE'
            OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
            OR EXPORT123_ERP_INT.dest = 'GUAM'
            OR EXPORT123_ERP_INT.dest = 'LYBIA'
            OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
            OR EXPORT123_ERP_INT.dest = 'VIETNAM'
            OR EXPORT123_ERP_INT.dest = 'QATAR'
            OR EXPORT123_ERP_INT.dest = 'IRAQ'
            ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
            WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
            OR EXPORT123_ERP_INT.dest = 'TAIWAN'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
            OR EXPORT123_ERP_INT.dest = 'SERBIA'
            OR EXPORT123_ERP_INT.dest = 'PERU'
            OR EXPORT123_ERP_INT.dest = 'KOREA'
            OR EXPORT123_ERP_INT.dest = 'CANADA'
            ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
            ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as exp_fty_date"),
            DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt")
            )
            ->whereNotNull('EXPORT123_ERP_INT.vsl_sail')
            ->whereNotNull('EXPORT123_ERP_INT.rdt')
            ->when($unit_name != '',function($q) use ($unit_name){
                $q->where('EXPORT123_ERP_INT.unit',$unit_name);
            })
            ->when(count($buyer_names),function($q) use ($buyer_names){
                $q->where('EXPORT123_ERP_INT.byr',$buyer_names);
            })
            ->whereRaw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') BETWEEN ? AND ?",[$start,$end])
            ->get();

        $erp_received = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
            ->leftJoin('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
            ->join('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name',
            DB::raw("CASE
            WHEN h.hr_unit_short_name = 'MBM' THEN '1'
            WHEN h.hr_unit_short_name = 'CEG' THEN '2'
            WHEN h.hr_unit_short_name = 'CEIL' THEN '2'
            WHEN h.hr_unit_short_name = 'AQL' THEN '3'
            WHEN h.hr_unit_short_name = 'CEW' THEN '4'
            WHEN h.hr_unit_short_name = 'FCL' THEN '5'
            WHEN h.hr_unit_short_name = 'GSL' THEN '6'
            ELSE '7' END as sorting"),DB::raw("'4' as status"),
            'e.invoice_no as invno','e.invoice_date as invdt',
            DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
            DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN mr_buyer.b_shortname = 'H&M' THEN 'HNM'
            WHEN mr_buyer.b_shortname = 'G-STAR' THEN 'GST'
            WHEN mr_buyer.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN mr_buyer.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN mr_buyer.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN mr_buyer.b_shortname = 'Next' THEN 'NXT'
            ELSE mr_buyer.b_shortname END) as byr"),
            DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
            DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
            'e.ex_factory_date as ex_fty',
            // 'e.ex_factory_date as exp_fty_date',
            'e.vessel_sail as vsl_sail',
            DB::raw("DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) as exp_vsl_sail_date"),
            'e.bank_sub_date as bsd',
            'ba.rdt','ba.rdt as expected_dt',
            'ba.rim_value as ram',
            DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq'
            ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
            WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
            ELSE DATE_ADD(e.ex_factory_date, INTERVAL 10 DAY) END) as exp_fty_date"),
            )
            ->whereNotNull('ba.rdt')
            ->whereIn('e.lc_type',[1,2])
            ->whereBetween('ba.rdt',[$start,$end])
            ->when($unit_id != '',function($q) use ($unit_id){
                $q->where('f.hr_unit',$unit_id);
            })
            ->when(count($buyer_ids),function($q) use ($buyer_ids){
                $q->where('e.buyer_id',$buyer_ids);
            })
            ->orderBy('e.id','asc')
            ->get();
        $received = collect($oracle_received)->merge($erp_received);

        $result = collect($not_received_yet)->merge($receiveable);
        $result = collect($result)->merge($expected);

        $result = collect($result)->merge($received)->sortBy('sorting')->groupBy('unit_name')->map(function($u,$unit_name){
            $unit = (object)[];
            $unit->name = $unit_name;
            $unit->banks = collect($u)->groupBy('bnk')->map(function($bn,$bank_name){
                $bank = (object)[];
                $bank->name   = $bank_name;
                $bank->buyers = collect($bn)->groupBy('byr')->map(function($b,$buyer_name){
                    $buyer       = (object)[];
                    $buyer->name = $buyer_name;
                    $buyer->files = collect($b)->groupBy('fno')->map(function($f,$file_no){
                        $file                     = (object)[];
                        $file->file_no            = $file_no;

                        $file->receivable         = number_format(collect($f)->where('status','1')->sum('value'),2,'.','');
                        $file->overdue            = number_format(collect($f)->where('status','2')->sum('value'),2,'.','');
                        $file->expected           = number_format(collect($f)->where('status','3')->sum('value'),2,'.','');
                        $file->total_receivable   = number_format(($file->receivable+$file->overdue+$file->expected),2,'.','');
                        $file->received           = number_format(collect($f)->where('status','4')->sum('ram'),2,'.','');
                        $file->total              = number_format(($file->total_receivable+$file->received),2,'.','');
                        return $file->total > 0 ? $file : null;
                    })->filter()->values();
                    $buyer->receivable                  = number_format(collect($buyer->files)->sum('receivable'),2,'.','');
                    $buyer->overdue                     = number_format(collect($buyer->files)->sum('overdue'),2,'.','');
                    $buyer->expected                    = number_format(collect($buyer->files)->sum('expected'),2,'.','');
                    $buyer->total_receivable            = number_format(collect($buyer->files)->sum('total_receivable'),2,'.','');
                    $buyer->received                    = number_format(collect($buyer->files)->sum('received'),2,'.','');
                    $buyer->total                       = number_format(collect($buyer->files)->sum('total'),2,'.','');
                    $buyer->rows = collect($buyer->files)->count();
                    return $buyer->total > 0 ? $buyer   : null;
                })->filter()->values();
                $bank->receivable                 = number_format(collect($bank->buyers)->sum('receivable'),2,'.','');
                $bank->overdue                    = number_format(collect($bank->buyers)->sum('overdue'),2,'.','');
                $bank->expected                   = number_format(collect($bank->buyers)->sum('expected'),2,'.','');
                $bank->total_receivable           = number_format(collect($bank->buyers)->sum('total_receivable'),2,'.','');
                $bank->received                   = number_format(collect($bank->buyers)->sum('received'),2,'.','');
                $bank->total                      = number_format(collect($bank->buyers)->sum('total'),2,'.','');
                $bank->rows                       = collect($bank->buyers)->sum('rows');
                return $bank->total > 0 ? $bank   : null;
            })->filter()->values();
            $unit->receivable                 = number_format(collect($unit->banks)->sum('receivable'),2,'.','');
            $unit->overdue                    = number_format(collect($unit->banks)->sum('overdue'),2,'.','');
            $unit->expected                   = number_format(collect($unit->banks)->sum('expected'),2,'.','');
            $unit->total_receivable           = number_format(collect($unit->banks)->sum('total_receivable'),2,'.','');
            $unit->received                   = number_format(collect($unit->banks)->sum('received'),2,'.','');
            $unit->total                      = number_format(collect($unit->banks)->sum('total'),2,'.','');
            return $unit->total > 0 ? $unit   : null;
        })->filter()->values();

        $data['master_data']        = $result;
        $data['receivable']         = number_format(collect($result)->sum('receivable'),2,'.','');
        $data['overdue']            = number_format(collect($result)->sum('overdue'),2,'.','');
        $data['expected']           = number_format(collect($result)->sum('expected'),2,'.','');
        $data['total_receivable']   = number_format(collect($result)->sum('total_receivable'),2,'.','');
        $data['received']           = number_format(collect($result)->sum('received'),2,'.','');
        $data['total']              = number_format(collect($result)->sum('total'),2,'.','');
        $data['month']              = isset($input['month']) ? $input['month'] : date('M-Y');
        $data['run_time']           = date('l, F d Y').' '.date('h:i A');

        // dd($data);
        return $data;
    }

    public function monthly_received_details_report(Request $request)
    {
        $oracleDB = oracle_db();
        $from_date = isset($request->month) ? date('Y-m-d',strtotime($request->month)) : date('Y-m-01');
        $to_date   = isset($request->month) ? date("Y-m-t", strtotime($request->month)) : date('Y-m-t');
        $unit = $request->unit;
        $bank = $request->bank;
        $buyer = $request->buyer;
        $file = $request->file;
        $report_type = $request->report_type;
        $show_type   = $request->show_type;

        $all_receivable_data = (object)[];

        if($report_type == 4)
        {
            $received_po = $oracleDB->table('EXPORT123_ERP_INT')
                ->leftJoin('EXPORT01B', function($q) {
                    $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                    ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                    ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                })
                ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                ->select('EXPORT123_ERP_INT.fno',DB::raw("CASE WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN 'CEIL' ELSE EXPORT123_ERP_INT.unit END as unit_name"),'EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.ram as value','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
                'EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invno','EXPORT01B.po_code',
                DB::raw("to_char(EXPORT123_ERP_INT.invdt,'yyyy-mm-dd') AS invdt"),
                DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
                DB::raw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') AS expected_dt"),
                DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt"),
                'EXPORT01B.exqty AS qty','EXPORT01B.upx',DB::raw("EXPORT01B.exqty * EXPORT01B.upx AS po_value"),'EXPORT01B.br4','EXPORT01B.febric_code','EXPORT01B.mbm_order'
                )
                ->whereNotNull('EXPORT123_ERP_INT.vsl_sail')
                ->whereNotNull('EXPORT123_ERP_INT.rdt')
                // ->whereRaw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') BETWEEN ? AND ?",[$from_date,$to_date])
                ->whereRaw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') BETWEEN ? AND ?",[$from_date,$to_date])
                ->get();

            $erp_rcvd_po = DB::table('mbmcomm.export_child_po_info as epo')
                ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
                ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
                ->leftJoin('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name','e.invoice_no as invno','e.invoice_date as invdt',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' THEN 'LVI'
                WHEN mr_buyer.b_shortname = 'H&M' THEN 'HNM'
                WHEN mr_buyer.b_shortname = 'G-STAR' THEN 'GST'
                WHEN mr_buyer.b_shortname = 'TOPTEN' THEN 'TEN'
                WHEN mr_buyer.b_shortname = 'SANMAR' THEN 'SMR'
                WHEN mr_buyer.b_shortname = 'JAAGO' THEN 'JGO'
                WHEN mr_buyer.b_shortname = 'Next' THEN 'NXT'
                ELSE mr_buyer.b_shortname END) as byr"),
                DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                // DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                'e.vessel_sail as vsl_sail',DB::raw("DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) as exp_vsl_sail_date"),
                'e.bank_sub_date as bsd',
                'ba.rdt','ba.rdt as expected_dt',
                'ba.rim_value as ram','ba.rim_value as value','po.po_no','epo.unit_price as upx',
                'epo.inv_qty as qty','epo.value as po_value','o.order_code as mbm_order','po.po_no as br4','po.po_no as febric_code',
                DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq'
                ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
                WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL 10 DAY) END) as exp_fty_date"),
                )
                ->whereNotNull('ba.rdt')
                ->whereIn('e.lc_type',[1,2])
                ->whereBetween('ba.rdt',[$from_date,$to_date])
                ->get();

            $received_po = collect($received_po)->merge($erp_rcvd_po)
            ->where('unit_name',$unit)
            ->where('fno',$file)
            ->where('bnk',$bank)
            ->where('byr',$buyer)->values();

            $data['master_data'] = $received_po;
            $data['po_value'] = number_format(collect($received_po)->sum('po_value'),2,'.','');
            $data['invoice_value'] = number_format(array_sum(collect($received_po)->groupBy('invno')->map(function($q){
                return collect($q)->first()->ram;
            })->values()->all()),2,'.','');
            $data['diff_value'] = number_format($data['po_value'] - $data['invoice_value'],2,'.','');
            $all_receivable_data->received = $data;
        }

        if($report_type == 1 || $show_type == 2)
        {
            $transit_po = $oracleDB->table('EXPORT123_ERP_INT')
                    ->leftJoin('EXPORT01B', function($q) {
                        $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                        ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                        ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                    })
                    ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                    ->select('EXPORT123_ERP_INT.fno',DB::raw("CASE WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN 'CEIL' ELSE EXPORT123_ERP_INT.unit END as unit_name"),'EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
                    'EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invno',
                    DB::raw("to_char(EXPORT123_ERP_INT.invdt,'yyyy-mm-dd') AS invdt"),
                    DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
                    DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                    OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                    OR EXPORT123_ERP_INT.dest = 'EGYPT'
                    OR EXPORT123_ERP_INT.dest = 'LEBANON'
                    OR EXPORT123_ERP_INT.dest = 'MONACO'
                    OR EXPORT123_ERP_INT.dest = 'CHINA'
                    OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                    OR EXPORT123_ERP_INT.dest = 'UAE'
                    OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                    OR EXPORT123_ERP_INT.dest = 'GUAM'
                    OR EXPORT123_ERP_INT.dest = 'LYBIA'
                    OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                    OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                    OR EXPORT123_ERP_INT.dest = 'QATAR'
                    OR EXPORT123_ERP_INT.dest = 'IRAQ'
                    ) THEN to_char(EXPORT123_ERP_INT.vsl_sail + 90,'yyyy-mm-dd')
                    WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                    OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                    OR EXPORT123_ERP_INT.dest = 'SERBIA'
                    OR EXPORT123_ERP_INT.dest = 'PERU'
                    OR EXPORT123_ERP_INT.dest = 'KOREA'
                    OR EXPORT123_ERP_INT.dest = 'CANADA'
                    ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.vsl_sail + 63),'yyyy-mm-dd')
                    ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_dt"),
                    DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                    OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                    OR EXPORT123_ERP_INT.dest = 'EGYPT'
                    OR EXPORT123_ERP_INT.dest = 'LEBANON'
                    OR EXPORT123_ERP_INT.dest = 'MONACO'
                    OR EXPORT123_ERP_INT.dest = 'CHINA'
                    OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                    OR EXPORT123_ERP_INT.dest = 'UAE'
                    OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                    OR EXPORT123_ERP_INT.dest = 'GUAM'
                    OR EXPORT123_ERP_INT.dest = 'LYBIA'
                    OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                    OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                    OR EXPORT123_ERP_INT.dest = 'QATAR'
                    OR EXPORT123_ERP_INT.dest = 'IRAQ'
                    ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                    WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                    OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                    OR EXPORT123_ERP_INT.dest = 'SERBIA'
                    OR EXPORT123_ERP_INT.dest = 'PERU'
                    OR EXPORT123_ERP_INT.dest = 'KOREA'
                    OR EXPORT123_ERP_INT.dest = 'CANADA'
                    ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                    ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as exp_fty_date"),
                    DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt"),
                    'EXPORT01B.exqty AS qty','EXPORT01B.upx',DB::raw("EXPORT01B.exqty * EXPORT01B.upx AS po_value"),'EXPORT01B.br4','EXPORT01B.febric_code','EXPORT01B.mbm_order'
                    )
                    ->whereNotNull('EXPORT123_ERP_INT.vsl_sail')
                    ->whereNull('EXPORT123_ERP_INT.rdt')
                    ->whereRaw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                    OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                    OR EXPORT123_ERP_INT.dest = 'EGYPT'
                    OR EXPORT123_ERP_INT.dest = 'LEBANON'
                    OR EXPORT123_ERP_INT.dest = 'MONACO'
                    OR EXPORT123_ERP_INT.dest = 'CHINA'
                    OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                    OR EXPORT123_ERP_INT.dest = 'UAE'
                    OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                    OR EXPORT123_ERP_INT.dest = 'GUAM'
                    OR EXPORT123_ERP_INT.dest = 'LYBIA'
                    OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                    OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                    OR EXPORT123_ERP_INT.dest = 'QATAR'
                    OR EXPORT123_ERP_INT.dest = 'IRAQ'
                    ) THEN to_char(EXPORT123_ERP_INT.vsl_sail + 90,'yyyy-mm-dd')
                    WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                    OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                    OR EXPORT123_ERP_INT.dest = 'SERBIA'
                    OR EXPORT123_ERP_INT.dest = 'PERU'
                    OR EXPORT123_ERP_INT.dest = 'KOREA'
                    OR EXPORT123_ERP_INT.dest = 'CANADA'
                    ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.vsl_sail + 63),'yyyy-mm-dd')
                    ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",[$from_date,$to_date])
                    ->get();
            $erp_transit_po = DB::table('mbmcomm.export_child_po_info as epo')
                    ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
                    ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                    ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                    ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                    ->leftJoin('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
                    ->leftJoin('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
                    ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                    ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                    ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                    ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                    ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                    ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                    ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name','e.invoice_no as invno','e.invoice_date as invdt',
                    DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                    DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' THEN 'LVI'
                    WHEN mr_buyer.b_shortname = 'H&M' THEN 'HNM'
                    WHEN mr_buyer.b_shortname = 'G-STAR' THEN 'GST'
                    WHEN mr_buyer.b_shortname = 'TOPTEN' THEN 'TEN'
                    WHEN mr_buyer.b_shortname = 'SANMAR' THEN 'SMR'
                    WHEN mr_buyer.b_shortname = 'JAAGO' THEN 'JGO'
                    WHEN mr_buyer.b_shortname = 'Next' THEN 'NXT'
                     ELSE mr_buyer.b_shortname END) as byr"),
                    DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                    DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                    'e.ex_factory_date as ex_fty','e.ex_factory_date as exp_fty_date',
                    'e.vessel_sail as vsl_sail',
                    // 'e.vessel_sail as exp_vsl_sail_date',
                    'e.bank_sub_date as bsd',
                    'ba.rdt',
                    // 'e.vessel_sail as expected_dt',
                    'ba.rim_value as ram','po.po_no','epo.unit_price as upx',
                    'epo.inv_qty as qty','epo.value as po_value','o.order_code as mbm_order','po.po_no as br4','po.po_no as febric_code',
                    DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq'
                    ) THEN DATE_ADD(e.vessel_sail,INTERVAL 90 DAY)
                    WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) END) as expected_dt"),
                    DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq'
                    ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
                    WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.ex_factory_date, INTERVAL 10 DAY) END) as exp_fty_date")
                    )
                    ->whereNotNull('e.vessel_sail')
                    ->whereNotNull('e.ex_factory_date')
                    ->where('e.dad_status',2)
                    ->whereIn('e.lc_type',[1,2])
                    ->whereRaw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq'
                    ) THEN DATE_ADD(e.vessel_sail,INTERVAL 90 DAY)
                    WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
                    ->get();

            $transit_po = collect($transit_po)->merge($erp_transit_po)
            ->where('unit_name',$unit)
            ->where('fno',$file)
            ->where('bnk',$bank)
            ->where('byr',$buyer)->values();
            $data['master_data'] = $transit_po;
            $data['po_value'] = number_format(collect($transit_po)->sum('po_value'),2,'.','');
            $data['invoice_value'] = number_format(array_sum(collect($transit_po)->groupBy('invno')->map(function($q){
                return collect($q)->first()->value;
            })->values()->all()),2,'.','');
            $data['diff_value'] = number_format($data['po_value'] - $data['invoice_value'],2,'.','');
            $all_receivable_data->receivable = $data;
        }

        if($report_type == 2 || $show_type == 2)
        {
            $oracle_overdue_po = $oracleDB->table('EXPORT123_ERP_INT')
                ->leftJoin('EXPORT01B', function($q) {
                    $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                    ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                    ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                })
                ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                ->select('EXPORT123_ERP_INT.fno',DB::raw("CASE WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN 'CEIL' ELSE EXPORT123_ERP_INT.unit END as unit_name"),'EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
                        'EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invno',
                        DB::raw("to_char(EXPORT123_ERP_INT.invdt,'yyyy-mm-dd') AS invdt"),
                        DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
                        DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                        OR EXPORT123_ERP_INT.dest = 'INDIA'
                        OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                        OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                        OR EXPORT123_ERP_INT.dest = 'EGYPT'
                        OR EXPORT123_ERP_INT.dest = 'LEBANON'
                        OR EXPORT123_ERP_INT.dest = 'MONACO'
                        OR EXPORT123_ERP_INT.dest = 'CHINA'
                        OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                        OR EXPORT123_ERP_INT.dest = 'UAE'
                        OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                        OR EXPORT123_ERP_INT.dest = 'GUAM'
                        OR EXPORT123_ERP_INT.dest = 'LYBIA'
                        OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                        OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                        OR EXPORT123_ERP_INT.dest = 'QATAR'
                        OR EXPORT123_ERP_INT.dest = 'IRAQ'
                        ) THEN to_char(EXPORT123_ERP_INT.vsl_sail + 90,'yyyy-mm-dd')
                        WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                        OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                        OR EXPORT123_ERP_INT.dest = 'INDIA'
                        OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                        OR EXPORT123_ERP_INT.dest = 'SERBIA'
                        OR EXPORT123_ERP_INT.dest = 'PERU'
                        OR EXPORT123_ERP_INT.dest = 'KOREA'
                        OR EXPORT123_ERP_INT.dest = 'CANADA'
                        ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.vsl_sail + 63),'yyyy-mm-dd')
                        ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_dt"),
                                       DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                        OR EXPORT123_ERP_INT.dest = 'INDIA'
                        OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                        OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                        OR EXPORT123_ERP_INT.dest = 'EGYPT'
                        OR EXPORT123_ERP_INT.dest = 'LEBANON'
                        OR EXPORT123_ERP_INT.dest = 'MONACO'
                        OR EXPORT123_ERP_INT.dest = 'CHINA'
                        OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                        OR EXPORT123_ERP_INT.dest = 'UAE'
                        OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                        OR EXPORT123_ERP_INT.dest = 'GUAM'
                        OR EXPORT123_ERP_INT.dest = 'LYBIA'
                        OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                        OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                        OR EXPORT123_ERP_INT.dest = 'QATAR'
                        OR EXPORT123_ERP_INT.dest = 'IRAQ'
                        ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                        WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                        OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                        OR EXPORT123_ERP_INT.dest = 'INDIA'
                        OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                        OR EXPORT123_ERP_INT.dest = 'SERBIA'
                        OR EXPORT123_ERP_INT.dest = 'PERU'
                        OR EXPORT123_ERP_INT.dest = 'KOREA'
                        OR EXPORT123_ERP_INT.dest = 'CANADA'
                        ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                        ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as exp_fty_date"),
                        DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt"),
                        'EXPORT01B.exqty AS qty','EXPORT01B.upx',DB::raw("EXPORT01B.exqty * EXPORT01B.upx AS po_value"),'EXPORT01B.br4','EXPORT01B.febric_code','EXPORT01B.mbm_order'
                )
                ->whereNotIn('EXPORT123_ERP_INT.byr',['DBN'])
                ->whereNotNull('EXPORT123_ERP_INT.vsl_sail')
                ->whereNull('EXPORT123_ERP_INT.rdt')
                // ->where([['EXPORT123_ERP_INT.unit',$oracle_unit],['EXPORT123_ERP_INT.fno',$file],['EXPORT123_ERP_INT.bnk',$bank],['EXPORT123_ERP_INT.byr',$oracle_buyer]])
                ->whereRaw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                    OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                    OR EXPORT123_ERP_INT.dest = 'EGYPT'
                    OR EXPORT123_ERP_INT.dest = 'LEBANON'
                    OR EXPORT123_ERP_INT.dest = 'MONACO'
                    OR EXPORT123_ERP_INT.dest = 'CHINA'
                    OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                    OR EXPORT123_ERP_INT.dest = 'UAE'
                    OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                    OR EXPORT123_ERP_INT.dest = 'GUAM'
                    OR EXPORT123_ERP_INT.dest = 'LYBIA'
                    OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                    OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                    OR EXPORT123_ERP_INT.dest = 'QATAR'
                    OR EXPORT123_ERP_INT.dest = 'IRAQ'
                    ) THEN to_char(EXPORT123_ERP_INT.vsl_sail + 90,'yyyy-mm-dd')
                    WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                    OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                    OR EXPORT123_ERP_INT.dest = 'SERBIA'
                    OR EXPORT123_ERP_INT.dest = 'PERU'
                    OR EXPORT123_ERP_INT.dest = 'KOREA'
                    OR EXPORT123_ERP_INT.dest = 'CANADA'
                    ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.vsl_sail + 63),'yyyy-mm-dd')
                    ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",['2022-01-01',date('Y-m-d',strtotime('-1 day', strtotime($from_date)))])
                ->get();

            $erp_overdue_po = DB::table('mbmcomm.export_child_po_info as epo')
                        ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
                        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                        ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                        ->leftJoin('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
                        ->leftJoin('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
                        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                        ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                        ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name','e.invoice_no as invno','e.invoice_date as invdt',
                        DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                        DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' THEN 'LVI'
                        WHEN mr_buyer.b_shortname = 'H&M' THEN 'HNM'
                        WHEN mr_buyer.b_shortname = 'G-STAR' THEN 'GST'
                        WHEN mr_buyer.b_shortname = 'TOPTEN' THEN 'TEN'
                        WHEN mr_buyer.b_shortname = 'SANMAR' THEN 'SMR'
                        WHEN mr_buyer.b_shortname = 'JAAGO' THEN 'JGO'
                        WHEN mr_buyer.b_shortname = 'Next' THEN 'NXT'
                        ELSE mr_buyer.b_shortname END) as byr"),
                        DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                        DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                        'e.ex_factory_date as ex_fty','e.ex_factory_date as exp_fty_date',
                        'e.vessel_sail as vsl_sail',
                        // 'e.vessel_sail as exp_vsl_sail_date',
                        'e.bank_sub_date as bsd',
                        'ba.rdt',
                        // 'e.vessel_sail as expected_dt',
                        'ba.rim_value as ram','po.po_no','epo.unit_price as upx',
                        'epo.inv_qty as qty','epo.value as po_value','o.order_code as mbm_order','po.po_no as br4','po.po_no as febric_code',
                        DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Pakistan'
                        OR des.cnt_name = 'Brazil'
                        OR des.cnt_name = 'Egypt'
                        OR des.cnt_name = 'Lebanon'
                        OR des.cnt_name = 'Monaco'
                        OR des.cnt_name = 'China'
                        OR des.cnt_name = 'Algeria'
                        OR des.cnt_name = 'United Arab Emirates'
                        OR des.cnt_name = 'Saudi Arabia'
                        OR des.cnt_name = 'Guam'
                        OR des.cnt_name = 'Libya'
                        OR des.cnt_name = 'Singapore'
                        OR des.cnt_name = 'Vietnam'
                        OR des.cnt_name = 'Qatar'
                        OR des.cnt_name = 'Iraq'
                        ) THEN DATE_ADD(e.vessel_sail,INTERVAL 90 DAY)
                        WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                        OR des.cnt_name = 'Taiwan'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Philippines'
                        OR des.cnt_name = 'Serbia'
                        OR des.cnt_name = 'Peru'
                        OR des.cnt_name = 'Korea'
                        OR des.cnt_name = 'Canada'
                        ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                        ELSE DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) END) as expected_dt"),
                        DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Pakistan'
                        OR des.cnt_name = 'Brazil'
                        OR des.cnt_name = 'Egypt'
                        OR des.cnt_name = 'Lebanon'
                        OR des.cnt_name = 'Monaco'
                        OR des.cnt_name = 'China'
                        OR des.cnt_name = 'Algeria'
                        OR des.cnt_name = 'United Arab Emirates'
                        OR des.cnt_name = 'Saudi Arabia'
                        OR des.cnt_name = 'Guam'
                        OR des.cnt_name = 'Libya'
                        OR des.cnt_name = 'Singapore'
                        OR des.cnt_name = 'Vietnam'
                        OR des.cnt_name = 'Qatar'
                        OR des.cnt_name = 'Iraq'
                        ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
                        WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                        OR des.cnt_name = 'Taiwan'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Philippines'
                        OR des.cnt_name = 'Serbia'
                        OR des.cnt_name = 'Peru'
                        OR des.cnt_name = 'Korea'
                        OR des.cnt_name = 'Canada'
                        ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                        ELSE DATE_ADD(e.ex_factory_date, INTERVAL 10 DAY) END) as exp_fty_date")
                        )
                        ->whereNotNull('e.vessel_sail')
                        ->whereNotNull('e.ex_factory_date')
                        ->where('e.dad_status',2)
                        ->whereIn('e.lc_type',[1,2])
                        // ->where([['h.hr_unit_short_name',$erp_unit],['f.file_no',$file],['mr_buyer.b_shortname',$erp_buyer]])
                        // ->whereRaw("COALESCE(b.short_code,leanb.short_code) = ?",$erp_bank)
                        ->whereRaw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Pakistan'
                        OR des.cnt_name = 'Brazil'
                        OR des.cnt_name = 'Egypt'
                        OR des.cnt_name = 'Lebanon'
                        OR des.cnt_name = 'Monaco'
                        OR des.cnt_name = 'China'
                        OR des.cnt_name = 'Algeria'
                        OR des.cnt_name = 'United Arab Emirates'
                        OR des.cnt_name = 'Saudi Arabia'
                        OR des.cnt_name = 'Guam'
                        OR des.cnt_name = 'Libya'
                        OR des.cnt_name = 'Singapore'
                        OR des.cnt_name = 'Vietnam'
                        OR des.cnt_name = 'Qatar'
                        OR des.cnt_name = 'Iraq'
                        ) THEN DATE_ADD(e.vessel_sail,INTERVAL 90 DAY)
                        WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                        OR des.cnt_name = 'Taiwan'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Philippines'
                        OR des.cnt_name = 'Serbia'
                        OR des.cnt_name = 'Peru'
                        OR des.cnt_name = 'Korea'
                        OR des.cnt_name = 'Canada'
                        ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                        ELSE DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) END) BETWEEN ? AND ?",['2023-01-01',date('Y-m-d',strtotime('-1 day', strtotime($from_date)))])
                        ->get();
            $overdue_po = collect($oracle_overdue_po)->merge($erp_overdue_po)
            ->where('unit_name',$unit)
            ->where('fno',$file)
            ->where('bnk',$bank)
            ->where('byr',$buyer)->values();
            $data['master_data'] = $overdue_po;
            $data['po_value'] = number_format(collect($overdue_po)->sum('po_value'),2,'.','');
            $data['invoice_value'] = number_format(array_sum(collect($overdue_po)->groupBy('invno')->map(function($q){
                return collect($q)->first()->value;
            })->values()->all()),2,'.','');
            $data['diff_value'] = number_format($data['po_value'] - $data['invoice_value'],2,'.','');
            $all_receivable_data->overdue = $data;
        }

        if($report_type == 3 || $show_type == 2)
        {
            $expected_po = $oracleDB->table('EXPORT123_ERP_INT')
                    ->leftJoin('EXPORT01B', function($q) {
                        $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                        ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                        ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                    })
                    ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                    ->select('EXPORT123_ERP_INT.fno',DB::raw("CASE WHEN EXPORT123_ERP_INT.unit = 'CEG' THEN 'CEIL' ELSE EXPORT123_ERP_INT.unit END as unit_name"),'EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
                    'EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invno',
                    DB::raw("to_char(EXPORT123_ERP_INT.invdt,'yyyy-mm-dd') AS invdt"),
                    DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
                    DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') as exp_vsl_sail_date"),
                    DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                    OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                    OR EXPORT123_ERP_INT.dest = 'EGYPT'
                    OR EXPORT123_ERP_INT.dest = 'LEBANON'
                    OR EXPORT123_ERP_INT.dest = 'MONACO'
                    OR EXPORT123_ERP_INT.dest = 'CHINA'
                    OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                    OR EXPORT123_ERP_INT.dest = 'UAE'
                    OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                    OR EXPORT123_ERP_INT.dest = 'GUAM'
                    OR EXPORT123_ERP_INT.dest = 'LYBIA'
                    OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                    OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                    OR EXPORT123_ERP_INT.dest = 'QATAR'
                    OR EXPORT123_ERP_INT.dest = 'IRAQ'
                    ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                    WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                    OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                    OR EXPORT123_ERP_INT.dest = 'SERBIA'
                    OR EXPORT123_ERP_INT.dest = 'PERU'
                    OR EXPORT123_ERP_INT.dest = 'KOREA'
                    OR EXPORT123_ERP_INT.dest = 'CANADA'
                    ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                    ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_dt"),
                    DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt"),
                    'EXPORT01B.exqty AS qty','EXPORT01B.upx',DB::raw("EXPORT01B.exqty * EXPORT01B.upx AS po_value"),'EXPORT01B.br4','EXPORT01B.febric_code','EXPORT01B.mbm_order'
                    )
                    ->whereNotNull('EXPORT123_ERP_INT.ex_fty')
                    ->whereNotNull('EXPORT123_ERP_INT.invdt')
                    ->whereNull('EXPORT123_ERP_INT.vsl_sail')
                    ->whereRaw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                    OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                    OR EXPORT123_ERP_INT.dest = 'EGYPT'
                    OR EXPORT123_ERP_INT.dest = 'LEBANON'
                    OR EXPORT123_ERP_INT.dest = 'MONACO'
                    OR EXPORT123_ERP_INT.dest = 'CHINA'
                    OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                    OR EXPORT123_ERP_INT.dest = 'UAE'
                    OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                    OR EXPORT123_ERP_INT.dest = 'GUAM'
                    OR EXPORT123_ERP_INT.dest = 'LYBIA'
                    OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                    OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                    OR EXPORT123_ERP_INT.dest = 'QATAR'
                    OR EXPORT123_ERP_INT.dest = 'IRAQ'
                    ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                    WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                    OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                    OR EXPORT123_ERP_INT.dest = 'SERBIA'
                    OR EXPORT123_ERP_INT.dest = 'PERU'
                    OR EXPORT123_ERP_INT.dest = 'KOREA'
                    OR EXPORT123_ERP_INT.dest = 'CANADA'
                    ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                    ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",[$from_date,$to_date])
                    ->get();

            $erp_expected_po = DB::table('mbmcomm.export_child_po_info as epo')
                        ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
                        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                        ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                        ->leftJoin('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
                        ->leftJoin('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
                        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                        ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                        ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name','e.invoice_no as invno','e.invoice_date as invdt',
                        DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                        DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' THEN 'LVI'
                        WHEN mr_buyer.b_shortname = 'H&M' THEN 'HNM'
                        WHEN mr_buyer.b_shortname = 'G-STAR' THEN 'GST'
                        WHEN mr_buyer.b_shortname = 'TOPTEN' THEN 'TEN'
                        WHEN mr_buyer.b_shortname = 'SANMAR' THEN 'SMR'
                        WHEN mr_buyer.b_shortname = 'JAAGO' THEN 'JGO'
                        WHEN mr_buyer.b_shortname = 'Next' THEN 'NXT'
                        ELSE mr_buyer.b_shortname END) as byr"),
                        DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                        DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                        'e.ex_factory_date as ex_fty','e.ex_factory_date as exp_fty_date',
                        'e.vessel_sail as vsl_sail',DB::raw("DATE_ADD(e.vessel_sail, INTERVAL mr_buyer.ageing DAY) as exp_vsl_sail_date"),
                        'e.bank_sub_date as bsd',
                        'ba.rdt',
                        'ba.rim_value as ram','po.po_no','epo.unit_price as upx',
                        'epo.inv_qty as qty','epo.value as po_value','o.order_code as mbm_order','po.po_no as br4','po.po_no as febric_code',
                        DB::raw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Pakistan'
                        OR des.cnt_name = 'Brazil'
                        OR des.cnt_name = 'Egypt'
                        OR des.cnt_name = 'Lebanon'
                        OR des.cnt_name = 'Monaco'
                        OR des.cnt_name = 'China'
                        OR des.cnt_name = 'Algeria'
                        OR des.cnt_name = 'United Arab Emirates'
                        OR des.cnt_name = 'Saudi Arabia'
                        OR des.cnt_name = 'Guam'
                        OR des.cnt_name = 'Libya'
                        OR des.cnt_name = 'Singapore'
                        OR des.cnt_name = 'Vietnam'
                        OR des.cnt_name = 'Qatar'
                        OR des.cnt_name = 'Iraq'
                        ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
                        WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                        OR des.cnt_name = 'Taiwan'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Philippines'
                        OR des.cnt_name = 'Serbia'
                        OR des.cnt_name = 'Peru'
                        OR des.cnt_name = 'Korea'
                        OR des.cnt_name = 'Canada'
                        ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                        ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mr_buyer.ageing) DAY) END) as expected_dt")
                )
                ->whereNotNull('e.ex_factory_date')
                ->whereNotNull('e.invoice_date')
                ->whereNull('e.vessel_sail')
                ->whereIn('e.lc_type',[1,2])
                ->whereRaw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND (des.cnt_name = 'Turkey'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Pakistan'
                    OR des.cnt_name = 'Brazil'
                    OR des.cnt_name = 'Egypt'
                    OR des.cnt_name = 'Lebanon'
                    OR des.cnt_name = 'Monaco'
                    OR des.cnt_name = 'China'
                    OR des.cnt_name = 'Algeria'
                    OR des.cnt_name = 'United Arab Emirates'
                    OR des.cnt_name = 'Saudi Arabia'
                    OR des.cnt_name = 'Guam'
                    OR des.cnt_name = 'Libya'
                    OR des.cnt_name = 'Singapore'
                    OR des.cnt_name = 'Vietnam'
                    OR des.cnt_name = 'Qatar'
                    OR des.cnt_name = 'Iraq'
                    ) THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
                    WHEN mr_buyer.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mr_buyer.ageing) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
                ->get();

            $expected_po = collect($expected_po)->merge($erp_expected_po)
            ->where('unit_name',$unit)
            ->where('fno',$file)
            ->where('bnk',$bank)
            ->where('byr',$buyer)->values();
            $data['master_data'] = $expected_po;
            $data['po_value'] = number_format(collect($expected_po)->sum('po_value'),2,'.','');
            $data['invoice_value'] = number_format(array_sum(collect($expected_po)->groupBy('invno')->map(function($q){
                return collect($q)->first()->value;
            })->values()->all()),2,'.','');
            $data['diff_value'] = number_format($data['po_value'] - $data['invoice_value'],2,'.','');
            $all_receivable_data->expected = $data;
        }

        $data['all_receivable_data'] = $all_receivable_data;
        $data['total_po_value'] = (isset($all_receivable_data->expected) ? $all_receivable_data->expected['po_value'] : 0) +
        (isset($all_receivable_data->overdue) ? $all_receivable_data->overdue['po_value'] : 0) +
        (isset($all_receivable_data->receivable) ? $all_receivable_data->receivable['po_value'] : 0) +
        (isset($all_receivable_data->received) ? $all_receivable_data->received['po_value'] : 0);
        $data['invoice_value'] = (isset($all_receivable_data->expected) ? $all_receivable_data->expected['invoice_value'] : 0) +
        (isset($all_receivable_data->overdue) ? $all_receivable_data->overdue['invoice_value'] : 0) +
        (isset($all_receivable_data->receivable) ? $all_receivable_data->receivable['invoice_value'] : 0) +
        (isset($all_receivable_data->received) ? $all_receivable_data->received['invoice_value'] : 0);
        $data['total_po_value'] = number_format($data['total_po_value'] -  $data['invoice_value'],2,'.','');
        return $data;
    }

    public function cash_incentive_monitoring_report($input)
    {
        $oracleDB = oracle_db();

        $file_id = isset($input['file_id']) ? $input['file_id'] : [];
        $buyer_ids = isset($input['buyers']) ? $input['buyers'] : [];
        $bank_ids = isset($input['bank_id']) ? $input['bank_id'] : [];

        $files = DB::select("SELECT f.id,f.file_no,
        (SELECT b.b_shortname FROM cm_sales_contract as sc INNER JOIN mr_buyer as b ON sc.mr_buyer_b_id = b.b_id WHERE sc.file_no_id = f.id LIMIT 1) as buyer,
        (SELECT b.short_code FROM cm_sales_contract as sc INNER JOIN bank as b ON sc.lc_open_bank_id = b.id WHERE sc.file_no_id = f.id LIMIT 1) as bank FROM cm_file as f WHERE type=1 ORDER BY f.file_no ASC");
        if(!empty($file_id)){
            $files = collect($files)->whereIn('id',$file_id);
        }
        if(!empty($buyer_ids)){
            $buyers = collect(buyer_by_id())->whereIn('b_id',$buyer_ids)->pluck('b_shortname')->all();
            $files = collect($files)->whereIn('buyer',$buyers);
        }

        $incentive_one_not_submitted_invoices = DB::table("mbmcomm.cm_bank_advice_child as bac")
        ->join('mbmcomm.export_master as em','bac.export_master_id','em.id')
        ->join('cm_file as f', 'em.file_id', 'f.id')
        ->join('mr_country as des', 'em.country_id', 'des.cnt_id')
        ->select('em.total_invoice_value','des.incentive_type','f.file_no','em.invoice_no','bac.rim_value',DB::raw("DATE_ADD(bac.rdt, INTERVAL 179 DAY) as rdt"),
        'em.feeder_dollar_amount as fread_amount','em.insurance_dollar_amount as insurance_amount',
        DB::raw("REPLACE(FORMAT((bac.rim_value - (IFNULL(em.feeder_dollar_amount,0) + IFNULL(em.insurance_dollar_amount,0))),2),',','') as net_fob_value"),
        DB::raw("REPLACE(FORMAT((bac.rim_value - (IFNULL(em.feeder_dollar_amount,0) + IFNULL(em.insurance_dollar_amount,0))) * 0.01,2),',','') as incentive_value")
        )
        ->where('em.incentive_1','0')
        ->whereNotNull('bac.rim_value')
        ->whereIn('em.lc_type',[1,2])
        // ->whereRaw("DATE_ADD(bac.rdt, INTERVAL 180 DAY) >= ?",[date('Y-m-d')])
        ->when(count($file_id) > 0,function($q) use ($file_id){
            $q->whereIn('em.file_id',$file_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('em.buyer_id',$buyer_ids);
        })
        ->get();

        // dd($incentive_one_not_submitted_invoices);

        if(!$incentive_one_not_submitted_invoices->isEmpty())
        {
            $incentive_one_not_submitted_invoices = collect($incentive_one_not_submitted_invoices)->groupBy('file_no')->map(function($q){
                $inv = (object)[];
                $inv->total_missed_invoice = collect($q)->where('rdt','<',date('Y-m-d'))->count();
                $inv->total_missed_rim_value = number_format(collect($q)->where('rdt','<',date('Y-m-d'))->sum('rim_value'),2,'.','');
                $inv->total_missed_freight_value = number_format(collect($q)->where('rdt','<',date('Y-m-d'))->sum('fread_amount'),2,'.','');
                $inv->total_missed_insurance_value = number_format(collect($q)->where('rdt','<',date('Y-m-d'))->sum('insurance_amount'),2,'.','');
                $inv->missed_incentive_value = number_format(collect($q)->where('rdt','<',date('Y-m-d'))->sum('incentive_value'),2,'.','');

                $inv->total_available_invoice = collect($q)->where('rdt','>=',date('Y-m-d'))->count();
                $inv->total_invoice_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('total_invoice_value'),2,'.','');
                $inv->total_rim_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('rim_value'),2,'.','');
                $inv->total_freight_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('fread_amount'),2,'.','');
                $inv->total_insurance_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('insurance_amount'),2,'.','');
                $inv->net_fob_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('net_fob_value'),2,'.','');
                $inv->incentive_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('incentive_value'),2,'.','');
                return $inv;
            });
        }else{
            $incentive_one_not_submitted_invoices = collect([]);
        }



        $incentive_four_not_submitted_invoices = DB::table("mbmcomm.cm_bank_advice_child as bac")
        ->join('mbmcomm.export_master as em','bac.export_master_id','em.id')
        ->join('cm_file as f', 'em.file_id', 'f.id')
        ->join('mr_country as des', 'em.country_id', 'des.cnt_id')
        ->select('em.total_invoice_value','des.incentive_type','f.file_no','bac.rim_value','em.invoice_no',
        'em.feeder_dollar_amount as fread_amount','em.insurance_dollar_amount as insurance_amount',DB::raw("DATE_ADD(bac.rdt, INTERVAL 179 DAY) as rdt"),
        DB::raw("REPLACE(FORMAT((bac.rim_value - (IFNULL(em.feeder_dollar_amount,0) + IFNULL(em.insurance_dollar_amount,0))),2),',','') as net_fob_value"),
        DB::raw("REPLACE(FORMAT((bac.rim_value - (IFNULL(em.feeder_dollar_amount,0) + IFNULL(em.insurance_dollar_amount,0))) * 0.04,2),',','') as incentive_value")
        )
        ->where('des.incentive_type',4)
        ->where('em.incentive_4','0')
        ->whereNotNull('bac.rim_value')
        ->whereIn('em.lc_type',[1,2])
        // ->whereRaw("DATE_ADD(bac.rdt, INTERVAL 180 DAY) >= ?",[date('Y-m-d')])
        ->when(count($file_id) > 0,function($q) use ($file_id){
            $q->whereIn('em.file_id',$file_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('em.buyer_id',$buyer_ids);
        })
        ->get();

        // dd($incentive_one_not_submitted_invoices,$incentive_four_not_submitted_invoices);
        if(!$incentive_four_not_submitted_invoices->isEmpty())
        {
            $incentive_four_not_submitted_invoices = collect($incentive_four_not_submitted_invoices)->groupBy('file_no')->map(function($q){
                $inv = (object)[];
                $inv->total_missed_invoice = collect($q)->where('rdt','<',date('Y-m-d'))->count();
                $inv->total_missed_rim_value = number_format(collect($q)->where('rdt','<',date('Y-m-d'))->sum('rim_value'),2,'.','');
                $inv->total_missed_freight_value = number_format(collect($q)->where('rdt','<',date('Y-m-d'))->sum('fread_amount'),2,'.','');
                $inv->total_missed_insurance_value = number_format(collect($q)->where('rdt','<',date('Y-m-d'))->sum('insurance_amount'),2,'.','');
                $inv->missed_incentive_value = number_format(collect($q)->where('rdt','<',date('Y-m-d'))->sum('incentive_value'),2,'.','');

                $inv->total_available_invoice = collect($q)->where('rdt','>=',date('Y-m-d'))->count();
                $inv->total_invoice_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('total_invoice_value'),2,'.','');
                $inv->total_rim_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('rim_value'),2,'.','');
                $inv->total_freight_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('fread_amount'),2,'.','');
                $inv->total_insurance_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('insurance_amount'),2,'.','');
                $inv->net_fob_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('net_fob_value'),2,'.','');
                $inv->incentive_value = number_format(collect($q)->where('rdt','>=',date('Y-m-d'))->sum('incentive_value'),2,'.','');
                return $inv;
            });
        }else{
            $incentive_four_not_submitted_invoices = collect([]);
        }

        $incentives = collect(DB::table('mbmcomm.cm_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('mr_buyer as b','cim.buyer_id','b.b_id')
        ->leftJoin('bank as bnk','cim.lean_bank_id','bnk.id')
        ->select('f.file_no','cim.incentive_type',
         DB::raw("(SELECT REPLACE(FORMAT(SUM(cc.invoice_value),2),',','') FROM mbmcomm.cm_cash_incentive_child
          as cc WHERE
          cc.cash_incentive_master_id = cim.id) as total_invoice_value"),'cim.total_rim_value',
          'cim.total_net_fob_value',
          'cim.total_fread_value','cim.total_insurance_value','cim.status','cim.fc_dt',
          'cim.total_incentive_value',DB::raw("CONCAT(f.file_no,'_',cim.incentive_type) as file_incentive"),
          DB::raw("(SELECT COUNT(cic.id) FROM mbmcomm.cm_cash_incentive_child as cic WHERE
          cic.cash_incentive_master_id = cim.id) as total_invoice"))
        ->when(count($file_id) > 0,function($q) use ($file_id){
            $q->whereIn('cim.file_id',$file_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('cim.buyer_id',$buyer_ids);
        })
        ->orderBy('cim.id','asc')
        ->get())->groupBy('file_no')->map(function($q){
            return collect($q)->groupBy('file_incentive');
        });


        $oracle_incentives = collect($oracleDB->table('EXPORT_CASH_INCENTIVE AS eci')
        ->join('INSENTIVE_CHILD as ic','eci.invno','ic.invno')
        ->select('eci.fno as file_no','eci.pct as incentive_type','ic.insentive_ref',
        'eci.ram as rim_value','eci.invno',
        'eci.actual_fread_amo as fread_amount','eci.insurance_charge as insurance_amount',
        'eci.value as total_invoice_value','eci.rdt'
         )
        ->where('eci.rdt','>=','2020-01-01')
        ->get())->whereNull('insentive_ref')->map(function($q){
            $q->net_fob_value = number_format($q->rim_value - (($q->feeder_dollar_amount ?? 0) + ($q->insurance_dollar_amount ?? 0)),2,'.','');
            $q->incentinve_four =  number_format($q->net_fob_value * ($q->incentive_type == 4 ? 0.04 : 0),2,'.','');
            $q->incentinve_one =  number_format($q->net_fob_value * 0.01,2,'.','');
            $q->rdt = date('Y-m-d',strtotime($q->rdt.' +179 days'));
            $q->is_missed = $q->rdt < date('Y-m-d') ? 1 : 2;//1=Yes,2=No
            return $q;
        });
        // dd(collect($oracle_incentives)->where('file_no','CB475'));
        foreach ($files as $key => $file) {

            $file->one_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  collect($incentives[$file->file_no][$file->file_no.'_1'])->sum('total_invoice') : 0) : 0;
            $file->four_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  collect($incentives[$file->file_no][$file->file_no.'_4'])->sum('total_invoice') : 0) : 0;

            $file->one_percent_missed_invoices = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->total_missed_invoice : 0;
            $file->one_percent_missed_invoices +=  collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',1)->count();

            $file->four_percent_missed_invoices = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->total_missed_invoice : 0;
            $file->four_percent_missed_invoices +=  collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',1)->count();

            $file->one_percent_remaining_invoices = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->total_available_invoice : 0;
            $file->one_percent_remaining_invoices +=  collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',2)->count();

            $file->four_percent_remaining_invoices = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->total_available_invoice : 0;
            $file->four_percent_remaining_invoices +=  collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',2)->count();

            $file->total_one_percent_invoices = $file->one_percent_applied_invoices + $file->one_percent_remaining_invoices + $file->one_percent_missed_invoices;
            $file->total_four_percent_invoices = $file->four_percent_applied_invoices + $file->four_percent_remaining_invoices + $file->four_percent_missed_invoices;

            //One Percent Total
            $file->one_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->one_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->one_percent_total_freight_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->sum('total_fread_value'),2,'.','') : 0) : 0;
            $file->one_percent_total_insurance_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->sum('total_insurance_value'),2,'.','') : 0) : 0;
            $file->one_percent_total_net_fob_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->sum('total_net_fob_value'),2,'.','') : 0) : 0;
            $file->one_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->sum('total_incentive_value'),2,'.','') : 0) : 0;

            //One Percent Remaining
            $file->one_percent_remaining_invoice_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->total_invoice_value : 0;
            $file->one_percent_remaining_rim_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->total_rim_value : 0;
            $file->one_percent_remaining_freight_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->total_freight_value : 0;
            $file->one_percent_remaining_insurance_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->total_insurance_value : 0;
            $file->one_percent_remaining_net_fob_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->net_fob_value : 0;
            $file->one_percent_remaining_incentive_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->incentive_value : 0;

            $file->one_percent_remaining_invoice_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',2)->sum('total_invoice_value'),2,'.','');
            $file->one_percent_remaining_rim_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',2)->sum('rim_value'),2,'.','');
            $file->one_percent_remaining_freight_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',2)->sum('fread_amount'),2,'.','');
            $file->one_percent_remaining_insurance_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',2)->sum('insurance_amount'),2,'.','');
            $file->one_percent_remaining_net_fob_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',2)->sum('net_fob_value'),2,'.','');
            $file->one_percent_remaining_incentive_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',2)->sum('incentinve_one'),2,'.','');

            //One Percent Missed
            $file->one_percent_missed_rim_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->total_missed_rim_value : 0;
            $file->one_percent_missed_freight_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->total_missed_freight_value : 0;
            $file->one_percent_missed_insurance_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->total_missed_insurance_value : 0;
            $file->one_percent_missed_incentive_value = isset($incentive_one_not_submitted_invoices[$file->file_no]) ? $incentive_one_not_submitted_invoices[$file->file_no]->missed_incentive_value : 0;

            $file->one_percent_missed_rim_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',1)->sum('rim_value'),2,'.','');
            $file->one_percent_missed_freight_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',1)->sum('fread_amount'),2,'.','');
            $file->one_percent_missed_insurance_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',1)->sum('insurance_amount'),2,'.','');
            $file->one_percent_missed_incentive_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_one','>',0)->where('is_missed',1)->sum('incentinve_one'),2,'.','');

            //Four Percent Toatl
            $file->four_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->four_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->four_percent_total_freight_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->sum('total_fread_value'),2,'.','') : 0) : 0;
            $file->four_percent_total_insurance_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->sum('total_insurance_value'),2,'.','') : 0) : 0;
            $file->four_percent_total_net_fob_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->sum('total_net_fob_value'),2,'.','') : 0) : 0;
            $file->four_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->sum('total_incentive_value'),2,'.','') : 0) : 0;

            //Four Percent Remaining
            $file->four_percent_remaining_invoice_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->total_invoice_value : 0;
            $file->four_percent_remaining_rim_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->total_rim_value : 0;
            $file->four_percent_remaining_freight_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->total_freight_value : 0;
            $file->four_percent_remaining_insurance_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->total_insurance_value : 0;
            $file->four_percent_remaining_net_fob_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->net_fob_value : 0;
            $file->four_percent_remaining_incentive_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->incentive_value : 0;

            $file->four_percent_remaining_invoice_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',2)->sum('total_invoice_value'),2,'.','');
            $file->four_percent_remaining_rim_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',2)->sum('rim_value'),2,'.','');
            $file->four_percent_remaining_freight_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',2)->sum('fread_amount'),2,'.','');
            $file->four_percent_remaining_insurance_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',2)->sum('insurance_amount'),2,'.','');
            $file->four_percent_remaining_net_fob_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',2)->sum('net_fob_value'),2,'.','');
            $file->four_percent_remaining_incentive_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',2)->sum('incentinve_four'),2,'.','');


            //Four Percent Missed
            $file->four_percent_missed_rim_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->total_missed_rim_value : 0;
            $file->four_percent_missed_freight_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->total_missed_freight_value : 0;
            $file->four_percent_missed_insurance_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->total_missed_insurance_value : 0;
            $file->four_percent_missed_incentive_value = isset($incentive_four_not_submitted_invoices[$file->file_no]) ? $incentive_four_not_submitted_invoices[$file->file_no]->missed_incentive_value : 0;

            $file->four_percent_missed_rim_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',1)->sum('rim_value'),2,'.','');
            $file->four_percent_missed_freight_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',1)->sum('fread_amount'),2,'.','');
            $file->four_percent_missed_insurance_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',1)->sum('insurance_amount'),2,'.','');
            $file->four_percent_missed_incentive_value += number_format(collect($oracle_incentives)->where('file_no',$file->file_no)->where('incentinve_four','>',0)->where('is_missed',1)->sum('incentinve_four'),2,'.','');

            // $file->total_invoice_value = number_format((float)$file->one_percent_total_invoice_value + (float)$file->four_percent_total_invoice_value,2,'.','');
            //Summary
            $file->total_rim_value = number_format(
                (float)$file->one_percent_total_rim_value + (float)$file->four_percent_total_rim_value + (float) $file->one_percent_remaining_rim_value +
                (float) $file->one_percent_missed_rim_value + (float) $file->four_percent_remaining_rim_value + (float)$file->four_percent_missed_rim_value
                ,2,'.','');
            $file->total_freight_value = number_format(
                (float)$file->one_percent_total_freight_value + (float)$file->four_percent_total_freight_value + (float) $file->one_percent_remaining_freight_value +
                (float) $file->one_percent_missed_freight_value + (float) $file->four_percent_remaining_freight_value + (float)$file->four_percent_missed_freight_value
                ,2,'.','');
            $file->total_insurance_value = number_format(
                (float)$file->one_percent_total_insurance_value + (float)$file->four_percent_total_insurance_value + (float) $file->one_percent_remaining_insurance_value +
                (float) $file->one_percent_missed_insurance_value + (float) $file->four_percent_remaining_insurance_value + (float)$file->four_percent_missed_insurance_value
                ,2,'.','');

            $file->total_one_percent_incentive_value = number_format(
                (float)$file->one_percent_total_incentive_value + (float) $file->one_percent_missed_incentive_value + (float) $file->one_percent_remaining_incentive_value
                ,2,'.','');
            $file->total_four_percent_incentive_value = number_format(
                (float)$file->four_percent_total_incentive_value + (float) $file->four_percent_remaining_incentive_value + (float)$file->four_percent_missed_incentive_value
                ,2,'.','');
            $file->total_incentive_value = number_format(
                (float)$file->one_percent_total_incentive_value + (float)$file->four_percent_total_incentive_value + (float) $file->one_percent_remaining_incentive_value +
                (float) $file->one_percent_missed_incentive_value + (float) $file->four_percent_remaining_incentive_value + (float)$file->four_percent_missed_incentive_value
                ,2,'.','');
            // $file->total_net_fob_value = number_format((float)$file->one_percent_total_net_fob_value + (float)$file->four_percent_total_net_fob_value,2,'.','');
            $file->applied_incentive_value = number_format((float)$file->one_percent_total_incentive_value + (float)$file->four_percent_total_incentive_value,2,'.','');

            //WIP
            $file->total_remaining_invoice_value = number_format((float)$file->one_percent_remaining_invoice_value + (float)$file->four_percent_remaining_invoice_value,2,'.','');
            $file->total_remaining_rim_value = number_format((float)$file->one_percent_remaining_rim_value + (float)$file->four_percent_remaining_rim_value,2,'.','');
            $file->total_remaining_net_value = number_format((float)$file->one_percent_remaining_net_fob_value + (float)$file->four_percent_remaining_net_fob_value,2,'.','');
            $file->total_remaining_incentive_value = number_format((float)$file->one_percent_remaining_incentive_value + (float)$file->four_percent_remaining_incentive_value,2,'.','');

            //Bank Stage
            $file->bs_one_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',2)->whereNull('fc_dt')->sum('total_invoice') : 0) : 0;
            $file->bs_four_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',2)->whereNull('fc_dt')->sum('total_invoice') : 0) : 0;
            $file->bs_one_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',2)->whereNull('fc_dt')->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->bs_one_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',2)->whereNull('fc_dt')->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->bs_one_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',2)->whereNull('fc_dt')->sum('total_incentive_value'),2,'.','') : 0) : 0;
            $file->bs_four_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',2)->whereNull('fc_dt')->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->bs_four_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',2)->whereNull('fc_dt')->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->bs_four_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',2)->whereNull('fc_dt')->sum('total_incentive_value'),2,'.','') : 0) : 0;

            $file->bs_total_invoice_value =  number_format((float) $file->bs_one_percent_total_invoice_value + (float) $file->bs_four_percent_total_invoice_value,2,'.','');
            $file->bs_total_rim_value =  number_format((float) $file->bs_one_percent_total_rim_value + (float) $file->bs_four_percent_total_rim_value,2,'.','');
            $file->bs_total_incentive_value =  number_format((float) $file->bs_one_percent_total_incentive_value + (float) $file->bs_four_percent_total_incentive_value,2,'.','');
            //Audit Stage
            $file->as_one_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',3)->whereNull('fc_dt')->sum('total_invoice') : 0) : 0;
            $file->as_four_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',3)->whereNull('fc_dt')->sum('total_invoice') : 0) : 0;
            $file->as_one_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',3)->whereNull('fc_dt')->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->as_one_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',3)->whereNull('fc_dt')->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->as_one_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',3)->whereNull('fc_dt')->sum('total_incentive_value'),2,'.','') : 0) : 0;
            $file->as_four_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',3)->whereNull('fc_dt')->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->as_four_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',3)->whereNull('fc_dt')->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->as_four_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',3)->whereNull('fc_dt')->sum('total_incentive_value'),2,'.','') : 0) : 0;

            $file->as_total_invoice_value =  number_format((float) $file->as_one_percent_total_invoice_value + (float) $file->as_four_percent_total_invoice_value,2,'.','');
            $file->as_total_rim_value =  number_format((float) $file->as_one_percent_total_rim_value + (float) $file->as_four_percent_total_rim_value,2,'.','');
            $file->as_total_incentive_value =  number_format((float) $file->as_one_percent_total_incentive_value + (float) $file->as_four_percent_total_incentive_value,2,'.','');
            //Bangladesh Bank Stage
            $file->bbs_one_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',6)->whereNull('fc_dt')->sum('total_invoice') : 0) : 0;
            $file->bbs_four_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',6)->whereNull('fc_dt')->sum('total_invoice') : 0) : 0;
            $file->bbs_one_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',6)->whereNull('fc_dt')->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->bbs_one_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',6)->whereNull('fc_dt')->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->bbs_one_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->where('status',6)->whereNull('fc_dt')->sum('total_incentive_value'),2,'.','') : 0) : 0;
            $file->bbs_four_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',6)->whereNull('fc_dt')->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->bbs_four_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',6)->whereNull('fc_dt')->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->bbs_four_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->where('status',6)->whereNull('fc_dt')->sum('total_incentive_value'),2,'.','') : 0) : 0;

            $file->bbs_total_invoice_value =  number_format((float) $file->bbs_one_percent_total_invoice_value + (float) $file->bbs_four_percent_total_invoice_value,2,'.','');
            $file->bbs_total_rim_value =  number_format((float) $file->bbs_one_percent_total_rim_value + (float) $file->bbs_four_percent_total_rim_value,2,'.','');
            $file->bbs_total_incentive_value =  number_format((float) $file->bbs_one_percent_total_incentive_value + (float) $file->bbs_four_percent_total_incentive_value,2,'.','');
            //Cash Receive Stage
            $file->crs_one_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  collect($incentives[$file->file_no][$file->file_no.'_1'])->whereNotNull('fc_dt')->sum('total_invoice') : 0) : 0;
            $file->crs_four_percent_applied_invoices = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  collect($incentives[$file->file_no][$file->file_no.'_4'])->whereNotNull('fc_dt')->sum('total_invoice') : 0) : 0;
            $file->crs_one_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->whereNotNull('fc_dt')->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->crs_one_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->whereNotNull('fc_dt')->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->crs_one_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_1']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_1'])->whereNotNull('fc_dt')->sum('total_incentive_value'),2,'.','') : 0) : 0;
            $file->crs_four_percent_total_invoice_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->whereNotNull('fc_dt')->sum('total_invoice_value'),2,'.','') : 0) : 0;
            $file->crs_four_percent_total_rim_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->whereNotNull('fc_dt')->sum('total_rim_value'),2,'.','') : 0) : 0;
            $file->crs_four_percent_total_incentive_value = isset($incentives[$file->file_no]) ?( isset($incentives[$file->file_no][$file->file_no.'_4']) ?  number_format(collect($incentives[$file->file_no][$file->file_no.'_4'])->whereNotNull('fc_dt')->sum('total_incentive_value'),2,'.','') : 0) : 0;

            $file->crs_total_invoice_value =  number_format((float) $file->crs_one_percent_total_invoice_value + (float) $file->crs_four_percent_total_invoice_value,2,'.','');
            $file->crs_total_rim_value =  number_format((float) $file->crs_one_percent_total_rim_value + (float) $file->crs_four_percent_total_rim_value,2,'.','');
            $file->crs_total_incentive_value =  number_format((float) $file->crs_one_percent_total_incentive_value + (float) $file->crs_four_percent_total_incentive_value,2,'.','');
        }

        $data['incentives'] = collect($files)->filter(function($item){
            return $item->total_rim_value > 0;
        })->values();

        $data['wip_incentives'] = collect($files)->filter(function($item){
            return $item->total_remaining_incentive_value > 0;
        })->values();

        $data['bs_incentives'] = collect($files)->filter(function($item){
            return $item->bs_total_incentive_value > 0;
        })->values();
        $data['as_incentives'] = collect($files)->filter(function($item){
            return $item->as_total_incentive_value > 0;
        })->values();
        $data['bbs_incentives'] = collect($files)->filter(function($item){
            return $item->bbs_total_incentive_value > 0;
        })->values();
        $data['crs_incentives'] = collect($files)->filter(function($item){
            return $item->crs_total_incentive_value > 0;
        })->values();


        $data['total_four_percent_invoices'] = collect($data['incentives'])->sum('total_four_percent_invoices');
        $data['total_one_percent_invoices'] = collect($data['incentives'])->sum('total_one_percent_invoices');
        $data['four_percent_missed_invoices'] = collect($data['incentives'])->sum('four_percent_missed_invoices');
        $data['one_percent_missed_invoices'] = collect($data['incentives'])->sum('one_percent_missed_invoices');
        $data['one_percent_applied_invoices'] = collect($data['incentives'])->sum('one_percent_applied_invoices');
        $data['four_percent_applied_invoices'] = collect($data['incentives'])->sum('four_percent_applied_invoices');
        $data['total_rim_value'] = number_format(collect($data['incentives'])->sum('total_rim_value'),2,'.','');
        $data['total_freight_value'] = number_format(collect($data['incentives'])->sum('total_freight_value'),2,'.','');
        $data['total_insurance_value'] = number_format(collect($data['incentives'])->sum('total_insurance_value'),2,'.','');
        $data['total_one_percent_incentive_value'] = number_format(collect($data['incentives'])->sum('total_one_percent_incentive_value'),2,'.','');
        $data['total_four_percent_incentive_value'] = number_format(collect($data['incentives'])->sum('total_four_percent_incentive_value'),2,'.','');
        $data['total_incentive_value'] = number_format(collect($data['incentives'])->sum('total_incentive_value'),2,'.','');
        $data['applied_incentive_value'] = number_format(collect($data['incentives'])->sum('applied_incentive_value'),2,'.','');

        $data['one_percent_remaining_invoices'] = collect($data['wip_incentives'])->sum('one_percent_remaining_invoices');
        $data['four_percent_remaining_invoices'] = collect($data['wip_incentives'])->sum('four_percent_remaining_invoices');
        $data['total_remaining_invoice_value'] = number_format(collect($data['wip_incentives'])->sum('total_remaining_invoice_value'),2,'.','');
        $data['total_remaining_rim_value'] = number_format(collect($data['wip_incentives'])->sum('total_remaining_rim_value'),2,'.','');
        $data['total_remaining_incentive_value'] = number_format(collect($data['wip_incentives'])->sum('total_remaining_incentive_value'),2,'.','');

        //Bank
        $data['bs_one_percent_applied_invoices'] = collect($data['bs_incentives'])->sum('bs_one_percent_applied_invoices');
        $data['bs_four_percent_applied_invoices'] = collect($data['bs_incentives'])->sum('bs_four_percent_applied_invoices');
        $data['bs_total_invoice_value'] = number_format(collect($data['bs_incentives'])->sum('bs_total_invoice_value'),2,'.','');
        $data['bs_total_rim_value'] = number_format(collect($data['bs_incentives'])->sum('bs_total_rim_value'),2,'.','');
        $data['bs_total_incentive_value'] = number_format(collect($data['bs_incentives'])->sum('bs_total_incentive_value'),2,'.','');
        //Audit
        $data['as_one_percent_applied_invoices'] = collect($data['as_incentives'])->sum('as_one_percent_applied_invoices');
        $data['as_four_percent_applied_invoices'] = collect($data['as_incentives'])->sum('as_four_percent_applied_invoices');
        $data['as_total_invoice_value'] = number_format(collect($data['as_incentives'])->sum('as_total_invoice_value'),2,'.','');
        $data['as_total_rim_value'] = number_format(collect($data['as_incentives'])->sum('as_total_rim_value'),2,'.','');
        $data['as_total_incentive_value'] = number_format(collect($data['as_incentives'])->sum('as_total_incentive_value'),2,'.','');
        //Bangladesh Bank
        $data['bbs_one_percent_applied_invoices'] = collect($data['bbs_incentives'])->sum('bbs_one_percent_applied_invoices');
        $data['bbs_four_percent_applied_invoices'] = collect($data['bbs_incentives'])->sum('bbs_four_percent_applied_invoices');
        $data['bbs_total_invoice_value'] = number_format(collect($data['bbs_incentives'])->sum('bbs_total_invoice_value'),2,'.','');
        $data['bbs_total_rim_value'] = number_format(collect($data['bbs_incentives'])->sum('bbs_total_rim_value'),2,'.','');
        $data['bbs_total_incentive_value'] = number_format(collect($data['bbs_incentives'])->sum('bbs_total_incentive_value'),2,'.','');
        //Cash Received
        $data['crs_one_percent_applied_invoices'] = collect($data['crs_incentives'])->sum('crs_one_percent_applied_invoices');
        $data['crs_four_percent_applied_invoices'] = collect($data['crs_incentives'])->sum('crs_four_percent_applied_invoices');
        $data['crs_total_invoice_value'] = number_format(collect($data['crs_incentives'])->sum('crs_total_invoice_value'),2,'.','');
        $data['crs_total_rim_value'] = number_format(collect($data['crs_incentives'])->sum('crs_total_rim_value'),2,'.','');
        $data['crs_total_incentive_value'] = number_format(collect($data['crs_incentives'])->sum('crs_total_incentive_value'),2,'.','');
        $data['run_time'] = date('l, F d Y').' '.date('h:i A');

        return $data;
    }

    public function fund_position_summary($input)
    {

        $oracleDB = oracle_db();
        $file_no = isset($input['files']) ? $input['files'] : [];
        $bank = isset($input['banks']) ? $input['banks'] : [];
        $unit = isset($input['units']) ? $input['units'] : [];

        $elc_files = collect($oracleDB->table('ELC')
        ->whereNull('closedt')
        ->select('fno',DB::raw("SUBSTR(fno, 1, 1) AS unit"),'byr','bbbnk as bank')
        ->when(count($file_no) > 0,function($q) use ($file_no){
            $q->whereIn('fno',$file_no);
        })
        ->when(count($bank) > 0,function($q) use ($bank){
            $q->whereIn('bbbnk',$bank);
        })
        ->distinct()
        ->orderBy('fno','asc')
        ->get())
        ->unique()->all();

        $erp_files = collect(DB::select("SELECT f.file_no as fno,
        (SELECT u.hr_unit_short_name FROM hr_unit as u WHERE f.hr_unit = u.hr_unit_id) as unit,
        (SELECT (CASE WHEN b.b_shortname = 'LEVIS' THEN 'LVI'
                WHEN b.b_shortname = 'H&M' THEN 'HNM'
                WHEN b.b_shortname = 'G-STAR' THEN 'GST'
                WHEN b.b_shortname = 'TOPTEN' THEN 'TEN'
                WHEN b.b_shortname = 'SANMAR' THEN 'SMR'
                WHEN b.b_shortname = 'JAAGO' THEN 'JGO'
                WHEN b.b_shortname = 'Next' THEN 'NXT'
                ELSE b.b_shortname END) FROM cm_sales_contract as sc INNER JOIN mr_buyer as b ON sc.mr_buyer_b_id = b.b_id WHERE sc.file_no_id = f.id LIMIT 1) as byr,
        (SELECT  (CASE WHEN b.short_code = 'DBL' THEN 'DBM' WHEN b.short_code = 'HSBC' THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END)
         FROM cm_sales_contract as sc INNER JOIN bank as b ON sc.lc_open_bank_id = b.id WHERE sc.file_no_id = f.id LIMIT 1) as bank FROM cm_file as f WHERE f.type=1 AND f.close_date IS NULL"))
         ->whereNotNull('bank')->all();

        if(count($file_no) > 0){
            $erp_files = collect($erp_files)->whereIn('fno',$file_no)->all();
        }
        if(count($bank) > 0){
            $erp_files = collect($erp_files)->whereIn('bank',$bank)->all();
        }
        if(count($unit) > 0){
            $erp_files = collect($erp_files)->whereIn('unit',$unit)->all();
        }

        $erp_closed_flies = DB::table("cm_file")->whereNotNull('close_date')->pluck('file_no')->toArray();
        $elc_files = collect($elc_files)->whereNotIn('fno',$erp_closed_flies)->all();
        $files = collect($erp_files)->merge($elc_files)->unique('fno')->sortBy('fno');

        // $btb = $oracleDB->table('BTB_CHILD')->whereIn('fno',collect($elc_files)->pluck('fno')->all())->get();

        $bills = $oracleDB->table('IMPORT')->select('fno','bnk','pmtdt','duedt','ilc_nbr','value')->whereIn('fno',collect($elc_files)->pluck('fno')->all())->get();

        $erp_btb = DB::table('mbmcomm.btb_master as btb')
        ->join('cm_file as f','btb.file_id','f.id')
        ->join('bank as b','btb.bank_id','b.id')
        ->leftJoin('mbmcomm.cm_bank_acceptance_imp as ba','btb.id','ba.btb_master_id')
        ->select('f.file_no as fno','btb.lc_number',
        DB::raw("(CASE WHEN b.short_code='DBL' THEN 'DBM' WHEN b.short_code='HSBC'
        THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END) as bnk"),'btb.total_amend_amount','ba.id as accpt_id','ba.value','ba.dad_amount','ba.dad_date')
        ->get();


        $export = $oracleDB->table('EXPORT123_ERP_INT')->select('fno','bnk','value','ram','bsd','rdt','vsl_sail','ex_fty','REMRKS')->whereIn('fno',collect($elc_files)->pluck('fno')->all())->get();

        // $dad = $oracleDB->table('DAD')->select('fno','bnk','amount')->whereIn('fno',collect($elc_files)->pluck('fno')->all())->get();

        $erp_exports = DB::table('mbmcomm.export_master as e')
        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
        ->leftJoin('hr_unit as unit','f.hr_unit','=','unit.hr_unit_id')
        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', 'elc.id')
        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', 'buyer.b_id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', 'leanb.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as sc', 'e.shipping_company_id', '=', 'sc.id')
        ->leftJoin('mbmcomm.setup_export_hub_name as h', 'e.hub_id', '=', 'h.id')
        ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
        ->select(
        'f.file_no as fno','e.invoice_date as invdt',
        DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN
         COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' WHEN
         COALESCE(b.short_code,leanb.short_code)='CITI' THEN 'CTB'
         ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
        DB::raw("(CASE WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
        WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
        WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
        WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
        WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
        WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
        WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
         ELSE COALESCE(byr.b_shortname,buyer.b_shortname) END) as byr"),
        'unit.hr_unit_short_name as unit', DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
        'e.ex_factory_date as ex_fty','e.vessel_sail as vsl_sail',
        'e.payment_inv_sd_date as pisd','e.dad_status','ba.rdt','ba.rim_value as ram','ba.dad_amount'
        )
        ->whereIn('e.lc_type',[1,2])
        ->where('is_hub','<>',1)
        ->get();

        // $erp_sales_contracts = DB::table('cm_sales_contract as s')
        // ->join('cm_file as f','s.file_no_id','f.id')
        // ->join('hr_unit as u','f.hr_unit','u.hr_unit_id')
        // ->join('bank as b','s.lc_open_bank_id','b.id')
        // ->select("f.file_no as fno","s.lc_contract_no","u.hr_unit_short_name as unit",
        // DB::raw("(CASE WHEN b.short_code='DBL' THEN 'DBM' WHEN b.short_code='HSBC'
        // THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END) as bnk"),
        // DB::raw("(SELECT IFNULL(sa.contract_value,0) FROM cm_sales_contract_amend as sa WHERE
        //  sa.cm_sales_contract_id = s.id AND sa.lock_status = 1 ORDER BY sa.id DESC LIMIT 1) as sc_value"),
        //  DB::raw("(SELECT sa.elc_amend_date FROM cm_sales_contract_amend as sa WHERE
        //  sa.cm_sales_contract_id = s.id AND sa.lock_status = 1 ORDER BY sa.id DESC LIMIT 1) as lsd"))
        // ->get();

        $erp_sales_contracts = collect(DB::table('cm_sales_contract as sc')
        ->join('cm_file as f','sc.file_no_id','f.id')
        ->join('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->join('bank as b','sc.lc_open_bank_id','b.id')
        ->leftJoin('cm_sales_contract_amend as sca', function ($join) {
            $join->on('sc.id', '=', 'sca.cm_sales_contract_id')
                ->where('sca.lock_status', 1);
        })
        ->select(
            "f.file_no as fno","u.hr_unit_short_name as unit",
            DB::raw("(CASE WHEN b.short_code='DBL' THEN 'DBM' WHEN b.short_code='HSBC'
        THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END) as bnk"),
            'sc.id',
            'sc.lc_contract_no',
            DB::raw('sc.lsd'),
            'sc.mr_buyer_b_id',
            'sca.amend_no',
            DB::raw("
                CASE
                    WHEN sca.lsa_value IS NOT NULL AND sca.lsa_value != 0 THEN sca.lsa_value
                    ELSE sca.contract_value
                END as sc_value
            ")
        )
        ->whereIn('sca.amend_no', function($query) {
            $query->select(DB::raw('MAX(amend_no)'))
                ->from('cm_sales_contract_amend')
                ->whereColumn('cm_sales_contract_id', 'sc.id')
                ->where('lock_status', 1)
                ->groupBy('cm_sales_contract_id');
        })
        ->orderBy('sca.amend_no', 'desc')
        ->orderBy('sc.contract_issue_date','asc')
        ->get())->sortBy('amend_no')->map(function($q){
            if($q->mr_buyer_b_id == 44)
            {
                $q->sc_value = number_format(($q->sc_value - ($q->sc_value * 0.06)),2,'.','');
            }else{
                $q->sc_value = number_format($q->sc_value,2,'.','');
            }
            return $q;
        })->values();

        $psf_data = DB::table('mbmcomm.bank_psf as p')
        ->select('p.withdrawal_amount as value',DB::raw("(CASE WHEN b.short_code='DBL' THEN 'DBM' WHEN b.short_code='HSBC'
        THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END) as bnk"), DB::raw("(CASE WHEN byr.b_shortname = 'LEVIS' THEN 'LVI'
        WHEN byr.b_shortname = 'H&M' THEN 'HNM'
        WHEN byr.b_shortname = 'G-STAR' THEN 'GST'
        WHEN byr.b_shortname = 'TOPTEN' THEN 'TEN'
        WHEN byr.b_shortname = 'SANMAR' THEN 'SMR'
        WHEN byr.b_shortname = 'JAAGO' THEN 'JGO'
        WHEN byr.b_shortname = 'Next' THEN 'NXT'
         ELSE byr.b_shortname END) as byr"),'u.hr_unit_short_name as unit','f.file_no as fno')
        ->leftJoin('cm_file as f','p.file_id','=','f.id')
        ->leftJoin('cm_sales_contract as s','p.sales_contract_id','=','s.id')
        ->leftJoin('bank as b','p.bank_id','=','b.id')
        ->leftJoin('mr_buyer as byr','p.buyer_id','=','byr.b_id')
        ->leftJoin('hr_unit as u','p.unit_id','=','u.hr_unit_id')
        ->where('p.status','<>',1)
        ->get();

        $others_withdrawal_data = DB::table('mbmcomm.bank_others_withdraw as p')
        ->select('p.withdrawal_amount as value',DB::raw("(CASE WHEN b.short_code='DBL' THEN 'DBM' WHEN b.short_code='HSBC'
        THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END) as bnk"), DB::raw("(CASE WHEN byr.b_shortname = 'LEVIS' THEN 'LVI'
        WHEN byr.b_shortname = 'H&M' THEN 'HNM'
        WHEN byr.b_shortname = 'G-STAR' THEN 'GST'
        WHEN byr.b_shortname = 'TOPTEN' THEN 'TEN'
        WHEN byr.b_shortname = 'SANMAR' THEN 'SMR'
        WHEN byr.b_shortname = 'JAAGO' THEN 'JGO'
        WHEN byr.b_shortname = 'Next' THEN 'NXT'
         ELSE byr.b_shortname END) as byr"),'u.hr_unit_short_name as unit','f.file_no as fno','tf.file_no as to_fno',
         DB::raw("(CASE WHEN tb.short_code='DBL' THEN 'DBM' WHEN tb.short_code='HSBC'
        THEN 'HBC' WHEN tb.short_code='CITI' THEN 'CTB' ELSE tb.short_code END) as to_bnk"),'p.type')
        ->leftJoin('cm_file as f','p.file_id','=','f.id')
        ->leftJoin('cm_file as tf','p.to_file_id','=','tf.id')
        ->leftJoin('cm_sales_contract as s','p.sales_contract_id','=','s.id')
        ->leftJoin('bank as b','p.bank_id','=','b.id')
        ->leftJoin('bank as tb','p.to_bank_id','=','tb.id')
        ->leftJoin('mr_buyer as byr','p.buyer_id','=','byr.b_id')
        ->leftJoin('hr_unit as u','p.unit_id','=','u.hr_unit_id')
        ->get();


        $elcFiles = [];

        foreach ($files as $file) {

            if($file->unit == 'G' || $file->unit == 'g')
            {
                $file->unit_name = 'MBM';
            }elseif ($file->unit == 'C' || $file->unit == 'c') {
                $file->unit_name = 'CEIL';
            }elseif ($file->unit == 'A' || $file->unit == 'a') {
                $file->unit_name = 'AQL';
            }else{
                if(in_array($file->unit,['MBM','CEIL','AQL','FCL','GSL']))
                {
                    $file->unit_name = $file->unit;
                }else{
                    $file->unit_name = 'HO';
                }
            }

            // $btb_amount = number_format(collect($btb)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('amount'),2,'.','');
            $btb_amount = number_format(collect($erp_btb)->where('fno',$file->fno)->where('bnk',$file->bank)->unique('lc_number')->sum('total_amend_amount'),2,'.','');

            // $lcAmount = $oracleDB->select("SELECT SUM(elc_amount) AS lc_amount
            // FROM ELC_AMND
            // WHERE elcno IN (SELECT  DISTINCT ELC_NO FROM elc_f_main WHERE fno = '$file->fno' AND bbbnk= '$file->bank')
            // ");
            $sc = $oracleDB->select("SELECT SUM(elc_amount) AS lc_amount, MAX(elcno) as elcno
            FROM ELC_AMND
            WHERE elcno IN (SELECT  DISTINCT ELC_NO FROM elc_f_main WHERE fno = '$file->fno' AND bbbnk= '$file->bank')
            ");

            $lc_amount = number_format(collect($erp_sales_contracts)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('sc_value'),2,'.','');
            if(!in_array($sc[0]->elcno,collect($erp_sales_contracts)->where('fno',$file->fno)->where('bnk',$file->bank)->pluck('lc_contract_no')->all()))
            {
                $lc_amount += number_format($sc[0]->lc_amount,2,'.','');
            }

            $btb_percentage = $lc_amount > 0 && $btb_amount > 0 ? (int) round(($btb_amount * 100) / $lc_amount) : 0;

            $bills_paid = number_format(collect($erp_btb)->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('accpt_id')
            ->whereNotNull('dad_date')
            ->sum('value'),2,'.','');

            $bills_paid += number_format(collect($bills)//Oracle
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('pmtdt')
            ->where('ilc_nbr','<>','FOC')
            ->sum('value'),2,'.','');

            $bills_due = number_format(collect($erp_btb)->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('accpt_id')
            ->whereNull('dad_date')
            ->sum('value'),2,'.','');

            $bills_due += number_format(collect($bills)//Oracle
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNull('pmtdt')
            ->whereNotNull('duedt')
            ->where('ilc_nbr','<>','FOC')
            ->sum('value'),2,'.','');

            $accp_due = $btb_amount - $bills_paid - $bills_due;

            // $export_done = number_format(collect($export)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('value'),2,'.','');
            // $export_done += number_format(collect($erp_exports)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('value'),2,'.','');

            $export_realize = number_format(collect($export)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('ram'),2,'.','');
            $export_realize += number_format(collect($erp_exports)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('ram'),2,'.','');

            // $ex_percentage = $exp_percentage >= 80 ? 0 : 75;
            $ex_percentage = $lc_amount > 0 ? number_format($lc_amount * 0.75,2,'.','') : 0;
            // $x = $ex_percentage - $btb_percentage;

            // $btb_due = $x > 0 ? (($lc_amount) * ($x/100)) : 0;
            $btb_due = ($ex_percentage - $btb_amount) > 0 ? ($ex_percentage - $btb_amount) : 0;

            $total_lib = $bills_due + $accp_due;

            $dm =  number_format(collect($export)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNull('ex_fty')
            ->whereNull('remarks')
            ->sum('value'),2,'.','');
            $dm += number_format(collect($erp_exports)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('invdt')
            ->whereNull('ex_fty')
            ->sum('value'),2,'.','');

            $xf = number_format(collect($export)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('ex_fty')
            ->whereNull('vsl_sail')
            ->sum('value'),2,'.','');
            $xf += number_format(collect($erp_exports)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('ex_fty')
            ->whereNull('vsl_sail')
            ->sum('value'),2,'.','');

            $xbd = number_format(collect($export)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('vsl_sail')
            ->whereNull('bsd')
            ->sum('value'),2,'.','');
            $xbd += number_format(collect($erp_exports)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('vsl_sail')
            ->whereNull('pisd')
            ->sum('value'),2,'.','');

            $sfp = number_format(collect($export)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('bsd')
            ->whereNull('rdt')
            ->sum('value'),2,'.','');
            $sfp += number_format(collect($erp_exports)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('pisd')
            ->where('dad_status',2)
            ->sum('value'),2,'.','');

            $export_done = $export_realize + $dm + $xf + $xbd + $sfp;
            $exp_percentage = $lc_amount > 0 && $export_done > 0 ? (int) round(($export_done * 100) / $lc_amount) : 0;

            $exp_s_ship = 0;

            $file_sc_data = collect($erp_sales_contracts)->where('fno',$file->fno)->sortByDesc('lsd')->first();
            $lsd = '';
            if(!empty($file_sc_data))
            {
                $lsd = $file_sc_data->lsd;
                $lsd_extend = date('Y-m-d',strtotime($file_sc_data->lsd.' + 15 days')) ;
                if($lsd)
                {
                    if(collect($erp_exports)->whereBetween('invdt',[$lsd,$lsd_extend])->count() == 0 && $xbd == 0 && $xf == 0 && $dm == 0)
                    {
                        $exp_s_ship = $lc_amount - $export_done;
                    }
                }
            }

            $export_due = $exp_s_ship > 0 ? 0 : ($lc_amount - $export_done);

            // $total_receivable = $sfp + $xbd + $xf + $dm + $export_due;
            $total_receivable = $export_due * 0.95;

            $others_withdraw = number_format(collect($others_withdrawal_data)->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->where('type',1)
            ->sum('value'),2,'.','');

            $file_dad_transfer = number_format(collect($others_withdrawal_data)->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->where('type',2)
            ->sum('value'),2,'.','');

            $file_dad_rcv = number_format(collect($others_withdrawal_data)->where('to_fno',$file->fno)
            ->where('to_bnk',$file->bank)
            ->where('type',2)
            ->sum('value'),2,'.','');

            $dad_balance = ($export_realize - ($bills_paid + $others_withdraw + $file_dad_transfer))+$file_dad_rcv;
            // dd($export_realize,$bills_paid, $others_withdraw, $file_dad_transfer,$file_dad_rcv);
            // $dad_balance = number_format(collect($dad)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('amount'),2,'.','');
            // $dad_balance += number_format(collect($erp_exports)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('dad_amount'),2,'.','');

            // $total_fund = (($sfp + $xbd + $xf + $dm + $export_due)  * .90) + $dad_balance;
            $psf = number_format(collect($psf_data)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->sum('value'),2,'.','');

            // $total_fund = ($export_done + $dad_balance) - $psf;
            $total_fund = (($psf + $xbd + $xf +$dm +$sfp+$export_due) * 0.9) + $dad_balance;

            $net_position = $total_fund - $total_lib;

            $reconciled_btb = $export_due == 0 ? ($export_done > 0 ? (int) round(($btb_amount/$export_done)*100) : 0) : 0;



            $file->btb_opened = number_format($btb_amount,2,'.','');
            $file->btb_percentage = (int) $btb_percentage;
            $file->ex_percentage = number_format($ex_percentage,2,'.','');
            $file->bills_due = number_format($bills_due,2,'.','');
            $file->bills_paid = number_format($bills_paid,2,'.','');
            $file->accp_due = number_format($accp_due,2,'.','');
            $file->btb_due = number_format($btb_due,2,'.','');
            $file->total_lib = number_format($total_lib,2,'.','');
            $file->exp_order_value = number_format($lc_amount,2,'.','');
            $file->export_done = number_format($export_done,2,'.','');
            $file->export_realize = number_format($export_realize,2,'.','');
            $file->exp_percentage = (int) $exp_percentage;
            $file->sfp = number_format($sfp,2,'.','');
            $file->xbd = number_format($xbd,2,'.','');
            $file->xf = number_format($xf,2,'.','');
            $file->dm = number_format($dm,2,'.','');
            $file->exp_s_ship = number_format($exp_s_ship,2,'.','');
            $file->export_due = number_format($export_due,2,'.','');
            $file->total_receivable = number_format($total_receivable,2,'.','');
            $file->psf = number_format($psf,2,'.','');
            $file->others_withdraw = number_format($others_withdraw,2,'.','');
            $file->dad_balance = number_format($dad_balance,2,'.','');
            $file->total_fund = number_format($total_fund,2,'.','');
            $file->net_position = number_format($net_position,2,'.','');
            $file->reconciled_btb = $reconciled_btb;
            $file->lsd = $lsd;

            // dd($file);
            if(isset($input['units'])){
                if(collect($input['units'])->contains($file->unit_name))
                {
                    $elcFiles[] = $file;
                }
            }else{
                $elcFiles[] = $file;
            }

        }

        $report_data = collect($elcFiles)->groupBy('bank',true)->map(function($q,$key) use ($input){

            $bank = new stdClass;
            $bank->name = $key;
            $bank->units = collect($q)->groupBy('unit_name')->map(function($u) use ($input){
                $unit = new stdClass;
                $unit->unit_name = collect($u)->first()->unit_name;
                $unit->files = collect($u)->all();
                $unit->unit_total_btb_opened = number_format(collect($u)->sum('btb_opened'),2,'.','');
                $unit->unit_total_ex_percentage = number_format(collect($u)->sum('ex_percentage'),2,'.','');
                $unit->unit_total_bills_due = number_format(collect($u)->sum('bills_due'),2,'.','');
                $unit->unit_total_bills_paid = number_format(collect($u)->sum('bills_paid'),2,'.','');
                $unit->unit_total_accp_due = number_format(collect($u)->sum('accp_due'),2,'.','');
                $unit->unit_total_btb_due = number_format(collect($u)->sum('btb_due'),2,'.','');
                $unit->unit_total_lib = number_format(collect($u)->sum('total_lib'),2,'.','');
                $unit->unit_total_exp_order_value = number_format(collect($u)->sum('exp_order_value'),2,'.','');
                $unit->unit_total_export_done = number_format(collect($u)->sum('export_done'),2,'.','');
                $unit->unit_total_export_realize = number_format(collect($u)->sum('export_realize'),2,'.','');
                $unit->unit_total_sfp = number_format(collect($u)->sum('sfp'),2,'.','');
                $unit->unit_total_xbd = number_format(collect($u)->sum('xbd'),2,'.','');
                $unit->unit_total_xf = number_format(collect($u)->sum('xf'),2,'.','');
                $unit->unit_total_dm = number_format(collect($u)->sum('dm'),2,'.','');
                $unit->unit_total_exp_s_ship = number_format(collect($u)->sum('exp_s_ship'),2,'.','');
                $unit->unit_total_export_due = number_format(collect($u)->sum('export_due'),2,'.','');
                $unit->unit_total_receivable = number_format(collect($u)->sum('total_receivable'),2,'.','');
                $unit->unit_total_psf = number_format(collect($u)->sum('psf'),2,'.','');
                $unit->unit_total_others_withdraw = number_format(collect($u)->sum('others_withdraw'),2,'.','');
                $unit->unit_total_dad_balance = number_format(collect($u)->sum('dad_balance'),2,'.','');
                $unit->unit_total_total_fund = number_format(collect($u)->sum('total_fund'),2,'.','');
                $unit->unit_total_net_position = number_format(collect($u)->sum('net_position'),2,'.','');
                return $unit;

            })->filter()->all();
            $bank->bank_total_btb_opened = number_format(collect($q)->sum('btb_opened'),2,'.','');
            $bank->bank_total_ex_percentage = number_format(collect($q)->sum('ex_percentage'),2,'.','');
            $bank->bank_total_bills_due = number_format(collect($q)->sum('bills_due'),2,'.','');
            $bank->bank_total_bills_paid = number_format(collect($q)->sum('bills_paid'),2,'.','');
            $bank->bank_total_accp_due = number_format(collect($q)->sum('accp_due'),2,'.','');
            $bank->bank_total_btb_due = number_format(collect($q)->sum('btb_due'),2,'.','');
            $bank->bank_total_lib = number_format(collect($q)->sum('total_lib'),2,'.','');
            $bank->bank_total_exp_order_value = number_format(collect($q)->sum('exp_order_value'),2,'.','');
            $bank->bank_total_export_done = number_format(collect($q)->sum('export_done'),2,'.','');
            $bank->bank_total_export_realize = number_format(collect($q)->sum('export_realize'),2,'.','');
            $bank->bank_total_sfp = number_format(collect($q)->sum('sfp'),2,'.','');
            $bank->bank_total_xbd = number_format(collect($q)->sum('xbd'),2,'.','');
            $bank->bank_total_xf = number_format(collect($q)->sum('xf'),2,'.','');
            $bank->bank_total_dm = number_format(collect($q)->sum('dm'),2,'.','');
            $bank->bank_total_exp_s_ship = number_format(collect($q)->sum('exp_s_ship'),2,'.','');
            $bank->bank_total_export_due = number_format(collect($q)->sum('export_due'),2,'.','');
            $bank->bank_total_receivable = number_format(collect($q)->sum('total_receivable'),2,'.','');
            $bank->bank_total_psf = number_format(collect($q)->sum('psf'),2,'.','');
            $bank->bank_total_others_withdraw = number_format(collect($q)->sum('others_withdraw'),2,'.','');
            $bank->bank_total_dad_balance = number_format(collect($q)->sum('dad_balance'),2,'.','');
            $bank->bank_total_total_fund = number_format(collect($q)->sum('total_fund'),2,'.','');
            $bank->bank_total_net_position = number_format(collect($q)->sum('net_position'),2,'.','');
            return $bank;
        })->filter()->all();

        $fund_position_report = new stdClass;
        $fund_position_report->banks = $report_data;
        $fund_position_report->grand_total_btb_opened = number_format(collect($report_data)->sum('bank_total_btb_opened'),2,'.','');
        $fund_position_report->grand_total_ex_percentage = number_format(collect($report_data)->sum('bank_total_ex_percentage'),2,'.','');
        $fund_position_report->grand_total_bills_due = number_format(collect($report_data)->sum('bank_total_bills_due'),2,'.','');
        $fund_position_report->grand_total_bills_paid = number_format(collect($report_data)->sum('bank_total_bills_paid'),2,'.','');
        $fund_position_report->grand_total_accp_due = number_format(collect($report_data)->sum('bank_total_accp_due'),2,'.','');
        $fund_position_report->grand_total_btb_due = number_format(collect($report_data)->sum('bank_total_btb_due'),2,'.','');
        $fund_position_report->grand_total_lib = number_format(collect($report_data)->sum('bank_total_lib'),2,'.','');
        $fund_position_report->grand_total_exp_order_value = number_format(collect($report_data)->sum('bank_total_exp_order_value'),2,'.','');
        $fund_position_report->grand_total_export_done = number_format(collect($report_data)->sum('bank_total_export_done'),2,'.','');
        $fund_position_report->grand_total_export_realize = number_format(collect($report_data)->sum('bank_total_export_realize'),2,'.','');
        $fund_position_report->grand_total_sfp = number_format(collect($report_data)->sum('bank_total_sfp'),2,'.','');
        $fund_position_report->grand_total_xbd = number_format(collect($report_data)->sum('bank_total_xbd'),2,'.','');
        $fund_position_report->grand_total_xf = number_format(collect($report_data)->sum('bank_total_xf'),2,'.','');
        $fund_position_report->grand_total_dm = number_format(collect($report_data)->sum('bank_total_dm'),2,'.','');
        $fund_position_report->grand_total_exp_s_ship = number_format(collect($report_data)->sum('bank_total_exp_s_ship'),2,'.','');
        $fund_position_report->grand_total_export_due = number_format(collect($report_data)->sum('bank_total_export_due'),2,'.','');
        $fund_position_report->grand_total_receivable = number_format(collect($report_data)->sum('bank_total_receivable'),2,'.','');
        $fund_position_report->grand_total_psf = number_format(collect($report_data)->sum('bank_total_psf'),2,'.','');
        $fund_position_report->grand_total_others_withdraw = number_format(collect($report_data)->sum('bank_total_others_withdraw'),2,'.','');
        $fund_position_report->grand_total_dad_balance = number_format(collect($report_data)->sum('bank_total_dad_balance'),2,'.','');
        $fund_position_report->grand_total_total_fund = number_format(collect($report_data)->sum('bank_total_total_fund'),2,'.','');
        $fund_position_report->grand_total_net_position = number_format(collect($report_data)->sum('bank_total_net_position'),2,'.','');
        $fund_position_report->run_time = date('l, F d Y').' '.date('h:i A');
        return $fund_position_report;
    }

    public function overdue_report($input)
    {
        $to_date = isset($input['to_Date']) ? isset($input['to_Date']) :  date('Y-m-d');
        $buyer = isset($input['buyers']) ? $input['buyers'] : [];
        $files = isset($input['files']) ? $input['files'] : [];

        $overdue_po = DB::table('mbmcomm.export_child_po_info as epo')
                    ->leftJoin('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
                    ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                    ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
                    ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                    ->leftJoin('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
                    ->leftJoin('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
                    ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                    ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                    ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                    ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                    ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                    ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name','e.invoice_no as invno','e.invoice_date as invdt',
                    DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                    "mr_buyer.b_shortname as byr",
                    DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                    DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                    'e.ex_factory_date as ex_fty','e.ex_factory_date as exp_fty_date',
                    'e.bl_date',
                    'e.bank_sub_date as bsd',
                    'po.po_no','epo.unit_price as upx',
                    'epo.inv_qty as qty','epo.value as po_value','o.order_code as mbm_order',
                    DB::raw("(CASE
                    WHEN mr_buyer.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.bl_date
                    WHEN mr_buyer.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
                    'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL 90 DAY)
                    WHEN mr_buyer.b_shortname = 'H&M' AND  des.cnt_name IN  ('Chile','Taiwan','India','Philippines','Serbia','Peru','Korea','Canada') THEN LAST_DAY(DATE_ADD(e.bl_date,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.bl_date, INTERVAL (mr_buyer.ageing) DAY) END) as expected_dt"))
                    ->whereNotNull('e.bl_date')
                    ->whereNotNull('e.ex_factory_date')
                    ->where('e.dad_status',2)
                    ->whereIn('e.lc_type',[1,2])
                    ->when(count($buyer) > 0,function($q) use ($buyer){
                        $q->whereIn('e.buyer_id',$buyer);
                    })
                    ->when(count($files) > 0,function($q) use ($files){
                        $q->whereIn('f.file_no',$files);
                    })
                    ->whereRaw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN DATE_ADD(e.bl_date,INTERVAL 7 DAY)
                    WHEN mr_buyer.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
                    'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL 97 DAY)
                    WHEN mr_buyer.b_shortname = 'H&M' AND  des.cnt_name IN  ('Chile','Taiwan','India','Philippines','Serbia','Peru','Korea','Canada') THEN LAST_DAY(DATE_ADD(e.bl_date,INTERVAL 70 DAY))
                    ELSE DATE_ADD(e.bl_date, INTERVAL (7+mr_buyer.ageing) DAY) END) BETWEEN ? AND ?",['2023-01-01',$to_date])
                    ->get();

        $data['master_data'] = collect($overdue_po)->where('byr','<>','JNF')->map(function($q){
            $startDate = $q->expected_dt;
            $endDate = date('Y-m-d');
            $date1 = new DateTime($startDate);
            $date2 = new DateTime($endDate);
            $q->overdue_days  = $date2->diff($date1)->format('%a');
            return $q;
        })->sortByDesc('overdue_days')->values();
        $data['po_value'] = collect($overdue_po)->where('byr','<>','JNF')->sum('po_value');
        $data['invoice_value'] = number_format(array_sum(collect($overdue_po)->where('byr','<>','JNF')->groupBy('invno')->map(function($q){
            return collect($q)->first()->value;
        })->values()->all()),2,'.','');

        $data['jnf_invoice_value'] = number_format(array_sum(collect($overdue_po)->where('byr','JNF')->groupBy('invno')->map(function($q){
            return collect($q)->first()->value;
        })->values()->all()),2,'.','');

        $data['diff_value'] = number_format($data['po_value'] - $data['invoice_value'],2,'.','');
        $data['run_time']   = date('l, F d Y').' '.date('h:i A');
        return $data;
    }

    public function monthly_plan_report($input)
    {
        $unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        $buyer_ids = isset($input['buyers']) ? $input['buyers'] : [];
        $from_date = isset($input['from_date']) ? $input['from_date'] : date('Y-m-01');
        $to_date = isset($input['to_date']) ? $input['to_date'] : date('Y-m-t');

        $master_data = DB::table('mr_purchase_order as x')
        ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
        ->leftJoin('hr_unit as hu','o.unit_id','hu.hr_unit_id')
        ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
        ->selectRaw("hu.hr_unit_short_name as unit,(CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN mb.b_shortname = 'H&M' THEN 'HNM'
            WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
            WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN mb.b_shortname = 'Next' THEN 'NXT'
            WHEN mb.b_shortname = 'L&F' THEN 'LNF'
            WHEN mb.b_shortname = 'K&F' THEN 'KNF'
            ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,
            REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,x.po_ex_fty,
            mb.ageing as buyer_ageing,(CASE WHEN mb.b_shortname = 'LEVIS' AND (
            des.cnt_name = 'Turkey'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL 90 DAY)
            WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL 63 DAY))
            ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt")
        ->whereBetween('x.po_ex_fty',[$from_date,$to_date])
        ->when($unit_id != '',function($q) use ($unit_id){
            $q->where('o.unit_id',$unit_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
        })
        ->orderBy('x.po_ex_fty','asc')
        ->get();

        $data['master_data'] = $master_data;
        $data['total_qty'] = collect($master_data)->sum('po_qty');
        $data['total_value'] = number_format(collect($master_data)->sum('value'),2,'.','');
        $data['from_month_value'] = number_format(collect($master_data)->whereBetween('expected_dt',[$from_date,date('Y-m-t',strtotime($from_date))])->sum('value'),2,'.','');
        $data['next_month_value'] = number_format(collect($master_data)->whereNotBetween('expected_dt',[$from_date,date('Y-m-t',strtotime($from_date))])->sum('value'),2,'.','');
        $data['from_month']   = date('F',strtotime($from_date));
        $data['run_time']   = date('l, F d Y').' '.date('h:i A');
        return $data;
    }

    public function fund_position_forecasting_report($input){

        $this->current_date = date('Y-m-d');
        $this->from_date = isset($input['from_date']) ? $input['from_date'] : date('Y-m-01');
        $this->to_date = isset($input['to_date']) ? $input['to_date'] : date('Y-m-t',strtotime($this->from_date.' +2 months'));

         //Start :: Payable Data
        $paid_data = $this->monthly_paid();
  
        $payable_data = $this->monthly_payable();
        $payable_carry_forward_data = $this->monthly_payable_carry_forward();

        $paid_value = $paid_data->groupBy('month_year')->map(function($q){
            return round($q->sum('dad_amount'));
        });
        $payable_value = $payable_data->groupBy('month_year')->map(function($q){
            return round($q->sum('value'));
        });
        $payable_due_value = $payable_carry_forward_data->groupBy('month_year')->map(function($q){
            return round($q->sum('value'));
        });
         //End :: Payable Data

        //Start :: Receivable Data
        $receivable_data = $this->monthly_receivable_as_per_plan_report($input);
        
        $order_stage_value = collect($receivable_data['order_stage_data'])->groupBy('reporting_month')->map(function($q){
            return round($q->sum('value'));
        });
        $po_stage_value = collect($receivable_data['po_stage_data'])->groupBy('reporting_month')->map(function($q){
            return round($q->sum('value'));
        });
        $invoice_stage_value = collect($receivable_data['invoice_stage_data'])->groupBy('reporting_month')->map(function($q){
            return round($q->sum('value'));
        });
        $bl_stage_value = collect($receivable_data['bl_stage_data'])->groupBy('reporting_month')->map(function($q){
            return round($q->sum('value'));
        });
        $rcv_stage_value = collect($receivable_data['rcv_stage_data'])->groupBy('reporting_month')->map(function($q){
            return round($q->sum('value'));
        });
        $bl = collect($receivable_data['bl_stage_data'])
            ->groupBy('reporting_month')
            ->map(fn($q) => $q->pluck('export_id')->unique()->filter()->toArray());

        $rcv = collect($receivable_data['rcv_stage_data'])
            ->groupBy('reporting_month')
            ->map(fn($q) => $q->pluck('export_id')->unique()->filter()->toArray());

        $this->export_ids = $bl->mergeRecursive($rcv)->map(fn($ids) => 
            collect($ids)->flatten()->unique()->filter()->values()->toArray()
        );

        //End :: Receivable Data

        //Start :: Discounting Data
        
        //End :: Discounting Data

        
        $months = [];
        list($total_receivable,$total_payable,$total_discount,$total_adjustment,
        $total_invoice,$total_bl,$total_received,$total_po,$total_order
        ) =[0,0,0,0,0,0,0,0,0]; 
        $month_wise_total = [];
        $current_date = $this->from_date;
        while (strtotime($current_date) <= strtotime($this->to_date)) {
            $start_of_month = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month = date('Y-m',strtotime($start_of_month)) == date('Y-m') ? date('Y-m-d') : date('Y-m-t', strtotime($current_date));    // End of the month
            $month_year = date('Y-m',strtotime($start_of_month));
            $full_month_name = date('M-Y',strtotime($start_of_month));

            $invoice_ids =  $this->export_ids[$month_year] ?? [];
            $discounting_data = $this->discounting($invoice_ids);
            // $adjustment_data = $this->adjustment($invoice_ids);

            $discount = round($discounting_data->sum('discount_value'));
            // $adjustment =  round($adjustment_data->sum('adjustment_amomunt'));
            $adjustment = 0;
            $payable = ($payable_value[$month_year] ?? 0)+($payable_due_value[$month_year] ?? 0)+($paid_value[$month_year] ?? 0);
            $total_payable += $payable;

            $invoice = $invoice_stage_value[$month_year] ?? 0;
            $total_invoice += $invoice;
            $bl = $bl_stage_value[$month_year] ?? 0;
            $total_bl += $bl;
            $received = $rcv_stage_value[$month_year] ?? 0;
            $total_received += $received;
            $po = $po_stage_value[$month_year] ?? 0;
            $total_po += $po;
            $order = $order_stage_value[$month_year] ?? 0;
            $total_order += $order;
            $total = $invoice + $bl + $received + $po + $order;
            $total_receivable += $total;

            $receivable_data = compact('invoice','bl','received','po','order','total');

            // $discount = ($discount_value[$month_year] ?? 0);
            $total_discount += $discount;

            // $adjustment = ($adjustment_value[$month_year] ?? 0);
            $total_adjustment += $adjustment;

            $month_wise_total[$month_year] = round(($total+$adjustment) - ($payable + $discount));
            $months[] = [
                'start' => $start_of_month,
                'end' => $end_of_month,
                'month_year' => $month_year,
                'month_name' => $full_month_name,
                'payable' => $payable,
                'receivable' => $receivable_data,
                'discount' => $discount,
                'adjustment' => $adjustment,
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }

        $grand_total =  round(($total_receivable+$total_adjustment) - ($total_payable + $total_discount));

        // dd($months, $month_wise_total, $grand_total, $total_invoice, $total_bl, $total_received, $total_po, $total_order);

        return compact('months','month_wise_total','grand_total','total_invoice','total_bl','total_received','total_po','total_order', 'total_payable', 'total_discount', 'total_receivable','total_adjustment');
    }

    private function monthly_payable()
    {
        $btbTyeps =  [
            '0' => 'Regular',
            '1' => 'TT',
            '3' => 'Chemical',
            '4' => 'Machinaries',
            '5' => 'RTGS',
            '6' => 'Others',
            '7' => 'Trading',
        ];
        $lc_types   = DB::table('mbmcomm.setup_lc_type')->pluck('lc_type_name','id')->toArray();
        $tenor      = DB::table('mbmcomm.setup_btb_from_date')->pluck('name','id')->toArray();
        $currencies = DB::table('currencies')->pluck('currency_name','id')->toArray();
        
        $data = DB::table("mbmcomm.cm_bank_acceptance_imp as a")
        ->join('mbmcomm.btb_master as btb','a.btb_master_id','btb.id')
        ->join('bank as bnk','btb.bank_id','bnk.id')
        ->join('cm_file as f','btb.file_id','f.id')
        ->join('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->join('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->whereNull('a.dad_date')
        ->where('a.dad_status','<>',1)
        ->when($this->from_date && $this->to_date,fn($q) => $q->whereBetween('a.due_date',[$this->from_date,$this->to_date]))
        ->select('btb.id','f.file_no','btb.lc_number','btb.total_amend_amount as lc_value','btb.btb_type','btb.bank_id',
        'sup.sup_name as supplier_name','bnk.short_code as bank','btb.lc_period as applicant_payment_term_at_bank','sup.cnt_id','f.hr_unit as unit_id','u.hr_unit_short_name as unit',
        'btb.supplier_period as supplier_payment_term','btb.from_date_id','btb.lc_currency as currency','btb.lc_status as status','btb.lc_type_id','btb.lc_date',
        'a.bank_bill_no','a.value','a.acceptance_date','a.due_date','a.supplier_due_date','a.exchange_rate','a.acceptance_comm','a.days_of_int','a.interest_rate',
        'a.interest_amount','a.dad_amount','a.dad_date','a.reimbursement_charge','a.id as acceptance_id',DB::raw("DATE_FORMAT(a.due_date,'%b-%Y') as month_year"),
        DB::raw("CONCAT_WS('_',f.hr_unit,btb.bank_id,DATE_FORMAT(a.due_date,'%b-%Y')) as grp_key"),
        DB::raw("DATE_FORMAT(a.due_date,'%Y-%m') as month_year"),
         DB::raw("CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         WHEN btb.mr_cat_id = '6' THEN 'STONE ATTACHMENT'
         ELSE 'FAB & ACC' END AS item")
        )
        ->orderBy('btb.id','asc')
        ->get();

        $this->units = array_merge($this->units,$data->pluck('unit_id')->unique()->filter()->toArray());
        $this->banks = array_merge($this->banks,$data->pluck('bank_id')->unique()->filter()->toArray());
        $acceptanceIds    = $data->pluck('acceptance_id')->toArray();
        $cntIds           = $data->pluck('cnt_id')->unique()->filter()->toArray();
        $counties         = DB::table('mr_country')->whereIn('cnt_id',$cntIds)->pluck('cnt_name','cnt_id')->toArray();
        $imports          = DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm','im.ship_mode_id','sm.id')
        ->whereIn('im.cm_bank_acpt_id',$acceptanceIds)
        ->select('im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','sm.shipping_mode_name as ship_mode',
        'im.inv_no as invoice_no','im.inv_date as invoice_date','im.cm_bank_acpt_id','im.container_unstaff_date',
        'im.package as pkg','im.pkg_value as value','im.fab_qty as fabric_qty','im.assessment as assesment_date','im.delivery as delivery_date')
        ->get()
        ->groupBy('cm_bank_acpt_id');

        foreach ($data as $key => &$value) {
            $value->country         = $counties[$value->cnt_id] ?? null;
            $value->lc_type         = $lc_types[$value->lc_type_id] ?? null;
            $value->tenor           = $tenor[$value->from_date_id] ?? null;
            $value->currency        = $currencies[$value->currency] ?? null;
            $value->consignments    = $imports[$value->acceptance_id] ?? [];
            $value->lc_number       = (string) $value->lc_number;
        }

        return $data;
    }

    private function monthly_paid()
    {
        $btbTyeps =  [
            '0' => 'Regular',
            '1' => 'TT',
            '3' => 'Chemical',
            '4' => 'Machinaries',
            '5' => 'RTGS',
            '6' => 'Others',
            '7' => 'Trading',
        ];
        $lc_types   = DB::table('mbmcomm.setup_lc_type')->pluck('lc_type_name','id')->toArray();
        $tenor      = DB::table('mbmcomm.setup_btb_from_date')->pluck('name','id')->toArray();
        $currencies = DB::table('currencies')->pluck('currency_name','id')->toArray();
        
        $data = DB::table("mbmcomm.cm_bank_acceptance_imp as a")
        ->join('mbmcomm.btb_master as btb','a.btb_master_id','btb.id')
        ->join('bank as bnk','btb.bank_id','bnk.id')
        ->join('cm_file as f','btb.file_id','f.id')
        ->join('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->join('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->where('a.dad_status',1)
        ->when($this->from_date && $this->to_date,fn($q) => $q->whereBetween('a.dad_date',[$this->from_date,$this->to_date]))
        ->select('btb.id','f.file_no','btb.lc_number','btb.total_amend_amount as lc_value','btb.btb_type','btb.bank_id',
        'sup.sup_name as supplier_name','bnk.short_code as bank','btb.lc_period as applicant_payment_term_at_bank','sup.cnt_id','f.hr_unit as unit_id','u.hr_unit_short_name as unit',
        'btb.supplier_period as supplier_payment_term','btb.from_date_id','btb.lc_currency as currency','btb.lc_status as status','btb.lc_type_id','btb.lc_date',
        'a.bank_bill_no','a.value','a.acceptance_date','a.due_date','a.supplier_due_date','a.exchange_rate','a.acceptance_comm','a.days_of_int','a.interest_rate',
        'a.interest_amount','a.dad_amount','a.dad_date','a.reimbursement_charge','a.id as acceptance_id',DB::raw("DATE_FORMAT(a.dad_date,'%b-%Y') as month_year"),
        DB::raw("CONCAT_WS('_',f.hr_unit,btb.bank_id,DATE_FORMAT(a.dad_date,'%b-%Y')) as grp_key"),
        DB::raw("DATE_FORMAT(a.dad_date,'%Y-%m') as month_year"),
         DB::raw("CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         WHEN btb.mr_cat_id = '6' THEN 'STONE ATTACHMENT'
         ELSE 'FAB & ACC' END AS item")
        )
        ->orderBy('btb.id','asc')
        ->get();

        $this->units = array_merge($this->units,$data->pluck('unit_id')->unique()->filter()->toArray());
        $this->banks = array_merge($this->banks,$data->pluck('bank_id')->unique()->filter()->toArray());
        $acceptanceIds    = $data->pluck('acceptance_id')->toArray();
        $cntIds           = $data->pluck('cnt_id')->unique()->filter()->toArray();
        $counties         = DB::table('mr_country')->whereIn('cnt_id',$cntIds)->pluck('cnt_name','cnt_id')->toArray();
        $imports          = DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm','im.ship_mode_id','sm.id')
        ->whereIn('im.cm_bank_acpt_id',$acceptanceIds)
        ->select('im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','sm.shipping_mode_name as ship_mode',
        'im.inv_no as invoice_no','im.inv_date as invoice_date','im.cm_bank_acpt_id','im.container_unstaff_date',
        'im.package as pkg','im.pkg_value as value','im.fab_qty as fabric_qty','im.assessment as assesment_date','im.delivery as delivery_date')
        ->get()
        ->groupBy('cm_bank_acpt_id');

        foreach ($data as $key => &$value) {
            $value->country         = $counties[$value->cnt_id] ?? null;
            $value->lc_type         = $lc_types[$value->lc_type_id] ?? null;
            $value->tenor           = $tenor[$value->from_date_id] ?? null;
            $value->currency        = $currencies[$value->currency] ?? null;
            $value->consignments    = $imports[$value->acceptance_id] ?? [];
            $value->lc_number       = (string) $value->lc_number;
        }

        return $data;
    }

    private function monthly_payable_carry_forward()
    {
        if($this->current_date < $this->from_date) return collect([]);
        $btbTyeps =  [
            '0' => 'Regular',
            '1' => 'TT',
            '3' => 'Chemical',
            '4' => 'Machinaries',
            '5' => 'RTGS',
            '6' => 'Others',
            '7' => 'Trading',
        ];
        $lc_types   = DB::table('mbmcomm.setup_lc_type')->pluck('lc_type_name','id')->toArray();
        $tenor      = DB::table('mbmcomm.setup_btb_from_date')->pluck('name','id')->toArray();
        $currencies = DB::table('currencies')->pluck('currency_name','id')->toArray();
        
        $data = DB::table("mbmcomm.cm_bank_acceptance_imp as a")
        ->join('mbmcomm.btb_master as btb','a.btb_master_id','btb.id')
        ->join('bank as bnk','btb.bank_id','bnk.id')
        ->join('cm_file as f','btb.file_id','f.id')
        ->join('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->join('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->whereNull('a.dad_date')
        ->where('a.dad_status','<>',1)
        ->when($this->from_date,fn($q) => $q->whereraw('a.due_date >= ? AND a.due_date < ?',['2024-01-01',$this->from_date]))
        ->select('btb.id','f.file_no','btb.lc_number','btb.total_amend_amount as lc_value','btb.btb_type','btb.bank_id',
        'sup.sup_name as supplier_name','bnk.short_code as bank','btb.lc_period as applicant_payment_term_at_bank','sup.cnt_id','f.hr_unit as unit_id','u.hr_unit_short_name as unit',
        'btb.supplier_period as supplier_payment_term','btb.from_date_id','btb.lc_currency as currency','btb.lc_status as status','btb.lc_type_id','btb.lc_date',
        'a.bank_bill_no','a.value','a.acceptance_date','a.due_date','a.supplier_due_date','a.exchange_rate','a.acceptance_comm','a.days_of_int','a.interest_rate',
        'a.interest_amount','a.dad_amount','a.dad_date','a.reimbursement_charge','a.id as acceptance_id',DB::raw("DATE_FORMAT(a.due_date,'%b-%Y') as month_year"),
        DB::raw("CONCAT_WS('_',f.hr_unit,btb.bank_id,DATE_FORMAT(a.due_date,'%b-%Y')) as grp_key"),
        DB::raw("DATE_FORMAT(CURDATE(),'%Y-%m') as month_year"),
         DB::raw("CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         WHEN btb.mr_cat_id = '6' THEN 'STONE ATTACHMENT'
         ELSE 'FAB & ACC' END AS item")
        )
        ->orderBy('btb.id','asc')
        ->get();

        $this->units = array_merge($this->units,$data->pluck('unit_id')->unique()->filter()->toArray());
        $this->banks = array_merge($this->banks,$data->pluck('bank_id')->unique()->filter()->toArray());
        $acceptanceIds    = $data->pluck('acceptance_id')->toArray();
        $cntIds           = $data->pluck('cnt_id')->unique()->filter()->toArray();
        $counties         = DB::table('mr_country')->whereIn('cnt_id',$cntIds)->pluck('cnt_name','cnt_id')->toArray();
        $imports          = DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm','im.ship_mode_id','sm.id')
        ->whereIn('im.cm_bank_acpt_id',$acceptanceIds)
        ->select('im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','sm.shipping_mode_name as ship_mode',
        'im.inv_no as invoice_no','im.inv_date as invoice_date','im.cm_bank_acpt_id','im.container_unstaff_date',
        'im.package as pkg','im.pkg_value as value','im.fab_qty as fabric_qty','im.assessment as assesment_date','im.delivery as delivery_date')
        ->get()
        ->groupBy('cm_bank_acpt_id');

        foreach ($data as $key => &$value) {
            $value->country         = $counties[$value->cnt_id] ?? null;
            $value->lc_type         = $lc_types[$value->lc_type_id] ?? null;
            $value->tenor           = $tenor[$value->from_date_id] ?? null;
            $value->currency        = $currencies[$value->currency] ?? null;
            $value->consignments    = $imports[$value->acceptance_id] ?? [];
            $value->lc_number       = (string) $value->lc_number;
        }

        return $data;
    }

    private function adjustment($invoice_ids)
    {
        $data =  DB::table('mbmcomm.cm_bank_advice_child as bac')
        ->join('mbmcomm.export_master as e','bac.export_master_id','e.id')
        ->join('mr_country as des', 'e.country_id','des.cnt_id')
        ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->leftJoin('hr_unit as fu','f.hr_unit','=','fu.hr_unit_id')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->whereIn('bac.export_master_id',$invoice_ids)
        ->where('bac.discount_settlement_amount','>',0)
        ->selectRaw("fu.hr_unit_short_name as unit,mb.b_shortname as buyer,des.cnt_name,
        e.elc_no as contract_no,f.file_no,COALESCE(b.short_code,leanb.short_code) as bank,e.invoice_no,DATE_FORMAT(bac.rdt,'%Y-%m') as month_year,
        bac.invoice_value,bac.rim_value,bac.fc_amount,bac.cd_amount,bac.fcy_amount,bac.fcc_charge,bac.tax_at_source,
        bac.rmg_fund,bac.dad_amount,bac.rate,bac.rdt,bac.interest_rate,bac.interest_amount,bac.discount_amount,bac.discount_settlement_amount,bac.stl_amount,bac.bank_charge_amount,
        ROUND(
        CAST(IFNULL(bac.fc_amount,0) AS DECIMAL(10,2)) + 
        CAST(IFNULL(bac.cd_amount,0) AS DECIMAL(10,2)) + 
        CAST(IFNULL(bac.fcy_amount,0) AS DECIMAL(10,2)) + 
        CAST(IFNULL(bac.dad_amount,0) AS DECIMAL(10,2)),2
        ) as adjustment_amomunt")
        ->get();

        return $data; 
    }
    private function discounting($invoice_ids)
    {
        $data =  DB::table('mbmcomm.cm_export_discounting_child as bac')
        ->join('mbmcomm.cm_export_discounting_master as bam','bac.cm_export_discounting_master_id','bam.id')
        ->join('mbmcomm.export_master as e','bac.export_master_id','e.id')
        ->join('mr_country as des', 'e.country_id','des.cnt_id')
        ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->leftJoin('hr_unit as fu','f.hr_unit','=','fu.hr_unit_id')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->whereIn('bac.export_master_id',$invoice_ids)
        ->selectRaw("fu.hr_unit_short_name as unit,mb.b_shortname as buyer,des.cnt_name,
        e.elc_no as contract_no,f.file_no,COALESCE(b.short_code,leanb.short_code) as bank,e.invoice_no,DATE_FORMAT(bam.discount_date,'%Y-%m') as month_year,
        bac.discount_value")
        ->get();

        return $data; 
    }

    public function monthly_receivable_as_per_plan_report($input)
    {
        // $old_data = MonthlyReceivableHistory::findOrFail(14);
        // return $old_data->history;
        $this->unit_id                = isset($input['unit_id']) ? $input['unit_id'] : null;
        $this->buyers                 = isset($input['buyers']) ? $input['buyers'] : [];
        $this->from_date              = isset($input['from_date']) ? $input['from_date'] : date('Y-m-01');
        $this->to_date                = isset($input['to_date']) ? $input['to_date'] : date('Y-m-t');
        $this->current_date           = date('Y-m-d');
        $this->startDate              = $this->current_date > $this->from_date && $this->current_date < $this->to_date ? date('Y-m-d',strtotime($this->current_date.' +1 days'))  : $this->from_date;
        $this->order_types            = [1,5,7,9,10];
        $this->sixMonthAgoStartDate   = date('Y-m-01',strtotime($this->startDate .' -6 months'));

        $overdue_data       = $this->overdue_data();
        $order_stage_data   = $this->order_stage_data();
        $po_stage_data      = $this->po_stage_data();
        $invoice_stage_data = $this->invoice_stage_data();
        $bl_stage_data      = $this->bl_stage_data();
        $rcv_stage_data     = $this->rcv_stage_data();

        $current_month_overdue = $bl_stage_data->filter(function($item) {
            $expected_plus_7 = date('Y-m-d', strtotime($item->expected_dt . ' +7 days'));
            return $expected_plus_7 < $this->current_date;
        })->values();

        $current_month_overdue_invoices = $current_month_overdue->count() > 0 ? $current_month_overdue->pluck('export_id')->unique()->filter()->toArray() : [];

        $current_month_overdue_data = count($current_month_overdue_invoices) > 0 ? $this->current_month_overdue_data($current_month_overdue_invoices) : [];
        
        $total                                  = (Object) [];
        $total->order_stage_qty                 = collect($order_stage_data)->sum('qty');
        $total->order_stage_value               = round(collect($order_stage_data)->sum('value'));
        $total->po_stage_qty                    = collect($po_stage_data)->sum('qty');
        $total->po_stage_value                  = round(collect($po_stage_data)->sum('value'));
        $total->po_stage_shipment_failed_qty    = collect($po_stage_data->where('shipment_failed','yes'))->sum('qty');
        $total->po_stage_shipment_failed_value  = round(collect($po_stage_data->where('shipment_failed','yes'))->sum('value'));
        $total->po_stage_shipment_on_time_qty   = collect($po_stage_data->where('shipment_failed','no'))->sum('qty');
        $total->po_stage_shipment_on_time_value = round(collect($po_stage_data->where('shipment_failed','no'))->sum('value'));
        $total->invoice_stage_qty               = collect($invoice_stage_data)->sum('qty');
        $total->invoice_stage_value             = round(collect($invoice_stage_data)->sum('value'));
        $total->bl_stage_qty                    = collect($bl_stage_data)->sum('qty');
        $total->bl_stage_value                  = round(collect($bl_stage_data)->sum('value'));
        $total->invoice_bl_combine_value        = round($total->invoice_stage_value+$total->bl_stage_value);
        $total->rcv_stage_qty                   = collect($rcv_stage_data)->sum('qty');
        $total->rcv_stage_value                 = round(collect($rcv_stage_data)->sum('value'));
        $total->confirm_stage_qty               = $total->invoice_stage_qty + $total->bl_stage_qty  + $total->rcv_stage_qty;
        $total->confirm_stage_value             = round($total->invoice_stage_value + $total->bl_stage_value  + $total->rcv_stage_value);
        $total->all_stage_qty                   = round($total->order_stage_qty + $total->po_stage_qty + $total->invoice_stage_qty + $total->bl_stage_qty + $total->rcv_stage_qty); 
        $total->all_stage_value                 = round($total->order_stage_value + $total->po_stage_value + $total->invoice_stage_value + $total->bl_stage_value + $total->rcv_stage_value); 
        $total->overdue_value                   = round(collect($overdue_data)->sum('total_value'));
        $total->overdue_statement_rcv_value     = round(collect($overdue_data)->sum('statement_rcv_total_value'));
        $total->on_time_receive                 = round(collect($rcv_stage_data)->whereBetween('actual_expected_dt',[$this->from_date,$this->to_date])->sum('value'));
        $total->due_receive                     = round($total->rcv_stage_value-$total->on_time_receive);
        $total->all_receivable_value            = round($total->confirm_stage_value+ $total->order_stage_value+ $total->po_stage_value +$total->overdue_value);
        $total->current_month_overdue           = round(collect($current_month_overdue_data)->sum('total_value'));
   

        $invoiceBankSummary = $this->summarizeData($invoice_stage_data, 'file_unit', 'value');
        $blBankSummary = $this->summarizeData($bl_stage_data, 'file_unit', 'value');
        $receivedBankSummary = $this->summarizeData($rcv_stage_data, 'file_unit', 'value');

        $unitBankData = array_merge(
            $this->populateUnitBankData($invoiceBankSummary, collect($invoice_stage_data)->pluck('file_unit')->unique(), collect($invoice_stage_data)->pluck('bank')->unique(), 'invoice')->toArray() ?? [],
            $this->populateUnitBankData($blBankSummary, collect($bl_stage_data)->pluck('file_unit')->unique(), collect($bl_stage_data)->pluck('bank')->unique(), 'bl')->toArray() ?? [],
            $this->populateUnitBankData($receivedBankSummary, collect($rcv_stage_data)->pluck('file_unit')->unique(), collect($rcv_stage_data)->pluck('bank')->unique(), 'received')->toArray() ?? [],
        );

        $po_stage_bank = collect($unitBankData)->groupBy('unit', true)->map(function($unitData, $unitName) {
            $keySummary = collect($unitData)->groupBy('key', true)->map(function($unitBank) {
                    $stageData = collect($unitBank)->groupBy('stage', true)->map->sum('value');
                    return [
                        'unit' => $unitBank->first()['unit'],
                        'bank' => $unitBank->first()['bank'],
                        'data' => $stageData,
                        'total_value' => $stageData->sum() ?? 0
                    ];
                })->values();
            $summary = (object)[
                'name' => $unitName,
                'data' => $keySummary,
                'summary' => collect($unitData)->groupBy('stage', true)->map->sum('value'),
                'total' => collect($keySummary)->sum('total_value') ?? 0,
                'count' => collect($keySummary)->count() ?? 1,
                'serial' => $unitName == 'MBM' ? 1 : ($unitName == 'CEIL' ? 2 : ($unitName == 'AQL' ? 3 : 4))
            ];

            return $summary;
        })->sortBy('serial');

        // dd($unitBankData);
        // $month = date('M',strtotime($this->from_date));
        // $year = date('Y',strtotime($this->from_date));
        // if(!MonthlyReceivableHistory::where(['snap_date'=>date('Y-m-d'),'month' => $month, 'year' => $year])->exists())
        // {
        //     $result = MonthlyReceivableHistory::create([
        //         'snap_date' => date('Y-m-d'),
        //         'from_date' => $this->from_date,
        //         'to_date'   => $this->to_date,
        //         'month'     => $month,
        //         'year'      => $year,
        //         'history'   => compact('order_stage_data','po_stage_data','invoice_stage_data','bl_stage_data','rcv_stage_data','overdue_data','total')
        //     ]);
        //     if(!$result)
        //     {
        //         DB::table('error')->insert(['msg' => 'Failed to take snapshot of monthly receivable report']);
        //     }
        // }

        return compact('order_stage_data','po_stage_data','invoice_stage_data','bl_stage_data','rcv_stage_data','overdue_data','total','current_month_overdue_data','po_stage_bank');
    }

    private function order_stage_data()
    {
        // $order_shipment_failed = DB::table('mr_order_entry as o')
        //     ->join('mr_order_bom_other_costing as boc','o.order_id','boc.mr_order_entry_order_id')
        //     ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
        //     ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
        //     ->join('cm_sales_contract as sc', 'o.sales_contract_id','sc.id')
        //     ->leftJoin('cm_file as f', 'sc.file_no_id','f.id')
        //     ->leftJoin('bank as bk', 'sc.lc_open_bank_id','bk.id')
        //     ->leftJoin('hr_unit as fu', 'f.hr_unit','fu.hr_unit_id')
        //     ->leftJoin('users as us', 'o.created_by','us.id')
        //     ->selectRaw("u.hr_unit_short_name as unit,ROUND(IFNULL(boc.agent_fob, 0), 2) as price,
        //         DATE_FORMAT(o.order_delivery_date, '%Y-%b') as po_ex_month,'yes' as shipment_failed,o.order_qty as po_qty,
        //         mb.b_shortname as buyer,o.order_id,o.order_code,o.order_qty as qty,ROUND(o.order_qty * ROUND(IFNULL(boc.agent_fob, 0), 2),2) as value, 
        //         o.order_delivery_date as po_ex_fty,mb.ageing as buyer_ageing,
        //         DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY) as actual_expected_dt,
        //         DATE_FORMAT(DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY),'%Y-%m') as expected_month,'yes' as carry_forwarded,
        //         DATE_ADD(CURDATE(), INTERVAL (10 + mb.ageing) DAY) as expected_dt,
        //         DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL (10 + mb.ageing) DAY),'%Y-%m') as reporting_month,
        //         'ORDER' as stage,COALESCE(sc.ref_contract_no,sc.lc_contract_no) as contract_no,
        //         f.file_no,bk.short_code as bank,fu.hr_unit_short_name as file_unit,
        //         null as po_no,null as short_qty,null as excess_qty,null as export_id,null as invoice_no,null as invoice_ex_factory_date,null as bl_date,null as rdt,null as ship_mode,
        //         us.name as user,o.created_at")
        //     ->whereRaw("DATE_ADD(o.order_delivery_date,INTERVAL 1 DAY) BETWEEN ? AND ?",[$this->sixMonthAgoStartDate,$this->current_date])
        //     ->whereRaw("(DATE_ADD(CURDATE(), INTERVAL (10 + mb.ageing) DAY)) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
        //     ->where([['o.order_qty', '>', 0],['o.sample_courier_document','<>',1]])
        //     ->when($this->unit_id != '',function($q){
        //         $q->where('o.unit_id',$this->unit_id);
        //     })
        //     ->when(count($this->buyers) > 0,function($q){
        //         $q->whereIn('o.mr_buyer_b_id',$this->buyers);
        //     })
        //     ->whereIn('o.order_type', $this->order_types)
        //     ->whereNotExists(function ($q) {
        //         $q->select(DB::raw(1))
        //         ->from('mr_purchase_order as po')
        //         ->whereColumn('po.mr_order_entry_order_id','o.order_id');
        //     })
        //     ->get();

            // dd($order_shipment_failed->collect()->values());
        
        // $shipment_failed_order_ids = $order_shipment_failed->pluck('order_id')->toArray();
        $order_data = DB::table('mr_order_entry as o')
            ->join('mr_order_bom_other_costing as boc','o.order_id','boc.mr_order_entry_order_id')
            ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
            ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
            ->join('cm_sales_contract as sc', 'o.sales_contract_id','sc.id')
            ->leftJoin('cm_file as f', 'sc.file_no_id','f.id')
            ->leftJoin('bank as bk', 'sc.lc_open_bank_id','bk.id')
            ->leftJoin('hr_unit as fu', 'f.hr_unit','fu.hr_unit_id')
             ->leftJoin('users as us', 'o.created_by','us.id')
            ->selectRaw("u.hr_unit_short_name as unit,ROUND(IFNULL(boc.agent_fob, 0), 2) as price,
                DATE_FORMAT(o.order_delivery_date, '%Y-%b') as po_ex_month,'no' as shipment_failed,o.order_qty as po_qty,
                mb.b_shortname as buyer,o.order_code,o.order_id,o.order_qty as qty, 
                ROUND(CAST(o.order_qty AS DECIMAL(10,2)) * CAST(boc.agent_fob AS DECIMAL(10,2)),2) as value, 
                o.order_delivery_date as po_ex_fty,mb.ageing as buyer_ageing,null as actual_expected_dt,
                DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY) as expected_dt,
                DATE_FORMAT(DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY),'%Y-%m') as expected_month,
                DATE_FORMAT(DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY),'%Y-%m') as reporting_month,
                'ORDER' as stage,
                COALESCE(sc.ref_contract_no,sc.lc_contract_no) as contract_no,f.file_no,bk.short_code as bank,fu.hr_unit_short_name as file_unit,
                null as po_no,null as short_qty,null as excess_qty,null as export_id,null as invoice_no,null as invoice_ex_factory_date,null as bl_date,null as rdt,null as ship_mode,
                us.name as user,o.created_at")
            ->whereRaw("(DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
            ->where([['o.order_qty', '>', 0]])
            ->when($this->unit_id != '',function($q){
                $q->where('o.unit_id',$this->unit_id);
            })
            ->when(count($this->buyers) > 0,function($q){
                $q->whereIn('o.mr_buyer_b_id',$this->buyers);
            })
            ->whereIn('o.order_type', $this->order_types)
            ->where('o.is_closed', '<>',1)
            // ->when(count($shipment_failed_order_ids) > 0,fn($q) => $q->whereNotIn('o.order_id',$shipment_failed_order_ids))
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                ->from('mr_purchase_order as po')
                ->whereColumn('po.mr_order_entry_order_id','o.order_id');
            })
            ->get();
        // $order_data = collect($order_data)->merge($order_shipment_failed)->where('value','>',0);

        return $order_data;
    }

    private function po_stage_data()
    {
        $start_date = new DateTime('first day of -12 months');
        $po_shipment_failed =  DB::table('mr_purchase_order as x')
                ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_sales_contract as sc', 'o.sales_contract_id','sc.id')
                ->leftJoin('users as us', 'x.created_by','us.id')
                ->leftJoin('cm_file as f', 'sc.file_no_id','f.id')
                ->leftJoin('bank as bk', 'sc.lc_open_bank_id','bk.id')
                ->leftJoin('hr_unit as fu', 'f.hr_unit','fu.hr_unit_id')
                ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,x.po_qty as qty,x.selling_fob as price,
                    ROUND(CAST(x.po_qty AS DECIMAL(10,2)) * CAST(x.selling_fob AS DECIMAL(10,2)),2) as value, 
                    'yes' as shipment_failed,DATE_FORMAT(x.po_ex_fty, '%Y-%b') as po_ex_month,x.po_ex_fty,
                    COALESCE(ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) as actual_expected_dt,
                    DATE_FORMAT(DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as expected_month,'yes' as carry_forwarded,
                    DATE_ADD(CURDATE(), INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as reporting_month,'PO' as stage,
                    COALESCE(sc.ref_contract_no,sc.lc_contract_no) as contract_no,f.file_no,bk.short_code as bank,fu.hr_unit_short_name as file_unit,
                    null as export_id,null as invoice_no,null as short_qty,null as excess_qty,null as invoice_ex_factory_date,null as bl_date,null as rdt,null as ship_mode,
                     us.name as user,x.created_at
                ")
                ->when($this->unit_id != '',function($q){
                    $q->where('o.unit_id',$this->unit_id);
                })
                ->when(count($this->buyers) > 0,function($q){
                    $q->whereIn('o.mr_buyer_b_id',$this->buyers);
                })
                ->whereNotExists(function($query) {
                    $query->select(DB::raw(1))
                        ->from('mbmcomm.export_child_po_info as ecpi')
                        ->whereColumn('ecpi.mr_purchase_order_id', 'x.po_id')
                        ->where('ecpi.export_master_id', '<>',0);
                })
                ->whereIn('o.order_type', $this->order_types)
                ->where([['x.po_qty','>',0],['x.is_closed','<>',1],['x.sample_courier_document','<>',1],['x.close_type','<>',1]])
                ->whereNotNull('x.po_ex_fty')
                ->whereRaw("DATE_ADD(x.po_ex_fty,INTERVAL 1 DAY) BETWEEN ? AND ?",[$start_date,$this->current_date])
                ->whereRaw("DATE_ADD(CURDATE(), INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
                ->orderBy('x.po_ex_fty','asc')
                ->cursor();
        // dd($po_shipment_failed->collect()->where('po_id',63547));
        $failed_po_ids = $po_shipment_failed->pluck('po_id')->toArray();
        $po_invoice_not_created = DB::table('mr_purchase_order as x')
                ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_sales_contract as sc', 'o.sales_contract_id','sc.id')
                ->leftJoin('users as us', 'x.created_by','us.id')
                ->leftJoin('cm_file as f', 'sc.file_no_id','f.id')
                ->leftJoin('bank as bk', 'sc.lc_open_bank_id','bk.id')
                ->leftJoin('hr_unit as fu', 'f.hr_unit','fu.hr_unit_id')
                ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,x.po_qty as qty,x.selling_fob as price,
                ROUND(CAST(x.po_qty AS DECIMAL(10,2)) * CAST(x.selling_fob AS DECIMAL(10,2)),2) as value,    
                    'no' as shipment_failed,DATE_FORMAT(x.po_ex_fty, '%Y-%b') as po_ex_month,x.po_ex_fty,
                    COALESCE(ba.ageing,mb.ageing,0) as buyer_ageing,
                    null as actual_expected_dt,
                    DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_FORMAT(DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as expected_month,
                    DATE_FORMAT(DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as reporting_month,
                    'PO' as stage,
                    COALESCE(sc.ref_contract_no,sc.lc_contract_no) as contract_no,f.file_no,bk.short_code as bank,fu.hr_unit_short_name as file_unit,
                     null as export_id,null as invoice_no,null as short_qty,null as excess_qty,null as invoice_ex_factory_date,null as bl_date,null as rdt,null as ship_mode,
                   us.name as user,x.created_at
                ")
                ->when($this->unit_id != '',function($q){
                    $q->where('o.unit_id',$this->unit_id);
                })
                ->when(count($this->buyers) > 0,function($q){
                    $q->whereIn('o.mr_buyer_b_id',$this->buyers);
                })
                ->whereNotExists(function($query) {
                    $query->select(DB::raw(1))
                        ->from('mbmcomm.export_child_po_info as ecpi')
                        ->whereColumn('ecpi.mr_purchase_order_id', 'x.po_id')
                        ->where('ecpi.export_master_id', '<>',0);
                })
                ->whereIn('o.order_type', $this->order_types)
                ->where([['x.po_qty','>',0],['x.is_closed','<>',1],['x.sample_courier_document','<>',1],['x.close_type','<>',1]])
                ->whereNotNull('x.po_ex_fty')
                ->whereRaw("DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
                ->whereRaw("DATE_ADD(x.po_ex_fty,INTERVAL 1 DAY) > ?", [$this->current_date])
                ->when(count($failed_po_ids) > 0,fn($q) => $q->whereNotIn('x.po_id',$failed_po_ids))
                ->orderBy('x.po_ex_fty','asc')
                ->cursor();
        
        $po_invoice_created_but_invoice_ex_factory_not_given_carry_forwarded =  DB::table('mr_purchase_order as x')
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.export_master as eh','epo.hub_export_master_id','eh.id')
                ->join('mr_country as des', 'e.country_id','des.cnt_id')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
                ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
                ->join('users as us', 'e.created_by','us.id')
                ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','e.buyer_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as fu','f.hr_unit','=','fu.hr_unit_id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,
                    (epo.inv_qty - IFNULL(epo.transfer_qty,0)) as qty,epo.unit_price as price,
                    ROUND(
                        (CAST(epo.inv_qty AS DECIMAL(12,4)) - CAST(IFNULL(epo.transfer_qty,0) AS DECIMAL(12,4)))
                        * CAST(epo.unit_price AS DECIMAL(12,4)),
                    2) AS value,
                    DATE_FORMAT(x.po_ex_fty, '%Y-%b') as po_ex_month,x.po_ex_fty,
                    COALESCE(ba.ageing,mb.ageing,0) as buyer_ageing,
                    null as actual_expected_dt,'yes' as shipment_failed,
                    DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) as actual_expected_dt,
                    DATE_FORMAT(DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as expected_month,
                    DATE_ADD(CURDATE(), INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as reporting_month,'yes' as carry_forwarded,
                    'PO' as stage,fu.hr_unit_short_name as file_unit,
                    e.elc_no as contract_no,f.file_no,COALESCE(b.short_code,leanb.short_code) as bank,
                     e.id as export_id,CASE WHEN eh.invoice_no IS NOT NULL THEN CONCAT(e.invoice_no,' (',eh.invoice_no,')') ELSE e.invoice_no END as invoice_no,null as short_qty,null as excess_qty,null as invoice_ex_factory_date,null as bl_date,null as rdt,
                    CONCAT_WS('_',x.po_id,e.id) as po_invoice,ssm.shipping_mode_name as ship_mode,epo.hub_export_master_id,us.name as user,epo.created_at,epo.updated_at
                ")
                ->whereRaw("(epo.inv_qty - IFNULL(epo.transfer_qty,0)) > 0")
                ->whereIn('o.order_type', $this->order_types)
                ->where([['x.po_qty','>',0],['x.is_closed','<>',1],['x.sample_courier_document','<>',1],['x.close_type','<>',1]])
                ->whereRaw("DATE_ADD(x.po_ex_fty,INTERVAL 1 DAY) BETWEEN ? AND ?",[$start_date,$this->current_date])
                ->whereRaw("DATE_ADD(CURDATE(), INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
                ->where(function($q){
                    $q->where(function($q2){
                        $q2->where('e.is_hub',1)
                        ->whereNull('e.hub_ex_factory_date');
                    })
                    ->orWhere(function($q2){
                        $q2->where('e.is_hub','<>',1)
                        ->whereNull('e.ex_factory_date');
                    });
                })
                ->when($this->unit_id != '',function($q){
                    $q->where('o.unit_id',$this->unit_id);
                })
                ->when(count($this->buyers) > 0,function($q){
                    $q->whereIn('e.buyer_id',$this->buyers);
                })
                ->orderBy('x.po_ex_fty','asc')
                ->cursor();
        $po_invoice = $po_invoice_created_but_invoice_ex_factory_not_given_carry_forwarded->pluck('po_invoice')->toArray();
        $po_invoice_created_but_invoice_ex_factory_not_given = DB::table('mr_purchase_order as x')
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.export_master as eh','epo.hub_export_master_id','eh.id')
                ->join('mr_country as des', 'e.country_id','des.cnt_id')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
                ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
                ->join('users as us', 'e.created_by','us.id')
                ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','e.buyer_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as fu','f.hr_unit','=','fu.hr_unit_id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,
                    (epo.inv_qty - IFNULL(epo.transfer_qty,0)) as qty,epo.unit_price as price,
                    ROUND(
                        (CAST(epo.inv_qty AS DECIMAL(12,4)) - CAST(IFNULL(epo.transfer_qty,0) AS DECIMAL(12,4)))
                        * CAST(epo.unit_price AS DECIMAL(12,4)),
                    2) AS value,
                    DATE_FORMAT(x.po_ex_fty, '%Y-%b') as po_ex_month,x.po_ex_fty,
                    COALESCE(ba.ageing,mb.ageing,0) as buyer_ageing,
                    null as actual_expected_dt,'no' as shipment_failed,
                    DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_FORMAT(DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as expected_month,
                    DATE_FORMAT(DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as reporting_month,
                    'PO' as stage,fu.hr_unit_short_name as file_unit,
                    e.elc_no as contract_no,f.file_no,COALESCE(b.short_code,leanb.short_code) as bank,
                     e.id as export_id,CASE WHEN eh.invoice_no IS NOT NULL THEN CONCAT(e.invoice_no,' (',eh.invoice_no,')') ELSE e.invoice_no END as invoice_no,null as short_qty,null as excess_qty,null as invoice_ex_factory_date,null as bl_date,null as rdt,
                     CONCAT_WS('_',x.po_id,e.id) as po_invoice,ssm.shipping_mode_name as ship_mode,epo.hub_export_master_id,us.name as user,epo.created_at,epo.updated_at
                ")
                ->whereRaw("(epo.inv_qty - IFNULL(epo.transfer_qty,0)) > 0")
                ->whereIn('o.order_type', $this->order_types)
                ->whereRaw("DATE_ADD(x.po_ex_fty, INTERVAL (10 + COALESCE(ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
                ->whereRaw("DATE_ADD(x.po_ex_fty,INTERVAL 1 DAY) > ?", [$this->current_date])
                ->where(function($q){
                    $q->where(function($q2){
                        $q2->where('e.is_hub',1)
                        ->whereNull('e.hub_ex_factory_date');
                    })
                    ->orWhere(function($q2){
                        $q2->where('e.is_hub','<>',1)
                        ->whereNull('e.ex_factory_date');
                    });
                })
                ->when($this->unit_id != '',function($q){
                    $q->where('o.unit_id',$this->unit_id);
                })
                ->when(count($this->buyers) > 0,function($q){
                    $q->whereIn('e.buyer_id',$this->buyers);
                })
                ->where([['x.po_qty','>',0],['x.is_closed','<>',1],['x.sample_courier_document','<>',1],['x.close_type','<>',1]])
                ->when(count($po_invoice) > 0,fn($q) => $q->whereNotIn('x.po_id',$po_invoice))
                ->orderBy('x.po_ex_fty','asc')
                ->get();
                if(count($po_invoice) > 0)
                {
                    $po_invoice_created_but_invoice_ex_factory_not_given =  $po_invoice_created_but_invoice_ex_factory_not_given->whereNotIn('po_invoice',$po_invoice)->values();
                }


        $po_data = collect([
            ...$po_shipment_failed,
            ...$po_invoice_not_created,
            ...$po_invoice_created_but_invoice_ex_factory_not_given_carry_forwarded,
            ...$po_invoice_created_but_invoice_ex_factory_not_given
        ])->sortBy('expected_dt')->values();
        return $po_data;
    }

    private function invoice_stage_data()
    {

        $po_invoice_created_with_ex_factory_date_but_bl_not_given_carry_forwarded =  DB::table('mr_purchase_order as x')
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.export_master as eh','epo.hub_export_master_id','eh.id')
                ->join('mr_country as des', 'e.country_id','des.cnt_id')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
                ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
                 ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','e.buyer_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as fu','f.hr_unit','=','fu.hr_unit_id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,
                    (epo.inv_qty - IFNULL(epo.transfer_qty,0)) as qty,epo.unit_price as price,
                    ROUND(
                        (CAST(epo.inv_qty AS DECIMAL(12,4)) - CAST(IFNULL(epo.transfer_qty,0) AS DECIMAL(12,4)))
                        * CAST(epo.unit_price AS DECIMAL(12,4)),
                    2) AS value,
                    DATE_FORMAT(x.po_ex_fty, '%Y-%b') as po_ex_month,x.po_ex_fty,
                    COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                   'no' as shipment_failed,
                   CASE WHEN DATE_FORMAT(DATE_ADD(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%m-%d') <> DATE_FORMAT(CURDATE(),'%Y-%m-%d') THEN 'yes' ELSE 'no' END as carry_forwarded,
                    DATE_ADD(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_expected_dt,
                    DATE_FORMAT(DATE_ADD(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as expected_month,
                    CURDATE() as expected_dt,
                    DATE_FORMAT(CURDATE(),'%Y-%m') as reporting_month,
                    'INVOICE' as stage,fu.hr_unit_short_name as file_unit,
                    e.elc_no as contract_no,f.file_no,COALESCE(b.short_code,leanb.short_code) as bank,
                     e.id as export_id,CASE WHEN eh.invoice_no IS NOT NULL THEN CONCAT(e.invoice_no,' (',eh.invoice_no,')') ELSE e.invoice_no END as invoice_no,null as short_qty,null as excess_qty,
                     COALESCE(e.ex_factory_date,e.hub_ex_factory_date) as invoice_ex_factory_date,null as bl_date,null as rdt,
                     CONCAT_WS('_',x.po_id,e.id) as po_invoice,ssm.shipping_mode_name as ship_mode,epo.hub_export_master_id
                ")
                ->whereNull('e.bl_date')
                ->whereRaw("(epo.inv_qty - IFNULL(epo.transfer_qty,0)) > 0")
                ->whereIn('o.order_type', $this->order_types)
                ->whereRaw("DATE_ADD(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$this->sixMonthAgoStartDate,$this->current_date])
                ->whereRaw("CURDATE() BETWEEN ? AND ?",[$this->from_date,$this->to_date])
                ->where(function($q){
                    $q->where(function($q2){
                        $q2->where('e.is_hub',1)
                        ->whereNotNull('e.hub_ex_factory_date');
                    })
                    ->orWhere(function($q2){
                        $q2->where('e.is_hub','<>',1)
                        ->whereNotNull('e.ex_factory_date');
                    });
                })
                ->when($this->unit_id != '',function($q){
                    $q->where('o.unit_id',$this->unit_id);
                })
                ->when(count($this->buyers) > 0,function($q){
                    $q->whereIn('e.buyer_id',$this->buyers);
                })
                ->orderBy('e.ex_factory_date','asc')
                ->cursor()
                ->collect()
                ->values() ;
        $po_invoice = $po_invoice_created_with_ex_factory_date_but_bl_not_given_carry_forwarded->pluck('po_invoice')->toArray();
        $po_invoice_created_with_ex_factory_date = DB::table('mr_purchase_order as x')
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.export_master as eh','epo.hub_export_master_id','eh.id')
                ->join('mr_country as des', 'e.country_id','des.cnt_id')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
                ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
                 ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','e.buyer_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as fu','f.hr_unit','=','fu.hr_unit_id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,
                    (epo.inv_qty - IFNULL(epo.transfer_qty,0)) as qty,epo.unit_price as price,
                    ROUND(
                        (CAST(epo.inv_qty AS DECIMAL(12,4)) - CAST(IFNULL(epo.transfer_qty,0) AS DECIMAL(12,4)))
                        * CAST(epo.unit_price AS DECIMAL(12,4)),
                    2) AS value,
                    DATE_FORMAT(x.po_ex_fty, '%Y-%b') as po_ex_month,x.po_ex_fty,
                    COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    null as actual_expected_dt,'no' as shipment_failed,'no' as carry_forwarded,
                    DATE_ADD(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_FORMAT(DATE_ADD(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as expected_month,
                    DATE_FORMAT(DATE_ADD(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as reporting_month,
                    'INVOICE' as stage,fu.hr_unit_short_name as file_unit,
                    e.elc_no as contract_no,f.file_no,COALESCE(b.short_code,leanb.short_code) as bank,
                     e.id as export_id,CASE WHEN eh.invoice_no IS NOT NULL THEN CONCAT(e.invoice_no,' (',eh.invoice_no,')') ELSE e.invoice_no END as invoice_no,null as short_qty,null as excess_qty,
                     COALESCE(e.ex_factory_date,e.hub_ex_factory_date) as invoice_ex_factory_date,null as bl_date,null as rdt,
                     CONCAT_WS('_',x.po_id,e.id) as po_invoice,ssm.shipping_mode_name as ship_mode,epo.hub_export_master_id
                ")
                ->whereNull('e.bl_date')
                ->whereRaw("(epo.inv_qty - IFNULL(epo.transfer_qty,0)) > 0")
                ->whereIn('o.order_type', $this->order_types)
                ->whereRaw("DATE_ADD(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
                ->whereRaw("DATE_ADD(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) > ?",[$this->current_date])
                ->where(function($q){
                    $q->where(function($q2){
                        $q2->where('e.is_hub',1)
                        ->whereNotNull('e.hub_ex_factory_date');
                    })
                    ->orWhere(function($q2){
                        $q2->where('e.is_hub','<>',1)
                        ->whereNotNull('e.ex_factory_date');
                    });
                })
                ->when($this->unit_id != '',function($q){
                    $q->where('o.unit_id',$this->unit_id);
                })
                ->when(count($this->buyers) > 0,function($q){
                    $q->whereIn('e.buyer_id',$this->buyers);
                })
                ->orderBy('e.ex_factory_date','asc')
                ->cursor()
                ->collect()
                ->whereNotIn('po_invoice',$po_invoice)
                ->values();
        $invoice_data = collect($po_invoice_created_with_ex_factory_date_but_bl_not_given_carry_forwarded)->merge($po_invoice_created_with_ex_factory_date)->sortBy('expected_dt')->values();
        return $invoice_data;
    }

    private function bl_stage_data()
    {
        // $po_invoice_with_bl_date_rdt_not_given_carry_forwarded = DB::table('mr_purchase_order as x')
        //         ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
        //         ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
        //         ->leftJoin('mbmcomm.export_master as eh','epo.hub_export_master_id','eh.id')
        //         ->join('mr_country as des', 'e.country_id','des.cnt_id')
        //         ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
        //         ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
        //         ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
        //          ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
        //         ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
        //             $join->on('ba.buyer_id','=','e.buyer_id')->on('ba.country_id','=','des.cnt_id');
        //         })
        //         ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        //         ->leftJoin('hr_unit as fu','f.hr_unit','=','fu.hr_unit_id')
        //         ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        //         ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
        //         ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        //         ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        //         ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,
        //             epo.inv_qty as qty,epo.unit_price as price,epo.value,
        //             DATE_FORMAT(x.po_ex_fty, '%Y-%b') as po_ex_month,x.po_ex_fty,
        //             COALESCE((CASE 
        //             WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
        //             WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
        //             WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
        //             WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
        //             ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
        //             'no' as shipment_failed,
        //             CASE WHEN DATE_FORMAT(DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
        //               WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
        //              WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
        //              WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
        //              WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
        //              ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%m-%d') <> DATE_FORMAT(CURDATE(),'%Y-%m-%d') THEN 'yes' ELSE 'no' END as carry_forwarded,
        //             DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
        //               WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
        //              WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
        //              WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
        //              WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
        //              ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_expected_dt,
        //             DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
        //               WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
        //              WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
        //              WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
        //              WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
        //              ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
        //              DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
        //             WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
        //             WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
        //             WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
        //             ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
        //             DATE_FORMAT(DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
        //               WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
        //              WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
        //              WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
        //              WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
        //              ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as expected_month,
        //             DATE_FORMAT(CURDATE(),'%Y-%m') as reporting_month,
        //             'BL' as stage,fu.hr_unit_short_name as file_unit,
        //             e.elc_no as contract_no,f.file_no,COALESCE(b.short_code,leanb.short_code) as bank,
        //             e.id as export_id,CASE WHEN eh.invoice_no IS NOT NULL THEN CONCAT(e.invoice_no,' (',eh.invoice_no,')') ELSE e.invoice_no END as invoice_no,null as short_qty,null as excess_qty,
        //             e.ex_factory_date as invoice_ex_factory_date,e.bl_date,null as rdt,
        //             CONCAT_WS('_',x.po_id,e.id) as po_invoice,ssm.shipping_mode_name as ship_mode,epo.hub_export_master_id
        //         ")
        //         ->whereNotNull('e.bl_date')
        //         ->where('e.dad_status',2)
        //         ->whereRaw("(epo.inv_qty - IFNULL(epo.transfer_qty,0)) > 0")
        //         ->whereIn('o.order_type', $this->order_types)
        //         ->whereRaw("DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
        //               WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
        //              WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
        //              WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
        //              WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
        //              ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$this->sixMonthAgoStartDate,$this->current_date])
        //         ->whereRaw("CURDATE() BETWEEN ? AND ?",[$this->from_date,$this->to_date])
        //         ->when($this->unit_id != '',function($q){
        //             $q->where('o.unit_id',$this->unit_id);
        //         })
        //         ->when(count($this->buyers) > 0,function($q){
        //             $q->whereIn('e.buyer_id',$this->buyers);
        //         })
        //         ->orderBy('e.bl_date','asc')
        //         ->cursor()
        //         ->collect()
        //         ->values();
                // dd($po_invoice_with_bl_date_rdt_not_given_carry_forwarded);
       
        // $po_invoice =  $po_invoice_with_bl_date_rdt_not_given_carry_forwarded->pluck('po_invoice')->toArray();
        $po_invoice_with_bl_date = DB::table('mr_purchase_order as x')
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.export_master as eh','epo.hub_export_master_id','eh.id')
                ->join('mr_country as des', 'e.country_id','des.cnt_id')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
                ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
                 ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','e.buyer_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as fu','f.hr_unit','=','fu.hr_unit_id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,
                    epo.inv_qty as qty,epo.unit_price as price,epo.value,
                    DATE_FORMAT(x.po_ex_fty, '%Y-%b') as po_ex_month,x.po_ex_fty,
                    COALESCE((CASE 
                    WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    null as actual_expected_dt,'no' as shipment_failed,'no' as carry_forwarded,
                    DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                      WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                       DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
                    DATE_FORMAT(DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                      WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as expected_month,
                    DATE_FORMAT(DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                      WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as reporting_month,
                    'BL' as stage,fu.hr_unit_short_name as file_unit,
                    e.elc_no as contract_no,f.file_no,COALESCE(b.short_code,leanb.short_code) as bank,
                    e.id as export_id,CASE WHEN eh.invoice_no IS NOT NULL THEN CONCAT(e.invoice_no,' (',eh.invoice_no,')') ELSE e.invoice_no END as invoice_no,null as short_qty,null as excess_qty,e.ex_factory_date as invoice_ex_factory_date,e.bl_date,null as rdt,
                    CONCAT_WS('_',x.po_id,e.id) as po_invoice,ssm.shipping_mode_name as ship_mode,epo.hub_export_master_id
                ")
                ->whereNotNull('e.bl_date')
                ->where('e.dad_status',2)
                ->whereIn('o.order_type', $this->order_types)
                ->whereRaw("DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                      WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
                // ->whereRaw("DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                //       WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                //      WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                //      WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                //      WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                //      ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) > ?",[$this->current_date])
                ->when($this->unit_id != '',function($q){
                    $q->where('o.unit_id',$this->unit_id);
                })
                ->when(count($this->buyers) > 0,function($q){
                    $q->whereIn('e.buyer_id',$this->buyers);
                })
                ->orderBy('e.bl_date','asc')
                ->cursor()
                ->collect()
                // ->whereNotIn('po_invoice',$po_invoice)
                ->values();
   
        // $bl_data = collect($po_invoice_with_bl_date_rdt_not_given_carry_forwarded)->merge($po_invoice_with_bl_date)->sortBy('expected_dt')->values();

        return $po_invoice_with_bl_date;
    }

    private function rcv_stage_data()
    {
        $po_invoice_with_rcv_date = DB::table('mr_purchase_order as x')
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.export_master as eh','epo.hub_export_master_id','eh.id')
                ->join('mbmcomm.cm_bank_advice_child as bac', 'bac.export_master_id',  'e.id')
                ->join('mr_country as des', 'e.country_id','des.cnt_id')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
                ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
                 ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','e.buyer_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as fu','f.hr_unit','=','fu.hr_unit_id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                
                ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,
                    epo.inv_qty as qty,epo.unit_price as price,epo.value,
                    DATE_FORMAT(x.po_ex_fty, '%Y-%b') as po_ex_month,x.po_ex_fty,
                    COALESCE((CASE 
                    WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                      WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_expected_dt,'no' as shipment_failed,'no' as carry_forwarded,
                    bac.rdt as expected_dt,
                    DATE_FORMAT(DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                      WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%m') as expected_month,
                    DATE_FORMAT(bac.rdt,'%Y-%m') as reporting_month,
                    'RECEIVE' as stage,fu.hr_unit_short_name as file_unit,
                    e.elc_no as contract_no,f.file_no,COALESCE(b.short_code,leanb.short_code) as bank,
                    e.id as export_id,CASE WHEN eh.invoice_no IS NOT NULL THEN CONCAT(e.invoice_no,' (',eh.invoice_no,')') ELSE e.invoice_no END as invoice_no,null as short_qty,null as excess_qty,e.ex_factory_date as invoice_ex_factory_date,e.bl_date,bac.rdt,
                    CONCAT_WS('_',x.po_id,e.id) as po_invoice,ssm.shipping_mode_name as ship_mode,epo.hub_export_master_id
                ")
                ->whereNotNull('e.bl_date')
                ->where('e.dad_status',1)
                ->whereIn('o.order_type', $this->order_types)
                ->whereBetween("bac.rdt",[$this->from_date,$this->to_date])
                ->when($this->unit_id != '',function($q){
                    $q->where('o.unit_id',$this->unit_id);
                })
                ->when(count($this->buyers) > 0,function($q){
                    $q->whereIn('e.buyer_id',$this->buyers);
                })
                ->orderBy('bac.rdt','asc')
                ->cursor()
                ->collect()
                ->values();
        return $po_invoice_with_rcv_date;
    }

    private function overdue_data()
    {
        $erp_overdue_po = $this->current_date > $this->from_date ?  DB::table('mbmcomm.export_child_po_info as epo')
            ->join('mr_purchase_order as x','epo.mr_purchase_order_id','x.po_id')
            ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
            ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
            ->join('mr_style as st','o.mr_style_stl_id','st.stl_id')
            ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
            ->join('cm_file as f', 'e.file_id', 'f.id')
            ->join('hr_unit as fu', 'f.hr_unit', 'fu.hr_unit_id')
            ->join('mr_buyer as mb', 'e.buyer_id', 'mb.b_id')
             ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', 's.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', 'b.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', 'leanb.id')
            ->leftJoin('mr_country as des', 'e.country_id', 'des.cnt_id')
            ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                $join->on('ba.buyer_id','=','e.buyer_id')->on('ba.country_id','=','des.cnt_id');
            })
            ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,mb.b_id,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,
                epo.inv_qty as qty,epo.unit_price,epo.value,f.file_no,fu.hr_unit_short_name as file_unit,e.elc_no as contract_no, e.id as export_id,e.invoice_no,
                COALESCE(b.short_code,leanb.short_code) as bank,e.total_invoice_value,e.ex_factory_date as invoice_ex_factory_date,e.bl_date,e.statement_date,
                e.bank_sub_date as bsd,st.stl_no,
                DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,e.invoice_date,ssm.shipping_mode_name as ship_mode,
                CONCAT_WS('_',x.po_id,e.id) as po_invoice
            ")
            ->whereNotNull('e.bl_date')
            ->where('e.dad_status',2)
            // ->whereIn('e.lc_type',[1,2])
            ->havingRaw("
                CASE 
                    WHEN MONTH(expected_dt) = MONTH(CURDATE()) 
                        AND YEAR(expected_dt) = YEAR(CURDATE())
                    THEN DATE_ADD(expected_dt, INTERVAL 7 DAY)
                    ELSE expected_dt
                END >= ?
                
                AND
                
                CASE 
                    WHEN MONTH(expected_dt) = MONTH(CURDATE()) 
                        AND YEAR(expected_dt) = YEAR(CURDATE())
                    THEN DATE_ADD(expected_dt, INTERVAL 7 DAY)
                    ELSE expected_dt
                END <= ?
            ", ['2023-01-01', date('Y-m-t', strtotime(date('Y-m-01', strtotime($this->from_date)) . ' -1 day'))])

            ->when($this->unit_id != '',function($q){
                $q->where('o.unit_id',$this->unit_id);
            })
            ->when(count($this->buyers) > 0,function($q){
                $q->whereIn('e.buyer_id',$this->buyers);
            })
            ->get() : collect([]);

        $this->overdue_po_invoice = $erp_overdue_po->pluck('po_invoice')->toArray();

        $overDueData = $erp_overdue_po->where('b_id','<>',174)->groupBy('b_id')->map(function($q){
            $bdata = $q->first();
            $buyer = (Object)[];
            $buyer->b_name = $bdata->buyer;
            $buyer->invoices = $q->groupBy('invoice_no')->map(function($i){
                $invData = $i->first();
                $invoice = (Object)[];
                $invoice->fno = $invData->file_no;
                $invoice->unit_name= $invData->unit;
                $invoice->file_unit= $invData->file_unit;
                $invoice->id = $invData->export_id;
                $invoice->invno = $invData->invoice_no;
                $invoice->invdt = $invData->invoice_date;
                $invoice->b_name = $invData->buyer;
                $invoice->bnk = $invData->bank;
                $invoice->value = $invData->total_invoice_value;
                $invoice->exp_fty_date = $invData->invoice_ex_factory_date;
                $invoice->bl_date = $invData->bl_date;
                $invoice->bsd = $invData->bsd;
                $invoice->cnt_name = $invData->cnt_name;
                $invoice->expected_dt = $invData->expected_dt;
                $invoice->statement_date = $invData->statement_date;
                $invoice->po_list = $i->map(function($p){
                    return collect($p)->only(['po_no','unit_price','qty','value','order_code','stl_no'])->all();
                })->values()->all();
                $startDate = $invoice->expected_dt;
                $endDate = date('Y-m-d');
                $date1 = new DateTime($startDate);
                $date2 = new DateTime($endDate);
                $invoice->overdue_days  = $date2->diff($date1)->format('%a');
                return $invoice;

            })->values()->all();
            $buyer->total_value = round(collect($buyer->invoices)->sum('value'),2);
            $buyer->statement_rcv_total_value = round(collect($buyer->invoices)->whereNotNull('statement_date')->sum('value'),2);
            return $buyer;
        })->sortByDesc('total_value')->values();

        return $overDueData;

    }

    private function current_month_overdue_data($invoice_ids)
    {
        $erp_overdue_po = DB::table('mbmcomm.export_child_po_info as epo')
            ->join('mr_purchase_order as x','epo.mr_purchase_order_id','x.po_id')
            ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
            ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
            ->join('mr_style as st','o.mr_style_stl_id','st.stl_id')
            ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
            ->join('cm_file as f', 'e.file_id', 'f.id')
            ->join('hr_unit as fu', 'f.hr_unit', 'fu.hr_unit_id')
            ->join('mr_buyer as mb', 'e.buyer_id', 'mb.b_id')
             ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', 's.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', 'b.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', 'leanb.id')
            ->leftJoin('mr_country as des', 'e.country_id', 'des.cnt_id')
            ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                $join->on('ba.buyer_id','=','e.buyer_id')->on('ba.country_id','=','des.cnt_id');
            })
            ->selectRaw("u.hr_unit_short_name as unit,mb.b_shortname as buyer,mb.b_id,o.order_id,o.order_code,des.cnt_name,x.po_id,x.po_no,x.po_qty,
                epo.inv_qty as qty,epo.unit_price,epo.value,f.file_no,fu.hr_unit_short_name as file_unit,e.elc_no as contract_no, e.id as export_id,e.invoice_no,
                COALESCE(b.short_code,leanb.short_code) as bank,e.total_invoice_value,e.ex_factory_date as invoice_ex_factory_date,e.bl_date,e.statement_date,
                e.bank_sub_date as bsd,st.stl_no,
                DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,e.invoice_date,ssm.shipping_mode_name as ship_mode,
                CONCAT_WS('_',x.po_id,e.id) as po_invoice
            ")
            ->whereNotNull('e.bl_date')
            ->where('e.dad_status',2)
            ->whereIn('e.id',$invoice_ids)
            ->get();

        $overDueData = $erp_overdue_po->where('b_id','<>',174)->groupBy('b_id')->map(function($q){
            $bdata = $q->first();
            $buyer = (Object)[];
            $buyer->b_name = $bdata->buyer;
            $buyer->invoices = $q->groupBy('invoice_no')->map(function($i){
                $invData = $i->first();
                $invoice = (Object)[];
                $invoice->fno = $invData->file_no;
                $invoice->unit_name= $invData->unit;
                $invoice->file_unit= $invData->file_unit;
                $invoice->id = $invData->export_id;
                $invoice->invno = $invData->invoice_no;
                $invoice->invdt = $invData->invoice_date;
                $invoice->b_name = $invData->buyer;
                $invoice->bnk = $invData->bank;
                $invoice->value = $invData->total_invoice_value;
                $invoice->exp_fty_date = $invData->invoice_ex_factory_date;
                $invoice->bl_date = $invData->bl_date;
                $invoice->bsd = $invData->bsd;
                $invoice->cnt_name = $invData->cnt_name;
                $invoice->expected_dt = $invData->expected_dt;
                $invoice->statement_date = $invData->statement_date;
                $invoice->po_list = $i->map(function($p){
                    return collect($p)->only(['po_no','unit_price','qty','value','order_code','stl_no'])->all();
                })->values()->all();
                $startDate = $invoice->expected_dt;
                $endDate = date('Y-m-d');
                $date1 = new DateTime($startDate);
                $date2 = new DateTime($endDate);
                $invoice->overdue_days  = $date2->diff($date1)->format('%a');
                return $invoice;

            })->values()->all();
            $buyer->total_value = round(collect($buyer->invoices)->sum('value'),2);
            $buyer->statement_rcv_total_value = round(collect($buyer->invoices)->whereNotNull('statement_date')->sum('value'),2);
            return $buyer;
        })->sortByDesc('total_value')->values();

        return $overDueData;
    }

    public function monthlyReceivableLogDates(Request $request)
    {
        $logs_info = MonthlyReceivableHistory::where('from_date', '<=', $request->to_date)->where('to_date', '>=', $request->from_date)->where('status',1)->select('id','snap_date')->orderBy('snap_date','asc')->get();
        return response()->json($logs_info);
    }


    public function monthlyReceivableLogData(Request $request)
    {
        $response['status'] = 'success';
        try {
            $keyByPoExport = fn($item) => $item->po_id . '_' . ($item->export_id ?? 0);

            $current_report_data = $request->input('current_report_data');

            $makeCollection = fn($data, $key) => collect($data)->map(fn($item) => (object) $item)->keyBy($key);

            $order_stage_data   = $makeCollection($current_report_data['order_stage_data'], 'order_id');
            $po_stage_data      = $makeCollection($current_report_data['po_stage_data'], $keyByPoExport);
            $invoice_stage_data = $makeCollection($current_report_data['invoice_stage_data'], $keyByPoExport);
            $bl_stage_data      = $makeCollection($current_report_data['bl_stage_data'], $keyByPoExport);
            $rcv_stage_data     = $makeCollection($current_report_data['rcv_stage_data'], $keyByPoExport);

            $total = (object) $current_report_data['total'];
           

            $from_date    = $request->from_date;
            // $to_date      = $request->to_date;
            $to_date      = date('Y-m-t', strtotime('+2 months', strtotime($from_date)));
            $log_date_id  = $request->log_date_id;
            $logIds       = [];
            $selectedLog  = MonthlyReceivableHistory::findOrFail($log_date_id);
            $logs         = MonthlyReceivableHistory::where('snap_date',$selectedLog->snap_date)->selectRaw("id,snap_date,CONCAT_WS('-',month,year) as month_year,from_date,to_date,history")->orderBy('id','asc')->get();

            if($logs->isEmpty())
            {
                $response['status'] = 'error';
                $response['message'] = 'No Data Found';
                return response()->json($response);
            }

            $firstFromDate = $logs->first()->from_date ?? null;
            $lastToDate    = $logs->last()->to_date ?? null;
            
             //All Stage Log Data
            $all_log_order_stage_data = $makeCollection($logs->flatMap(fn($log) => $log->history['order_stage_data']),'order_id');
            $all_log_po_stage_data = $makeCollection($logs->flatMap(fn($log) => $log->history['po_stage_data']),$keyByPoExport);
            $all_log_invoice_stage_data = $logs->flatMap(fn($log) => $log->history['invoice_stage_data'])->map(fn($item) => (object) $item);
            $all_log_bl_stage_data = $logs->flatMap(fn($log) => $log->history['bl_stage_data'])->map(fn($item) => (object) $item);
            $all_log_rcv_stage_data = $logs->flatMap(fn($log) => $log->history['rcv_stage_data'])->map(fn($item) => (object) $item);
            $all_month_confirm_stage_prev_data = collect([
                ...$all_log_invoice_stage_data,...$all_log_bl_stage_data,...$all_log_rcv_stage_data
            ])->keyBy('po_invoice');

            //All Stage Current Data
            $allStageCurrentData = $this->monthly_receivable_as_per_plan_report(['unit_id'   => null,'from_date' => $firstFromDate,'to_date'   => $lastToDate,'buyers' => []]);
            $all_month_order_stage_data   = $allStageCurrentData['order_stage_data']->keyBy('order_id');
            $all_month_po_stage_data      = $allStageCurrentData['po_stage_data']->keyBy($keyByPoExport);
            $all_month_invoice_stage_data = $allStageCurrentData['invoice_stage_data'];
            $all_month_bl_stage_data      = $allStageCurrentData['bl_stage_data'];
            $all_month_rcv_stage_data     = $allStageCurrentData['rcv_stage_data'];
            $all_month_confirm_stage_curr_data  = collect([
                ...$all_month_invoice_stage_data,...$all_month_bl_stage_data,...$all_month_rcv_stage_data
            ])->keyBy('po_invoice');


            $month_wise_data = [];
            $logs_three_month_data = $logs->where('from_date','>=',$from_date)->where('to_date','<=',$to_date)->values();
 
            foreach($logs_three_month_data as $log_info)
            {
    
                $month_year = date('Y-m',strtotime($log_info->month_year));

                $month_wise_data[$month_year] = [
                    'month' => date('M',strtotime($log_info->month_year)),
                    'year'  => date('Y',strtotime($log_info->month_year)),
                    'month_year' => $month_year,
                    'snap_date' => $log_info->snap_date,
                    'from_date' => $log_info->from_date,
                    'to_date'   => $log_info->to_date,
                    'summary' => [],
                    'total_qty' => 0,
                    'total_val' => 0,
                    'receive_from_previous_month' => [],
                    'receive_from_upcoming_month' => [],
                    'month_wise_value_decrease' => [],
                    'month_wise_value_increase' => []
                ];
            
                $log_order_stage_data   = $makeCollection($log_info->history['order_stage_data'],'order_id');

                $log_po_stage_data      = $makeCollection($log_info->history['po_stage_data'],$keyByPoExport);
                $log_invoice_stage_data = $makeCollection($log_info->history['invoice_stage_data'],$keyByPoExport);
                $log_bl_stage_data      = $makeCollection($log_info->history['bl_stage_data'],$keyByPoExport);
                $log_rcv_stage_data     = $makeCollection($log_info->history['rcv_stage_data'],$keyByPoExport);
                $log_total              = (object) $log_info->history['total'];

                
                if($log_date_id != $log_info->id)
                {
                    $req = [
                        'unit_id'   => null,
                        'from_date' => $log_info->from_date,
                        'to_date'   => $log_info->to_date,
                        'buyers' => []
                    ];
                    
                    $month_current_data   = $this->monthly_receivable_as_per_plan_report($req);
                    $order_stage_data     = $month_current_data['order_stage_data']->keyBy('order_id');
                    $po_stage_data        = $month_current_data['po_stage_data']->keyBy($keyByPoExport);
                    $invoice_stage_data   = $month_current_data['invoice_stage_data']->keyBy($keyByPoExport);
                    $bl_stage_data        = $month_current_data['bl_stage_data']->keyBy($keyByPoExport);
                    $rcv_stage_data       = $month_current_data['rcv_stage_data']->keyBy($keyByPoExport);
                    $total                = $month_current_data['total'];
                }

                $summary = (object)[];
                // Order Stage
                $summary->order_stage_prev_qty = $log_total->order_stage_qty;
                $summary->order_stage_curr_qty = $total->order_stage_qty;
                $summary->order_stage_prev_value = $log_total->order_stage_value;
                $summary->order_stage_curr_value = $total->order_stage_value;
                $summary->order_stage_qty_diff = $summary->order_stage_curr_qty - $summary->order_stage_prev_qty;
                $summary->order_stage_value_diff = $summary->order_stage_curr_value - $summary->order_stage_prev_value;
                //PO Stage
                $summary->po_stage_prev_qty = $log_total->po_stage_qty;
                $summary->po_stage_curr_qty = $total->po_stage_qty;
                $summary->po_stage_prev_value = $log_total->po_stage_value;
                $summary->po_stage_curr_value = $total->po_stage_value;
                $summary->po_stage_qty_diff = $summary->po_stage_curr_qty - $summary->po_stage_prev_qty;
                $summary->po_stage_value_diff = $summary->po_stage_curr_value - $summary->po_stage_prev_value;

                $summary->confirm_stage_prev_value = $log_total->confirm_stage_value;
                $summary->confirm_stage_curr_value = $total->confirm_stage_value;
                $summary->confirm_stage_value_diff = $summary->confirm_stage_curr_value - $summary->confirm_stage_prev_value;
                //All Stage
                $summary->all_stage_prev_qty = $log_total->all_stage_qty;
                $summary->all_stage_curr_qty = $total->all_stage_qty;
                $summary->all_stage_prev_value = $log_total->all_stage_value;
                $summary->all_stage_curr_value = $total->all_stage_value;
                $summary->all_stage_qty_diff = $summary->all_stage_curr_qty - $summary->all_stage_prev_qty;
                $summary->all_stage_value_diff = $summary->all_stage_curr_value - $summary->all_stage_prev_value;
                $summary->status = $summary->all_stage_value_diff == 0 ? 'No Change' : ($summary->all_stage_value_diff > 0 ? 'Increase' : 'Decrease');
                $summary->status_badge = $summary->all_stage_value_diff == 0 ? 'badge-warning' : ($summary->all_stage_value_diff > 0 ? 'badge-success' : 'badge-danger');

                // dd($summary);
                $month_wise_data[$month_year]['summary'] = $summary;

                $receive_from_previous_month = [];
                $receive_from_upcoming_month = [];
                $month_wise_value_decrease = [];
                $month_wise_value_increase = [];
                $same_month_order_to_po_keys = [];
                $same_month_po_to_invoice_keys = [];
                $same_month_invoice_keys = [];
                $total_qty = 0;
                $total_val = 0;

                $total_increase = $total_decrease = 0;

                /** Start :: PO Stage monitoring **/
                $order_stage_added = $order_stage_data->diffKeys($log_order_stage_data);
                $order_stage_removed = $log_order_stage_data->diffKeys($order_stage_data);
                $order_ids = array_unique(array_merge($order_stage_added->pluck('order_id')->unique()->filter()->toArray(),$order_stage_removed->pluck('order_id')->unique()->filter()->toArray()));
                $order_activity_log = DB::table('activity_log as a')
                ->join('users as u','a.causer_id','u.id')
                ->whereIn('a.subject_id',$order_ids)
                ->where('a.log_name', 'order')
                ->whereRaw("
                    JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.order_delivery_date')) 
                    != JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.order_delivery_date'))
                ")
                ->select('a.created_at','u.name','a.subject_id as order_id',
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.order_qty')) AS order_qty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.order_qty')) AS order_qty_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.order_delivery_date')) AS exfty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.order_delivery_date')) AS exfty_new"),
                )
                ->orderByDesc('a.created_at')
                ->get()
                ->groupBy('order_id')
                ->map(function ($items) {
                    $latestExFty = collect($items)
                        ->filter(fn($row) => $row->exfty_old !== $row->exfty_new)
                        ->sortByDesc('created_at')
                        ->first();
                    $latestQty = collect($items)
                        ->filter(fn($row) => $row->order_qty_old !== $row->order_qty_new)
                        ->sortByDesc('created_at')
                        ->first();
                    return [
                        'po_ex_fty' => $latestExFty,
                        'order_qty' => $latestQty,
                    ];
                });

                // dd($order_stage_data->count(),$log_order_stage_data->count(),$order_stage_added->count(),$order_stage_removed->count());

                foreach($order_stage_added as $key => &$curr)
                {
                    if($all_log_order_stage_data->has($key))
                    {
                        
                        $prev       = $all_log_order_stage_data[$key];
                        $month_key        =  $prev->reporting_month;
                        $monthYear        =  date('M-Y',strtotime($prev->reporting_month));

                        $qty              = $curr->qty - $prev->qty;
                        $value            = $curr->value - $prev->value;
                        $curr->prev_price   = $prev->price;
                        $curr->curr_price   = $curr->price;
                        $curr->diff_price   = $curr->price-$prev->price;
                        $curr->prev_qty   = $prev->qty;
                        $curr->prev_value = $prev->value;
                        $curr->curr_qty   = $curr->qty;
                        $curr->curr_value = $curr->value;
                        $curr->diff_qty   = $qty;
                        $curr->diff_value = $value;
                        $curr->actual_expected_dt = $prev->expected_dt;
                        $curr->expected_month = $prev->reporting_month;
                        $curr->prev_invoice_no = $prev->invoice_no;
                        $curr->prev_stage = $prev->stage;
                        $curr->stage = $curr->stage;
                        $curr->prev_po_ex_fty = $prev->po_ex_fty;
                        $curr->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                        $curr->prev_bl_date = $prev->bl_date;
                        $curr->prev_rdt = $prev->rdt;
                        $curr->prev_buyer_ageing = $prev->buyer_ageing;
                        $curr->prev_carry_forwarded = isset($prev->carry_forwarded) ? $prev->carry_forwarded : 'no';
                        $curr->prev_carry_forwarded_actual_expected_dt = isset($prev->carry_forwarded) && $prev->carry_forwarded == 'yes' ? $prev->actual_expected_dt : null;
                        $curr->prev_shipment_failed = isset($prev->shipment_failed) ? $prev->shipment_failed : 'no';
                        if(isset($order_activity_log[$curr->order_id]['po_ex_fty']))
                        {
                            $curr->user = $order_activity_log[$curr->order_id]['po_ex_fty']->name ?? null;
                            $curr->created_at = $order_activity_log[$curr->order_id]['po_ex_fty']->created_at ?? null;
                        }
                        if($month_key != $curr->reporting_month)
                        {
                            $total_increase +=  $curr->value;
                            if($month_key > $curr->reporting_month)
                            {
                                $total_qty += $curr->qty;
                                $total_val += $curr->value;
                                if(isset($receive_from_upcoming_month[$month_key])){
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
                                }
                            }else{
                                $total_qty += $curr->qty;
                                $total_val += $curr->value;
                                if(isset($receive_from_previous_month[$month_key])){
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_previous_month[$month_key]['month'] = $monthYear;
                                }
                            }
                        }else{
                            dd('same month checking needs to be done order 1');
                            // $total_increase +=  $curr->value;
                            // $total_qty += $curr->qty;
                            // $total_val += $curr->value;
                            // if (!isset($month_wise_value_increase[$month_key])) {
                            //     $month_wise_value_increase[$month_key] = [
                            //         'month' => $monthYear,
                            //         'total_qty' => 0,
                            //         'total_value' => 0,
                            //         'new' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'increase' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'data'=> [
                            //             'new' => [],
                            //             'increase' => [],
                            //         ]
                            //     ];
                            // }
                            // $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
                            // $month_wise_value_increase[$month_key]['increase']['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['increase']['total_value'] += $curr->value;
                            // $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
                        }
                    }else{
                        $total_increase +=  $curr->value;
                        $total_qty += $curr->qty;
                        $total_val += $curr->value;
                        $month_key        =  $curr->reporting_month;
                        $monthYear        =  date('M-Y',strtotime($curr->reporting_month));

                        if (!isset($month_wise_value_increase[$month_key])) {
                            $month_wise_value_increase[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'new' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'increase' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'new' => [],
                                    'increase' => [],
                                ]
                            ];
                        }
                         if(isset($order_activity_log[$curr->order_id]['po_ex_fty']))
                        {
                            $curr->user = $order_activity_log[$curr->order_id]['po_ex_fty']->name ?? null;
                            $curr->created_at = $order_activity_log[$curr->order_id]['po_ex_fty']->created_at ?? null;
                        }
                        $month_wise_value_increase[$month_key]['data']['new'][] = $curr;
                        $month_wise_value_increase[$month_key]['new']['total_qty'] += $curr->qty;
                        $month_wise_value_increase[$month_key]['new']['total_value'] += $curr->value;
                        $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
                        $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
                    }
                }

                $val = 0;
                foreach ($order_stage_removed as $key => &$prev) {
                  
                    
                    if($all_month_order_stage_data->has($key))
                    {
                                      
                        $curr       = $all_month_order_stage_data[$key];
                        $month_key  =  $curr->reporting_month;
                        $prev_reporting_month = $prev->reporting_month;
                        $monthYear  =  date('M-Y',strtotime($curr->reporting_month));
                        $qty              = $curr->qty - $prev->qty;
                        $value            = $curr->value - $prev->value;
                        // $prev->prev_price   = $prev->price;
                        // $prev->curr_price   = $curr->price;
                        // $prev->diff_price   = $curr->price-$prev->price;
                        // $prev->prev_qty   = $prev->qty;
                        // $prev->prev_value = $prev->value;
                        // $prev->curr_qty   = $curr->qty;
                        // $prev->curr_value = $curr->value;
                        // $prev->diff_qty   = $qty;
                        // $prev->diff_value = $value;
                        // $prev->actual_expected_dt = $prev->expected_dt;
                        // $prev->expected_month = $prev->reporting_month;
                        // $prev->prev_invoice_no = $prev->invoice_no;
                        // $prev->prev_stage = $prev->stage;
                        // $prev->stage = $curr->stage;
                        // $prev->prev_po_ex_fty = $prev->po_ex_fty;
                        // $prev->po_ex_fty = $curr->po_ex_fty;
                        // $prev->expected_dt = $curr->expected_dt;
                        // $prev->reporting_month = $curr->reporting_month;
                        // $prev->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                        // $prev->invoice_ex_factory_date = $curr->invoice_ex_factory_date;
                        // $prev->prev_bl_date = $prev->bl_date;
                        // $prev->bl_date = $curr->bl_date;
                        // $prev->prev_rdt = $prev->rdt;
                        // $prev->rdt = $curr->rdt;
                        // $prev->prev_buyer_ageing = $prev->buyer_ageing;
                        // $prev->buyer_ageing = $curr->buyer_ageing;

                        if(isset($order_activity_log[$curr->order_id]['po_ex_fty']))
                        {
                            $curr->user = $order_activity_log[$curr->order_id]['po_ex_fty']->name ?? null;
                            $curr->created_at = $order_activity_log[$curr->order_id]['po_ex_fty']->created_at ?? null;
                        }

                        if($month_key == $prev_reporting_month)
                        {
                            if($value == 0)
                            {
                                continue;
                            }
                            $total_val += $value;
                            if($value < 0)
                            {
                                $total_decrease +=  abs($value);
                                if (!isset($month_wise_value_decrease[$month_key])) {
                                    $month_wise_value_decrease[$month_key] = [
                                        'month' => $monthYear,
                                        'total_qty' => 0,
                                        'total_value' => 0,
                                        'cancel' => [
                                            'total_qty' => 0,
                                            'total_value' => 0
                                        ],
                                        'shift' => [
                                            'total_qty' => 0,
                                            'total_value' => 0
                                        ],
                                        'decrease' => [
                                            'total_qty' => 0,
                                            'total_value' => 0
                                        ],
                                        'data'=> [
                                            'cancel' => [],
                                            'shift' => [],
                                            'decrease' => [],
                                        ]
                                    ];
                                }
                                 $month_wise_value_decrease[$month_key]['data']['decrease'][] = $prev;
                                // $month_wise_value_decrease[$month_key]['decrease']['total_qty'] = $value > 0 ? ($month_wise_value_decrease[$month_key]['decrease']['total_qty'] + $curr->qty;) : ($month_wise_value_decrease[$month_key]['decrease']['total_qty'] - $qty);
                                $month_wise_value_decrease[$month_key]['decrease']['total_value'] += (float) abs($value);
                                // $month_wise_value_decrease[$month_key]['total_qty'] = $qty > 0 ? ($month_wise_value_decrease[$month_key]['total_qty'] + $qty) : ($month_wise_value_decrease[$month_key]['total_qty'] - $qty);
                                $month_wise_value_decrease[$month_key]['total_value'] += (float) abs($value);
                            }else{
                                $total_increase +=  abs($value);
                                if (!isset($month_wise_value_increase[$month_key])) {
                                    $month_wise_value_increase[$month_key] = [
                                        'month' => $monthYear,
                                        'total_qty' => 0,
                                        'total_value' => 0,
                                        'new' => [
                                            'total_qty' => 0,
                                            'total_value' => 0
                                        ],
                                        'increase' => [
                                            'total_qty' => 0,
                                            'total_value' => 0
                                        ],
                                        'data'=> [
                                            'new' => [],
                                            'increase' => [],
                                        ]
                                    ];
                                }
                                $month_wise_value_increase[$month_key]['data']['increase'][] = $prev;
                                // $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
                                $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
                                // $month_wise_value_increase[$month_key]['total_qty'] += $qty;
                                $month_wise_value_increase[$month_key]['total_value'] += $value;
                            }
                        
                            
                        }else{
                            $total_decrease +=  $prev->value;
                            $total_qty -= $prev->qty;
                            $total_val -= $prev->value;
                            if (!isset($month_wise_value_decrease[$month_key])) {
                                $month_wise_value_decrease[$month_key] = [
                                    'month' => $monthYear,
                                    'total_qty' => 0,
                                    'total_value' => 0,
                                    'cancel' => [
                                        'total_qty' => 0,
                                        'total_value' => 0
                                    ],
                                    'shift' => [
                                        'total_qty' => 0,
                                        'total_value' => 0
                                    ],
                                    'decrease' => [
                                        'total_qty' => 0,
                                        'total_value' => 0
                                    ],
                                    'data'=> [
                                        'cancel' => [],
                                        'shift' => [],
                                        'decrease' => [],
                                    ]
                                ];
                            }
                            $month_wise_value_decrease[$month_key]['data']['shift'][] = $prev;
                            $month_wise_value_decrease[$month_key]['shift']['total_qty'] += $prev->qty;
                            $month_wise_value_decrease[$month_key]['shift']['total_value'] += $prev->value;
                            $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
                            $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;
                        }
                        

                    }else {
                       

                        $po_data = $all_month_po_stage_data->where('order_id', $prev->order_id)
                        ->sortBy('reporting_month')->values();
                        if ($po_data->isEmpty()) {
                            $total_decrease +=  $prev->value;
                            $total_qty -= $prev->qty;
                            $total_val -= $prev->value;
                            $month_key = $prev->reporting_month;
                            $monthYear = date('M-Y', strtotime($month_key));
                            if (!isset($month_wise_value_decrease[$month_key])) {
                                $month_wise_value_decrease[$month_key] = [
                                    'month' => $monthYear,
                                    'total_qty' => 0,
                                    'total_value' => 0,
                                    'cancel' => [
                                        'total_qty' => 0,
                                        'total_value' => 0
                                    ],
                                    'shift' => [
                                        'total_qty' => 0,
                                        'total_value' => 0
                                    ],
                                    'decrease' => [
                                        'total_qty' => 0,
                                        'total_value' => 0
                                    ],
                                    'data'=> [
                                        'cancel' => [],
                                        'shift' => [],
                                        'decrease' => []
                                    ]
                                ];
                            }
                            $month_wise_value_decrease[$month_key]['data']['cancel'][] = $prev;
                            $month_wise_value_decrease[$month_key]['cancel']['total_qty'] += $prev->qty;
                            $month_wise_value_decrease[$month_key]['cancel']['total_value'] += $prev->value;
                            $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
                            $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;
                            // $no_tracking_found_po[] = $prev;
                            continue;
                        }
                        

                        if(count($po_data) > 0)
                        {
                            foreach($po_data as $po)
                            {
                                // if($po->order_id == 35461)
                                // {
                                //     dd($prev,$po);
                                // }
                                $curr = $po;
                                $prev_data = (object)[];
                                $prev_data = $prev;
                                $month_key  =  $curr->reporting_month;
                                $prev_reporting_month = $prev_data->reporting_month;
                                $monthYear  =  date('M-Y',strtotime($curr->reporting_month));
                                $value = $curr->value - round($prev_data->price * $curr->qty,2);
                                $curr->prev_price   = $prev_data->price;
                                $curr->curr_price   = $curr->price;
                                $curr->diff_price   = $curr->price-$prev_data->price;
                                $curr->prev_qty   = $curr->qty;
                                $curr->prev_value = round($prev_data->price * $curr->qty,2);
                                $curr->curr_qty   = $curr->qty;
                                $curr->curr_value = $curr->value;
                                $curr->diff_qty   = 0;
                                $curr->diff_value = $value;
                                $curr->actual_expected_dt = $prev_data->expected_dt;
                                $curr->expected_month = $prev_data->reporting_month;
                                $curr->prev_invoice_no = $prev_data->invoice_no;
                                $curr->prev_stage = $prev_data->stage;
                                $curr->prev_po_ex_fty = $prev_data->po_ex_fty;
                                $curr->prev_invoice_ex_factory_date = $prev_data->invoice_ex_factory_date;
                                $curr->prev_bl_date = $prev_data->bl_date;
                                $curr->prev_rdt = $prev_data->rdt;
                                $curr->prev_buyer_ageing = $prev_data->buyer_ageing;
                                $curr->value = round($prev_data->price * $curr->qty,2);
                                if($month_key == $prev_reporting_month)
                                {
                                    $same_month_order_to_po_keys[] = $po->po_id.'_0';
                                }
                                
                                if($month_key == $prev_reporting_month)
                                {
                                     if($value == 0)
                                    {
                                        continue;
                                    }
                                    $total_val += $value;
                                    if($value < 0)
                                    {
                                        $total_decrease +=  abs($value);
                                        if (!isset($month_wise_value_decrease[$month_key])) {
                                            $month_wise_value_decrease[$month_key] = [
                                                'month' => $monthYear,
                                                'total_qty' => 0,
                                                'total_value' => 0,
                                                'cancel' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'shift' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'decrease' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'data'=> [
                                                    'cancel' => [],
                                                    'shift' => [],
                                                    'decrease' => [],
                                                ]
                                            ];
                                        }
                                         $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
                                        // $month_wise_value_decrease[$month_key]['decrease']['total_qty'] = $value > 0 ? ($month_wise_value_decrease[$month_key]['decrease']['total_qty'] + $curr->qty;) : ($month_wise_value_decrease[$month_key]['decrease']['total_qty'] - $qty);
                                        $month_wise_value_decrease[$month_key]['decrease']['total_value'] += (float) abs($value);
                                        // $month_wise_value_decrease[$month_key]['total_qty'] = $qty > 0 ? ($month_wise_value_decrease[$month_key]['total_qty'] + $qty) : ($month_wise_value_decrease[$month_key]['total_qty'] - $qty);
                                        $month_wise_value_decrease[$month_key]['total_value'] += (float) abs($value);
                                    }else{
                                        $total_increase +=  abs($value);
                                        if (!isset($month_wise_value_increase[$month_key])) {
                                            $month_wise_value_increase[$month_key] = [
                                                'month' => $monthYear,
                                                'total_qty' => 0,
                                                'total_value' => 0,
                                                'new' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'increase' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'data'=> [
                                                    'new' => [],
                                                    'increase' => [],
                                                ]
                                            ];
                                        }
                                        $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
                                        // $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
                                        $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
                                        // $month_wise_value_increase[$month_key]['total_qty'] += $qty;
                                        $month_wise_value_increase[$month_key]['total_value'] += $value;
                                    }
                                   
                                        
                                }else{
                                   
                                    $total_val -= $curr->prev_value;
                                    $total_decrease +=  abs($curr->prev_value);
                                    if (!isset($month_wise_value_decrease[$month_key])) {
                                        $month_wise_value_decrease[$month_key] = [
                                            'month' => $monthYear,
                                            'total_qty' => 0,
                                            'total_value' => 0,
                                            'cancel' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'shift' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'decrease' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'data'=> [
                                                'cancel' => [],
                                                'shift' => [],
                                                'decrease' => [],
                                            ]
                                        ];
                                    }
                                    $month_wise_value_decrease[$month_key]['data']['shift'][] = $curr;
                                    // $month_wise_value_decrease[$month_key]['shift']['total_qty'] = $value > 0 ? ($month_wise_value_decrease[$month_key]['decrease']['total_qty'] + $curr->qty;) : ($month_wise_value_decrease[$month_key]['decrease']['total_qty'] - $qty);
                                    $month_wise_value_decrease[$month_key]['shift']['total_value'] += $curr->prev_value;
                                    // $month_wise_value_decrease[$month_key]['total_qty'] = $qty > 0 ? ($month_wise_value_decrease[$month_key]['total_qty'] + $qty) : ($month_wise_value_decrease[$month_key]['total_qty'] - $qty);
                                    $month_wise_value_decrease[$month_key]['total_value'] += $curr->prev_value;
                                        
                                }
                            }
                        }
                        
                    }
                }

                foreach ($order_stage_data as $key => &$curr) {
                    if (!$log_order_stage_data->has($key)) continue;

                    $prev = $log_order_stage_data[$key];

                    $month_key  =  $curr->reporting_month;
                    $monthYear  =  date('M-Y',strtotime($curr->reporting_month));
                    $qty              = $curr->qty - $prev->qty;
                    $value            = $curr->value - $prev->value;
                    $curr->prev_price   = $prev->price;
                    $curr->curr_price   = $curr->price;
                    $curr->diff_price   = $curr->price-$prev->price;
                    $curr->prev_qty   = $prev->qty;
                    $curr->prev_value = $prev->value;
                    $curr->curr_qty   = $curr->qty;
                    $curr->curr_value = $curr->value;
                    $curr->diff_qty   = $qty;
                    $curr->diff_value = $value;
                    $curr->actual_expected_dt = $prev->expected_dt;
                    $curr->expected_month = $prev->reporting_month;
                    $curr->prev_stage = $prev->stage;
                    $curr->prev_po_ex_fty = $prev->po_ex_fty;
                    $curr->modification = 'yes';

                    if($value > 0)
                    {
                        $total_increase +=  abs($value);
                        $total_qty += $qty;
                        $total_val += $value;
                        if (!isset($month_wise_value_increase[$month_key])) {
                            $month_wise_value_increase[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'new' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'increase' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'new' => [],
                                    'increase' => [],
                                ]
                            ];
                        }
                        $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
                        $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
                        $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
                        $month_wise_value_increase[$month_key]['total_qty'] += $qty;
                        $month_wise_value_increase[$month_key]['total_value'] += $value;
                        
                    }elseif($value < 0){
                            $total_decrease +=  abs($value);
                         $total_qty += $qty;
                         $total_val += $value;
                        if (!isset($month_wise_value_decrease[$month_key])) {
                            $month_wise_value_decrease[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'cancel' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'shift' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'decrease' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'cancel' => [],
                                    'shift' => [],
                                    'decrease' => [],
                                ]
                            ];
                        }
                        $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
                        $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += abs($qty);
                        $month_wise_value_decrease[$month_key]['decrease']['total_value'] += abs($value);
                        $month_wise_value_decrease[$month_key]['total_qty'] += abs($qty);
                        $month_wise_value_decrease[$month_key]['total_value'] += abs($value);
                    }
                }

                // dd($val,$total_val);
                // dd($summary,$total_val,$receive_from_previous_month,
                // $receive_from_upcoming_month,
                // $month_wise_value_decrease,
                // $month_wise_value_increase,
                // $same_month_order_to_po_keys);

                // $month_wise_data[$month_year]['total_qty']    = round(abs($total_qty));
                // $month_wise_data[$month_year]['total_val']    = round(abs($total_val));
                // $month_wise_data[$month_year]['receive_from_previous_month']    = $receive_from_previous_month;
                // $month_wise_data[$month_year]['receive_from_upcoming_month']    = $receive_from_upcoming_month;
                // $month_wise_data[$month_year]['month_wise_value_decrease']      = $month_wise_value_decrease;
                // $month_wise_data[$month_year]['month_wise_value_increase']      = $month_wise_value_increase;
                // continue;
                /** End :: PO Stage monitoring **/

                /** Start :: PO Stage monitoring **/
              
                $po_stage_added = $po_stage_data->diffKeys($log_po_stage_data);
                $po_stage_removed = $log_po_stage_data->diffKeys($po_stage_data);
                // dd($po_stage_added->sum('value'), $po_stage_removed->sum('value'), $po_stage_data->sum('value'), $log_po_stage_data->sum('value'));

                $po_ids = array_unique(array_merge($po_stage_data->pluck('po_id')->unique()->filter()->toArray(),$po_stage_added->pluck('po_id')->unique()->filter()->toArray(),$po_stage_removed->pluck('po_id')->unique()->filter()->toArray()));
                $po_invoice_ids = array_unique(array_merge($po_stage_data->pluck('export_id')->unique()->filter()->toArray(),$po_stage_added->pluck('export_id')->unique()->filter()->toArray(),$po_stage_removed->pluck('export_id')->unique()->filter()->toArray()));

                $po_invoice_removed_ids = $po_stage_removed->pluck('export_id')->unique()->filter()->toArray();

               
                $removedInvoiceData = DB::table('mbmcomm.export_master as e')
                ->join('users as u','e.created_by','u.id')
                ->whereIn('e.id', $po_invoice_removed_ids)
                ->select('e.id', 'e.po_log_activity','u.name')
                ->get()
                ->map(function ($q) {
                    $poLogs = [];
                    $logs = json_decode($q->po_log_activity ?? '[]', true); 

                    foreach ($logs as $log) {
                        $action = array_key_first($log);

                        if (!in_array($action, ['update', 'delete'])) continue;

                        $entry = $log[$action];
                        $data  = $entry['data'];
                        $user  = $entry['user'];
                        $date  = $entry['date'];

                        if (empty($data)) continue;

                        $items = isset($data[0]) && is_array($data[0]) ? $data : [$data];

                        foreach ($items as $item) {
                            $poId = $item['mr_purchase_order_id'];

                            $poLogs[$action][$poId][] = [
                                'user' => $user,
                                'date' => $date,
                            ];
                        }
                    }

                    return [
                        'id'     => $q->id,
                        'name'     => $q->name,
                        'delete' => $poLogs['delete'] ?? [],
                        'update' => $poLogs['update'] ?? [],
                    ];
                })
                ->keyBy('id');
    
                $po_closed = DB::table('mr_purchase_order as a')
                ->join('users as u','a.closed_by','u.id')
                ->where('a.is_closed',1)
                ->selectRaw("u.name,a.closing_date,a.po_id")
                ->get()
                ->keyBy('po_id');


                $po_activity_log = DB::table('activity_log as a')
                ->join('users as u','a.causer_id','u.id')
                ->whereIn('a.subject_id',$po_ids)
                ->where('a.log_name', 'po')
                ->select('a.created_at','u.name','a.subject_id as po_id',
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')) AS po_qty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS po_qty_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')) AS selling_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')) AS selling_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty')) AS exfty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) AS exfty_new"),
                )
                ->orderByDesc('a.created_at')
                ->get()
                ->groupBy('po_id')
                ->map(function ($items,$key) {
                    // $latestExFty = collect($items)
                    //     ->filter(fn($row) => $row->exfty_old !== $row->exfty_new)
                    //     ->sortByDesc('created_at')
                    //     ->first();
                    // $latestQty = collect($items)
                    //     ->filter(fn($row) => $row->po_qty_old !== $row->po_qty_new)
                    //     ->sortByDesc('created_at')
                    //     ->first();
                    // $latestPrice = collect($items)
                    //     ->filter(fn($row) => $row->selling_old !== $row->selling_new)
                    //     ->sortByDesc('created_at')
                    //     ->first();
                    // return [
                    //     'po_ex_fty' => $latestExFty,
                    //     'po_qty' => $latestQty,
                    //     'price' => $latestPrice,
                    // ];
                    $latest = collect($items)
                        ->filter(function ($row) {
                            return $row->exfty_old !== $row->exfty_new
                                || $row->po_qty_old !== $row->po_qty_new
                                || $row->selling_old !== $row->selling_new;
                        })
                        ->sortByDesc('created_at')
                        ->first();

                    if (!$latest) {
                        return null;
                    }

                    // Detect which type of change it is
                    if ($latest->exfty_old !== $latest->exfty_new) {
                        $type = 'po_ex_fty';
                    } elseif ($latest->po_qty_old !== $latest->po_qty_new) {
                        $type = 'po_qty';
                    } elseif ($latest->selling_old !== $latest->selling_new) {
                        $type = 'price';
                    } else {
                        $type = null;
                    }

                    return [
                        'type' => $type,
                        'data' => $latest
                    ];
                })->filter();


                $exFactoryOldExpr = "NULLIF(
                    NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.ex_factory_date')), 'null'),
                    ''
                )";
                $exFactoryNewExpr = "NULLIF(
                    NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.ex_factory_date')), 'null'),
                    ''
                )";
                // bl
                $blOldExpr = "NULLIF(
                    NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.bl_date')), 'null'),
                    ''
                )";
                $blNewExpr = "NULLIF(
                    NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.bl_date')), 'null'),
                    ''
                )";
                $po_invoice_ex_factory_bl_activity_log = DB::table('activity_log as a')
                ->join('users as u','a.causer_id','u.id')
                ->whereIn('a.subject_id',$po_invoice_ids)
                ->where('a.log_name', 'export_invoice')
                ->where(function ($q) {
                    $q->whereRaw(
                            "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.bl_date')), '') <> NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.bl_date')), '')"
                        )
                        ->orWhereRaw(
                            "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.ex_factory_date')), '') <> NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.ex_factory_date')), '')"
                        );
                })
                ->select('a.created_at','u.name','a.subject_id as export_id',
                    DB::raw("$exFactoryOldExpr AS ex_factory_date_old"),
                    DB::raw("$exFactoryNewExpr AS ex_factory_date_new"),
                    DB::raw("$blOldExpr AS bl_date_old"),
                    DB::raw("$blNewExpr AS bl_date_new")
                )
                ->orderByDesc('a.created_at')
                ->get()
                ->groupBy('export_id')
                ->map(function ($items) {
                    $latestBl = collect($items)
                        ->filter(fn($row) => $row->bl_date_old !== $row->bl_date_new)
                        ->sortByDesc('created_at')
                        ->first();

                    $latestExFactory = collect($items)
                        ->filter(fn($row) => $row->ex_factory_date_old !== $row->ex_factory_date_new)
                        ->sortByDesc('created_at')
                        ->first();

                    return [
                        'bl_date' => $latestBl,
                        'ex_factory_date' => $latestExFactory,
                    ];
                });

     
                $po_invoice_rcv_activity_log = DB::table("mbmcomm.cm_bank_advice_child as c")
                 ->join('users as u','c.created_by','u.id')
                 ->selectRaw("c.created_at,u.name,c.export_master_id as export_id")
                 ->whereIn('c.export_master_id',$po_invoice_ids)
                 ->get()
                 ->keyBy('export_id');

                //  dd($po_stage_added->count(), $po_stage_removed->count(), $po_stage_data->count(), $log_po_stage_data->count());
                $new_count = $new_val = 0;
                foreach($po_stage_added as $key => &$curr)
                {
                    //  if($curr->po_id == 62910)
                    //     {
                    //         dd($curr,$all_log_po_stage_data->where('po_id',62910),$log_po_stage_data->where('po_id',62910));
                    //     }
                    if(in_array($key,$same_month_order_to_po_keys))
                    {
                       continue; 
                    }
                    $new_count++;
                    $new_val += $curr->value;
                    if($all_log_po_stage_data->has($key))
                    {
                       
                        $prev       = $all_log_po_stage_data[$key];
                        $month_key        =  $prev->reporting_month;
                        $monthYear        =  date('M-Y',strtotime($prev->reporting_month));
                        $qty              = $curr->qty - $prev->qty;
                        $value            = $curr->value - $prev->value;
                        $curr->prev_price   = $prev->price;
                        $curr->curr_price   = $curr->price;
                        $curr->diff_price   = $curr->price-$prev->price;
                        $curr->prev_qty   = $prev->qty;
                        $curr->prev_value = $prev->value;
                        $curr->curr_qty   = $curr->qty;
                        $curr->curr_value = $curr->value;
                        $curr->diff_qty   = $qty;
                        $curr->diff_value = $value;
                        $curr->actual_expected_dt = $prev->expected_dt;
                        $curr->expected_month = $prev->reporting_month;
                        $curr->prev_invoice_no = $prev->invoice_no;
                        $curr->prev_stage = $prev->stage;
                        $curr->stage = $curr->stage;
                        $curr->prev_po_ex_fty = $prev->po_ex_fty;
                        $curr->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                        $curr->prev_bl_date = $prev->bl_date;
                        $curr->prev_rdt = $prev->rdt;
                        $curr->prev_buyer_ageing = $prev->buyer_ageing;
                        $curr->modification = 'no';
                        $curr->prev_carry_forwarded = isset($prev->carry_forwarded) ? $prev->carry_forwarded : 'no';
                        $curr->prev_carry_forwarded_actual_expected_dt = isset($prev->carry_forwarded) && $prev->carry_forwarded == 'yes' ? $prev->actual_expected_dt : null;
                        $curr->prev_shipment_failed = isset($prev->shipment_failed) ? $prev->shipment_failed : 'no';
                        if($month_key != $curr->reporting_month)
                        {
                            if($curr->export_id)
                            {
                                $curr->created_at = $curr->created_at ?? null;
                            }else{
                                if(isset($po_activity_log[$curr->po_id]['data']))
                                {
                                    $curr->user = $po_activity_log[$curr->po_id]['data']->name ?? null;
                                    $curr->created_at = $po_activity_log[$curr->po_id]['data']->created_at ?? null;
                                }
                            }
                            if($month_key > $curr->reporting_month)
                            {
                                // dd($curr,$prev);
                                $total_increase +=  $curr->value;
                                $total_qty += $curr->qty;
                                $total_val += $curr->value;
                                if(isset($receive_from_upcoming_month[$month_key])){
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
                                }
                            }else{
                                $total_increase +=  $curr->value;
                                $total_qty += $curr->qty;
                                $total_val += $curr->value;
                                if(isset($receive_from_previous_month[$month_key])){
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_previous_month[$month_key]['month'] = $monthYear;
                                }
                            }
                        }else{
                            // dd('same month checking needs to be done po 1');
                            // $total_increase +=  $curr->value;
                            // $total_qty += $curr->qty;
                            // $total_val += $curr->value;
                            // if (!isset($month_wise_value_increase[$month_key])) {
                            //     $month_wise_value_increase[$month_key] = [
                            //         'month' => $monthYear,
                            //         'total_qty' => 0,
                            //         'total_value' => 0,
                            //         'new' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'increase' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'data'=> [
                            //             'new' => [],
                            //             'increase' => [],
                            //         ]
                            //     ];
                            // }
                            //  if($curr->export_id)
                            // {
                            //     $curr->created_at = $curr->updated_at ?? null;
                            // }else{
                            //     if($qty != 0)
                            //     {
                            //         if(isset($po_activity_log[$curr->po_id]['po_qty']))
                            //         {
                            //             $curr->user = $po_activity_log[$curr->po_id]['po_qty']->name ?? null;
                            //             $curr->created_at = $po_activity_log[$curr->po_id]['po_qty']->created_at ?? null;
                            //         }
                            //     }
                            //     if($value != 0)
                            //     {
                            //         if(isset($po_activity_log[$curr->po_id]['price']))
                            //         {
                            //             $curr->user = $po_activity_log[$curr->po_id]['price']->name ?? null;
                            //             $curr->created_at = $po_activity_log[$curr->po_id]['price']->created_at ?? null;
                            //         }
                                    
                            //     }
                            // }
                            // $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
                            // $month_wise_value_increase[$month_key]['increase']['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['increase']['total_value'] += $curr->value;
                            // $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
                        }
                    }else{
                        if($all_log_po_stage_data->where('po_id',$curr->po_id)->count() > 0)
                        {
                            $prev = $all_log_po_stage_data->where('po_id',$curr->po_id)->first();
                            if($curr->expected_month == $prev->expected_month)
                            {
                                $same_month_order_to_po_keys[] = $curr->po_id;
                                continue;
                            }else{
                                $month_key        =  $prev->reporting_month;
                                $monthYear        =  date('M-Y',strtotime($prev->reporting_month));
                                $qty              = $curr->qty - $prev->qty;
                                $value            = $curr->value - $prev->value;
                                $curr->prev_price   = $prev->price;
                                $curr->curr_price   = $curr->price;
                                $curr->diff_price   = $curr->price-$prev->price;
                                $curr->prev_qty   = $prev->qty;
                                $curr->prev_value = $prev->value;
                                $curr->curr_qty   = $curr->qty;
                                $curr->curr_value = $curr->value;
                                $curr->diff_qty   = $qty;
                                $curr->diff_value = $value;
                                $curr->actual_expected_dt = $prev->expected_dt;
                                $curr->expected_month = $prev->reporting_month;
                                $curr->prev_invoice_no = $prev->invoice_no;
                                $curr->prev_stage = $prev->stage;
                                $curr->stage = $curr->stage;
                                $curr->prev_po_ex_fty = $prev->po_ex_fty;
                                $curr->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                                $curr->prev_bl_date = $prev->bl_date;
                                $curr->prev_rdt = $prev->rdt;
                                $curr->prev_buyer_ageing = $prev->buyer_ageing;
                                $curr->modification = 'no';
                                $curr->prev_carry_forwarded = isset($prev->carry_forwarded) ? $prev->carry_forwarded : 'no';
                                $curr->prev_carry_forwarded_actual_expected_dt = isset($prev->carry_forwarded) && $prev->carry_forwarded == 'yes' ? $prev->actual_expected_dt : null;
                                $curr->prev_shipment_failed = isset($prev->shipment_failed) ? $prev->shipment_failed : 'no';
                                if(isset($po_activity_log[$curr->po_id]['data']))
                                {
                                    $curr->user = $po_activity_log[$curr->po_id]['data']->name ?? null;
                                    $curr->created_at = $po_activity_log[$curr->po_id]['data']->created_at ?? null;
                                }
                                if($month_key > $curr->reporting_month)
                                {
                                    // dd($curr,$prev);
                                    $total_increase +=  $curr->value;
                                    $total_qty += $curr->qty;
                                    $total_val += $curr->value;
                                    if(isset($receive_from_upcoming_month[$month_key])){
                                        $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                        $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
                                        $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
                                    }else{
                                        $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                        $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
                                        $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
                                        $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
                                    }
                                }else{
                                    $total_increase +=  $curr->value;
                                    $total_qty += $curr->qty;
                                    $total_val += $curr->value;
                                    if(isset($receive_from_previous_month[$month_key])){
                                        $receive_from_previous_month[$month_key]['data'][] = $curr;
                                        $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
                                        $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
                                    }else{
                                        $receive_from_previous_month[$month_key]['data'][] = $curr;
                                        $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
                                        $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
                                        $receive_from_previous_month[$month_key]['month'] = $monthYear;
                                    }
                                }
                            }
                        }else{
                            if($curr->export_id && ($curr->expected_month == $month_year))
                            {
                                $same_month_order_to_po_keys[] = $curr->po_invoice;
                                continue;
                            
                            }

                            $total_increase +=  $curr->value;
                            $total_qty += $curr->qty;
                            $total_val += $curr->value;
                            $month_key        =  $curr->reporting_month;
                            $monthYear        =  date('M-Y',strtotime($curr->reporting_month));

                            if (!isset($month_wise_value_increase[$month_key])) {
                                $month_wise_value_increase[$month_key] = [
                                    'month' => $monthYear,
                                    'total_qty' => 0,
                                    'total_value' => 0,
                                    'new' => [
                                        'total_qty' => 0,
                                        'total_value' => 0
                                    ],
                                    'increase' => [
                                        'total_qty' => 0,
                                        'total_value' => 0
                                    ],
                                    'data'=> [
                                        'new' => [],
                                        'increase' => [],
                                    ]
                                ];
                            }
                            if($curr->export_id)
                            {
                                $curr->created_at = $curr->created_at ?? null;
                            }else{
                                if(isset($po_activity_log[$curr->po_id]['data']))
                                {
                                    $curr->user = $po_activity_log[$curr->po_id]['data']->name ?? null;
                                    $curr->created_at = $po_activity_log[$curr->po_id]['data']->created_at ?? null;
                                }
                                
                            }
                            $month_wise_value_increase[$month_key]['data']['new'][] = $curr;
                            $month_wise_value_increase[$month_key]['new']['total_qty'] += $curr->qty;
                            $month_wise_value_increase[$month_key]['new']['total_value'] += $curr->value;
                            $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
                            $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
                        }
                        
                    }
                }

                $rem_count = $rem_val = 0;
                foreach ($po_stage_removed as $key => &$prev) {

                    $rem_count++;
                    $rem_val += $prev->value;

                    if($all_month_po_stage_data->has($key))
                    {
                        $curr       = $all_month_po_stage_data[$key];
                        $month_key  =  $curr->reporting_month;
                        $prev_reporting_month = $prev->reporting_month;
                        $monthYear        =  date('M-Y',strtotime($curr->reporting_month));
                        $qty              = $curr->qty - $prev->qty;
                        $value            = $curr->value - $prev->value;
                        $prev->prev_price   = $prev->price;
                        $prev->curr_price   = $curr->price;
                        $prev->diff_price   = $curr->price-$prev->price;
                        $prev->prev_qty   = $prev->qty;
                        $prev->prev_value = $prev->value;
                        $prev->curr_qty   = $curr->qty;
                        $prev->curr_value = $curr->value;
                        $prev->diff_qty   = $qty;
                        $prev->diff_value = $value;
                        $prev->actual_expected_dt = $prev->expected_dt;
                        $prev->expected_month = $prev->reporting_month;
                        $prev->prev_invoice_no = $prev->invoice_no;
                        $prev->prev_stage = $prev->stage;
                        $prev->stage = $curr->stage;
                        $prev->prev_po_ex_fty = $prev->po_ex_fty;
                        $prev->po_ex_fty = $curr->po_ex_fty;
                        $prev->expected_dt = $curr->expected_dt;
                        $prev->reporting_month = $curr->reporting_month;
                        $prev->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                        $prev->invoice_ex_factory_date = $curr->invoice_ex_factory_date;
                        $prev->prev_bl_date = $prev->bl_date;
                        $prev->bl_date = $curr->bl_date;
                        $prev->prev_rdt = $prev->rdt;
                        $prev->rdt = $curr->rdt;
                        $prev->prev_buyer_ageing = $prev->buyer_ageing;
                        $prev->buyer_ageing = $curr->buyer_ageing;
                        $prev->modification = 'no';
                        $prev->shipment_failed = $curr->shipment_failed;
                        
                        $total_decrease += $prev->value;
                        $total_qty -= $prev->qty;
                        $total_val -= $prev->value;
                        if (!isset($month_wise_value_decrease[$month_key])) {
                            $month_wise_value_decrease[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'cancel' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'shift' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'decrease' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'cancel' => [],
                                    'shift' => [],
                                    'decrease' => [],
                                ]
                            ];
                        }
                        if($prev->export_id)
                        {
                            $prev->created_at = $prev->created_at ?? null;
                        }else{
                            if(isset($po_activity_log[$prev->po_id]['data']))
                            {
                                $prev->user = $po_activity_log[$prev->po_id]['data']->name ?? null;
                                $prev->created_at = $po_activity_log[$prev->po_id]['data']->created_at ?? null;
                            }
                            
                        }
                        $month_wise_value_decrease[$month_key]['data']['shift'][] = $prev;
                        $month_wise_value_decrease[$month_key]['shift']['total_qty'] += $prev->qty;
                        $month_wise_value_decrease[$month_key]['shift']['total_value'] += $prev->value;
                        $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
                        $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;

                    }else {
         
                        if($all_month_confirm_stage_curr_data->has($key))
                        {
                            
                            $curr = $all_month_confirm_stage_curr_data[$key];

                            $month_key  =  $curr->reporting_month;
                            $prev_reporting_month = $prev->reporting_month;
                            $monthYear  =  date('M-Y',strtotime($curr->reporting_month));
                            $qty              = $curr->qty - $prev->qty;
                            $value            = round($curr->value - $prev->value, 2);
                            $prev->prev_price   = $prev->price;
                            $prev->curr_price   = $curr->price;
                            $prev->diff_price   = $curr->price-$prev->price;
                            $prev->prev_qty   = $prev->qty;
                            $prev->prev_value = $prev->value;
                            $prev->curr_qty   = $curr->qty;
                            $prev->curr_value = $curr->value;
                            $prev->diff_qty   = $qty;
                            $prev->diff_value = $value;
                            $prev->actual_expected_dt = $prev->expected_dt;
                            $prev->expected_month = $prev->reporting_month;
                            $prev->prev_invoice_no = $prev->invoice_no;
                            $prev->invoice_no = $curr->invoice_no;
                            $prev->prev_stage = $prev->stage;
                            $prev->stage = $curr->stage;
                            $prev->prev_po_ex_fty = $prev->po_ex_fty;
                            $prev->po_ex_fty = $curr->po_ex_fty;
                            $prev->expected_dt = $curr->expected_dt;
                            $prev->reporting_month = $curr->reporting_month;
                            $prev->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                            $prev->invoice_ex_factory_date = $curr->invoice_ex_factory_date;
                            $prev->prev_bl_date = $prev->bl_date;
                            $prev->bl_date = $curr->bl_date;
                            $prev->prev_rdt = $prev->rdt;
                            $prev->rdt = $curr->rdt;
                            $prev->prev_buyer_ageing = $prev->buyer_ageing;
                            $prev->buyer_ageing = $curr->buyer_ageing;
                            $prev->modification = 'no';
                            $prev->shipment_failed = $curr->shipment_failed;

                            if($month_key == $prev_reporting_month)
                            {
                        
                                $same_month_po_to_invoice_keys[] = $curr->po_invoice;
                    
                               
                                // echo "PO No: $prev->po_no, Invoice No: $curr->invoice_no,Prev Qty: $prev->qty,Current Qty: $curr->qty, Qty Diff: $qty,Prev Price: $prev->price Current Price: $curr->price,Price Diff: $prev->diff_price, Prev Value: $prev->value, Current Value: $curr->value, Value Diff: $value <br>";
                                if($value == 0) continue;


                                $total_qty += $qty;
                                $total_val += $value;
                                
                                 if($prev->export_id)
                                {
                                    if($curr->rdt)
                                    {
                                        
                                        if(isset($po_invoice_rcv_activity_log[$prev->export_id]))
                                        {
                                            $prev->user = $po_invoice_rcv_activity_log[$prev->export_id]->name ?? null;
                                            $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_rcv_activity_log[$prev->export_id]->created_at)) ?? null;
                                        }
                                    
                                        
                                    }elseif($curr->bl_date)
                                    {
                                        if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']))
                                        {
                                            $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->name ?? null;
                                            $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->created_at)) ?? null;
                                        }
                                        
                                    }elseif($curr->invoice_ex_factory_date){
                                        if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']))
                                        {
                                            $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->name ?? null;
                                            $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->created_at)) ?? null;
                                        }
                                        
                                    }else{
                                        $prev->created_at = $prev->updated_at ?? null;
                                    }
                                    
                                }else{
                                    // if($qty != 0)
                                    // {
                                        if(isset($po_activity_log[$prev->po_id]['data']))
                                        {
                                            $prev->user = $po_activity_log[$prev->po_id]['data']->name ?? null;
                                            $prev->created_at = $po_activity_log[$prev->po_id]['data']->created_at ?? null;
                                        }
                                    // }
                                    // if($value != 0)
                                    // {
                                    //     if(isset($po_activity_log[$prev->po_id]['price']))
                                    //     {
                                    //         $prev->user = $po_activity_log[$prev->po_id]['price']->name ?? null;
                                    //         $prev->created_at = $po_activity_log[$prev->po_id]['price']->created_at ?? null;
                                    //     }
                                        
                                    // }
                                }
                                if($value < 0)
                                {
                                    $total_decrease += abs($value);
                                    if (!isset($month_wise_value_decrease[$month_key])) {
                                        $month_wise_value_decrease[$month_key] = [
                                                'month' => $monthYear,
                                                'total_qty' => 0,
                                                'total_value' => 0,
                                                'cancel' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'shift' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'decrease' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'data'=> [
                                                    'cancel' => [],
                                                    'shift' => [],
                                                    'decrease' => [],
                                                ]
                                            ];
                                    }
                                
                                    $month_wise_value_decrease[$month_key]['data']['decrease'][] = $prev;
                                    $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += (float) abs($qty);
                                    $month_wise_value_decrease[$month_key]['decrease']['total_value'] +=  (float) abs($value);
                                    $month_wise_value_decrease[$month_key]['total_qty'] += (float) abs($qty);
                                    $month_wise_value_decrease[$month_key]['total_value'] += (float) abs($value);
                                }else{
                                    $total_increase += $value;
                                    if (!isset($month_wise_value_increase[$month_key])) {
                                        $month_wise_value_increase[$month_key] = [
                                            'month' => $monthYear,
                                            'total_qty' => 0,
                                            'total_value' => 0,
                                            'new' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'increase' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'data'=> [
                                                'new' => [],
                                                'increase' => [],
                                            ]
                                        ];
                                    }
                                    $month_wise_value_increase[$month_key]['data']['increase'][] = $prev;
                                    $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
                                    $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
                                    $month_wise_value_increase[$month_key]['total_qty'] += $qty;
                                    $month_wise_value_increase[$month_key]['total_value'] += $value;

                                }
                                
                                        
                            }else{
                                    $total_decrease += $prev->value;
                                $total_qty -= $prev->qty;
                                $total_val -= $prev->value;
                                if (!isset($month_wise_value_decrease[$month_key])) {
                                    $month_wise_value_decrease[$month_key] = [
                                        'month' => $monthYear,
                                        'total_qty' => 0,
                                        'total_value' => 0,
                                        'cancel' => [
                                            'total_qty' => 0,
                                            'total_value' => 0
                                        ],
                                        'shift' => [
                                            'total_qty' => 0,
                                            'total_value' => 0
                                        ],
                                        'decrease' => [
                                            'total_qty' => 0,
                                            'total_value' => 0
                                        ],
                                        'data'=> [
                                            'cancel' => [],
                                            'shift' => [],
                                            'decrease' => [],
                                        ]
                                    ];
                                }
                                if($prev->export_id)
                                {
                                    if($curr->rdt)
                                    {
                                        
                                        if(isset($po_invoice_rcv_activity_log[$prev->export_id]))
                                        {
                                            $prev->user = $po_invoice_rcv_activity_log[$prev->export_id]->name ?? null;
                                            $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_rcv_activity_log[$prev->export_id]->created_at)) ?? null;
                                        }
                                    
                                        
                                    }elseif($curr->bl_date)
                                    {
                                        if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']))
                                        {
                                            $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->name ?? null;
                                            $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->created_at)) ?? null;
                                        }
                                        
                                    }elseif($curr->invoice_ex_factory_date){
                                        if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']))
                                        {
                                            $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->name ?? null;
                                            $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->created_at)) ?? null;
                                        }
                                        
                                    }else{
                                        $prev->created_at = $prev->updated_at ?? null;
                                    }
                                }elseif(!$prev->export_id && $curr->export_id){
                                    if($curr->rdt)
                                    {
                                        
                                        if(isset($po_invoice_rcv_activity_log[$curr->export_id]))
                                        {
                                            $prev->user = $po_invoice_rcv_activity_log[$curr->export_id]->name ?? null;
                                            $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_rcv_activity_log[$curr->export_id]->created_at)) ?? null;
                                        }
                                    
                                        
                                    }elseif($curr->bl_date)
                                    {
                                        if(isset($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']))
                                        {
                                            $prev->user = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->name ?? null;
                                            $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->created_at)) ?? null;
                                        }
                                        
                                    }elseif($curr->invoice_ex_factory_date){
                                        if(isset($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']))
                                        {
                                            $prev->user = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->name ?? null;
                                            $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->created_at)) ?? null;
                                        }
                                        
                                    }else{
                                        $prev->created_at = $prev->updated_at ?? null;
                                    }
                                
                                }else{
                                    if(isset($po_activity_log[$prev->po_id]['data']))
                                    {
                                        $prev->user = $po_activity_log[$prev->po_id]['data']->name ?? null;
                                        $prev->created_at = $po_activity_log[$prev->po_id]['data']->created_at ?? null;
                                    }
                                    
                                }
                                $month_wise_value_decrease[$month_key]['data']['shift'][] = $prev;
                                $month_wise_value_decrease[$month_key]['shift']['total_qty'] += $prev->qty;
                                $month_wise_value_decrease[$month_key]['shift']['total_value'] += $prev->value;
                                $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
                                $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;
                               
                            }

                        }else{
                            $invoice_flag = false;
                            $po_data = $all_month_confirm_stage_curr_data
                                ->where('po_id', $prev->po_id)
                                ->sortBy('reporting_month')->values();

                            if(count($po_data) > 0)
                            {
                                $invoice_flag = true;
                            }
                            

                            if ($po_data->isEmpty()) {
                                $po_data = $all_month_po_stage_data->where('po_id', $prev->po_id)
                                ->sortBy('reporting_month')->values();
                                if ($po_data->isEmpty()) {
                                        $total_decrease += $prev->value;
                                    $total_qty -= $prev->qty;
                                    $total_val -= $prev->value;
                                    $month_key = $prev->reporting_month;
                                    $monthYear = date('M-Y', strtotime($month_key));
                                    if (!isset($month_wise_value_decrease[$month_key])) {
                                        $month_wise_value_decrease[$month_key] = [
                                            'month' => $monthYear,
                                            'total_qty' => 0,
                                            'total_value' => 0,
                                            'cancel' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'shift' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'decrease' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'data'=> [
                                                'cancel' => [],
                                                'shift' => [],
                                                'decrease' => []
                                            ]
                                        ];
                                    }
                                    if(isset($po_closed[$prev->po_id]))
                                    {
                                        $prev->user = $po_closed[$prev->po_id]->name ?? null;
                                        $prev->created_at = $po_closed[$prev->po_id]->closing_date ?? null;
                                    }
                                    $month_wise_value_decrease[$month_key]['data']['cancel'][] = $prev;
                                    $month_wise_value_decrease[$month_key]['cancel']['total_qty'] += $prev->qty;
                                    $month_wise_value_decrease[$month_key]['cancel']['total_value'] += $prev->value;
                                    $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
                                    $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;

                                    
                                    // $no_tracking_found_po[] = $prev;
                                    continue;
                                }
                            }

                            if(count($po_data) == 1)
                            {
                                
                                $curr = $po_data[0];

                                $month_key  =  $curr->reporting_month;
                                $prev_reporting_month = $prev->reporting_month;
                                $monthYear  =  date('M-Y',strtotime($curr->reporting_month));
                                $qty              = $curr->qty - $prev->qty;
                                $value            = $curr->value - $prev->value;

                                $prev->prev_price   = $prev->price;
                                $prev->curr_price   = $curr->price;
                                $prev->diff_price   = $curr->price-$prev->price;
                                $prev->prev_qty   = $prev->qty;
                                $prev->prev_value = $prev->value;
                                $prev->curr_qty   = $curr->qty;
                                $prev->curr_value = $curr->value;
                                $prev->diff_qty   = $qty;
                                $prev->diff_value = $value;
                                $prev->actual_expected_dt = $prev->expected_dt;
                                $prev->expected_month = $prev->reporting_month;
                                $prev->prev_invoice_no = $prev->invoice_no;
                                $prev->invoice_no = $curr->invoice_no;
                                $prev->prev_stage = $prev->stage;
                                $prev->stage = $curr->stage;
                                $prev->prev_po_ex_fty = $prev->po_ex_fty;
                                $prev->po_ex_fty = $curr->po_ex_fty;
                                $prev->expected_dt = $curr->expected_dt;
                                $prev->reporting_month = $curr->reporting_month;
                                $prev->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                                $prev->invoice_ex_factory_date = $curr->invoice_ex_factory_date;
                                $prev->prev_bl_date = $prev->bl_date;
                                $prev->bl_date = $curr->bl_date;
                                $prev->prev_rdt = $prev->rdt;
                                $prev->rdt = $curr->rdt;
                                $prev->prev_buyer_ageing = $prev->buyer_ageing;
                                $prev->buyer_ageing = $curr->buyer_ageing;
                                $prev->modification = 'no';
                                $prev->shipment_failed = $curr->shipment_failed;

                                

                                if($month_key == $prev_reporting_month)
                                {
                                    if($invoice_flag == true)
                                    {             
                                        $same_month_po_to_invoice_keys[] = $curr->po_invoice;
                                        
                                    }
                                    // echo "PO No: $prev->po_no, Invoice No: $curr->invoice_no,Prev Qty: $prev->qty,Current Qty: $curr->qty, Qty Diff: $qty,Prev Price: $prev->price Current Price: $curr->price,Price Diff: $prev->diff_price, Prev Value: $prev->value, Current Value: $curr->value, Value Diff: $value <br>";
                                    if($value == 0) continue;

                                    $total_qty += $qty;
                                    $total_val += $value;
                                    
                                    if($prev->export_id && !$curr->export_id){
                                        
                                        if(isset($removedInvoiceData[$prev->export_id]['delete'][$prev->po_id]))
                                        {
                                            $prev->user = $removedInvoiceData[$prev->export_id]['name'] ?? null;
                                            $prev->created_at = isset($removedInvoiceData[$prev->export_id]['delete'][$prev->po_id][0]['date']) ? $removedInvoiceData[$prev->export_id]['delete'][$prev->po_id][0]['date'] : null;
                                        }
                                    }elseif($prev->export_id && $curr->export_id)
                                    {
                                        if($curr->rdt)
                                        {
                                            
                                            if(isset($po_invoice_rcv_activity_log[$prev->export_id]))
                                            {
                                                $prev->user = $po_invoice_rcv_activity_log[$prev->export_id]->name ?? null;
                                                $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_rcv_activity_log[$prev->export_id]->created_at)) ?? null;
                                            }
                                        
                                            
                                        }elseif($curr->bl_date)
                                        {
                                            if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']))
                                            {
                                                $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->name ?? null;
                                                $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->created_at)) ?? null;
                                            }
                                            
                                        }elseif($curr->invoice_ex_factory_date){
                                            if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']))
                                            {
                                                $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->name ?? null;
                                                $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->created_at)) ?? null;
                                            }
                                            
                                        }else{
                                            $prev->created_at = $prev->updated_at ?? null;
                                        }
                                    }elseif(!$prev->export_id && $curr->export_id){
                                        if($curr->rdt)
                                        {
                                            
                                            if(isset($po_invoice_rcv_activity_log[$curr->export_id]))
                                            {
                                                $prev->user = $po_invoice_rcv_activity_log[$curr->export_id]->name ?? null;
                                                $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_rcv_activity_log[$curr->export_id]->created_at)) ?? null;
                                            }
                                        
                                            
                                        }elseif($curr->bl_date)
                                        {
                                            if(isset($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']))
                                            {
                                                $prev->user = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->name ?? null;
                                                $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->created_at)) ?? null;
                                            }
                                            
                                        }elseif($curr->invoice_ex_factory_date){
                                            if(isset($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']))
                                            {
                                                $prev->user = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->name ?? null;
                                                $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->created_at)) ?? null;
                                            }
                                            
                                        }else{
                                            $prev->created_at = $prev->updated_at ?? null;
                                        }
                                    
                                    }else{
                                        // if($qty != 0)
                                        // {
                                            if(isset($po_activity_log[$prev->po_id]['data']))
                                            {
                                                $prev->user = $po_activity_log[$prev->po_id]['data']->name ?? null;
                                                $prev->created_at = $po_activity_log[$prev->po_id]['data']->created_at ?? null;
                                            }
                                        // }
                                        // if($value != 0)
                                        // {
                                        //     if(isset($po_activity_log[$prev->po_id]['price']))
                                        //     {
                                        //         $prev->user = $po_activity_log[$prev->po_id]['price']->name ?? null;
                                        //         $prev->created_at = $po_activity_log[$prev->po_id]['price']->created_at ?? null;
                                        //     }
                                            
                                        // }
                                    }

                                    if($value < 0)
                                    {
                                        $total_decrease += abs($value);
                                        if (!isset($month_wise_value_decrease[$month_key])) {
                                            $month_wise_value_decrease[$month_key] = [
                                                    'month' => $monthYear,
                                                    'total_qty' => 0,
                                                    'total_value' => 0,
                                                    'cancel' => [
                                                        'total_qty' => 0,
                                                        'total_value' => 0
                                                    ],
                                                    'shift' => [
                                                        'total_qty' => 0,
                                                        'total_value' => 0
                                                    ],
                                                    'decrease' => [
                                                        'total_qty' => 0,
                                                        'total_value' => 0
                                                    ],
                                                    'data'=> [
                                                        'cancel' => [],
                                                        'shift' => [],
                                                        'decrease' => [],
                                                    ]
                                                ];
                                        }
                                        $month_wise_value_decrease[$month_key]['data']['decrease'][] = $prev;
                                        $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += (float) abs($qty);
                                        $month_wise_value_decrease[$month_key]['decrease']['total_value'] += (float) abs($value);
                                        $month_wise_value_decrease[$month_key]['total_qty'] += (float) abs($qty);
                                        $month_wise_value_decrease[$month_key]['total_value'] += (float) abs($value);

                                    }else{
                                        $total_increase += $value;
                                        if (!isset($month_wise_value_increase[$month_key])) {
                                            $month_wise_value_increase[$month_key] = [
                                                'month' => $monthYear,
                                                'total_qty' => 0,
                                                'total_value' => 0,
                                                'new' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'increase' => [
                                                    'total_qty' => 0,
                                                    'total_value' => 0
                                                ],
                                                'data'=> [
                                                    'new' => [],
                                                    'increase' => [],
                                                ]
                                            ];
                                        }
                                        $month_wise_value_increase[$month_key]['data']['increase'][] = $prev;
                                        $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
                                        $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
                                        $month_wise_value_increase[$month_key]['total_qty'] += $qty;
                                        $month_wise_value_increase[$month_key]['total_value'] += $value;
                                    }
                                    
                                }else{
                                    // // echo "PO: $prev->po_no Invoice: $prev->invoice_no Curr Invoice: $curr->invoice_no Month Key: $month_key, Prev Month: $prev_reporting_month, Qty Diff: $qty, Value Diff: $value Prev Value:$prev->value Current Value:$curr->value <br>";
                                    // // $val += $prev->value;
                                    $total_decrease += $prev->value;
                                    $total_qty -= $prev->qty;
                                    $total_val -= $prev->value;
                                    if (!isset($month_wise_value_decrease[$month_key])) {
                                        $month_wise_value_decrease[$month_key] = [
                                            'month' => $monthYear,
                                            'total_qty' => 0,
                                            'total_value' => 0,
                                            'cancel' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'shift' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'decrease' => [
                                                'total_qty' => 0,
                                                'total_value' => 0
                                            ],
                                            'data'=> [
                                                'cancel' => [],
                                                'shift' => [],
                                                'decrease' => [],
                                            ]
                                        ];
                                    }
                                    if($prev->export_id && !$curr->export_id){
                                            
                                            if(isset($removedInvoiceData[$prev->export_id]['delete'][$prev->po_id]))
                                            {
                                                $prev->user = $removedInvoiceData[$prev->export_id]['name'] ?? null;
                                                $prev->created_at = isset($removedInvoiceData[$prev->export_id]['delete'][$prev->po_id][0]['date']) ? $removedInvoiceData[$prev->export_id]['delete'][$prev->po_id][0]['date'] : null;
                                            }
                                    }elseif($prev->export_id && $curr->export_id)
                                    {
                                        if($curr->rdt)
                                        {
                                            
                                            if(isset($po_invoice_rcv_activity_log[$prev->export_id]))
                                            {
                                                $prev->user = $po_invoice_rcv_activity_log[$prev->export_id]->name ?? null;
                                                $prev->created_at = $po_invoice_rcv_activity_log[$prev->export_id]->created_at ?? null;
                                            }
                                        
                                            
                                        }elseif($curr->bl_date)
                                        {
                                            if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']))
                                            {
                                                $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->name ?? null;
                                                $prev->created_at = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->created_at ?? null;
                                            }
                                            
                                        }elseif($curr->invoice_ex_factory_date){
                                            if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']))
                                            {
                                                $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->name ?? null;
                                                $prev->created_at = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->created_at ?? null;
                                            }
                                            
                                        }else{
                                            $prev->created_at = $prev->updated_at ?? null;
                                        }
                                    }elseif(!$prev->export_id && $curr->export_id){
                                        if($curr->rdt)
                                        {
                                            
                                            if(isset($po_invoice_rcv_activity_log[$curr->export_id]))
                                            {
                                                $prev->user = $po_invoice_rcv_activity_log[$curr->export_id]->name ?? null;
                                                $prev->created_at =$po_invoice_rcv_activity_log[$curr->export_id]->created_at ?? null;
                                            }
                                        
                                            
                                        }elseif($curr->bl_date)
                                        {
                                            if(isset($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']))
                                            {
                                                $prev->user = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->name ?? null;
                                                $prev->created_at = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->created_at ?? null;
                                            }
                                            
                                        }elseif($curr->invoice_ex_factory_date){
                                            if(isset($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']))
                                            {
                                                $prev->user = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->name ?? null;
                                                $prev->created_at = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->created_at ?? null;
                                            }
                                            
                                        }else{
                                            $prev->created_at = $prev->updated_at ?? null;
                                        }
                                    
                                    }else{
                                        if(isset($po_activity_log[$prev->po_id]['data']))
                                        {
                                            $prev->user = $po_activity_log[$prev->po_id]['data']->name ?? null;
                                            $prev->created_at = $po_activity_log[$prev->po_id]['data']->created_at ?? null;
                                        }
                                        
                                    }
                                    $month_wise_value_decrease[$month_key]['data']['shift'][] = $prev;
                                    $month_wise_value_decrease[$month_key]['shift']['total_qty'] += $prev->qty;
                                    $month_wise_value_decrease[$month_key]['shift']['total_value'] += $prev->value;
                                    $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
                                    $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;

                                    
                                }
                            }else{
                                // dd('ok po',$po_data,$prev);
                                // $same_month_po_data = $po_data->where('reporting_month', $prev->reporting_month)->values();
                                // $other_month_po_data = $po_data->where('reporting_month','<>', $prev->reporting_month)->values();

                                // $po_invoice_keys = $po_data->where('reporting_month', $prev->reporting_month)->where('invoice_no', '!=', null)->pluck('po_invoice')->unique()->toArray();
                                // if(count($po_invoice_keys) > 0)
                                // {
                                //     foreach($po_invoice_keys as $po_invoice_key)
                                //     {
                                //         $same_month_po_to_invoice_keys[] = $po_invoice_key;
                                //     }
                                // }

                                // if($other_month_po_data->isEmpty())
                                // {
                                //     if( $same_month_po_data->isNotEmpty())
                                //     {
                                //         $curr = $po_data[0];

                                //         $month_key  =  $curr->reporting_month;
                                //         $prev_reporting_month = $prev->reporting_month;
                                //         $monthYear  =  date('M-Y',strtotime($curr->reporting_month));
                                //         $qty              = $curr->qty - $prev->qty;
                                //         $value            = $curr->value - $prev->value;

                                //         $prev->prev_price   = $prev->price;
                                //         $prev->curr_price   = $curr->price;
                                //         $prev->diff_price   = $curr->price-$prev->price;
                                //         $prev->prev_qty   = $prev->qty;
                                //         $prev->prev_value = $prev->value;
                                //         $prev->curr_qty   = $curr->qty;
                                //         $prev->curr_value = $curr->value;
                                //         $prev->diff_qty   = $qty;
                                //         $prev->diff_value = $value;
                                //         $prev->actual_expected_dt = $prev->expected_dt;
                                //         $prev->expected_month = $prev->reporting_month;
                                //         $prev->prev_invoice_no = $prev->invoice_no;
                                //         $prev->invoice_no = $curr->invoice_no;
                                //         $prev->prev_stage = $prev->stage;
                                //         $prev->stage = $curr->stage;
                                //         $prev->prev_po_ex_fty = $prev->po_ex_fty;
                                //         $prev->po_ex_fty = $curr->po_ex_fty;
                                //         $prev->expected_dt = $curr->expected_dt;
                                //         $prev->reporting_month = $curr->reporting_month;
                                //         $prev->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                                //         $prev->invoice_ex_factory_date = $curr->invoice_ex_factory_date;
                                //         $prev->prev_bl_date = $prev->bl_date;
                                //         $prev->bl_date = $curr->bl_date;
                                //         $prev->prev_rdt = $prev->rdt;
                                //         $prev->rdt = $curr->rdt;
                                //         $prev->prev_buyer_ageing = $prev->buyer_ageing;
                                //         $prev->buyer_ageing = $curr->buyer_ageing;
                                //         $prev->modification = 'no';
                                //         $prev->shipment_failed = $curr->shipment_failed;

                                //         if($value == 0) continue;

                                //         $total_qty += $qty;
                                //         $total_val += $value;
                                        
                                //         if($prev->export_id && !$curr->export_id){
                                            
                                //             if(isset($removedInvoiceData[$prev->export_id]['delete'][$prev->po_id]))
                                //             {
                                //                 $prev->user = $removedInvoiceData[$prev->export_id]['name'] ?? null;
                                //                 $prev->created_at = isset($removedInvoiceData[$prev->export_id]['delete'][$prev->po_id][0]['date']) ? $removedInvoiceData[$prev->export_id]['delete'][$prev->po_id][0]['date'] : null;
                                //             }
                                //         }elseif($prev->export_id && $curr->export_id)
                                //         {
                                //             if($curr->rdt)
                                //             {
                                                
                                //                 if(isset($po_invoice_rcv_activity_log[$prev->export_id]))
                                //                 {
                                //                     $prev->user = $po_invoice_rcv_activity_log[$prev->export_id]->name ?? null;
                                //                     $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_rcv_activity_log[$prev->export_id]->created_at)) ?? null;
                                //                 }
                                            
                                                
                                //             }elseif($curr->bl_date)
                                //             {
                                //                 if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']))
                                //                 {
                                //                     $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->name ?? null;
                                //                     $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->created_at)) ?? null;
                                //                 }
                                                
                                //             }elseif($curr->invoice_ex_factory_date){
                                //                 if(isset($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']))
                                //                 {
                                //                     $prev->user = $po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->name ?? null;
                                //                     $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->created_at)) ?? null;
                                //                 }
                                                
                                //             }else{
                                //                 $prev->created_at = $prev->updated_at ?? null;
                                //             }
                                //         }elseif(!$prev->export_id && $curr->export_id){
                                //             if($curr->rdt)
                                //             {
                                                
                                //                 if(isset($po_invoice_rcv_activity_log[$curr->export_id]))
                                //                 {
                                //                     $prev->user = $po_invoice_rcv_activity_log[$curr->export_id]->name ?? null;
                                //                     $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_rcv_activity_log[$curr->export_id]->created_at)) ?? null;
                                //                 }
                                            
                                                
                                //             }elseif($curr->bl_date)
                                //             {
                                //                 if(isset($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']))
                                //                 {
                                //                     $prev->user = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->name ?? null;
                                //                     $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->created_at)) ?? null;
                                //                 }
                                                
                                //             }elseif($curr->invoice_ex_factory_date){
                                //                 if(isset($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']))
                                //                 {
                                //                     $prev->user = $po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->name ?? null;
                                //                     $prev->created_at = date('Y-m-d h:i A',strtotime($po_invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->created_at)) ?? null;
                                //                 }
                                                
                                //             }else{
                                //                 $prev->created_at = $prev->updated_at ?? null;
                                //             }
                                        
                                //         }else{
                                //             if($qty != 0)
                                //             {
                                //                 if(isset($po_activity_log[$prev->po_id]['po_qty']))
                                //                 {
                                //                     $prev->user = $po_activity_log[$prev->po_id]['po_qty']->name ?? null;
                                //                     $prev->created_at = $po_activity_log[$prev->po_id]['po_qty']->created_at ?? null;
                                //                 }
                                //             }
                                //             if($value != 0)
                                //             {
                                //                 if(isset($po_activity_log[$prev->po_id]['price']))
                                //                 {
                                //                     $prev->user = $po_activity_log[$prev->po_id]['price']->name ?? null;
                                //                     $prev->created_at = $po_activity_log[$prev->po_id]['price']->created_at ?? null;
                                //                 }
                                                
                                //             }
                                //         }

                                //         if($value < 0)
                                //         {
                                //             $total_decrease += abs($value);
                                //             if (!isset($month_wise_value_decrease[$month_key])) {
                                //                 $month_wise_value_decrease[$month_key] = [
                                //                         'month' => $monthYear,
                                //                         'total_qty' => 0,
                                //                         'total_value' => 0,
                                //                         'cancel' => [
                                //                             'total_qty' => 0,
                                //                             'total_value' => 0
                                //                         ],
                                //                         'shift' => [
                                //                             'total_qty' => 0,
                                //                             'total_value' => 0
                                //                         ],
                                //                         'decrease' => [
                                //                             'total_qty' => 0,
                                //                             'total_value' => 0
                                //                         ],
                                //                         'data'=> [
                                //                             'cancel' => [],
                                //                             'shift' => [],
                                //                             'decrease' => [],
                                //                         ]
                                //                     ];
                                //             }
                                //             $month_wise_value_decrease[$month_key]['data']['decrease'][] = $prev;
                                //             $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += (float) abs($qty);
                                //             $month_wise_value_decrease[$month_key]['decrease']['total_value'] += (float) abs($value);
                                //             $month_wise_value_decrease[$month_key]['total_qty'] += (float) abs($qty);
                                //             $month_wise_value_decrease[$month_key]['total_value'] += (float) abs($value);

                                //         }else{
                                //             $total_increase += $value;
                                //             if (!isset($month_wise_value_increase[$month_key])) {
                                //                 $month_wise_value_increase[$month_key] = [
                                //                     'month' => $monthYear,
                                //                     'total_qty' => 0,
                                //                     'total_value' => 0,
                                //                     'new' => [
                                //                         'total_qty' => 0,
                                //                         'total_value' => 0
                                //                     ],
                                //                     'increase' => [
                                //                         'total_qty' => 0,
                                //                         'total_value' => 0
                                //                     ],
                                //                     'data'=> [
                                //                         'new' => [],
                                //                         'increase' => [],
                                //                     ]
                                //                 ];
                                //             }
                                //             $month_wise_value_increase[$month_key]['data']['increase'][] = $prev;
                                //             $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
                                //             $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
                                //             $month_wise_value_increase[$month_key]['total_qty'] += $qty;
                                //             $month_wise_value_increase[$month_key]['total_value'] += $value;
                                //         }
                                //     }
                                // }
                            }
                        }
                    }
                }
                $count = $pr_val = $cr_val = 0;
                // if(isset($po_activity_log[60844]))
                //     {
                //         dd($po_activity_log[60844]);
                //     }
                foreach ($po_stage_data as $key => &$curr) {
                    if (!$log_po_stage_data->has($key)) continue;
                    if(in_array($key,$same_month_order_to_po_keys))
                    {
                       continue; 
                    }
                    $count++;
                   
                    $prev = $log_po_stage_data[$key];
                    $month_key  =  $curr->reporting_month;
                    $monthYear  =  date('M-Y',strtotime($curr->reporting_month));
                    $qty              = $curr->qty - $prev->qty;
                    $value            = $curr->value - $prev->value;
                     $val += $value;
                     $pr_val += $prev->value;
                     $cr_val += $curr->value;
                    $curr->prev_price   = $prev->price;
                    $curr->curr_price   = $curr->price;
                    $curr->diff_price   = $curr->price-$prev->price;
                    $curr->prev_qty   = $prev->qty;
                    $curr->prev_value = $prev->value;
                    $curr->curr_qty   = $curr->qty;
                    $curr->curr_value = $curr->value;
                    $curr->diff_qty   = $qty;
                    $curr->diff_value = $value;
                    $curr->actual_expected_dt = $prev->expected_dt;
                    $curr->expected_month = $prev->reporting_month;
                    $curr->prev_invoice_no = $prev->invoice_no;
                    $curr->prev_stage = $prev->stage;
                    $curr->prev_po_ex_fty = $prev->po_ex_fty;
                    $curr->modification = 'yes';
                    if($curr->export_id)
                    {
                        $curr->created_at = $curr->updated_at;
                    }else{
                        // if($qty != 0)
                        // {
                            if(isset($po_activity_log[$curr->po_id]['data']))
                            {
                                $curr->user = $po_activity_log[$curr->po_id]['data']->name ?? null;
                                $curr->created_at = $po_activity_log[$curr->po_id]['data']->created_at ?? null;
                            }
                        // }
                        // if($value != 0)
                        // {
                        //     if(isset($po_activity_log[$curr->po_id]['price']))
                        //     {
                        //         $curr->user = $po_activity_log[$curr->po_id]['price']->name ?? null;
                        //         $curr->created_at = $po_activity_log[$curr->po_id]['price']->created_at ?? null;
                        //     }  
                        // }
                    }
                    if($value == 0) continue;
                    if($value > 0)
                    {
                        $total_increase += $value;
                        $total_qty += $qty;
                        $total_val += $value;
                        if (!isset($month_wise_value_increase[$month_key])) {
                            $month_wise_value_increase[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'new' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'increase' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'new' => [],
                                    'increase' => [],
                                ]
                            ];
                        }
                        $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
                        $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
                        $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
                        $month_wise_value_increase[$month_key]['total_qty'] += $qty;
                        $month_wise_value_increase[$month_key]['total_value'] += $value;
                    }elseif($value < 0){
                        $total_decrease += abs($value);
                         $total_qty += $qty;
                         $total_val += $value;
                        if (!isset($month_wise_value_decrease[$month_key])) {
                            $month_wise_value_decrease[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'cancel' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'shift' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'decrease' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'cancel' => [],
                                    'shift' => [],
                                    'decrease' => [],
                                ]
                            ];
                        }
                        $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
                        $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += abs($qty);
                        $month_wise_value_decrease[$month_key]['decrease']['total_value'] += abs($value);
                        $month_wise_value_decrease[$month_key]['total_qty'] += abs($qty);
                        $month_wise_value_decrease[$month_key]['total_value'] += abs($value);
                    }
                }


                // $month_wise_data[$month_year]['total_qty']    = round(abs($total_qty));
                // $month_wise_data[$month_year]['total_val']    = round(abs($total_val));
                // $month_wise_data[$month_year]['receive_from_previous_month']    = $receive_from_previous_month;
                // $month_wise_data[$month_year]['receive_from_upcoming_month']    = $receive_from_upcoming_month;
                // $month_wise_data[$month_year]['month_wise_value_decrease']      = $month_wise_value_decrease;
                // $month_wise_data[$month_year]['month_wise_value_increase']      = $month_wise_value_increase;
                // continue;
                /** End :: PO Stage monitoring **/


                /** Start :: Confirm Stage Monitoring **/
                $confirm_stage_curr_data = $invoice_stage_data->merge($bl_stage_data)->merge($rcv_stage_data)->keyBy('po_invoice');
                $confirm_stage_prev_data = $log_invoice_stage_data->merge($log_bl_stage_data)->merge($log_rcv_stage_data)->keyBy('po_invoice');

                $invoice_ids = array_unique(array_merge($confirm_stage_curr_data->pluck('export_id')->unique()->filter()->toArray(),$confirm_stage_prev_data->pluck('export_id')->unique()->filter()->toArray()));
              
                 // invoice ex-factory
                $exFactoryOldExpr = "NULLIF(
                    NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.ex_factory_date')), 'null'),
                    ''
                )";
                $exFactoryNewExpr = "NULLIF(
                    NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.ex_factory_date')), 'null'),
                    ''
                )";
                // bl
                $blOldExpr = "NULLIF(
                    NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.bl_date')), 'null'),
                    ''
                )";
                $blNewExpr = "NULLIF(
                    NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.bl_date')), 'null'),
                    ''
                )";
                $invoice_ex_factory_bl_activity_log = DB::table('activity_log as a')
                ->join('users as u','a.causer_id','u.id')
                ->whereIn('a.subject_id',$invoice_ids)
                ->where('a.log_name', 'export_invoice')
                ->where(function ($q) {
                    $q->whereRaw(
                            "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.bl_date')), '') <> NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.bl_date')), '')"
                        )
                        ->orWhereRaw(
                            "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.ex_factory_date')), '') <> NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.ex_factory_date')), '')"
                        );
                })
                ->select('a.created_at','u.name','a.subject_id as export_id',
                    DB::raw("$exFactoryOldExpr AS ex_factory_date_old"),
                    DB::raw("$exFactoryNewExpr AS ex_factory_date_new"),
                    DB::raw("$blOldExpr AS bl_date_old"),
                    DB::raw("$blNewExpr AS bl_date_new")
                )
                ->orderByDesc('a.created_at')
                ->get()
                ->groupBy('export_id')
                ->map(function ($items) {
                    $latestBl = collect($items)
                        ->filter(fn($row) => $row->bl_date_old !== $row->bl_date_new)
                        ->sortByDesc('created_at')
                        ->first();

                    $latestExFactory = collect($items)
                        ->filter(fn($row) => $row->ex_factory_date_old !== $row->ex_factory_date_new)
                        ->sortByDesc('created_at')
                        ->first();

                    return [
                        'bl_date' => $latestBl,
                        'ex_factory_date' => $latestExFactory,
                    ];
                });

     
                $invoice_rcv_activity_log = DB::table("mbmcomm.cm_bank_advice_child as c")
                 ->join('users as u','c.created_by','u.id')
                 ->selectRaw("c.created_at,u.name,c.export_master_id as export_id")
                 ->whereIn('c.export_master_id',$invoice_ids)
                 ->get()
                 ->keyBy('export_id');
        
                $confirm_stage_added   = $confirm_stage_curr_data->diffKeys($confirm_stage_prev_data); // in curr but not in prev
                $confirm_stage_removed = $confirm_stage_prev_data->diffKeys($confirm_stage_curr_data); 

                // dd($confirm_stage_added->count(),$confirm_stage_removed->count(),$confirm_stage_prev_data->count(),$confirm_stage_curr_data->count(),$same_month_po_to_invoice_keys);
                
                 $val = $counter= 0;
                foreach($confirm_stage_added as  $key => &$curr)
                {
                    if(in_array($key,$same_month_po_to_invoice_keys)) continue;
   

                    if($all_month_confirm_stage_prev_data->has($key))
                    {
                        
                        $prev       = $all_month_confirm_stage_prev_data[$key];
                        $month_key        =  $prev->reporting_month;
                        $monthYear        =  date('M-Y',strtotime($prev->reporting_month));

                        $qty              = $curr->qty - $prev->qty;
                        $value            = $curr->value - $prev->value;
                        $curr->prev_price   = $prev->price;
                        $curr->curr_price   = $curr->price;
                        $curr->diff_price   = $curr->price-$prev->price;
                        $curr->prev_qty   = $prev->qty;
                        $curr->prev_value = $prev->value;
                        $curr->curr_qty   = $curr->qty;
                        $curr->curr_value = $curr->value;
                        $curr->diff_qty   = $qty;
                        $curr->diff_value = $value;
                        $curr->actual_expected_dt = $prev->expected_dt;
                        $curr->expected_month = $prev->reporting_month;
                        $curr->prev_invoice_no = $prev->invoice_no;
                        $curr->prev_stage = $prev->stage;
                        $curr->stage = $curr->stage;
                        $curr->prev_po_ex_fty = $prev->po_ex_fty;
                        $curr->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                        $curr->prev_bl_date = $prev->bl_date;
                        $curr->prev_rdt = $prev->rdt;
                        $curr->prev_buyer_ageing = $prev->buyer_ageing;
                        $curr->modification = 'no';
                        $curr->prev_carry_forwarded = isset($prev->carry_forwarded) ? $prev->carry_forwarded : 'no';
                        $curr->prev_carry_forwarded_actual_expected_dt = isset($prev->carry_forwarded) && $prev->carry_forwarded == 'yes' ? $prev->actual_expected_dt : null;
                        $curr->prev_shipment_failed = isset($prev->shipment_failed) ? $prev->shipment_failed : 'no';


                        if($curr->rdt)
                        {
                            
                            if(isset($invoice_rcv_activity_log[$curr->export_id]))
                            {
                                $curr->user = $invoice_rcv_activity_log[$curr->export_id]->name ?? null;
                                $curr->created_at =$invoice_rcv_activity_log[$curr->export_id]->created_at ?? null;
                            }
                        
                            
                        }elseif($curr->bl_date)
                        {
                            if(isset($invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']))
                            {
                                $curr->user = $invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->name ?? null;
                                $curr->created_at =$invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->created_at ?? null;
                            }
                            
                        }else{
                            if(isset($invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']))
                            {
                                $curr->user = $invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->name ?? null;
                                $curr->created_at =$invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->created_at ?? null;
                            }
                            
                        }

                        if($month_key != $curr->reporting_month)
                        {
                            $total_increase += $curr->value;
                            if($month_key > $curr->reporting_month)
                            {
                                $total_qty  += $curr->qty;
                                $total_val  += $curr->value;
                                if(isset($receive_from_upcoming_month[$month_key])){
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
                                }
                            }else{
                                $total_qty  += $curr->qty;
                                $total_val  += $curr->value;
                                if(isset($receive_from_previous_month[$month_key])){
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_previous_month[$month_key]['month'] = $monthYear;
                                }
                            }
                        }else{
                            dd('same month confirm stage added', $curr);
                            // $total_qty += $curr->qty;
                            // $total_val += $curr->value;
                            // if (!isset($month_wise_value_increase[$month_key])) {
                            //     $month_wise_value_increase[$month_key] = [
                            //         'month' => $monthYear,
                            //         'total_qty' => 0,
                            //         'total_value' => 0,
                            //         'new' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'increase' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'data'=> [
                            //             'new' => [],
                            //             'increase' => [],
                            //         ]
                            //     ];
                            // }
                            // $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
                            // $month_wise_value_increase[$month_key]['increase']['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['increase']['total_value'] += $curr->value;
                            // $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
                        }
                    }elseif($all_log_po_stage_data->has($key)){
                        
                        $prev       = $all_log_po_stage_data[$key];
                       
                        $month_key        =  $prev->reporting_month;
                        $monthYear        =  date('M-Y',strtotime($prev->reporting_month));
                        $qty              = $curr->qty - $prev->qty;
                        $value            = $curr->value - $prev->value;
                        $curr->prev_price   = $prev->price;
                        $curr->curr_price   = $curr->price;
                        $curr->diff_price   = $curr->price-$prev->price;
                        $curr->prev_qty   = $prev->qty;
                        $curr->prev_value = $prev->value;
                        $curr->curr_qty   = $curr->qty;
                        $curr->curr_value = $curr->value;
                        $curr->diff_qty   = $qty;
                        $curr->diff_value = $value;
                        $curr->actual_expected_dt = $prev->expected_dt;
                        $curr->expected_month = $prev->reporting_month;
                        $curr->prev_invoice_no = $prev->invoice_no;
                        $curr->prev_stage = $prev->stage;
                        $curr->stage = $curr->stage;
                        $curr->prev_po_ex_fty = $prev->po_ex_fty;
                        $curr->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                        $curr->prev_bl_date = $prev->bl_date;
                        $curr->prev_rdt = $prev->rdt;
                        $curr->prev_buyer_ageing = $prev->buyer_ageing;
                        $curr->modification = 'no';
                        $curr->prev_carry_forwarded = isset($prev->carry_forwarded) ? $prev->carry_forwarded : 'no';
                        $curr->prev_carry_forwarded_actual_expected_dt = isset($prev->carry_forwarded) && $prev->carry_forwarded == 'yes' ? $prev->actual_expected_dt : null;
                        $curr->prev_shipment_failed = isset($prev->shipment_failed) ? $prev->shipment_failed : 'no';
                        if($curr->rdt)
                        {
                            if(isset($invoice_rcv_activity_log[$curr->export_id]))
                            {
                                $curr->user = $invoice_rcv_activity_log[$curr->export_id]->name ?? null;
                                $curr->created_at = $invoice_rcv_activity_log[$curr->export_id]->created_at ?? null;
                            }
                            
                        }elseif($curr->bl_date)
                        {
                            if(isset($invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']))
                            {
                                $curr->user = $invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->name ?? null;
                                $curr->created_at = $invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->created_at ?? null;
                            }
                            
                        }else{
                            if(isset($invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']))
                            {
                                $curr->user = $invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->name ?? null;
                                $curr->created_at = $invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->created_at ?? null;
                            }
                            
                        }
                        if($month_key != $curr->reporting_month)
                        {
                                $total_increase += $curr->value;
                            if($month_key > $curr->reporting_month)
                            {
                                 $total_qty += $curr->qty;
                                 $total_val += $curr->value;
                                if(isset($receive_from_upcoming_month[$month_key])){
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
                                }
                            }else{
                                 $total_qty += $curr->qty;
                                 $total_val += $curr->value;
                                if(isset($receive_from_previous_month[$month_key])){
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_previous_month[$month_key]['month'] = $monthYear;
                                }
                            }
                        }else{
                            dd('same month po invoice to confirm stage added', $curr);
                            // $total_qty += $curr->qty;
                            // $total_val += $curr->value;
                            // if (!isset($month_wise_value_increase[$month_key])) {
                            //     $month_wise_value_increase[$month_key] = [
                            //         'month' => $monthYear,
                            //         'total_qty' => 0,
                            //         'total_value' => 0,
                            //         'new' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'increase' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'data'=> [
                            //             'new' => [],
                            //             'increase' => [],
                            //         ]
                            //     ];
                            // }
                            // $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
                            // $month_wise_value_increase[$month_key]['increase']['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['increase']['total_value'] += $curr->value;
                            // $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
                        }
                    }elseif($all_log_po_stage_data->has($curr->po_id.'_0')){
                       
                        $prev       = $all_log_po_stage_data[$curr->po_id.'_0'];
                        $month_key        =  $prev->reporting_month;
                        $monthYear        =  date('M-Y',strtotime($prev->reporting_month));
                        $qty              = $curr->qty - $prev->qty;
                        $value            = $curr->value - $prev->value;
                        $curr->prev_price   = $prev->price;
                        $curr->curr_price   = $curr->price;
                        $curr->diff_price   = $curr->price-$prev->price;
                        $curr->prev_qty   = $prev->qty;
                        $curr->prev_value = $prev->value;
                        $curr->curr_qty   = $curr->qty;
                        $curr->curr_value = $curr->value;
                        $curr->diff_qty   = $qty;
                        $curr->diff_value = $value;
                        $curr->actual_expected_dt = $prev->expected_dt;
                        $curr->expected_month = $prev->reporting_month;
                        $curr->prev_invoice_no = $prev->invoice_no;
                        $curr->prev_stage = $prev->stage;
                        $curr->stage = $curr->stage;
                        $curr->prev_po_ex_fty = $prev->po_ex_fty;
                        $curr->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                        $curr->prev_bl_date = $prev->bl_date;
                        $curr->prev_rdt = $prev->rdt;
                        $curr->prev_buyer_ageing = $prev->buyer_ageing;
                        $curr->modification = 'no';
                        $curr->prev_carry_forwarded = isset($prev->carry_forwarded) ? $prev->carry_forwarded : 'no';
                        $curr->prev_carry_forwarded_actual_expected_dt = isset($prev->carry_forwarded) && $prev->carry_forwarded == 'yes' ? $prev->actual_expected_dt : null;
                        $curr->prev_shipment_failed = isset($prev->shipment_failed) ? $prev->shipment_failed : 'no';
                        if($curr->rdt)
                        {
                            if(isset($invoice_rcv_activity_log[$curr->export_id]))
                            {
                                $curr->user = $invoice_rcv_activity_log[$curr->export_id]->name ?? null;
                                $curr->created_at = $invoice_rcv_activity_log[$curr->export_id]->created_at ?? null;
                            }
                            
                        }elseif($curr->bl_date)
                        {
                            if(isset($invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']))
                            {
                                $curr->user = $invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->name ?? null;
                                $curr->created_at = $invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->created_at ?? null;
                            }
                            
                        }else{
                            if(isset($invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']))
                            {
                                $curr->user = $invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->name ?? null;
                                $curr->created_at = $invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->created_at ?? null;
                            }
                            
                        }
                        if($month_key != $curr->reporting_month)
                        {
                                $total_increase += $curr->value;
                            if($month_key > $curr->reporting_month)
                            {
                                 $total_qty += $curr->qty;
                                 $total_val += $curr->value;
                                if(isset($receive_from_upcoming_month[$month_key])){
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_upcoming_month[$month_key]['data'][] = $curr;
                                    $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
                                }
                            }else{
                                 $total_qty += $curr->qty;
                                 $total_val += $curr->value;
                                if(isset($receive_from_previous_month[$month_key])){
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
                                }else{
                                    $receive_from_previous_month[$month_key]['data'][] = $curr;
                                    $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
                                    $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
                                    $receive_from_previous_month[$month_key]['month'] = $monthYear;
                                }
                            }
                        }else{
                            dd('same month po to confirm stage added', $curr);
                            //  $total_qty += $curr->qty;
                            //  $total_val += $curr->value;
                            // if (!isset($month_wise_value_increase[$month_key])) {
                            //     $month_wise_value_increase[$month_key] = [
                            //         'month' => $monthYear,
                            //         'total_qty' => 0,
                            //         'total_value' => 0,
                            //         'new' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'increase' => [
                            //             'total_qty' => 0,
                            //             'total_value' => 0
                            //         ],
                            //         'data'=> [
                            //             'new' => [],
                            //             'increase' => [],
                            //         ]
                            //     ];
                            // }
                            // $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
                            // $month_wise_value_increase[$month_key]['increase']['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['increase']['total_value'] += $curr->value;
                            // $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
                            // $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
                        }
                    }else{
                        $total_increase += $curr->value;
                        $total_qty += $curr->qty;
                        $total_val += $curr->value;
                        $month_key        =  $curr->reporting_month;
                        $monthYear        =  date('M-Y',strtotime($curr->reporting_month));

                        if($curr->rdt)
                        {
                            if(isset($invoice_rcv_activity_log[$curr->export_id]))
                            {
                                $curr->user = $invoice_rcv_activity_log[$curr->export_id]->name ?? null;
                                $curr->created_at = $invoice_rcv_activity_log[$curr->export_id]->created_at ?? null;
                            }
                            
                        }elseif($curr->bl_date)
                        {
                            if(isset($invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']))
                            {
                                $curr->user = $invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->name ?? null;
                                $curr->created_at = $invoice_ex_factory_bl_activity_log[$curr->export_id]['bl_date']->created_at ?? null;
                            }
                            
                        }else{
                            if(isset($invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']))
                            {
                                $curr->user = $invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->name ?? null;
                                $curr->created_at = $invoice_ex_factory_bl_activity_log[$curr->export_id]['ex_factory_date']->created_at ?? null;
                            }
                            
                        }

                        if (!isset($month_wise_value_increase[$month_key])) {
                            $month_wise_value_increase[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'new' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'increase' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'new' => [],
                                    'increase' => [],
                                ]
                            ];
                        }
                        $month_wise_value_increase[$month_key]['data']['new'][] = $curr;
                        $month_wise_value_increase[$month_key]['new']['total_qty'] += $curr->qty;
                        $month_wise_value_increase[$month_key]['new']['total_value'] += $curr->value;
                        $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
                        $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
                    }

                    
                }

         
              
                $val = $counter = 0;
                foreach($confirm_stage_removed as $key => &$prev)
                {
                    
                    if(in_array($key,$same_month_po_to_invoice_keys)) continue;
                    if($all_month_confirm_stage_curr_data->has($key))
                    {
                        $val+= $prev->value;
                        $counter++;
                        $curr       = $all_month_confirm_stage_curr_data[$key];
                        $month_key  =  $curr->reporting_month;
                        $monthYear  =  date('M-Y',strtotime($curr->reporting_month));
                        $prev_reporting_month = $prev->reporting_month;
                        $qty              = $curr->qty - $prev->qty;
                        $value            = $curr->value - $prev->value;
                        $prev->prev_price   = $prev->price;
                        $prev->curr_price   = $curr->price;
                        $prev->diff_price   = $curr->price-$prev->price;
                        $prev->prev_qty   = $prev->qty;
                        $prev->prev_value = $prev->value;
                        $prev->curr_qty   = $curr->qty;
                        $prev->curr_value = $curr->value;
                        $prev->diff_qty   = $qty;
                        $prev->diff_value = $value;
                        $prev->actual_expected_dt = $prev->expected_dt;
                        $prev->expected_month = $prev->reporting_month;
                        $prev->prev_invoice_no = $prev->invoice_no;
                        $prev->prev_stage = $prev->stage;
                        $prev->stage = $curr->stage;
                        $prev->prev_po_ex_fty = $prev->po_ex_fty;
                        $prev->expected_dt = $curr->expected_dt;
                        $prev->reporting_month = $curr->reporting_month;
                        $prev->prev_invoice_ex_factory_date = $prev->invoice_ex_factory_date;
                        $prev->invoice_ex_factory_date = $curr->invoice_ex_factory_date;
                        $prev->prev_bl_date = $prev->bl_date;
                        $prev->bl_date = $curr->bl_date;
                        $prev->prev_rdt = $prev->rdt;
                        $prev->rdt = $curr->rdt;
                        $prev->prev_buyer_ageing = $prev->buyer_ageing;
                        $prev->buyer_ageing = $curr->buyer_ageing;
                        $prev->carry_forwarded = $curr->carry_forwarded;
                        $prev->modification = 'no';

                        $total_decrease += $prev->value;
                         $total_qty -= $prev->qty;
                         $total_val -= $prev->value;
                        if (!isset($month_wise_value_decrease[$month_key])) {
                            $month_wise_value_decrease[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'cancel' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'shift' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'decrease' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'cancel' => [],
                                    'shift' => [],
                                    'decrease' => [],
                                ]
                            ];
                        }

                         if($curr->rdt)
                        {
                            
                            if(isset( $invoice_rcv_activity_log[$prev->export_id]))
                            {
                                $prev->user = $invoice_rcv_activity_log[$prev->export_id]->name ?? null;
                                $prev->created_at = $invoice_rcv_activity_log[$prev->export_id]->created_at ?? null;
                            }
                            
                        }elseif($curr->bl_date)
                        {
                            if(isset($invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']))
                            {
                                $prev->user = $invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->name ?? null;
                                $prev->created_at = $invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->created_at ?? null;
                            }
                            
                        }else{
                            if(isset($invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']))
                            {
                                $prev->user = $invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->name ?? null;
                                $prev->created_at = $invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->created_at ?? null;
                            }
                            
                        }
                        $month_wise_value_decrease[$month_key]['data']['shift'][] = $prev;
                        $month_wise_value_decrease[$month_key]['shift']['total_qty'] += $prev->qty;
                        $month_wise_value_decrease[$month_key]['shift']['total_value'] += $prev->value;
                        $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
                        $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;
                        
                        
                    }else{
                        $total_decrease += $prev->value;
                        $total_qty -= $prev->qty;
                        $total_val -= $prev->value;
                        $month_key = $prev->reporting_month;
                        $monthYear = date('M-Y', strtotime($month_key));
                        if (!isset($month_wise_value_decrease[$month_key])) {
                            $month_wise_value_decrease[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'cancel' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'shift' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'decrease' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'cancel' => [],
                                    'shift' => [],
                                    'decrease' => []
                                ]
                            ];
                        }
                         if($curr->rdt)
                        {
                            if(isset($invoice_rcv_activity_log[$prev->export_id]))
                            {
                                $prev->user = $invoice_rcv_activity_log[$prev->export_id]->name ?? null;
                                $prev->created_at = $invoice_rcv_activity_log[$prev->export_id]->created_at ?? null;
                            }
                            
                        }elseif($curr->bl_date)
                        {
                            if(isset($invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']))
                            {
                                $prev->user = $invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->name ?? null;
                                $prev->created_at = $invoice_ex_factory_bl_activity_log[$prev->export_id]['bl_date']->created_at ?? null;
                            }
                            
                        }else{
                            if(isset($invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']))
                            {
                                $prev->user = $invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->name ?? null;
                                $prev->created_at = $invoice_ex_factory_bl_activity_log[$prev->export_id]['ex_factory_date']->created_at ?? null;
                            }
                            
                        }
                        $month_wise_value_decrease[$month_key]['data']['cancel'][] = $prev;
                        $month_wise_value_decrease[$month_key]['cancel']['total_qty'] += $prev->qty;
                        $month_wise_value_decrease[$month_key]['cancel']['total_value'] += $prev->value;
                        $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
                        $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;
                        $no_tracking_found_po[] = $prev;
                    }
                }

                foreach ($confirm_stage_curr_data as $key => &$curr) {
                    if (!$confirm_stage_prev_data->has($key)) continue;

                    if(in_array($key,$same_month_po_to_invoice_keys)) continue;

                    $prev = $confirm_stage_prev_data[$key];
                   
                    $month_key  =  $curr->reporting_month;
                    $monthYear  =  date('M-Y',strtotime($curr->reporting_month));
                    $qty              = $curr->qty - $prev->qty;
                    $value            = $curr->value - $prev->value;
                    //  echo "Month Key: $month_key, Prev Month: $prev_reporting_month, Qty Diff: $qty, Value Diff: $value Prev Value:$prev->value Current Value:$curr->value <br>";
                    $curr->prev_price   = $prev->price;
                    $curr->curr_price   = $curr->price;
                    $curr->diff_price   = $curr->price-$prev->price;
                    $curr->prev_qty   = $prev->qty;
                    $curr->prev_value = $prev->value;
                    $curr->curr_qty   = $curr->qty;
                    $curr->curr_value = $curr->value;
                    $curr->diff_qty   = $qty;
                    $curr->diff_value = $value;
                    $curr->actual_expected_dt = $prev->expected_dt;
                    $curr->expected_month = $prev->reporting_month;
                    $curr->prev_invoice_no = $prev->invoice_no;
                    $curr->prev_stage = $prev->stage;
                    $curr->prev_po_ex_fty = $prev->po_ex_fty;
                    $curr->modification = 'yes';
                    if($value > 0)
                    {
                        $total_increase += $value;
                        $total_qty += $qty;
                        $total_val += $value;
                        if (!isset($month_wise_value_increase[$month_key])) {
                            $month_wise_value_increase[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'new' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'increase' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'new' => [],
                                    'increase' => [],
                                ]
                            ];
                        }
                        $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
                        $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
                        $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
                        $month_wise_value_increase[$month_key]['total_qty'] += $qty;
                        $month_wise_value_increase[$month_key]['total_value'] += $value;
                        
                    }elseif($value < 0){
                        $total_decrease += abs($value);
                         $total_qty += $qty;
                         $total_val += $value;
                        if (!isset($month_wise_value_decrease[$month_key])) {
                            $month_wise_value_decrease[$month_key] = [
                                'month' => $monthYear,
                                'total_qty' => 0,
                                'total_value' => 0,
                                'cancel' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'shift' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'decrease' => [
                                    'total_qty' => 0,
                                    'total_value' => 0
                                ],
                                'data'=> [
                                    'cancel' => [],
                                    'shift' => [],
                                    'decrease' => [],
                                ]
                            ];
                        }
                        $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
                        $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += abs($qty);
                        $month_wise_value_decrease[$month_key]['decrease']['total_value'] += abs($value);

                        $month_wise_value_decrease[$month_key]['total_qty'] += abs($qty);
                        $month_wise_value_decrease[$month_key]['total_value'] += abs($value);
                    }
                }
                
                // dd('Total Increase: '.$total_increase.' Total Decrease: '.$total_decrease.' Total Qty: '.$total_qty.' Total Val: '.$total_val,[
                //     'month_wise_value_increase' => $month_wise_value_increase,
                //     'month_wise_value_decrease' => $month_wise_value_decrease,
                //     'receive_from_previous_month' => $receive_from_previous_month,
                //     'receive_from_upcoming_month' => $receive_from_upcoming_month,
                // ]);
                /** End :: Confirm Stage Monitoring **/

                $month_wise_data[$month_year]['total_qty']    = round(abs($total_qty));
                $month_wise_data[$month_year]['total_val']    = round(abs($total_val));
                $month_wise_data[$month_year]['receive_from_previous_month']    = $receive_from_previous_month;
                $month_wise_data[$month_year]['receive_from_upcoming_month']    = $receive_from_upcoming_month;
                $month_wise_data[$month_year]['month_wise_value_decrease']      = $month_wise_value_decrease;
                $month_wise_data[$month_year]['month_wise_value_increase']      = $month_wise_value_increase;
            }
            // dd($month_wise_data);
            $response['month_wise_data'] = $month_wise_data;
        } catch (\Exception $th) {
            $response['status'] = 'error';
            $response['message'] = $th->getMessage();
        }
    
        return response()->json($response);
    }

    // public function monthlyReceivableLogData(Request $request)
    // {
    //     $response['status'] = 'success';
    //     try {
    //         $keyByPoExport = fn($item) => $item->po_id . '_' . ($item->export_id ?? 0);

    //         $current_report_data = $request->input('current_report_data');

    //         $makeCollection = fn($data, $key) =>
    //             collect($data)
    //                 ->map(fn($item) => (object) $item)
    //                 ->keyBy($key);

    //         $order_stage_data   = $makeCollection($current_report_data['order_stage_data'], 'order_id');
    //         $po_stage_data      = $makeCollection($current_report_data['po_stage_data'], $keyByPoExport);
    //         $invoice_stage_data = $makeCollection($current_report_data['invoice_stage_data'], $keyByPoExport);
    //         $bl_stage_data      = $makeCollection($current_report_data['bl_stage_data'], $keyByPoExport);
    //         $rcv_stage_data     = $makeCollection($current_report_data['rcv_stage_data'], $keyByPoExport);

    //         $total = (object) $current_report_data['total'];
           

    //         $from_date    = $request->from_date;
    //         $to_date      = $request->to_date;
    //         $log_date_id  = $request->log_date_id;
    //         $logIds       = [];
    //         $selectedLog  = MonthlyReceivableHistory::findOrFail($log_date_id);
    //         $logs         = MonthlyReceivableHistory::where('id', '>=', $log_date_id)->where('snap_date',$selectedLog->snap_date)->selectRaw("id,snap_date,CONCAT_WS('-',month,year) as month_year,from_date,to_date,history")->orderBy('id','asc')->take(6)->get();
           
    //         if($logs->isNotEmpty())
    //         {
    //             $logs = $logs->groupBy('month_year')->map(function($q){
    //                return $q->sortByDesc('snap_date')->first();
    //             })->sortBy('id')->values();
    //         }
            
    //         $firstFromDate = $logs->first()->from_date ?? null;
    //         $lastToDate    = $logs->last()->to_date ?? null;
            
    //          //All Stage Log Data
    //         $all_log_order_stage_data = $makeCollection($logs->flatMap(fn($log) => $log->history['order_stage_data']),'order_id');
    //         $all_log_po_stage_data = $makeCollection($logs->flatMap(fn($log) => $log->history['po_stage_data']),$keyByPoExport);
    //         $all_log_invoice_stage_data = $logs->flatMap(fn($log) => $log->history['invoice_stage_data'])->map(fn($item) => (object) $item);
    //         $all_log_bl_stage_data = $logs->flatMap(fn($log) => $log->history['bl_stage_data'])->map(fn($item) => (object) $item);
    //         $all_log_rcv_stage_data = $logs->flatMap(fn($log) => $log->history['rcv_stage_data'])->map(fn($item) => (object) $item);
    //         $all_month_confirm_stage_prev_data = collect([
    //             ...$all_log_invoice_stage_data,...$all_log_bl_stage_data,...$all_log_rcv_stage_data
    //         ])->keyBy('po_invoice');

    //         //All Stage Current Data
    //         $allStageCurrentData = $this->monthly_receivable_as_per_plan_report(['unit_id'   => null,'from_date' => $firstFromDate,'to_date'   => $lastToDate,'buyers' => []]);
    //         $all_month_order_stage_data   = $allStageCurrentData['order_stage_data']->keyBy('order_id');
    //         $all_month_po_stage_data      = $allStageCurrentData['po_stage_data']->keyBy($keyByPoExport);
    //         $all_month_invoice_stage_data = $allStageCurrentData['invoice_stage_data'];
    //         $all_month_bl_stage_data      = $allStageCurrentData['bl_stage_data'];
    //         $all_month_rcv_stage_data     = $allStageCurrentData['rcv_stage_data'];
    //         $all_month_confirm_stage_curr_data  = collect([
    //             ...$all_month_invoice_stage_data,...$all_month_bl_stage_data,...$all_month_rcv_stage_data
    //         ])->keyBy('po_invoice');


    //         $month_wise_data = [];
    //         $logs_three_month_data = $logs->take(3)->values();
           
    //         foreach($logs_three_month_data as $key2 => $log_info)
    //         {
    //             $month_year = date('Y-m',strtotime($log_info->month_year));

    //             $month_wise_data[$month_year] = [
    //                 'month' => date('M',strtotime($log_info->month_year)),
    //                 'year'  => date('Y',strtotime($log_info->month_year)),
    //                 'month_year' => $month_year,
    //                 'snap_date' => $log_info->snap_date,
    //                 'from_date' => $log_info->from_date,
    //                 'to_date'   => $log_info->to_date,
    //                 'summary' => [],
    //                 'receive_from_previous_month' => [],
    //                 'receive_from_upcoming_month' => [],
    //                 'current_month_new' => [],
    //                 'month_wise_value_decrease' => [],
    //                 'month_wise_value_increase' => []
    //             ];
            
    //             $log_order_stage_data   = $makeCollection($log_info->history['order_stage_data'],'order_id');
    //             $log_po_stage_data      = $makeCollection($log_info->history['po_stage_data'],$keyByPoExport);
    //             $log_invoice_stage_data = $makeCollection($log_info->history['invoice_stage_data'],$keyByPoExport);
    //             $log_bl_stage_data      = $makeCollection($log_info->history['bl_stage_data'],$keyByPoExport);
    //             $log_rcv_stage_data     = $makeCollection($log_info->history['rcv_stage_data'],$keyByPoExport);
    //             $log_total              = (object) $log_info->history['total'];

                
    //            if($log_date_id != $log_info->id)
    //             {
    //                 $req = [
    //                     'unit_id'   => null,
    //                     'from_date' => $log_info->from_date,
    //                     'to_date'   => $log_info->to_date,
    //                     'buyers' => []
    //                 ];
                    
    //                 $month_current_data   = $this->monthly_receivable_as_per_plan_report($req);
    //                 $order_stage_data     = $month_current_data['order_stage_data']->keyBy('order_id');
    //                 $po_stage_data        = $month_current_data['po_stage_data']->keyBy($keyByPoExport);
    //                 $invoice_stage_data   = $month_current_data['invoice_stage_data']->keyBy($keyByPoExport);
    //                 $bl_stage_data        = $month_current_data['bl_stage_data']->keyBy($keyByPoExport);
    //                 $rcv_stage_data       = $month_current_data['rcv_stage_data']->keyBy($keyByPoExport);
    //                 $total                = $month_current_data['total'];
    //             }

    //             $summary = (object)[];
    //             //Order Stage
    //             $summary->order_stage_prev_qty = $log_total->order_stage_qty;
    //             $summary->order_stage_curr_qty = $total->order_stage_qty;
    //             $summary->order_stage_prev_value = $log_total->order_stage_value;
    //             $summary->order_stage_curr_value = $total->order_stage_value;
    //             $summary->order_stage_qty_diff = $summary->order_stage_curr_qty - $summary->order_stage_prev_qty;
    //             $summary->order_stage_value_diff = $summary->order_stage_curr_value - $summary->order_stage_prev_value;
    //             //PO Stage
    //             $summary->po_stage_prev_qty = $log_total->po_stage_qty;
    //             $summary->po_stage_curr_qty = $total->po_stage_qty;
    //             $summary->po_stage_prev_value = $log_total->po_stage_value;
    //             $summary->po_stage_curr_value = $total->po_stage_value;
    //             $summary->po_stage_qty_diff = $summary->po_stage_curr_qty - $summary->po_stage_prev_qty;
    //             $summary->po_stage_value_diff = $summary->po_stage_curr_value - $summary->po_stage_prev_value;
    //             //Invoice Stage
    //             $summary->invoice_stage_prev_qty = $log_total->invoice_stage_qty;
    //             $summary->invoice_stage_curr_qty = $total->invoice_stage_qty;
    //             $summary->invoice_stage_prev_value = $log_total->invoice_stage_value;
    //             $summary->invoice_stage_curr_value = $total->invoice_stage_value;
    //             $summary->invoice_stage_qty_diff = $summary->invoice_stage_curr_qty - $summary->invoice_stage_prev_qty;
    //             $summary->invoice_stage_value_diff = $summary->invoice_stage_curr_value - $summary->invoice_stage_prev_value;
    //             //Invoice Stage
    //             $summary->bl_stage_prev_qty = $log_total->bl_stage_qty;
    //             $summary->bl_stage_curr_qty = $total->bl_stage_qty;
    //             $summary->bl_stage_prev_value = $log_total->bl_stage_value;
    //             $summary->bl_stage_curr_value = $total->bl_stage_value;
    //             $summary->bl_stage_qty_diff = $summary->bl_stage_curr_qty - $summary->bl_stage_prev_qty;
    //             $summary->bl_stage_value_diff = $summary->bl_stage_curr_value - $summary->bl_stage_prev_value;
    //             //Receive Stage
    //             $summary->rcv_stage_prev_qty = $log_total->rcv_stage_qty;
    //             $summary->rcv_stage_curr_qty = $total->rcv_stage_qty;
    //             $summary->rcv_stage_prev_value = $log_total->rcv_stage_value;
    //             $summary->rcv_stage_curr_value = $total->rcv_stage_value;
    //             $summary->rcv_stage_qty_diff = $summary->rcv_stage_curr_qty - $summary->rcv_stage_prev_qty;
    //             $summary->rcv_stage_value_diff = $summary->rcv_stage_curr_value - $summary->rcv_stage_prev_value;
    //             //All Stage
    //             $summary->all_stage_prev_qty = $log_total->all_stage_qty;
    //             $summary->all_stage_curr_qty = $total->all_stage_qty;
    //             $summary->all_stage_prev_value = $log_total->all_stage_value;
    //             $summary->all_stage_curr_value = $total->all_stage_value;
    //             $summary->all_stage_qty_diff = $summary->all_stage_curr_qty - $summary->all_stage_prev_qty;
    //             $summary->all_stage_value_diff = $summary->all_stage_curr_value - $summary->all_stage_prev_value;
    //             $summary->status = $summary->all_stage_value_diff == 0 ? 'No Change' : ($summary->all_stage_value_diff > 0 ? 'Increase' : 'Decrease');
    //             $summary->status_badge = $summary->all_stage_value_diff == 0 ? 'badge-warning' : ($summary->all_stage_value_diff > 0 ? 'badge-success' : 'badge-danger');

    //             $month_wise_data[$month_year]['summary'] = $summary;

    //             $receive_from_previous_month = [];
    //             $receive_from_upcoming_month = [];
    //             $current_month_new = [];
    //             $month_wise_value_decrease = [];
    //             $month_wise_value_increase = [];
    //             $same_month_data_keys = [];

    //             $confirm_stage_curr_data = collect()
    //             ->concat($invoice_stage_data)
    //             ->concat($bl_stage_data)
    //             ->concat($rcv_stage_data)->keyBy('po_invoice');

    //             $confirm_stage_prev_data = collect()
    //             ->concat($log_invoice_stage_data)
    //             ->concat($log_bl_stage_data)
    //             ->concat($log_rcv_stage_data)
    //             ->keyBy('po_invoice');

    //              //Order Stage Removed
    //             $no_tracking_found_po = [];
    //             foreach ($log_po_stage_data as $key => &$prev) {
                 
    //                 if (!$po_stage_data->has($key)) {
                        
    //                     if($all_month_po_stage_data->has($key))
    //                     {
    //                         $stage_data       = $all_month_po_stage_data[$key];
                        
    //                         $month_key        =  $stage_data->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($stage_data->reporting_month));

    //                         if (!isset($month_wise_value_decrease[$month_key])) {
    //                             $month_wise_value_decrease[$month_key] = [
    //                                 'month' => $monthYear,
    //                                 'total_qty' => 0,
    //                                 'total_value' => 0,
    //                                 'cancel' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'shift' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'decrease' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'data'=> [
    //                                     'cancel' => [],
    //                                     'shift' => [],
    //                                     'decrease' => [],
    //                                 ]
    //                             ];
    //                         }
    //                         $prev->actual_expected_dt   = $prev->expected_dt;
    //                         $prev->expected_dt = $stage_data->expected_dt;
    //                         $prev->reporting_month = $stage_data->reporting_month;
    //                         $month_wise_value_decrease[$month_key]['data']['shift'][] = $prev;
    //                         $month_wise_value_decrease[$month_key]['shift']['total_qty'] += $prev->qty;
    //                         $month_wise_value_decrease[$month_key]['shift']['total_value'] += $prev->value;
    //                         $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
    //                         $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;
    //                     }else {

    //                         if(!$all_month_confirm_stage_curr_data->has($key))
    //                         {
    //                             $po_data = $all_month_confirm_stage_curr_data
    //                                 ->where('po_id', $prev->po_id)
    //                                 ->sortBy('reporting_month')->values();

    //                             if ($po_data->isEmpty()) {
    //                                 $po_data = $all_month_po_stage_data->where('po_id', $prev->po_id)
    //                                 ->sortBy('reporting_month')->values();
    //                                 if ($po_data->isEmpty()) {
    //                                     $month_key = $prev->reporting_month;
    //                                     $monthYear = date('M-Y', strtotime($month_key));
    //                                     if (!isset($month_wise_value_decrease[$month_key])) {
    //                                         $month_wise_value_decrease[$month_key] = [
    //                                             'month' => $monthYear,
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0,
    //                                             'cancel' => [
    //                                                 'total_qty' => 0,
    //                                                 'total_value' => 0
    //                                             ],
    //                                             'shift' => [
    //                                                 'total_qty' => 0,
    //                                                 'total_value' => 0
    //                                             ],
    //                                             'decrease' => [
    //                                                 'total_qty' => 0,
    //                                                 'total_value' => 0
    //                                             ],
    //                                             'data'=> [
    //                                                 'cancel' => [],
    //                                                 'shift' => [],
    //                                                 'decrease' => []
    //                                             ]
    //                                         ];
    //                                     }
    //                                     $month_wise_value_decrease[$month_key]['data']['cancel'][] = $prev;
    //                                     $month_wise_value_decrease[$month_key]['cancel']['total_qty'] += $prev->qty;
    //                                     $month_wise_value_decrease[$month_key]['cancel']['total_value'] += $prev->value;
    //                                     $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
    //                                     $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;
    //                                     $no_tracking_found_po[] = $prev;
    //                                     continue;
    //                                 }
    //                             }

    //                             $remaining_value = $prev->value;
    //                             $remaining_qty   = $prev->qty;

    //                             foreach ($po_data as $curr) {

    //                                 if ($remaining_value <= 0) break;

    //                                 // allocate value from PO
    //                                 $alloc_value = min($curr->value, $remaining_value);
    //                                 $alloc_qty   = min($curr->qty, $remaining_qty);

    //                                 $month_key = $curr->reporting_month;
    //                                 $monthYear = date('M-Y', strtotime($month_key));

    //                                 if ($curr->reporting_month == $prev->reporting_month && $prev->value == $alloc_value) {
    //                                     $same_month_data_keys[] = $curr->po_invoice;
    //                                     $remaining_value -= $alloc_value;
    //                                     $remaining_qty   -= $alloc_qty;
    //                                     continue;
    //                                 }

    //                                 if (!isset($month_wise_value_decrease[$month_key])) {
    //                                     $month_wise_value_decrease[$month_key] = [
    //                                         'month' => $monthYear,
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0,
    //                                         'cancel' => [
    //                                                 'total_qty' => 0,
    //                                                 'total_value' => 0
    //                                             ],
    //                                         'shift' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'decrease' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'data'=> [
    //                                             'cancel' => [],
    //                                             'shift' => [],
    //                                             'decrease' => []
    //                                         ]
    //                                     ];
    //                                 }

                                    

    //                                 if ($curr->reporting_month == $prev->reporting_month) {
    //                                     // dd($curr,$prev);
    //                                     // $same_month_data_keys[] = $curr->po_invoice;
    //                                     // same month (not shifted)
    //                                     $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
    //                                     $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += $alloc_qty;
    //                                     $month_wise_value_decrease[$month_key]['decrease']['total_value'] += $alloc_value;
    //                                 } else {
    //                                     if($curr->value != $alloc_value){
    //                                         dd($curr,$alloc_value);
    //                                     }
    //                                     // shifted to another month
    //                                     $month_wise_value_decrease[$month_key]['data']['shift'][] = $curr;
    //                                     $month_wise_value_decrease[$month_key]['shift']['total_qty'] += $alloc_qty;
    //                                     $month_wise_value_decrease[$month_key]['shift']['total_value'] += $alloc_value;
    //                                 }

    //                                 $month_wise_value_decrease[$month_key]['total_qty'] += $alloc_qty;
    //                                 $month_wise_value_decrease[$month_key]['total_value'] += $alloc_value;

    //                                 $remaining_value -= $alloc_value;
    //                                 $remaining_qty   -= $alloc_qty;
    //                             }
    //                         }else{
    //                             $curr = $all_month_confirm_stage_curr_data[$key];
    //                             $same_month_data_keys[] = $curr->po_invoice;

    //                             $qty              = $curr->qty - $prev->qty;
    //                             $value            = $curr->value - $prev->value;
    //                             $curr->prev_qty   = $prev->qty;
    //                             $curr->prev_value = $prev->value;
    //                             $curr->curr_qty   = $curr->qty;
    //                             $curr->curr_value = $curr->value;
    //                             $curr->diff_qty   = $qty;
    //                             $curr->diff_value = $value;

    //                             // if($prev->po_id == 55317)
    //                             // {
    //                             //     dd($prev,$curr);
    //                             // }
    //                             if($value > 0)
    //                             {
    //                                 if (!isset($month_wise_value_increase[$month_key])) {
    //                                     $month_wise_value_increase[$month_key] = [
    //                                         'month' => $monthYear,
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0,
    //                                         'new' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'increase' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'data'=> [
    //                                             'new' => [],
    //                                             'increase' => [],
    //                                         ]
    //                                     ];
    //                                 }
    //                                 $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
    //                                 $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
    //                                 $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
    //                                 $month_wise_value_increase[$month_key]['total_qty'] += $qty;
    //                                 $month_wise_value_increase[$month_key]['total_value'] += $value;
                                    
    //                             }elseif($value < 0){
    //                                 if (!isset($month_wise_value_decrease[$month_key])) {
    //                                     $month_wise_value_decrease[$month_key] = [
    //                                         'month' => $monthYear,
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0,
    //                                         'cancel' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'shift' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'decrease' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'data'=> [
    //                                             'cancel' => [],
    //                                             'shift' => [],
    //                                             'decrease' => [],
    //                                         ]
    //                                     ];
    //                                 }
    //                                 $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
    //                                 $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += abs($qty);
    //                                 $month_wise_value_decrease[$month_key]['decrease']['total_value'] += abs($value);

    //                                 $month_wise_value_decrease[$month_key]['total_qty'] += abs($qty);
    //                                 $month_wise_value_decrease[$month_key]['total_value'] += abs($value);
    //                             }
    //                         }
    //                     }
  
    //                 }
    //             }

    //             //Confirm Stage Added Or Modified Tracking
    //             foreach ($confirm_stage_curr_data as $key => &$curr) {
    //                 // if($curr->po_id == 61997)
    //                 // {
    //                 //     dd($curr,$all_log_po_stage_data[$key]);
    //                 // }
    //                 if (!$confirm_stage_prev_data->has($key)) {
    //                     //Detect Previous Stage
    //                     if($all_month_confirm_stage_prev_data->has($key))
    //                     {
    //                         $stage_data       = $all_month_confirm_stage_prev_data[$key];
    //                         $month_key        =  $stage_data->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($stage_data->reporting_month));
    //                         if($month_key > $curr->reporting_month)
    //                         {
                                
    //                              if(isset($receive_from_upcoming_month[$month_key])){
    //                                 $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
    //                                 $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
    //                             }else{
    //                                 $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
    //                                 $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
    //                                 $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
    //                             }
    //                         }else{
    //                             if(isset($receive_from_previous_month[$month_key])){
    //                                 $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
    //                                 $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
    //                             }else{
    //                                 $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
    //                                 $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
    //                                 $receive_from_previous_month[$month_key]['month'] = $monthYear;
    //                             }
    //                         }
    //                     }elseif($all_log_po_stage_data->has($key)){
                            
    //                         $prev       = $all_log_po_stage_data[$key];
    //                         $month_key  =  $prev->reporting_month;
    //                         $monthYear  =  date('M-Y',strtotime($prev->reporting_month));
    //                         if($month_key != $curr->reporting_month)
    //                         {
    //                             $curr->actual_expected_dt = $prev->expected_dt;
    //                             $curr->expected_month     = $prev->expected_month;
    //                             if($month_key > $curr->reporting_month)
    //                             {
    //                                 if(isset($receive_from_upcoming_month[$month_key])){
    //                                     $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
    //                                     $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
    //                                 }else{
    //                                     $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
    //                                     $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
    //                                     $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
    //                                 }
    //                             }else{
    //                                 if(isset($receive_from_previous_month[$month_key])){
    //                                     $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
    //                                     $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
    //                                 }else{
    //                                     $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
    //                                     $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
    //                                     $receive_from_previous_month[$month_key]['month'] = $monthYear;
    //                                 }
    //                             }
    //                         }else{
    //                             // if(in_array($key,$same_month_data_keys))
    //                             // {
    //                             //     continue;
    //                             // }
    //                             $qty              = $curr->qty - $prev->qty;
    //                             $value            = $curr->value - $prev->value;
    //                             $curr->prev_qty   = $prev->qty;
    //                             $curr->prev_value = $prev->value;
    //                             $curr->curr_qty   = $curr->qty;
    //                             $curr->curr_value = $curr->value;
    //                             $curr->diff_qty   = $qty;
    //                             $curr->diff_value = $value;
    //                             if($value > 0)
    //                             {
    //                                 if (!isset($month_wise_value_increase[$month_key])) {
    //                                     $month_wise_value_increase[$month_key] = [
    //                                         'month' => $monthYear,
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0,
    //                                         'new' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'increase' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'data'=> [
    //                                             'new' => [],
    //                                             'increase' => [],
    //                                         ]
    //                                     ];
    //                                 }
    //                                 $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
    //                                 $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
    //                                 $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
    //                                 $month_wise_value_increase[$month_key]['total_qty'] += $qty;
    //                                 $month_wise_value_increase[$month_key]['total_value'] += $value;
                                    
    //                             }elseif($value < 0){
    //                                 if (!isset($month_wise_value_decrease[$month_key])) {
    //                                     $month_wise_value_decrease[$month_key] = [
    //                                         'month' => $monthYear,
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0,
    //                                         'cancel' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'shift' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'decrease' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'data'=> [
    //                                             'cancel' => [],
    //                                             'shift' => [],
    //                                             'decrease' => [],
    //                                         ]
    //                                     ];
    //                                 }
    //                                 $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
    //                                 $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += abs($qty);
    //                                 $month_wise_value_decrease[$month_key]['decrease']['total_value'] += abs($value);

    //                                 $month_wise_value_decrease[$month_key]['total_qty'] += abs($qty);
    //                                 $month_wise_value_decrease[$month_key]['total_value'] += abs($value);
    //                             }
    //                         }
    //                     }elseif($all_log_po_stage_data->has($curr->po_id.'_0')){
    //                         // if(in_array($key,$same_month_data_keys))
    //                         // {
    //                         //     continue;
    //                         // }
    //                         $stage_data       = $all_log_po_stage_data[$curr->po_id.'_0'];
    //                         $month_key        =  $stage_data->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($stage_data->reporting_month));
    //                         if($month_key != $curr->reporting_month)
    //                         {
    //                             if($month_key > $curr->reporting_month)
    //                             {
    //                                 if(isset($receive_from_upcoming_month[$month_key])){
    //                                     $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
    //                                     $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
    //                                 }else{
    //                                     $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
    //                                     $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
    //                                     $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
    //                                 }
    //                             }else{
    //                                 if(isset($receive_from_previous_month[$month_key])){
    //                                     $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
    //                                     $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
    //                                 }else{
    //                                     $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
    //                                     $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
    //                                     $receive_from_previous_month[$month_key]['month'] = $monthYear;
    //                                 }
    //                             }
    //                         }else{
    //                             $qty              = $curr->qty - $stage_data->qty;
    //                             $value            = $curr->value - $stage_data->value;
    //                             $curr->prev_qty   = $stage_data->qty;
    //                             $curr->prev_value = $stage_data->value;
    //                             $curr->curr_qty   = $curr->qty;
    //                             $curr->curr_value = $curr->value;
    //                             $curr->diff_qty   = $qty;
    //                             $curr->diff_value = $value;
    //                             if($value > 0)
    //                             {
    //                                 if (!isset($month_wise_value_increase[$month_key])) {
    //                                     $month_wise_value_increase[$month_key] = [
    //                                         'month' => $monthYear,
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0,
    //                                         'new' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'increase' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'data'=> [
    //                                             'new' => [],
    //                                             'increase' => [],
    //                                         ]
    //                                     ];
    //                                 }
    //                                 $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
    //                                 $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
    //                                 $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
    //                                 $month_wise_value_increase[$month_key]['total_qty'] += $qty;
    //                                 $month_wise_value_increase[$month_key]['total_value'] += $value;
    //                             }else{
    //                                 if (!isset($month_wise_value_decrease[$month_key])) {
    //                                     $month_wise_value_decrease[$month_key] = [
    //                                         'month' => $monthYear,
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0,
    //                                         'cancel' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'shift' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'decrease' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                         'data'=> [
    //                                             'cancel' => [],
    //                                             'shift' => [],
    //                                             'decrease' => [],
    //                                         ]
    //                                     ];
    //                                 }
    //                                 $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
    //                                 $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += abs($qty);
    //                                 $month_wise_value_decrease[$month_key]['decrease']['total_value'] += abs($value);

    //                                 $month_wise_value_decrease[$month_key]['total_qty'] += abs($qty);
    //                                 $month_wise_value_decrease[$month_key]['total_value'] += abs($value);
    //                             }
    //                         }
    //                     }else{
    //                         // if($curr->po_id == 58728)
    //                         //     {
    //                         //         dd($key,$curr,$all_month_confirm_stage_prev_data->where('po_id',58728),$all_log_po_stage_data->where('po_id',58728));
    //                         //     }
    //                         if(in_array($key,$same_month_data_keys))
    //                         {
    //                             continue;
    //                         }
    //                         $month_key        =  $curr->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($curr->reporting_month));

    //                         if (!isset($month_wise_value_increase[$month_key])) {
    //                             $month_wise_value_increase[$month_key] = [
    //                                 'month' => $monthYear,
    //                                 'total_qty' => 0,
    //                                 'total_value' => 0,
    //                                 'new' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'increase' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'data'=> [
    //                                     'new' => [],
    //                                     'increase' => [],
    //                                 ]
    //                             ];
    //                         }
    //                         $month_wise_value_increase[$month_key]['data']['new'][] = $curr;
    //                         $month_wise_value_increase[$month_key]['new']['total_qty'] += $curr->qty;
    //                         $month_wise_value_increase[$month_key]['new']['total_value'] += $curr->value;
    //                         $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
    //                         $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
    //                     }



    //                 } else {
    //                     if(in_array($key,$same_month_data_keys))
    //                         {
    //                             continue;
    //                         }
    //                     $prev = $confirm_stage_prev_data[$key];

    //                     // Check value
    //                     if ((float) $prev->value != (float) $curr->value) {

    //                         $month_key        =  $curr->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($curr->reporting_month));
    //                         $qty              = $curr->qty - $prev->qty;
    //                         $value            = $curr->value - $prev->value;
    //                         $curr->prev_qty   = $prev->qty;
    //                         $curr->prev_value = $prev->value;
    //                         $curr->curr_qty   = $curr->qty;
    //                         $curr->curr_value = $curr->value;
    //                         $curr->diff_qty   = $qty;
    //                         $curr->diff_value = $value;
    //                         if($value > 0)
    //                         {
    //                             if (!isset($month_wise_value_increase[$month_key])) {
    //                                 $month_wise_value_increase[$month_key] = [
    //                                     'month' => $monthYear,
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0,
    //                                     'new' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'increase' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'data'=> [
    //                                         'new' => [],
    //                                         'increase' => [],
    //                                     ]
    //                                 ];
    //                             }
    //                             $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
    //                             $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
    //                             $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
    //                             $month_wise_value_increase[$month_key]['total_qty'] += $qty;
    //                             $month_wise_value_increase[$month_key]['total_value'] += $value;
    //                         }elseif($value < 0){
    //                             if (!isset($month_wise_value_decrease[$month_key])) {
    //                                 $month_wise_value_decrease[$month_key] = [
    //                                     'month' => $monthYear,
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0,
    //                                     'cancel' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'shift' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'decrease' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'data'=> [
    //                                         'cancel' => [],
    //                                         'shift' => [],
    //                                         'decrease' => [],
    //                                     ]
    //                                 ];
    //                             }
    //                             $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
    //                             $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += abs($qty);
    //                             $month_wise_value_decrease[$month_key]['decrease']['total_value'] += abs($value);

    //                             $month_wise_value_decrease[$month_key]['total_qty'] += abs($qty);
    //                             $month_wise_value_decrease[$month_key]['total_value'] += abs($value);
    //                         }
    //                     }
    //                 }
    //             }

                
                
    //             //Confirm Stage Removed
    //             $confirm_stage_no_tracking = [];
    //             foreach ($confirm_stage_prev_data as $key => &$prev) {
                    
    //                 if (!$confirm_stage_curr_data->has($key)){
    //                     if($all_month_confirm_stage_curr_data->has($key))
    //                     {
    //                         $stage_data       = $all_month_confirm_stage_curr_data[$key];
    //                         $month_key        =  $stage_data->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($stage_data->reporting_month));

    //                         if (!isset($month_wise_value_decrease[$month_key])) {
    //                             $month_wise_value_decrease[$month_key] = [
    //                                 'month' => $monthYear,
    //                                 'total_qty' => 0,
    //                                 'total_value' => 0,
    //                                 'cancel' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'shift' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'decrease' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'data'=> [
    //                                     'cancel' => [],
    //                                     'shift' => [],
    //                                     'decrease' => [],
    //                                 ]
    //                             ];
    //                         }
                           
    //                         $month_wise_value_decrease[$month_key]['data']['shift'][] = $prev;
    //                         $month_wise_value_decrease[$month_key]['shift']['total_qty'] += $prev->qty;
    //                         $month_wise_value_decrease[$month_key]['shift']['total_value'] += $prev->value;
    //                         $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
    //                         $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;
                            
    //                     }else{
    //                         $confirm_stage_no_tracking[] = $prev;
    //                     }
    //                 }
    //             }
              
                
    //             //Order Stage Added Or Modified Tracking
    //             foreach ($order_stage_data as $key => &$curr) {
                   
    //                 if (!$log_order_stage_data->has($key)) {
    //                     if($all_log_order_stage_data->has($key))
    //                     {
    //                         $stage_data = $all_log_order_stage_data[$key];
    //                         $month_key        =  $stage_data->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($stage_data->reporting_month));
    //                         if($month_key > $curr->reporting_month)
    //                         {
    //                              if(isset($receive_from_upcoming_month[$month_key])){
    //                                 $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
    //                                 $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
    //                             }else{
    //                                 $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
    //                                 $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
    //                                 $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
    //                             }
    //                         }else{
    //                             if(isset($receive_from_previous_month[$month_key])){
    //                                 $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
    //                                 $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
    //                             }else{
    //                                 $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
    //                                 $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
    //                                 $receive_from_previous_month[$month_key]['month'] = $monthYear;
    //                             }
    //                         }

    //                     }else{
    //                         $month_key        =  $curr->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($curr->reporting_month));
    //                          if (!isset($month_wise_value_increase[$month_key])) {
    //                             $month_wise_value_increase[$month_key] = [
    //                                 'month' => $monthYear,
    //                                 'total_qty' => 0,
    //                                 'total_value' => 0,
    //                                 'new' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'increase' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'data'=> [
    //                                     'new' => [],
    //                                     'increase' => [],
    //                                 ]
    //                             ];
    //                         }
    //                         $month_wise_value_increase[$month_key]['data']['new'][] = $curr;
    //                         $month_wise_value_increase[$month_key]['new']['total_qty'] += $curr->qty;
    //                         $month_wise_value_increase[$month_key]['new']['total_value'] += $curr->value;
    //                         $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
    //                         $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
    //                     }
                        
    //                 } else {
    //                     $prev = $log_order_stage_data[$key];

    //                     // Check value
    //                     if ((float) $prev->value != (float) $curr->value) {

    //                         $month_key        =  $curr->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($curr->reporting_month));
    //                         $qty              = $curr->qty - $prev->qty;
    //                         $value            = $curr->value - $prev->value;
    //                         $curr->prev_qty   = $prev->qty;
    //                         $curr->prev_value = $prev->value;
    //                         $curr->curr_qty   = $curr->qty;
    //                         $curr->curr_value = $curr->value;
    //                         $curr->diff_qty   = $qty;
    //                         $curr->diff_value = $value;
    //                         if($value > 0)
    //                         {
    //                            if (!isset($month_wise_value_increase[$month_key])) {
    //                                 $month_wise_value_increase[$month_key] = [
    //                                     'month' => $monthYear,
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0,
    //                                     'new' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'increase' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'data'=> [
    //                                         'new' => [],
    //                                         'increase' => [],
    //                                     ]
    //                                 ];
    //                             }
    //                             $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
    //                             $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
    //                             $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
    //                             $month_wise_value_increase[$month_key]['total_qty'] += $qty;
    //                             $month_wise_value_increase[$month_key]['total_value'] += $value;
    //                         }elseif($value < 0){
    //                             if (!isset($month_wise_value_decrease[$month_key])) {
    //                                 $month_wise_value_decrease[$month_key] = [
    //                                     'month' => $monthYear,
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0,
    //                                     'cancel' => [
    //                                             'total_qty' => 0,
    //                                             'total_value' => 0
    //                                         ],
    //                                     'shift' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'decrease' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'data'=> [
    //                                         'cancel' => [],
    //                                         'shift' => [],
    //                                         'decrease' => [],
    //                                     ]
    //                                 ];
    //                             }
    //                             $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
    //                             $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += abs($qty);
    //                             $month_wise_value_decrease[$month_key]['decrease']['total_value'] += abs($value);

    //                             $month_wise_value_decrease[$month_key]['total_qty'] += abs($qty);
    //                             $month_wise_value_decrease[$month_key]['total_value'] += abs($value);
    //                         }
    //                     }
    //                 }
    //             }
    //             //Order Stage Removed
    //             $no_tracking_found_orders = [];
    //             foreach ($log_order_stage_data as $key => $prev) {
    //                 if (!$order_stage_data->has($key)) {
    //                     if($all_month_order_stage_data->has($key))
    //                     {
    //                         $stage_data       = $all_month_order_stage_data[$key];
    //                         $month_key        =  $stage_data->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($stage_data->reporting_month));

    //                         if (!isset($month_wise_value_decrease[$month_key])) {
    //                             $month_wise_value_decrease[$month_key] = [
    //                                 'month' => $monthYear,
    //                                 'total_qty' => 0,
    //                                 'total_value' => 0,
    //                                 'cancel' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'shift' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'decrease' => [
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0
    //                                 ],
    //                                 'data'=> [
    //                                     'cancel' => [],
    //                                     'shift' => [],
    //                                     'decrease' => [],
    //                                 ]
    //                             ];
    //                         }
                           
    //                         $month_wise_value_decrease[$month_key]['data']['shift'][] = $prev;
    //                         $month_wise_value_decrease[$month_key]['shift']['total_qty'] += $prev->qty;
    //                         $month_wise_value_decrease[$month_key]['shift']['total_value'] += $prev->value;
    //                         $month_wise_value_decrease[$month_key]['total_qty'] += $prev->qty;
    //                         $month_wise_value_decrease[$month_key]['total_value'] += $prev->value;
    //                     }else{
    //                         $no_tracking_found_orders[] = $prev;
    //                     }
  
    //                 }
    //             }

    //             //PO Stage Added Or Modified Tracking
    //             foreach ($po_stage_data as $key => &$curr) {
    //                 if (!$log_po_stage_data->has($key)) {
    //                     if($all_log_po_stage_data->has($key))
    //                     {
    //                         if(in_array($key,$same_month_data_keys))
    //                         {
    //                             continue;
    //                         }
    //                         $stage_data = $all_log_po_stage_data[$key];
    //                         $month_key        =  $stage_data->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($stage_data->reporting_month));
    //                         if($month_key > $curr->reporting_month)
    //                         {
    //                              if(isset($receive_from_upcoming_month[$month_key])){
    //                                 $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
    //                                 $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
    //                             }else{
    //                                 $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
    //                                 $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
    //                                 $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
    //                             }
    //                         }else{
    //                             if(isset($receive_from_previous_month[$month_key])){
    //                                 $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
    //                                 $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
    //                             }else{
    //                                 $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                 $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
    //                                 $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
    //                                 $receive_from_previous_month[$month_key]['month'] = $monthYear;
    //                             }
    //                         }

    //                     }else{
    //                         if(in_array($key,$same_month_data_keys))
    //                         {
    //                             continue;
    //                         }
    //                         if($curr->reporting_month != $curr->expected_month)
    //                         {
    //                             $month_key        =  $curr->expected_month;
    //                             $monthYear        =  date('M-Y',strtotime($curr->expected_month));
    //                             if($month_key > $curr->reporting_month)
    //                             {
    //                                 if(isset($receive_from_upcoming_month[$month_key])){
    //                                     $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_upcoming_month[$month_key]['total_qty'] += $curr->qty;
    //                                     $receive_from_upcoming_month[$month_key]['total_value'] += $curr->value;
    //                                 }else{
    //                                     $receive_from_upcoming_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_upcoming_month[$month_key]['total_qty'] = $curr->qty;
    //                                     $receive_from_upcoming_month[$month_key]['total_value'] = $curr->value;
    //                                     $receive_from_upcoming_month[$month_key]['month'] = $monthYear;
    //                                 }
    //                             }else{
    //                                 if(isset($receive_from_previous_month[$month_key])){
    //                                     $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_previous_month[$month_key]['total_qty'] += $curr->qty;
    //                                     $receive_from_previous_month[$month_key]['total_value'] += $curr->value;
    //                                 }else{
    //                                     $receive_from_previous_month[$month_key]['data'][] = $curr;
    //                                     $receive_from_previous_month[$month_key]['total_qty'] = $curr->qty;
    //                                     $receive_from_previous_month[$month_key]['total_value'] = $curr->value;
    //                                     $receive_from_previous_month[$month_key]['month'] = $monthYear;
    //                                 }
    //                             }
    //                         }else{
    //                             $month_key        =  $curr->reporting_month;
    //                             $monthYear        =  date('M-Y',strtotime($curr->reporting_month));
    //                             if (!isset($month_wise_value_increase[$month_key])) {
    //                                 $month_wise_value_increase[$month_key] = [
    //                                     'month' => $monthYear,
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0,
    //                                     'new' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'increase' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'data'=> [
    //                                         'new' => [],
    //                                         'increase' => [],
    //                                     ]
    //                                 ];
    //                             }
    //                             $month_wise_value_increase[$month_key]['data']['new'][] = $curr;
    //                             $month_wise_value_increase[$month_key]['new']['total_qty'] += $curr->qty;
    //                             $month_wise_value_increase[$month_key]['new']['total_value'] += $curr->value;
    //                             $month_wise_value_increase[$month_key]['total_qty'] += $curr->qty;
    //                             $month_wise_value_increase[$month_key]['total_value'] += $curr->value;
    //                         }
    //                     }
                        
    //                 } else {
    //                     $prev = $log_po_stage_data[$key];

    //                     // Check value
    //                     if ((float) $prev->value != (float) $curr->value) {

    //                         $month_key        =  $curr->reporting_month;
    //                         $monthYear        =  date('M-Y',strtotime($curr->reporting_month));
    //                         $qty              = $curr->qty - $prev->qty;
    //                         $value            = $curr->value - $prev->value;
    //                         $curr->prev_qty   = $prev->qty;
    //                         $curr->prev_value = $prev->value;
    //                         $curr->curr_qty   = $curr->qty;
    //                         $curr->curr_value = $curr->value;
    //                         $curr->diff_qty   = $qty;
    //                         $curr->diff_value = $value;
    //                         if($value > 0)
    //                         {
    //                             if (!isset($month_wise_value_increase[$month_key])) {
    //                                 $month_wise_value_increase[$month_key] = [
    //                                     'month' => $monthYear,
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0,
    //                                     'new' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'increase' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'data'=> [
    //                                         'new' => [],
    //                                         'increase' => [],
    //                                     ]
    //                                 ];
    //                             }
    //                             $month_wise_value_increase[$month_key]['data']['increase'][] = $curr;
    //                             $month_wise_value_increase[$month_key]['increase']['total_qty'] += $qty;
    //                             $month_wise_value_increase[$month_key]['increase']['total_value'] += $value;
    //                             $month_wise_value_increase[$month_key]['total_qty'] += $qty;
    //                             $month_wise_value_increase[$month_key]['total_value'] += $value;
    //                         }elseif($value < 0){
    //                             if (!isset($month_wise_value_decrease[$month_key])) {
    //                                 $month_wise_value_decrease[$month_key] = [
    //                                     'month' => $monthYear,
    //                                     'total_qty' => 0,
    //                                     'total_value' => 0,
    //                                     'cancel' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'shift' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'decrease' => [
    //                                         'total_qty' => 0,
    //                                         'total_value' => 0
    //                                     ],
    //                                     'data'=> [
    //                                         'cancel' => [],
    //                                         'shift' => [],
    //                                         'decrease' => [],
    //                                     ]
    //                                 ];
    //                             }
    //                             $month_wise_value_decrease[$month_key]['data']['decrease'][] = $curr;
    //                             $month_wise_value_decrease[$month_key]['decrease']['total_qty'] += abs($qty);
    //                             $month_wise_value_decrease[$month_key]['decrease']['total_value'] += abs($value);

    //                             $month_wise_value_decrease[$month_key]['total_qty'] += abs($qty);
    //                             $month_wise_value_decrease[$month_key]['total_value'] += abs($value);
    //                         }
    //                     }
    //                 }
    //             }

    //             // if($month_year == '2026-04')
    //             // {
    //             //     dd($month_wise_data[$month_year]['summary']);
    //             // }
                

    //             $month_wise_data[$month_year]['receive_from_previous_month']    = $receive_from_previous_month;
    //             $month_wise_data[$month_year]['receive_from_upcoming_month']    = $receive_from_upcoming_month;
    //             $month_wise_data[$month_year]['current_month_new']              = $current_month_new;
    //             $month_wise_data[$month_year]['month_wise_value_decrease']      = $month_wise_value_decrease;
    //             $month_wise_data[$month_year]['month_wise_value_increase']      = $month_wise_value_increase;
    //         }
    //         // dd($month_wise_data);
    //         $response['month_wise_data'] = $month_wise_data;
    //     } catch (\Exception $th) {
    //         $response['status'] = 'error';
    //         $response['message'] = $th->getMessage();
    //     }
    
    //     return response()->json($response);
    // }

    // public function monthly_receivable_as_per_plan_report($input)
    // {
    //     try {
    //         // dd('ok');
    //         // $old_data = MonthlyReceivableHistory::findOrFail(7);
    //         // $history = $old_data->history;
    //         // return $history;
    //         // $order_data = collect($history['po_confirm_data']['order']['data'])->groupBy('order_id');

    //         // $order_data = $order_data->map(function($q){
    //         //     if($q->where('shipment_failed',true)->count() > 0)
    //         //     {
    //         //         return $q->where('shipment_failed',true)->first();
    //         //     }
    //         //     return $q->first();
    //         // })->values();
    //         // dd($order_data->sum('value'),$order_data->sum('order_qty'),$history['summary']);
    //         // $history['po_confirm_data']['order']['data'] = $order_data;
    //         // $history['summary']['order_stage_qty'] = $order_data->sum('actual_po_qty');
    //         // $history['summary']['order_stage_value'] = number_format($order_data->sum('value'),2,'.','');
    //         // $old_data->history = $history;
    //         // $old_data->save();
    //         // dd($history);
    //         $unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
    //         $buyer_ids = isset($input['buyers']) ? $input['buyers'] : [];
    //         $from_date = isset($input['from_date']) ? $input['from_date'] : date('Y-m-01');
    //         $to_date = isset($input['to_date']) ? $input['to_date'] : date('Y-m-t');
    //         $current_date = date('Y-m-d');
    //         $startDate = $current_date > $from_date && $current_date < $to_date ? date('Y-m-d',strtotime($current_date.' +1 days'))  : $from_date;
    //         $endDate   = $to_date;
    //         $sixMonthAgoStartDate = date('Y-m-01',strtotime($startDate .' -6 months'));
    //         $threeMonthAgoStartDate = date('Y-m-01',strtotime($startDate .' -6 months'));

    //         $banks = DB::table('bank')->pluck('short_code','id')->toArray();
    //         $files = DB::table('cm_file')->select('file_no','id','hr_unit')->get()->keyBy('id');
    //         $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();

            
            
    //         $carry_forwarded_po_data = $this->carry_forwarded_data($threeMonthAgoStartDate,$current_date,$unit_id,$buyer_ids);

            
    //         $received_data = DB::table('mr_purchase_order as x')
    //             ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
    //             ->join('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
    //             ->join('mr_country as des', 'x.po_delivery_country','des.cnt_id')
    //             ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
    //             ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
    //                 $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
    //             })
    //             ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
    //             ->leftJoin('mbmcomm.export_master as eh','epo.hub_export_master_id','eh.id')
    //             ->join('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
    //             ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,e.dad_status,e.ship_mode_id,
    //                 (CASE WHEN epo.hub_export_master_id IS NOT NULL THEN CONCAT(e.invoice_no,' (',eh.invoice_no,')') ELSE e.invoice_no END) as invoice_no,
    //                 e.invoice_date,epo.value,e.bl_date,a.rdt, a.rim_value, a.bank_id,e.ex_factory_date,epo.inv_qty,epo.unit_price,
    //                 DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,
    //                 (epo.inv_qty*epo.unit_price) as inv_value,
    //                 (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
    //                 WHEN mb.b_shortname = 'H&M' THEN 'HNM'
    //                 WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
    //                 WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
    //                 WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
    //                 WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
    //                 WHEN mb.b_shortname = 'Next' THEN 'NXT'
    //                 WHEN mb.b_shortname = 'L&F' THEN 'LNF'
    //                 WHEN mb.b_shortname = 'K&F' THEN 'KNF'
    //                 ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
    //                 REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,
    //                 COALESCE((CASE 
    //                  WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
    //                 DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
    //                  WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
    //                 DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
    //                  WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
    //                 DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
    //                  WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as bl_expected_dt
    //             ")
    //             ->whereRaw("a.rdt BETWEEN ? AND ?",[$from_date,$to_date])
    //             ->when($unit_id != '',function($q) use ($unit_id){
    //                 $q->where('o.unit_id',$unit_id);
    //             })
    //             ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                 $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //             })
    //             ->whereIn('o.order_type', [1,5,7,9,10])
    //             ->when($unit_id != '',function($q) use ($unit_id){
    //                 $q->where('o.unit_id',$unit_id);
    //             })
    //             ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                 $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //             })
    //             ->where('e.is_hub','<>',1)
    //             ->orderBy('x.po_ex_fty','asc')
    //             ->get();


    //         $po_exfactory_data = collect(DB::table('mr_purchase_order as x')
    //             ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
    //             ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
    //             ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
    //             ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
    //                 $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
    //             })
    //             ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
    //             ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
    //             ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
    //             ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ex_factory_date,epo.inv_qty,epo.unit_price,e.ship_mode_id,
    //                 DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,
    //                 (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,e.is_hub,epo.hub_export_master_id,
    //                 (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
    //                 WHEN mb.b_shortname = 'H&M' THEN 'HNM'
    //                 WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
    //                 WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
    //                 WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
    //                 WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
    //                 WHEN mb.b_shortname = 'Next' THEN 'NXT'
    //                 WHEN mb.b_shortname = 'L&F' THEN 'LNF'
    //                 WHEN mb.b_shortname = 'K&F' THEN 'KNF'
    //                 ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
    //                 REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
    //                 COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
    //                 DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
    //                 DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
    //                 DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as bl_expected_dt
    //             ")
    //             ->when($unit_id != '',function($q) use ($unit_id){
    //                 $q->where('o.unit_id',$unit_id);
    //             })
    //             ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                 $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //             })
    //             ->whereIn('o.order_type', [1,5,7,9,10])
    //             ->whereRaw("COALESCE(x.ref_ex_fty,x.po_ex_fty) BETWEEN ? AND ?",[$from_date,$to_date])
    //             ->where([['x.is_closed','<>',1],['x.close_type','<>',1]])
    //             ->orderBy('x.po_ex_fty','asc')
    //             ->get())->whereBetween('expected_dt',[$from_date,$to_date])->where("is_hub",'<>',1);


    //         $po_receivable = collect(DB::table('mr_purchase_order as x')
    //             ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
    //             ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
    //             ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
    //             ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
    //                 $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
    //             })
    //             ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
    //             ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
    //             ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
    //             ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
    //                 e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
    //                 e.ex_factory_date,epo.inv_qty,epo.unit_price,x.sample_courier_document,e.is_hub,epo.hub_export_master_id,
    //                 DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,
    //                 (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,'no' as failed_status,
    //                 (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
    //                 WHEN mb.b_shortname = 'H&M' THEN 'HNM'
    //                 WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
    //                 WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
    //                 WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
    //                 WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
    //                 WHEN mb.b_shortname = 'Next' THEN 'NXT'
    //                 WHEN mb.b_shortname = 'L&F' THEN 'LNF'
    //                 WHEN mb.b_shortname = 'K&F' THEN 'KNF'
    //                 ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
    //                 REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
    //                 COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
    //                 DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
    //                 DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
    //                 null as bl_expected_dt
    //                 ")
    //                 ->when($unit_id != '',function($q) use ($unit_id){
    //                     $q->where('o.unit_id',$unit_id);
    //                 })
    //                 ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                     $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //                 })
    //                 ->whereIn('o.order_type', [1,5,7,9,10])
    //                 ->where([['x.is_closed','<>',1],['x.close_type','<>',1]])
    //                 ->whereNull('e.bl_date')
    //                 // ->where('e.dad_status',2)
    //                 ->whereRaw(" DATE_ADD(COALESCE(e.ex_factory_date,x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$startDate,$endDate])
    //             ->orderBy('x.po_ex_fty','asc')
    //             ->get())->where("is_hub",'<>',1);
    //                 // dd($po_receivable->where('po_no','101181'));
    //         //For JCP Buyer Before 30th November 2025 Buyer Aging is 90 days
    //         $invoice_bl_data = collect(DB::table('mr_purchase_order as x')
    //             ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
    //             ->join('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
    //             ->join('mr_country as des', 'x.po_delivery_country','des.cnt_id')
    //             ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
    //                 $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
    //             })
    //             ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
    //             ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
    //             // ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
    //             ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
    //                 e.dad_status,e.invoice_no,epo.value,e.bl_date,null as rdt, null as rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
    //                 e.ex_factory_date,epo.inv_qty,epo.unit_price,e.is_hub,epo.hub_export_master_id,
    //                 DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,x.sample_courier_document,
    //                 (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,'no' as failed_status,
    //                 (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
    //                 WHEN mb.b_shortname = 'H&M' THEN 'HNM'
    //                 WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
    //                 WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
    //                 WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
    //                 WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
    //                 WHEN mb.b_shortname = 'Next' THEN 'NXT'
    //                 WHEN mb.b_shortname = 'L&F' THEN 'LNF'
    //                 WHEN mb.b_shortname = 'K&F' THEN 'KNF'
    //                 ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
    //                 REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
    //                 COALESCE((CASE 
    //                 WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
    //                 DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
    //                  WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
    //                 DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
    //                 WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
    //                 DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
    //                  WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY)as bl_expected_dt
    //             ")
    //                 ->when($unit_id != '',function($q) use ($unit_id){
    //                     $q->where('o.unit_id',$unit_id);
    //                 })
    //                 ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                     $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //                 })
    //                 ->whereIn('o.order_type', [1,5,7,9,10])
    //                 ->whereNotNull('e.bl_date')
    //                 ->whereIn('e.lc_type',[1,2])
    //                 ->where('e.dad_status',2)
    //                 ->whereRaw("DATE_ADD(e.bl_date, INTERVAL COALESCE((CASE
    //                  WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0) DAY) BETWEEN ? AND ?",[$from_date,$to_date])
    //             ->orderBy('x.po_ex_fty','asc')
    //             ->get())->where("is_hub",'<>',1);


    //                 // ->where("is_hub",'<>',1)->whereNull('hub_export_master_id');

    //         $hub_invoice_bl_data = collect(DB::table('mr_purchase_order as x')
    //                 ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
    //                 ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
    //                 ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
    //                 ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
    //                     $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
    //                 })
    //                 ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
    //                 ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
    //                 ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
    //                 ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
    //                     e.dad_status,e.invoice_no,epo.value,e.hub_ex_factory_date as bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
    //                     e.hub_ex_factory_date as ex_factory_date,epo.inv_qty,epo.unit_price,
    //                     DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,x.sample_courier_document,
    //                     (CASE WHEN e.is_hub=1 THEN COALESCE(epo.inv_qty-IFNULL(epo.transfer_qty,0),0) WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,'no' as failed_status,
    //                     (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
    //                     WHEN mb.b_shortname = 'H&M' THEN 'HNM'
    //                     WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
    //                     WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
    //                     WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
    //                     WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
    //                     WHEN mb.b_shortname = 'Next' THEN 'NXT'
    //                     WHEN mb.b_shortname = 'L&F' THEN 'LNF'
    //                     WHEN mb.b_shortname = 'K&F' THEN 'KNF'
    //                     ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
    //                     REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
    //                     COALESCE((CASE 
    //                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                     ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
    //                     DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
    //                     DATE_ADD(e.hub_ex_factory_date, INTERVAL (10 + COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
    //                     DATE_ADD(e.hub_ex_factory_date, INTERVAL (COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as bl_expected_dt
    //                 ")
    //                 ->when($unit_id != '',function($q) use ($unit_id){
    //                     $q->where('o.unit_id',$unit_id);
    //                 })
    //                 ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                     $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //                 })
    //                 ->whereIn('o.order_type', [1,5,7,9,10])
    //                 ->whereIn('e.lc_type',[1,2])
    //                 ->whereNotNull('e.hub_ex_factory_date')
    //                 ->where('e.is_hub',1)
    //                 ->whereNull('epo.hub_export_master_id')
    //                 ->whereRaw("DATE_ADD(e.hub_ex_factory_date, INTERVAL COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mb.ageing,0) DAY) BETWEEN ? AND ?",[$from_date,$to_date])
    //                 ->orderBy('x.po_ex_fty','asc')
    //                 ->get())->where('exp_qty','>',1);

    //                 $hub_po_ids = $hub_invoice_bl_data->pluck('po_id')->unique()->all();

    //                 if(count($hub_po_ids) > 0)
    //                 {
    //                     // $hub_received_po_ids =  DB::table('mr_purchase_order as x')
    //                     // ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
    //                     // ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
    //                     // ->whereIn('x.po_id',$hub_po_ids)
    //                     // ->where('e.dad_status',1)
    //                     // ->pluck('x.po_id')
    //                     // ->toArray();
    //                     // if(count($hub_received_po_ids) > 0)
    //                     // {
    //                     //    $hub_invoice_bl_data = collect($hub_invoice_bl_data)->whereNotIn('po_id',$hub_received_po_ids);
    //                     // }
    //                     $invoice_bl_data = collect($invoice_bl_data)->merge($hub_invoice_bl_data);
    //                 }

    //         $po_shipment_failed = collect(DB::table('mr_purchase_order as x')
    //                 ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
    //                 ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
    //                 ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
    //                 ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
    //                     $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
    //                 })
    //                 ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
    //                 ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
    //                 ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
    //                 ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
    //                     e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
    //                     e.ex_factory_date,epo.inv_qty,epo.unit_price,x.sample_courier_document,e.is_hub,
    //                     DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,
    //                     (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,CASE WHEN e.id IS NULL THEN 'yes' ELSE 'no' END as failed_status,
    //                     (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
    //                     WHEN mb.b_shortname = 'H&M' THEN 'HNM'
    //                     WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
    //                     WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
    //                     WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
    //                     WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
    //                     WHEN mb.b_shortname = 'Next' THEN 'NXT'
    //                     WHEN mb.b_shortname = 'L&F' THEN 'LNF'
    //                     WHEN mb.b_shortname = 'K&F' THEN 'KNF'
    //                     ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
    //                     REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
    //                     COALESCE((CASE 
    //                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                     ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
    //                    GREATEST( DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty),INTERVAL ( COALESCE((CASE 
    //                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),CURDATE()) as expected_dt,

    //                       GREATEST(  DATE_ADD(e.ex_factory_date,INTERVAL ( COALESCE((CASE 
    //                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),CURDATE()) as invoice_expected_dt,

    //                     DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
    //                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_expected_dt,
    //                         DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
    //                     WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                     WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                     WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                     ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_invoice_expected_dt,epo.id as epo_id,
    //                     null as bl_expected_dt
    //                     ")
    //                     ->when($unit_id != '',function($q) use ($unit_id){
    //                         $q->where('o.unit_id',$unit_id);
    //                     })
    //                     ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                         $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //                     })
    //                     ->whereIn('o.order_type', [1,5,7,9,10])
    //                     ->where([['x.is_closed','<>',1],['x.close_type','<>',1]])
    //                     ->whereNull('e.bl_date')
    //                     ->where('x.po_qty', '>', 0)
    //                     ->whereRaw("COALESCE(x.ref_ex_fty,x.po_ex_fty) >= ? AND COALESCE(x.ref_ex_fty,x.po_ex_fty) < ?",[$sixMonthAgoStartDate,$current_date])
    //                     ->orderBy('x.po_ex_fty','asc')
    //                     ->get())
    //                     ->map(function($q){
    //                         if($q->epo_id && !empty($q->ex_factory_date))
    //                         {
    //                             return null;
    //                         }
    //                         return $q;
    //                     })
    //                     ->where('is_hub','<>',1)->filter()->values();
    //                     // dd($po_shipment_failed);
    //                     // dd($po_shipment_failed->where('po_no','101181'),$sixMonthAgoStartDate,$current_date);
    //         $order_shipment_failed = DB::table('mr_order_entry as o')
    //                 ->join('mr_order_bom_other_costing as boc','o.order_id','boc.mr_order_entry_order_id')
    //                 ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
    //                 ->leftJoin('mr_purchase_order as x','o.order_id','x.mr_order_entry_order_id')
    //                 ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
    //                 ->selectRaw("o.unit_id, u.hr_unit_short_name as unit, o.mr_style_stl_id as stl_id, o.order_qty,o.order_qty as actual_po_qty,mb.b_id,boc.agent_fob as selling_fob,
    //                     DATE_FORMAT(o.order_delivery_date, '%Y-%m') as po_ex_month,o.sample_courier_document,'yes' as failed_status,
    //                     (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
    //                     WHEN mb.b_shortname = 'H&M' THEN 'HNM'
    //                     WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
    //                     WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
    //                     WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
    //                     WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
    //                     WHEN mb.b_shortname = 'Next' THEN 'NXT'
    //                     WHEN mb.b_shortname = 'L&F' THEN 'LNF'
    //                     WHEN mb.b_shortname = 'K&F' THEN 'KNF'
    //                     ELSE mb.b_shortname END) as buyer,o.order_code,o.order_id,
    //                     REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as value, REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as po_value,o.order_delivery_date as po_ex_fty,mb.ageing as buyer_ageing,
    //                     (DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)) as actual_expected_dt,
    //                 GREATEST(DATE_ADD(o.order_delivery_date,INTERVAL ( mb.ageing) DAY),CURDATE()) as expected_dt")
    //                 ->whereRaw("o.order_delivery_date >= ? AND o.order_delivery_date < ?",[$sixMonthAgoStartDate,$current_date])
    //                 ->where([['o.order_qty', '>', 0],['o.sample_courier_document','<>',1]])
    //                 ->when($unit_id != '',function($q) use ($unit_id){
    //                     $q->where('o.unit_id',$unit_id);
    //                 })
    //                 ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                     $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //                 })
    //             ->whereIn('o.order_type', [1,5,7,9,10])
    //                 ->whereNull('x.po_id')
    //                 // ->where('o.is_closed','<>',1)
    //                 ->get();
    //         // }
    //         $master_data = collect([
    //             ...$po_receivable,...$invoice_bl_data,...$po_shipment_failed,...$carry_forwarded_po_data
    //         ]);
    //         // collect($po_receivable)->merge($invoice_bl_data)->merge($po_shipment_failed)->merge($carry_forwarded_po_data);
    //         // $master_data = collect($master_data)->merge($master_invoice_data);
    //         $order_data = DB::table('mr_order_entry as o')
    //             ->join('mr_order_bom_other_costing as boc','o.order_id','boc.mr_order_entry_order_id')
    //             ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
    //             ->leftJoin('mr_purchase_order as x','o.order_id','x.mr_order_entry_order_id')
    //             ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
    //             ->selectRaw("o.unit_id, u.hr_unit_short_name as unit, o.mr_style_stl_id as stl_id, o.order_qty,o.order_qty as actual_po_qty,mb.b_id,boc.agent_fob as selling_fob,
    //                 DATE_FORMAT(o.order_delivery_date, '%Y-%m') as po_ex_month,o.sample_courier_document,'no' as failed_status,
    //                 (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
    //                 WHEN mb.b_shortname = 'H&M' THEN 'HNM'
    //                 WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
    //                 WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
    //                 WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
    //                 WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
    //                 WHEN mb.b_shortname = 'Next' THEN 'NXT'
    //                 WHEN mb.b_shortname = 'L&F' THEN 'LNF'
    //                 WHEN mb.b_shortname = 'K&F' THEN 'KNF'
    //                 ELSE mb.b_shortname END) as buyer,o.order_code,o.order_id,
    //                 REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as value, REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as po_value,o.order_delivery_date as po_ex_fty,mb.ageing as buyer_ageing,
    //                 (DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)) as expected_dt")
    //             ->whereRaw("(DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)) BETWEEN ? AND ?",[$from_date,$to_date])
    //             ->where([['o.order_qty', '>', 0]])
    //             ->when($unit_id != '',function($q) use ($unit_id){
    //                 $q->where('o.unit_id',$unit_id);
    //             })
    //             ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                 $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //             })
    //             ->whereIn('o.order_type', [1,5,7,9,10])
    //             ->whereNull('x.po_id')
    //             // ->where('o.is_closed','<>',1)
    //             ->get();

    //         $shipmentFailedOrderIds = $order_shipment_failed->pluck('order_id')->toArray();
    //         $order_data = collect($order_data)->whereNotIn('order_id',$shipmentFailedOrderIds)->values();
    //         $order_data = collect($order_data)->merge($order_shipment_failed)->whereBetween('expected_dt',[$from_date,$to_date])->where('po_value','>',0);


    //         $erp_overdue_po = DB::table('mbmcomm.export_child_po_info as epo')
    //             ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
    //             ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
    //             ->join('mr_style as st','o.mr_style_stl_id','st.stl_id')
    //             ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
    //             ->join('cm_file as f', 'e.file_id', '=', 'f.id')
    //             ->join('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
    //             ->join('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
    //             ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
    //             ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
    //             ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
    //             ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
    //             ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
    //             ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
    //                 $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
    //             })
    //             ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name','e.id','e.invoice_no as invno',
    //             'e.invoice_date as invdt','mr_buyer.b_shortname as buyer','mr_buyer.b_id',
    //             DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
    //             DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),'e.ex_factory_date as exp_fty_date','e.bl_date as bl_date','e.statement_date',
    //             'e.bank_sub_date as bsd','po.po_no','epo.unit_price',
    //             'epo.inv_qty as qty','epo.value as po_value','o.order_code','st.stl_no','des.cnt_name',
    //             DB::raw("DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mr_buyer.ageing,0)) DAY) as expected_dt"),

    //             )
    //             ->whereNotNull('e.bl_date')
    //             ->where('e.dad_status',2)
    //             ->whereIn('e.lc_type',[1,2])
    //             ->where([['po.is_closed','<>',1],['po.close_type','<>',1],['po.sample_courier_document','<>',1]])
    //             ->whereRaw("DATE_ADD(e.bl_date, INTERVAL (7+COALESCE((CASE 
    //                 WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
    //                 WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
    //                 WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
    //                 ELSE NULL END),ba.ageing,mr_buyer.ageing,0)) DAY) BETWEEN ? AND ?",['2023-01-01',date('Y-m-d')])
    //             ->when($unit_id != '',function($q) use ($unit_id){
    //                 $q->where('h.hr_unit_id',$unit_id);
    //             })
    //             ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                 $q->whereIn('e.buyer_id',$buyer_ids);
    //             })
    //             ->get();

    //         $overDueData = $erp_overdue_po->where('b_id','<>',174)->groupBy('b_id')->map(function($q){
    //             $bdata = $q->first();
    //             $buyer = (Object)[];
    //             $buyer->b_name = $bdata->buyer;
    //             $buyer->invoices = $q->groupBy('invno')->map(function($i){
    //                 $invData = $i->first();
    //                 $invoice = (Object)[];
    //                 $invoice->fno = $invData->fno;
    //                 $invoice->unit_name= $invData->unit_name;
    //                 $invoice->id = $invData->id;
    //                 $invoice->invno = $invData->invno;
    //                 $invoice->invdt = $invData->invdt;
    //                 $invoice->b_name = $invData->buyer;
    //                 $invoice->bnk = $invData->bnk;
    //                 $invoice->value = $invData->value;
    //                 $invoice->exp_fty_date = $invData->exp_fty_date;
    //                 $invoice->bl_date = $invData->bl_date;
    //                 $invoice->bsd = $invData->bsd;
    //                 $invoice->cnt_name = $invData->cnt_name;
    //                 $invoice->expected_dt = $invData->expected_dt;
    //                 $invoice->statement_date = $invData->statement_date;
    //                 $invoice->po_list = $i->map(function($p){
    //                     return collect($p)->only(['po_no','unit_price','qty','po_value','order_code','stl_no'])->all();
    //                 })->values()->all();
    //                 $startDate = $invoice->expected_dt;
    //                 $endDate = date('Y-m-d');
    //                 $date1 = new DateTime($startDate);
    //                 $date2 = new DateTime($endDate);
    //                 $invoice->overdue_days  = $date2->diff($date1)->format('%a');
    //                 return $invoice;

    //             })->values()->all();
    //             $buyer->total_value = number_format(collect($buyer->invoices)->sum('value'),2,'.','');
    //             return $buyer;
    //         })->sortByDesc('total_value')->values()->all();

    //         $orderIds = collect($master_data)->pluck('order_id');
    //         $receiveOrderIds = collect($received_data)->pluck('order_id');
    //         $poExFtyOrderIds = collect($po_exfactory_data)->pluck('order_id');
    //         $orderDataIds = collect($order_data)->pluck('order_id');


    //         $orderIds = $orderIds->merge($receiveOrderIds)->merge($poExFtyOrderIds)->merge($orderDataIds)->unique()->all();

    //         $order_sales_contracts = DB::table('cm_sales_contract_order as o')
    //             ->join('cm_sales_contract_amend as a','o.cm_sales_contract_amend_id','a.id')
    //             ->join('cm_sales_contract as s','o.cm_sales_contract_id','s.id')
    //             ->selectRaw("o.mr_order_entry_order_id as order_id,s.file_no_id as file_id,s.lc_open_bank_id as bank_id,s.lc_contract_no")
    //             ->whereIn('o.mr_order_entry_order_id',$orderIds)
    //             ->orderByDesc('o.id')
    //             ->get()->groupBy('order_id')->toArray();


    //         $orderHistory = DB::table('activity_log')
    //             ->select('subject_id', 'properties', 'created_at', 'causer_id')
    //             ->where('log_name', 'order')
    //             ->where('description', 'updated')
    //             ->whereBetween('created_at', [$from_date.' 00:00:01', $to_date.' 23:59:59'])
    //             ->whereRaw("JSON_EXTRACT(properties, '$.attributes.order_qty') IS NOT NULL")
    //             ->orderBy('id', 'asc')
    //             ->get()
    //             ->keyBy('subject_id');

    //         $poHistory = DB::table('activity_log')
    //             ->select('subject_id', 'properties', 'created_at', 'causer_id')
    //             ->where('log_name', 'po')
    //             ->where('description', 'updated')
    //             ->whereBetween('created_at', ["{$from_date} 00:00:01", "{$to_date} 23:59:59"])
    //             ->whereRaw("JSON_EXTRACT(properties, '$.attributes.po_qty') IS NOT NULL")
    //             ->orderBy('id', 'asc')
    //             ->get()
    //             ->keyBy('subject_id');

    //         $order_data = collect($order_data)->map(function($q) use ($banks,$files,$order_sales_contracts,$units,$orderHistory){
    //             $contract_no = isset($order_sales_contracts[$q->order_id]) ? $order_sales_contracts[$q->order_id][0]->lc_contract_no : null;
    //             $file_id = isset($order_sales_contracts[$q->order_id]) ? $order_sales_contracts[$q->order_id][0]->file_id : null;
    //             $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
    //             $bank_id = isset($order_sales_contracts[$q->order_id]) ? $order_sales_contracts[$q->order_id][0]->bank_id : null;
    //             $q->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
    //             $q->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : 'No Bank';
    //             $q->contract_no = $contract_no;
    //             $q->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;
    //             $q->changed_status = isset($orderHistory[$q->order_id]) ? 1 : 0;
    //             $q->old_qty = isset($orderHistory[$q->order_id]) ? (json_decode($orderHistory[$q->order_id]->properties)->old->order_qty ?? 0) : 0;
    //             $q->change_date = isset($orderHistory[$q->order_id]) ? $orderHistory[$q->order_id]->created_at : null;
    //             $q->changed_qty = $q->changed_status == 1 ? ($q->order_qty - $q->old_qty) : 0;
    //             $q->old_value = number_format($q->old_qty * $q->selling_fob,2,'.','');
    //             $q->changed_value = number_format($q->changed_qty * $q->selling_fob,2,'.','');
    //             $q->shipment_failed = $q->failed_status == 'yes' ? true  : false;
    //             return $q;
    //         });

    //         $courier_order_data = collect($order_data)->where('sample_courier_document',1);
    //         $order_data = collect($order_data)->where('sample_courier_document','<>',1);
    //         $getShipMode = DB::table('mbmcomm.setup_shipping_mode')
    //             ->pluck('shipping_mode_name', 'id');

    //         //    dd(collect($master_data)->where('po_no','039365'));
    //         $data['master_data'] = collect($master_data)->groupBy('po_id')->map(function($q) use ($banks,$files,$order_sales_contracts,$units,
    //         $from_date, $to_date,$poHistory, $getShipMode){
    //             if($q->where('failed_status','yes')->count() > 0)
    //             {
    //                 $po = $q->where('failed_status','yes')->first();
    //             }else{
    //                 $po = $q->first();
    //             }

    //             $carry_status = 'no';
    //             if($q->where('carry_status','yes')->count() > 0)
    //             {
    //                 $carry_status = 'yes';
    //             }
    //             // dd($po);
    //             $contract_no = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->lc_contract_no : null;
    //             $file_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->file_id : null;
    //             $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
    //             $bank_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->bank_id : null;
    //             $po_data = (Object)[];
    //             $po_data->carry_status = $carry_status;
    //             $po_data->po_id = $po->po_id;
    //             $po_data->unit_id = $po->unit_id;
    //             $po_data->po_ex_month = $po->po_ex_month;
    //             $po_data->stl_id = $po->stl_id;
    //             $po_data->b_id = $po->b_id;
    //             $po_data->cnt_id = $po->cnt_id;
    //             $po_data->buyer = $po->buyer;
    //             $po_data->order_code = $po->order_code;
    //             $po_data->order_qty = $po->order_qty;
    //             $po_data->po_no = $po->po_no;
    //             $po_data->order_id = $po->order_id;
    //             $po_data->cnt_name = $po->cnt_name;
    //             $po_data->po_ex_fty = $po->po_ex_fty;
    //             $po_data->buyer_ageing = $po->buyer_ageing;
    //             $po_data->sample_courier_document = $po->sample_courier_document;
    //             $po_data->shipment_failed = $po->failed_status == 'yes' ? true  : false;
    //             $po_data->actual_expected_dt = $po->actual_expected_dt ?? null;
    //             $po_data->actual_invoice_expected_dt = $po->actual_invoice_expected_dt ?? null;
    //             $po_data->actual_bl_expected_dt = $po->actual_bl_expected_dt ?? null;

    //             $po_data->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
    //             $po_data->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : 'No Bank';
    //             $po_data->unit = $units[$po_data->unit_id] ?? null;
    //             $po_data->contract_no = $contract_no;
    //             $po_data->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;

    //             $po_data->selling_fob = $po->unit_price ?? $po->selling_fob;
    //             $po_data->qty = $po->po_qty; // po qty

    //             $po_data->changed_status = isset($poHistory[$po->po_id]) ? 1 : 0;
    //             $po_data->old_qty = isset($poHistory[$po->po_id]) ? (json_decode($poHistory[$po->po_id]->properties)->attributes->po_qty ?? 0) : 0;
    //             $po_data->change_date = isset($poHistory[$po->po_id]) ? $poHistory[$po->po_id]->created_at : null;
    //             $po_data->changed_qty = $po_data->changed_status == 1 ? ($po_data->qty - $po_data->old_qty) : 0;
    //             $po_data->old_value = number_format($po_data->old_qty * $po->selling_fob,2,'.','');
    //             $po_data->changed_value = number_format($po_data->changed_qty * $po_data->selling_fob,2,'.','');

    //             $po_data->po_qty = $po->export_master_id != 0 ? $po->inv_qty : 0; // export qty
    //             $po_data->expected_dt = $po->expected_dt;


    //             $po_data->total_invoice_qty = $po->total_invoice_qty;
    //             $po_data->invoice_value = $po->invoice_value;
    //             $po_data->ship_mode = $getShipMode[$po->ship_mode_id]??null;

    //             // $max_inv_qty = $q->where('export_master_id','<>',0)->max('inv_qty');

    //             if(collect($q)->where('export_master_id','>',0)->unique('export_master_id')->count() > 0 && count($q) > 1)
    //             {
    //                 // dd(collect($q)->where('export_master_id','>',0)->unique('export_master_id'));
    //                 $invoice = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->sortByDesc('inv_qty')->first() ?? null;
    //                 if($invoice)
    //                 {
    //                     $po_data->bl_expected_dt = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('bl_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('bl_expected_dt')->first()->bl_expected_dt ?? $invoice->bl_expected_dt;
    //                     // dd($po_data->bl_expected_dt);
    //                     $po_data->invoice_expected_dt = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('invoice_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('invoice_expected_dt')->first()->invoice_expected_dt ?? $invoice->invoice_expected_dt;
    //                     $po_data->selling_fob = $invoice->unit_price;
    //                     $po_data->po_qty = $q->where('export_master_id','>',0)->unique('export_master_id')->sum('inv_qty');
    //                     $po_data->expected_dt = $invoice->expected_dt;
    //                     $po_data->invoice_ex_fty = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('invoice_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('invoice_expected_dt')->first()->ex_factory_date ?? $invoice->ex_factory_date;
    //                     $po_data->bl_date = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('bl_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('bl_expected_dt')->first()->bl_date ?? $invoice->bl_date;
    //                     $po_data->rdt = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('bl_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('bl_expected_dt')->first()->rdt ?? $invoice->rdt;
    //                     $po_data->rim_value = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('bl_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('bl_expected_dt')->sum('rim_value') ?? $invoice->rim_value;
    //                 }
    //                 // dd($po_data);
    //                 $dad_invoice = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->where('dad_status',1)->count();
    //                 if($dad_invoice == count($q))
    //                 {
    //                     $po_data->status = 'Received';
    //                     $po_data->sorting_no = 4;
    //                     $po_data->bg = '#e5ffe5';
    //                 }else{
    //                     $po_data->status = 'Partial Received';
    //                     $po_data->sorting_no = 3;
    //                     $po_data->bg = '#fffde5';
    //                 }
    //                 $po_data->invoice_no = implode(', ',$q->pluck('invoice_no')->unique()->all());
    //             }else{
    //                 // dd(2);
    //                 $po_data->bl_expected_dt = $po->bl_expected_dt;
    //                 $po_data->invoice_expected_dt = $po->invoice_expected_dt;
    //                 $po_data->invoice_ex_fty = $po->ex_factory_date;
    //                 $po_data->bl_date = $po->bl_date;
    //                 $po_data->rdt = $po->rdt;
    //                 $po_data->rim_value = $po->rim_value;
    //                 $po_data->invoice_no = $po->invoice_no;
    //             }

    //             if($po_data->rdt)
    //             {
    //                 $po_data->status = 'Received';
    //                 $po_data->sorting_no = 4;
    //                 $po_data->bg = '#e5ffe5';
    //             }else{
    //                 $po_data->status = 'Receivable';
    //                 $po_data->sorting_no = 1;
    //                 $po_data->bg = '#fff';
    //             }

    //             if((float)$po_data->rim_value > 0){
    //                 $po_data->receivable_status = 'received';
    //             }else{
    //                 $po_data->receivable_status = 'not_receive';
    //             }
    //             if($po_data->rdt != null && $po_data->rdt != ''){
    //                 $receiveMon = $po_data->rdt;
    //             }else if($po_data->bl_expected_dt != null && $po_data->bl_expected_dt != ''){
    //                 $receiveMon = $po_data->bl_expected_dt;
    //             }else if($po_data->invoice_expected_dt != null && $po_data->invoice_expected_dt != ''){
    //                 $receiveMon = $po_data->invoice_expected_dt;
    //             }else{
    //                 $receiveMon = $po_data->expected_dt??$po_data->po_ex_fty;
    //             }
    //             $po_data->receive_month_sl = strtotime(date('Y-m', strtotime($receiveMon)));
    //             $po_data->receive_month = date('Y-M', strtotime($receiveMon));
    //             $po_data->value = number_format($po_data->selling_fob * $po_data->po_qty,2,'.',''); // export value
    //             $po_data->po_value = number_format($po_data->selling_fob * $po_data->qty,2,'.','');
    //             $po_data->table_sl = 1;
    //             $po_data->po_month_status = 'current'; // 0 current month
    //             if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) > strtotime(date('Y-m-d', strtotime($to_date)))){
    //                 $po_data->po_month_status = 'next';  // 2 next month
    //                 $po_data->table_sl = 3;
    //             }else if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) < strtotime(date('Y-m-d', strtotime($from_date)))){
    //                 $po_data->po_month_status = 'previous';  // 1 previous month
    //                 $po_data->table_sl = 2;
    //             }
    //             // $po_data->check_qty = ($po_data->po_qty > 0 && $po_data->po_month_status == 'current')?(int)$po_data->qty - (int)$po_data->po_qty:0;
    //             $po_data->check_qty = ($po_data->qty - $po_data->po_qty) > 0 && $po_data->po_qty > 0 ? ($po_data->qty - $po_data->po_qty) : 0;

    //             // $po_data->check_qty = ($po_data->po_qty > 0 && $po_data->po_month_status == 'current')?(int)$po_data->qty - (int)$po_data->po_qty:0;
    //             $po_data->short_qty = 0;
    //             $po_data->short_value = 0;
    //             $po_data->excess_qty = 0;
    //             $po_data->excess_value = 0;
    //             $po_data->ship_status = 'regular';
    //             $po_data->actual_po_qty = $po_data->qty;
    //             if($po_data->check_qty > 0){
    //                 $po_data->short_qty = $po_data->check_qty;
    //                 $po_data->short_value = number_format($po_data->short_qty*$po_data->selling_fob,2,'.','');
    //                 $po_data->table_sl = 0;
    //             }else{
    //                 $po_data->excess_qty = abs($po_data->check_qty);
    //                 $po_data->excess_value = number_format($po_data->excess_qty*$po_data->selling_fob,2,'.','');
    //                 $po_data->table_sl = 0;
    //             }

    //             $po_data->export_status = $q->where('export_master_id','<>',0)->unique('export_master_id')->count() > 0 ? 1 : 2;
    //             if($po_data->export_status == 1)
    //             {
    //                 if(empty($po_data->bl_expected_dt) && empty($po_data->invoice_expected_dt))
    //                 {
    //                     $po_data->export_status = 2;//Not Export
    //                 }else{
    //                     if((int)$po_data->qty - (int)$po_data->po_qty > 0)
    //                     {
    //                         $po_data->export_status = 3;//Short Qty
    //                         $po_data->short_qty = (int)$po_data->qty - (int)$po_data->po_qty;
    //                         $po_data->po_value = number_format($po_data->short_qty*$po_data->selling_fob,2,'.','');
    //                     }
    //                 }
    //             }
    //             $po_data->duration = $po_data->expected_dt < date('Y-m-d') ? round((strtotime(date('Y-m-d')) - strtotime($po_data->expected_dt)) / (60 * 60 * 24)) : 0;

    //             return $po_data;
    //         })->sortBy('sorting_no')->values();
    //         //  dd(collect($data['master_data'])->where('po_no','4500376096'));
    //         // dd($data['master_data']);
    //         // dd($data['master_data']->where('invoice_no','25HUB0024'));

    //         // dd(collect($data['master_data'])->where('po_no','300104717141'));
    //         // $data['po_ex_factory_data'] = collect($po_exfactory_data)->whereNotIn('po_id',collect($data['master_data'])->pluck('po_id')->all());

    //         $poQty= collect($data['master_data'])->sum('qty')??0;

    //         $exportQty= collect($data['master_data'])->sum('po_qty')??0;

    //         $noExportQty = collect($data['master_data'])->whereNull('invoice_ex_fty')->sum('qty')??0;

    //         $remainingPoData = collect($data['master_data'])->where('sample_courier_document','<>',1)->where('export_status',2)->where('qty','>',0)
    //         ->whereBetween('expected_dt',[$from_date,$to_date])->map(function($q){
    //             $q->short_qty = ($q->qty - $q->po_qty) > 0 && $q->po_qty > 0 ? ($q->qty - $q->po_qty) : 0;
    //             if($q->short_qty > 0)
    //             {
    //                 $q->po_value = number_format($q->short_qty*$q->selling_fob,2,'.','');
    //                 $q->qty = $q->short_qty;
    //                 $q->bg = '#fffacc';
    //             }

    //             if($q->export_status == 3 && $q->duration >= 15)
    //             {
    //                 return null;
    //             }
    //             return $q;
    //         })->filter()->values();

    //         $sampleCourierPoData = collect($data['master_data'])->where('sample_courier_document',1)->whereBetween('expected_dt',[$from_date,$to_date]);

    //         $remainingPoQty = $remainingPoData->sum('qty')??0;
    //         $remainingPoValue = $remainingPoData->sum('po_value')??0;

    //         $exportPo = collect($data['master_data'])->whereBetween('invoice_expected_dt', [$from_date,$to_date]);
    //         // dd(collect($exportPo)->sortBy('po_id')->pluck('po_id'));
    //         // dd(collect($data['master_data'])->whereIn('po_id', ["32377","31292","32256"]), $exportPo->whereIn('po_id', ["32377","31292","32256"]));
    //         $excessQty = $exportPo->where('check_qty', '<', 0)->sum('excess_qty');
    //         $shortQty = $exportPo->where('check_qty', '>', 0)->sum('short_qty');
    //         $shortValue = $exportPo->where('check_qty', '>', 0)->sum('short_value');
    //         $shortData = $exportPo->where('check_qty', '>', 0);
    //         $shortReplaceData = collect($shortData)->map(function($q){
    //             $q->qty = $q->short_qty;
    //             $q->ship_status = 'short';
    //             return $q;
    //         });
    //         // dd($data['master_data']);
    //         // po stage
    //         $poStageQty = ($shortQty + $remainingPoQty);
    //         $poStageValue = ($remainingPoValue + $shortValue);

    //         $poData = count($shortReplaceData) > 0
    //             ? array_merge($remainingPoData->toArray(), $shortReplaceData->toArray())
    //             : $remainingPoData->toArray();
    //         $poDataQty = collect($poData)->sum('qty')??0;

    //         $poDataValue = ($remainingPoValue+$shortValue)??0;
    //         $preMonPoData = collect($remainingPoData)->where('po_month_status', 'previous');
    //         $preMonGroupSummary = collect($preMonPoData)->groupBy('receivable_status', true)
    //             ->map(function($q, $sk){
    //                 $p = (object)[];
    //                 $p->data = collect($q)->sortBy('receive_month_sl')->groupBy('receive_month', true)
    //                     ->map(function($m, $mk)use($sk){
    //                         if(in_array($sk, ['received'])){
    //                             return [
    //                                 'month' => $mk,
    //                                 'amount' => round($m->unique('invoice_no')->sum('rim_value'),2)??0,
    //                             ];
    //                         }else{
    //                             return [
    //                                 'month' => $mk,
    //                                 'amount' => round($m->sum('po_value'), 2)??0,
    //                             ];
    //                         }
    //                     })->values();
    //                 $p->count = count($p->data)??1;
    //                 return $p;
    //             });

    //         $preMonthExportedQty = $preMonPoData->sum('qty');
    //         $nextMonPoData = collect($remainingPoData)->where('po_month_status', 'next');
    //         $nextMonGroupSummary = collect($nextMonPoData)->groupBy('receivable_status', true)
    //             ->map(function($q, $sk){
    //                 $p = (object)[];
    //                 $p->data = collect($q)->sortBy('receive_month_sl')->groupBy('receive_month', true)
    //                     ->map(function($m, $mk)use($sk){
    //                         if(in_array($sk, ['received'])){
    //                             return [
    //                                 'month' => $mk,
    //                                 'amount' => round($m->unique('invoice_no')->sum('rim_value'),2)??0,
    //                             ];
    //                         }else{
    //                             return [
    //                                 'month' => $mk,
    //                                 'amount' => round($m->sum('po_value'), 2)??0,
    //                             ];
    //                         }
    //                     })->values();
    //                 $p->count = count($p->data)+1??1;
    //                 return $p;
    //             });

    //         $nextMonthExportedQty = $nextMonPoData->sum('qty');
    //         $currentMonPoData = collect($remainingPoData)->where('po_month_status', 'current');

    //         $currentMonthExportedQty = $currentMonPoData->sum('qty');
    //         $currentMonthExportedValue = $currentMonPoData->sum('po_value');
    //         $shipmentOnTimeQty = $currentMonPoData->where("shipment_failed",false)->sum('qty');
    //         $shipmentOnTimeValue = $currentMonPoData->where("shipment_failed",false)->sum('po_value');
    //         $shipmentFailedQty = $currentMonPoData->where("shipment_failed",true)->sum('qty');
    //         $shipmentFailedValue = $currentMonPoData->where("shipment_failed",true)->sum('po_value');

    //         $exportQty = $exportPo->sum('po_qty');

    //         $exportValue = $exportPo->sum('value');
    //         // $invoiceS,tageQty = $exportQty - $excessQty;
    //         $invCurrentData = collect($exportPo)->whereNull('bl_expected_dt')->where('sample_courier_document','<>',1);

    //         // $invCurrentData = collect($exportPo)->whereNotBetween('bl_expected_dt', [$from_date,$to_date]);
    //         $noBlQty = $invCurrentData->sum('po_qty')??0;
    //         $noBlValue = $invCurrentData->sum('value')??0;
    //         $invoiceStageQty = $noBlQty - $excessQty;
    //         // bl
    //         $blPo = collect($data['master_data'])->whereBetween('bl_expected_dt', [$from_date,$to_date]);
            
    //         $blQty = $blPo->sum('po_qty');

    //         $blCurrentData = collect($blPo)->whereNull('rdt')->where('sample_courier_document','<>',1);
            
    //         // dd($blCurrentData->sortBy('po_id')->map(function($q){
    //         //     return $q->po_id.'_'.$q->bl_expected_dt.'_'.$q->po_qty;
    //         // })->all());
    //         // $blCurrentData = collect($blPo)->whereNotBetween('rdt', [$from_date,$to_date]);

    //         $blStageQty = $blCurrentData->sum('po_qty')??0;
    //         $blStageValue = $blCurrentData->sum('value')??0;
    //         // rdt
    //         $rdtPo = collect($blPo)->whereBetween('rdt', [$from_date,$to_date]);
    //         // dd($rdtPo);
    //         $rdtStageQty = $rdtPo->sum('po_qty');
    //         // $rdtStageValue = $rdtPo->sum('value');
    //         $rdtStageValue = $rdtPo->unique('invoice_no')->sum('rim_value');
    //         $rdtStageData = $rdtPo->unique('invoice_no');
    //         // dd($rdtStageValue);
    //         $rdtInvNo = $rdtPo->pluck('invoice_no')->unique();
    //         $groupReceiveData = collect($received_data)->groupBy('invoice_no')->map(function($q){
    //             return $q->first();
    //         });
    //         // $totalRimValue = $received_data->unique('invoice_no')->sum('rim_value');

    //         // $recRimValueCurrent = collect($received_data)->whereIn('invoice_no', $rdtInvNo)->unique('invoice_no')->sum('rim_value');
    //         // $curAdvRimData = collect($received_data)->where('bl_expected_dt', '>=', $from_date)->unique('invoice_no');
    //         // $recRimNotCurrentData = collect($received_data)->whereNotIn('invoice_no', $rdtInvNo)->unique('invoice_no');

    //         $totalRimValue = $groupReceiveData->sum('rim_value');
    //         // dd($totalRimValue);
    //         $recRimValueCurrent = collect($groupReceiveData)->whereIn('invoice_no', $rdtInvNo)->unique('invoice_no')->sum('rim_value');
    //         $curAdvRimData = collect($groupReceiveData)->where('bl_expected_dt', '>=', $from_date)->unique('invoice_no');
    //         $recRimNotCurrentData = collect($groupReceiveData)->whereNotIn('invoice_no', $rdtInvNo)->unique('invoice_no');
    //         $currentRimValue = $recRimNotCurrentData->whereBetween('bl_expected_dt', [$from_date,$to_date])->sum('rim_value')??0;
    //         $currentRimData = $recRimNotCurrentData->whereBetween('bl_expected_dt', [$from_date,$to_date]);
    //         $dueRimValue = $recRimNotCurrentData->where('bl_expected_dt', '<', $from_date)->unique('invoice_no')->sum('rim_value')??0;
    //         $dueRimData = $recRimNotCurrentData->where('bl_expected_dt', '<', $from_date)->unique('invoice_no');
    //         // $advanceRimValue = $recRimNotCurrentData->where('bl_expected_dt', '>', $to_date)->sum('rim_value')??0;
    //         $advanceRimValue = $totalRimValue - ($currentRimValue + $rdtStageValue+$dueRimValue);
    //         // dd($groupReceiveData, $advanceRimValue, $rdtStageData, $dueRimData);
    //         // dd($curAdvRimData->sum('rim_value'), $curAdvRimData);
    //         // $invoiceBlStageData = array_marge($invCurrentData->toArray(), $blCurrentData->toArray());
    //         if(count($invCurrentData) > 0){
    //             $invCurrentData = collect($invCurrentData)->map(function($q){
    //                 $q->stage_status = 'Invoice';
    //                 return $q;
    //             });

    //         }
    //         if(count($blCurrentData) > 0){
    //             $blCurrentData = collect($blCurrentData)->map(function($q){
    //                 $q->stage_status = 'BL';
    //                 return $q;
    //             });
    //         }
            
    //         // dd(count($blCurrentData));
    //         $invoiceBlStageData = count($blCurrentData) > 0
    //             ? array_merge($invCurrentData->toArray(), $blCurrentData->toArray())
    //             : $invCurrentData->toArray();
    //         // dd(collect($invoiceBlStageData)->where('invoice_no','CEIL-572-252620'));
    //         // dd(collect($invoiceBlStageData)->pluck('po_id'));
    //         // invoice wise group
    //         // $exportCurrExpectedData = $rdtPo->groupBy('invoice_no');
    //         $exportCurrExpectedData = collect($received_data)->groupBy('invoice_no');
    //         // dd($exportCurrExpectedData->sum('rim_value'), $received_data->unique('invoice_no')->sum('rim_value'));
    //         // dd($exportCurrExpectedData);
    //         $totalInvBlCount = count($invoiceBlStageData);
    //         $exportReceiveData = [];
    //         $exportSummary = [];
    //         $serial = 0;
    //         foreach ($exportCurrExpectedData as $key => $inv) {
    //             $poInformationData = collect($inv)->first();
    //             $poDetails = [];
    //             foreach ($inv as $invkey => $po) {
    //                 if(!is_array($po)){
    //                     $po = (array)$po;
    //                 }

    //                 $contract_no = isset($order_sales_contracts[$po['order_id']]) ? $order_sales_contracts[$po['order_id']][0]->lc_contract_no : null;
    //                 $file_id = isset($order_sales_contracts[$po['order_id']]) ? $order_sales_contracts[$po['order_id']][0]->file_id : null;
    //                 $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
    //                 $bank_id = isset($order_sales_contracts[$po['order_id']]) ? $order_sales_contracts[$po['order_id']][0]->bank_id : null;
    //                 $po['file_no'] = $file_id ? ($files[$file_id]->file_no ?? null) : null;
    //                 $po['bank'] = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : 'No Bank';
    //                 $po['unit'] = $units[$po['unit_id']] ?? null;
    //                 $po['contract_no'] = $contract_no;
    //                 $po['file_unit'] = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;

    //                 $po['selling_fob'] = $po['unit_price'] ?? $po['selling_fob'];
    //                 $po['qty'] = $po['po_qty']; // po qty
    //                 $po['po_qty'] = $po['inv_qty'] ?? 0; // export qty
    //                 $po['value'] = number_format($po['selling_fob'] * $po['po_qty'],2,'.',''); // export value
    //                 $po['po_value'] = number_format($po['selling_fob'] * $po['qty'],2,'.','');
    //                 $po['table_sl'] = 1;
    //                 $po['po_month_status'] = 'current'; // 0 current month
    //                 if($po['invoice_expected_dt'] != null && strtotime(date('Y-m-d', strtotime($po['invoice_expected_dt']))) > strtotime(date('Y-m-d', strtotime($to_date)))){
    //                     $po['po_month_status'] = 'next';  // 2 next month
    //                     $po['table_sl'] = 3;
    //                 }else if($po['invoice_expected_dt'] != null && strtotime(date('Y-m-d', strtotime($po['invoice_expected_dt']))) < strtotime(date('Y-m-d', strtotime($from_date)))){
    //                     $po['po_month_status'] = 'previous';  // 1 previous month
    //                     $po['table_sl'] = 2;
    //                 }
    //                 $po['actual_po_qty'] = $po['qty'];
    //                 $po['ship_mode'] = $getShipMode[$po['ship_mode_id']]??null;
    //                 $po['serial'] = $totalInvBlCount++;
    //                 $serial = $po['serial'];
    //                 $poDetails[] = $po;
    //             }

    //             $po_unit = collect($poDetails)->first()['unit'];
    //             $po_file_unit = collect($poDetails)->first()['file_unit'];
    //             $po_bank = collect($poDetails)->first()['bank'];
    //             $exportReceiveData[$key]['po_data'] = $poDetails;
    //             $exportReceiveData[$key]['bank'] = $po_bank;
    //             $exportReceiveData[$key]['unit'] = $po_unit;
    //             $exportReceiveData[$key]['qty'] = collect($poDetails)->sum('inv_qty')??0;
    //             $exportReceiveData[$key]['no_of_item'] = count($poDetails)??1;
    //             $exportReceiveData[$key]['value'] = $poInformationData->rim_value;
    //             $exportReceiveData[$key]['invoice_no'] = $poInformationData->invoice_no;
    //             // $exportReceiveData[$key]['qty'] = $po->total_invoice_qty??0;
    //             $exportSummary[] = [
    //                 'stage_status' => 'Received',
    //                 'value' => $poInformationData->rim_value,
    //                 'unit' => $po_unit,
    //                 'file_unit' => $po_file_unit,
    //                 'bank' => $po_bank,
    //                 'qty' => collect($poDetails)->sum('inv_qty')??0,
    //             ];
    //         }

    //         $serial = $bank_idsserial ?? $totalInvBlCount++;

    //         // dd($exportReceiveData);
    //         $totalValue = collect($data['master_data'])->sum('value')??0;
    //         $exportReceiveInvValue = collect($exportReceiveData)->sum('value')??0;
    //         $exportReceiveInvQty = collect($exportReceiveData)->sum('qty')??0;

    //         $totalOverDueValue = collect($erp_overdue_po)->unique('id')->where('b_id','<>',174)->sum('value')??0;//174=Jennyfer (JNF)
    //         $totalOverDueStatementRcvValue = collect($erp_overdue_po)->unique('id')->where('b_id','<>',174)->whereNotNull('statement_date')->sum('value')??0;//174=Jennyfer (JNF)
    //         $JNFOverDueValue = collect($erp_overdue_po)->unique('id')->where('b_id',174)->sum('value')??0;//174=Jennyfer (JNF)

    //         // dd($exportReceiveInvQty, $exportReceiveInvValue);
    //         // Summarize invoice, BL, and received data using helper function
    //         $invoiceBankSummary = $this->summarizeData($invCurrentData, 'file_unit', 'value');
    //         $blBankSummary = $this->summarizeData($blCurrentData, 'file_unit', 'value');
    //         $receivedBankSummary = $this->summarizeData($exportSummary, 'file_unit', 'value');
    //         $courierPoDataSummary = $this->summarizeData($sampleCourierPoData, 'unit', 'po_value');
    //         $courierOrderDataSummary = $this->summarizeData($courier_order_data, 'unit', 'po_value');

    //         // Aggregate unit and bank data in a concise manner
    //         // $this->populateUnitBankData($sampleCourierPoData);
    //         $unitBankData = array_merge(
    //             $this->populateUnitBankData($invoiceBankSummary, collect($invCurrentData)->pluck('file_unit')->unique(), collect($invCurrentData)->pluck('bank')->unique(), 'invoice')->toArray() ?? [],
    //             $this->populateUnitBankData($blBankSummary, collect($blCurrentData)->pluck('file_unit')->unique(), collect($blCurrentData)->pluck('bank')->unique(), 'bl')->toArray() ?? [],
    //             $this->populateUnitBankData($receivedBankSummary, collect($exportSummary)->pluck('file_unit')->unique(), collect($exportSummary)->pluck('bank')->unique(), 'received')->toArray() ?? [],
    //             $this->populateUnitBankData($courierPoDataSummary, collect($sampleCourierPoData)->pluck('unit')->unique(), collect($sampleCourierPoData)->pluck('bank')->unique(), 'sample_courier')->toArray() ?? [],
    //             $this->populateUnitBankData($courierOrderDataSummary, collect($courier_order_data)->pluck('unit')->unique(), collect($courier_order_data)->pluck('bank')->unique(), 'sample_courier')->toArray() ?? []
    //         );

    //         // Group and summarize final data for each unit
    //         $unitBankData = collect($unitBankData)->groupBy('unit', true)->map(function($unitData, $unitName) {
    //             $keySummary = collect($unitData)->groupBy('key', true)->map(function($unitBank) {
    //                     $stageData = collect($unitBank)->groupBy('stage', true)->map->sum('value');
    //                     return [
    //                         'unit' => $unitBank->first()['unit'],
    //                         'bank' => $unitBank->first()['bank'],
    //                         'data' => $stageData,
    //                         'total_value' => $stageData->sum() ?? 0
    //                     ];
    //                 })->values();
    //             $summary = (object)[
    //                 'name' => $unitName,
    //                 'data' => $keySummary,
    //                 'summary' => collect($unitData)->groupBy('stage', true)->map->sum('value'),
    //                 'total' => collect($keySummary)->sum('total_value') ?? 0,
    //                 'count' => collect($keySummary)->count() ?? 1,
    //                 'serial' => $unitName == 'MBM' ? 1 : ($unitName == 'CEIL' ? 2 : ($unitName == 'AQL' ? 3 : 4))
    //             ];

    //             return $summary;
    //         })->sortBy('serial');

    //         // total receivable summary month wise



    //         $allPOIds = collect($currentMonPoData)->pluck('po_id')
    //             ->merge(collect($invoiceBlStageData)->pluck('po_id'))
    //             ->merge(collect($received_data)->pluck('po_id'))
    //             ->all();

    //         $poExFtyData = collect($po_exfactory_data)->whereNotIn('po_id',$allPOIds)->groupBy('po_id')->map(function($q) use ($banks,$files,$order_sales_contracts,$units, $from_date, $to_date){
    //             $po = $q->first();
    //             $contract_no = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->lc_contract_no : null;
    //             $file_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->file_id : null;
    //             $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
    //             $bank_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->bank_id : null;
    //             $po_data = (Object)[];
    //             $po_data->po_id = $po->po_id;
    //             $po_data->unit_id = $po->unit_id;
    //             $po_data->po_ex_month = $po->po_ex_month;
    //             $po_data->month = date('M-y',strtotime($po_data->po_ex_month));
    //             $po_data->stl_id = $po->stl_id;
    //             $po_data->b_id = $po->b_id;
    //             $po_data->cnt_id = $po->cnt_id;
    //             $po_data->buyer = $po->buyer;
    //             $po_data->order_code = $po->order_code;
    //             $po_data->order_qty = $po->order_qty;
    //             $po_data->po_no = $po->po_no;
    //             $po_data->order_id = $po->order_id;
    //             $po_data->cnt_name = $po->cnt_name;
    //             $po_data->po_ex_fty = $po->po_ex_fty;
    //             $po_data->buyer_ageing = $po->buyer_ageing;

    //             $po_data->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
    //             $po_data->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : null;
    //             $po_data->unit = $units[$po_data->unit_id] ?? null;
    //             $po_data->contract_no = $contract_no;
    //             $po_data->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;

    //             $po_data->selling_fob = $po->unit_price ?? $po->selling_fob;
    //             $po_data->qty = $po->po_qty; // po qty
    //             $po_data->po_qty = $po->export_master_id != 0 ? $po->inv_qty : 0; // export qty
    //             $po_data->expected_dt = $po->expected_dt;
    //             $po_data->export_status = $q->where('export_master_id','<>',0)->count() > 0 ? 1 : 2;

    //             $po_data->invoice_value = $po->invoice_value;
    //             if(collect($q)->where('export_master_id','>',0)->count() > 0 && count($q) > 1)
    //             {
    //                 $invoice = collect($q)->where('export_master_id','>',0)->sortByDesc('inv_qty')->first() ?? null;
    //                 if($invoice)
    //                 {
    //                     $po_data->bl_expected_dt = collect($q)->whereBetween('bl_expected_dt',[$from_date,$to_date])->first()->bl_expected_dt ?? $invoice->bl_expected_dt;
    //                     $po_data->invoice_expected_dt = collect($q)->whereBetween('invoice_expected_dt',[$from_date,$to_date])->first()->invoice_expected_dt ?? $invoice->invoice_expected_dt;
    //                     $po_data->selling_fob = $invoice->unit_price;
    //                     $po_data->po_qty = $q->sum('inv_qty');
    //                     $po_data->expected_dt = $invoice->expected_dt;
    //                     $po_data->invoice_ex_fty = collect($q)->whereBetween('invoice_expected_dt',[$from_date,$to_date])->first()->ex_factory_date ?? $invoice->ex_factory_date;
    //                     $po_data->bl_date = collect($q)->whereBetween('bl_expected_dt',[$from_date,$to_date])->first()->bl_date ?? $invoice->bl_date;
    //                     $po_data->rdt = collect($q)->whereBetween('bl_expected_dt',[$from_date,$to_date])->first()->rdt ?? $invoice->rdt;
    //                     $po_data->rim_value = collect($q)->whereBetween('bl_expected_dt',[$from_date,$to_date])->first()->rim_value ?? $invoice->rim_value;
    //                 }
    //                 $dad_invoice = collect($q)->where('dad_status',1)->count();
    //                 if($dad_invoice == count($q))
    //                 {
    //                     $po_data->status = 'Received';
    //                     $po_data->sorting_no = 4;
    //                     $po_data->bg = '#e5ffe5';
    //                 }else{
    //                     $po_data->status = 'Partial Received';
    //                     $po_data->sorting_no = 3;
    //                     $po_data->bg = '#fffde5';
    //                 }
    //                 $po_data->invoice_no = implode(', ',$q->pluck('invoice_no')->all());
    //             }else{
    //                 $po_data->bl_expected_dt = $po->bl_expected_dt;
    //                 $po_data->invoice_expected_dt = $po->invoice_expected_dt;
    //                 $po_data->invoice_ex_fty = $po->ex_factory_date;
    //                 $po_data->bl_date = $po->bl_date;
    //                 $po_data->rdt = $po->rdt;
    //                 $po_data->rim_value = $po->rim_value;
    //                 $po_data->invoice_no = $po->invoice_no;
    //             }

    //             if($po_data->rdt)
    //             {
    //                 $po_data->status = 'Received';
    //                 $po_data->sorting_no = 4;
    //                 $po_data->bg = '#e5ffe5';
    //             }else{
    //                 $po_data->status = 'Receivable';
    //                 $po_data->sorting_no = 1;
    //                 $po_data->bg = '#fff';
    //             }

    //             if((float)$po_data->rim_value > 0){
    //                 $po_data->receivable_status = 'received';
    //             }else{
    //                 $po_data->receivable_status = 'not_receive';
    //             }
    //             if($po_data->rdt != null && $po_data->rdt != ''){
    //                 $receiveMon = $po_data->rdt;
    //             }else if($po_data->bl_expected_dt != null && $po_data->bl_expected_dt != ''){
    //                 $receiveMon = $po_data->bl_expected_dt;
    //             }else if($po_data->invoice_expected_dt != null && $po_data->invoice_expected_dt != ''){
    //                 $receiveMon = $po_data->invoice_expected_dt;
    //             }else{
    //                 $receiveMon = $po_data->expected_dt??$po_data->po_ex_fty;
    //             }
    //             $po_data->receive_month_sl = strtotime(date('Y-m', strtotime($receiveMon)));
    //             $po_data->receive_month = date('Y-M', strtotime($receiveMon));
    //             $po_data->value = number_format($po_data->selling_fob * $po_data->po_qty,2,'.',''); // export value
    //             $po_data->po_value = number_format($po_data->selling_fob * $po_data->qty,2,'.','');
    //             $po_data->table_sl = 1;
    //             $po_data->po_month_status = 'current'; // 0 current month
    //             if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) > strtotime(date('Y-m-d', strtotime($to_date)))){
    //                 $po_data->po_month_status = 'next';  // 2 next month
    //                 $po_data->table_sl = 3;
    //             }else if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) < strtotime(date('Y-m-d', strtotime($from_date)))){
    //                 $po_data->po_month_status = 'previous';  // 1 previous month
    //                 $po_data->table_sl = 2;
    //             }
    //             $po_data->check_qty = ($po_data->po_qty > 0 && $po_data->po_month_status == 'current')?(int)$po_data->qty - (int)$po_data->po_qty:0;
    //             $po_data->short_qty = 0;
    //             $po_data->short_value = 0;
    //             $po_data->excess_qty = 0;
    //             $po_data->excess_value = 0;
    //             $po_data->ship_status = 'regular';
    //             $po_data->actual_po_qty = $po_data->qty;
    //             if($po_data->check_qty > 0){
    //                 $po_data->short_qty = $po_data->check_qty;
    //                 $po_data->short_value = number_format($po_data->short_qty*$po_data->selling_fob,2,'.','');
    //                 $po_data->table_sl = 0;
    //             }else{
    //                 $po_data->excess_qty = abs($po_data->check_qty);
    //                 $po_data->excess_value = number_format($po_data->excess_qty*$po_data->selling_fob,2,'.','');
    //                 $po_data->table_sl = 0;
    //             }
    //             return $po_data;
    //         })->sortBy('sorting_no')->values();

    //         $receivableSummary = array_merge(
    //             $this->summaryExfactoryData($order_data, 'actual_po_qty', 'po_value')->toArray() ?? [],
    //             $this->summaryExfactoryData(collect($currentMonPoData)->unique('po_id'), 'actual_po_qty', 'po_value')->toArray() ?? [],
    //             $this->summaryExfactoryData(collect($invoiceBlStageData)->unique('po_id'), 'po_qty', 'po_value')->toArray() ?? [],
    //             $this->summaryExfactoryData(collect($received_data), 'inv_qty', 'inv_value')->toArray() ?? []
    //         );

    //         // dd(collect($data['po_ex_factory_data'])->sortBy('po_id')->pluck('actual_po_qty','po_no')->all());
    //         // dd(collect($receivableSummary)->sortBy('month')->all());
    //         $monthWisePoExFtyData = collect($poExFtyData)->groupBy('month');
    //         $receivableExFactoryData = collect($receivableSummary)->groupBy('month')->map(function ($monthData) use ($monthWisePoExFtyData){
    //             $month = $monthData->first()->month;
    //             $poExFtyData = $monthWisePoExFtyData[$month] ?? [];

    //             return [
    //                 'month' => $month,
    //                 'total' => $monthData->sum('total'),   // Sum of all totals for the month
    //                 'qty' => $monthData->sum('qty'),       // Sum of all quantities for the month
    //                 'value' => number_format($monthData->sum('value'),2,'.',''),   // Sum of all values for the month
    //                 'out_qty' => collect($poExFtyData)->sum('qty'),
    //                 'out_value' => number_format(collect($poExFtyData)->sum('po_value'),2,'.',''),
    //                 'units' => $monthData->pluck('units')->flatten(1)->groupBy('unit')->map(function ($unitData) use ($poExFtyData){
    //                     $unit = $unitData->first()->unit;
    //                     $unitOutData = collect($poExFtyData)->where('unit',$unit);
    //                     return [
    //                         'unit' => $unit,
    //                         'total' => $unitData->sum('total'),  // Sum of totals per unit
    //                         'qty' => $unitData->sum('qty'),      // Sum of quantities per unit
    //                         'value' => number_format($unitData->sum('value'),2,'.',''),  // Sum of values per unit
    //                         'out_qty' => collect($unitOutData)->sum('qty'),
    //                         'out_value' => number_format(collect($unitOutData)->sum('po_value'),2,'.',''),
    //                         'buyers' => $unitData->pluck('buyers')->flatten(1)->groupBy('buyer')->map(function ($buyerData) use ($unitOutData){
    //                             $buyer = $buyerData->first()->buyer;
    //                             return [
    //                                 'buyer' => $buyer,
    //                                 'qty' => $buyerData->sum('qty'),  // Sum of quantities per buyer
    //                                 'out_qty' => collect($unitOutData)->where('buyer',$buyer)->sum('qty')
    //                             ];
    //                         })
    //                     ];
    //                 })->keyBy('unit')
    //             ];
    //         })->sortBy('month')->keyBy('month');

    //         // dd($receivableExFactoryData);
    //         //         $receivableExFactoryData = collect($receivableSummary)->sortBy('year_month')->groupBy('year_month', true)
    //         //             ->map(function($q, $ym){
    //         //                 return [
    //         //                     'year_month' => date('Y-M', strtotime($ym)),
    //         //                     'qty' => $q->sum('qty'),
    //         //                     'value' => $q->sum('value'),
    //         //                 ];
    //         //             });
    //         $receivableExFactoryQty = collect($receivableExFactoryData)->sum('qty');
    //         $receivableExFactoryValue = collect($receivableExFactoryData)->sum('value');
    //         // dd($receivableExFactoryData);

    //         $data['receivable_exfactory_summary'] = [
    //             'data' => $receivableExFactoryData,
    //             'qty' => $receivableExFactoryQty,
    //             'value' => $receivableExFactoryValue,
    //         ];
    //         $data['po_stage_bank'] = $unitBankData;
    //         $totalOrderQty = collect($order_data)->sum('order_qty')??0;
    //         $totalOrderValue = collect($order_data)->sum('value')??0;
    //         $totalOrderChangedQty = collect($order_data)->sum('changed_qty')??0;
    //         $totalOrderChangedValue = collect($order_data)->sum('changed_value')??0;

    //         $data['unit_bank_summary'] = [
    //             'invoice' => $invoiceBankSummary,
    //             'bl' => $blBankSummary,
    //             'po_received' => $receivedBankSummary,
    //             // 'po' => $poBankSummary,
    //         ];
    //         // dd($order_data);
    //         $data['po_confirm_data']['order'] = [
    //             'data' => collect($order_data),
    //             'total_qty' => $totalOrderQty,
    //             'total_value' => round($totalOrderValue),
    //             'extend_status' => false
    //         ];
    //         $data['po_confirm_data']['PO'] = [
    //             'data' => collect($currentMonPoData)->sortBy('table_sl'),
    //             'total_qty' => $currentMonthExportedQty,
    //             'total_value' => round($currentMonthExportedValue),
    //             'total_short_qty' => collect($currentMonPoData)->sum('short_qty'),
    //             'total_short_value' => round(collect($currentMonPoData)->where('short_qty','>',0)->sum('po_value')),
    //             'toatl_not_shipped_qty' => $currentMonthExportedQty - collect($currentMonPoData)->sum('short_qty'),
    //             'toatl_not_shipped_value' => round(collect($currentMonPoData)->where('short_qty','<=',0)->sum('po_value')),
    //             'extend_status' => false
    //         ];

    //         // dd($currentMonPoData->sum('actual_po_qty'),$currentMonthExportedQty);
    //         // $data['po_confirm_data']['Confirm'] = [
    //         //     'data' => collect($exportPo)->sortBy('invoice_no'),
    //         //     'total_qty' => $exportQty,
    //         //     'total_value' => $exportValue,
    //         // ];
    //         // dd($order_data, $currentMonPoData, $invoiceBlStageData, $exportReceiveData);
    //         // dd($currentMonPoData);

    //         $data['details_data'] = [
    //             // 'total_value' => round($totalValue),
    //             // 'total_rim_received_value' => round($totalRimValue, 2),
    //             // 'total_qty' => round($poQty),
    //             'po_short_data' => $shortData,
    //             'order_stage_changed_data' => collect($order_data)->where('changed_qty','>',0)->all(),
    //             'order_stage_data' => collect($order_data)->groupBy('po_ex_month')->map(function($m,$key){
    //                 $month = (Object)[];
    //                 $month->month =  date('M-y',strtotime($key));
    //                 $month->units = collect($m)->groupBy('unit')->map(function($u,$ukey){
    //                     $unit = (Object)[];
    //                     $unit->unit = $ukey;
    //                     $unit->unit_id = collect($u)->first()->unit_id;
    //                     $unit->orders  = $u;
    //                     $unit->buyers    = collect($u)->groupBy('buyer')->map(function($b,$bkey){
    //                         return (Object)['buyer' => $bkey,'qty' => collect($b)->sum('order_qty')];
    //                     })->values()->sortBy('qty');
    //                     $unit->total    = collect($u)->count();
    //                     $unit->qty    = collect($u)->sum('order_qty');
    //                     $unit->value  = number_format(collect($u)->sum('value'),2,'.','');
    //                     return $unit;
    //                 })->values()->sortBy('unit_id');
    //                 $month->total    = collect($month->units)->sum('total');
    //                 $month->qty    = collect($month->units)->sum('qty');
    //                 $month->value  = number_format(collect($month->units)->sum('value'),2,'.','');
    //                 return $month;
    //             })->values(),
    //             // 'order_stage_data' => collect($order_data)->groupBy('unit')->map(function($q,$key){
    //             //     $unit = (Object)[];
    //             //     $unit->unit = $key;
    //             //     $unit->unit_id = collect($q)->first()->unit_id;
    //             //     $unit->buyers = collect($q)->groupBy('buyer')->map(function($b,$bkey){
    //             //         $buyer = (Object)[];
    //             //         $buyer->buyer  = $bkey;
    //             //         $buyer->buyer_id  = collect($b)->first()->b_id;
    //             //         $buyer->orders = $b;
    //             //         $buyer->month_qty = implode(', ',collect($b)->groupBy('po_ex_month')->map(function($m,$moyr){
    //             //             return date('M-y',strtotime($moyr)).' - '.$m->sum('order_qty');
    //             //         })->values()->all());
    //             //         $buyer->total    = collect($b)->count();
    //             //         $buyer->qty    = collect($b)->sum('order_qty');
    //             //         $buyer->value  = number_format(collect($b)->sum('value'),2,'.','');
    //             //         return $buyer;
    //             //     })->values()->keyBy('buyer_id');
    //             //     $unit->total    = collect($unit->buyers)->sum('total');
    //             //     $unit->qty    = collect($unit->buyers)->sum('qty');
    //             //     $unit->value  = number_format(collect($unit->buyers)->sum('value'),2,'.','');
    //             //     return $unit;
    //             // })->values()->keyBy('unit_id'),
    //             'po_stage_changed_data' => collect($currentMonPoData)->where('changed_qty','>',0)->all(),
    //             'po_stage_current_data' => collect($currentMonPoData)->groupBy('po_ex_month')->map(function($m,$key){
    //                 $month = (Object)[];
    //                 $month->month =  date('M-y',strtotime($key));
    //                 $month->units = collect($m)->groupBy('unit')->map(function($u,$ukey){
    //                     $unit = (Object)[];
    //                     $unit->unit = $ukey;
    //                     $unit->unit_id = collect($u)->first()->unit_id;
    //                     $unit->pos  = $u;
    //                     $unit->buyers    = collect($u)->groupBy('buyer')->map(function($b,$bkey){
    //                         return (Object)['buyer' => $bkey,'qty' => collect($b)->sum('qty')];
    //                     })->values()->sortBy('qty');
    //                     $unit->total    = collect($u)->count();
    //                     $unit->qty    = collect($u)->sum('qty');
    //                     $unit->value  = number_format(collect($u)->sum('po_value'),2,'.','');
    //                     return $unit;
    //                 })->values()->sortBy('unit_id');
    //                 $month->total    = collect($month->units)->sum('total');
    //                 $month->qty    = collect($month->units)->sum('qty');
    //                 $month->value  = number_format(collect($month->units)->sum('value'),2,'.','');
    //                 return $month;
    //             })->values(),
    //             // 'po_stage_current_data' => collect($currentMonPoData)->groupBy('unit')->map(function($q,$key){
    //             //     $unit = (Object)[];
    //             //     $unit->unit = $key;
    //             //     $unit->unit_id = collect($q)->first()->unit_id;
    //             //     $unit->buyers = collect($q)->groupBy('buyer')->map(function($b,$bkey){
    //             //         $buyer = (Object)[];
    //             //         $buyer->buyer  = $bkey;
    //             //         $buyer->buyer_id  = collect($b)->first()->b_id;
    //             //         $buyer->pos = $b;
    //             //         $buyer->month_qty = implode(', ',collect($b)->groupBy('po_ex_month')->map(function($m,$moyr){
    //             //             return date('M-y',strtotime($moyr)).' - '.$m->sum('qty');
    //             //         })->values()->all());
    //             //         $buyer->total    = collect($b)->count();
    //             //         $buyer->qty    = collect($b)->sum('qty');
    //             //         $buyer->value  = number_format(collect($b)->sum('po_value'),2,'.','');
    //             //         return $buyer;
    //             //     })->values()->keyBy('buyer_id');
    //             //     $unit->total    = collect($unit->buyers)->sum('total');
    //             //     $unit->qty    = collect($unit->buyers)->sum('qty');
    //             //     $unit->value  = number_format(collect($unit->buyers)->sum('value'),2,'.','');
    //             //     return $unit;
    //             // })->values()->keyBy('unit_id'),
    //             'po_stage_previous_data' => $preMonPoData,
    //             'po_stage_previous_summary' => $preMonGroupSummary,
    //             'po_stage_next_data' => $nextMonPoData,
    //             'po_stage_next_summary' => $nextMonGroupSummary,
    //             'invoice_stage_data' => $invCurrentData,
    //             'bl_stage_data' => $blCurrentData,
    //             'received_stage_data' => $rdtPo,
    //             'invoice_bl_stage_data' => $invoiceBlStageData,
    //             'received_rim_stage_data' => $exportReceiveData,
    //             'sample_courier_po_stage_data' => count($sampleCourierPoData) > 0 ? $sampleCourierPoData->map(function($q) use (&$serial){
    //                 $q->serial = $serial++;
    //                 return $q;
    //             }) : [],
    //             'sample_courier_order_stage_data' => count($courier_order_data) > 0 ? $courier_order_data->map(function($q) use (&$serial){

    //                 $q->serial = $serial++;
    //                 return $q;
    //             }) : [],
    //             'overdue_data' => $overDueData,
    //         ];
    //         $data['summary'] = [
    //             'total_value' => round($totalValue),
    //             'total_rim_received_value' => round($totalRimValue),
    //             'total_qty' => round($poQty),
    //             'order_stage_qty' => round($totalOrderQty),
    //             'order_stage_value' => round($totalOrderValue),
    //             'order_stage_changed_qty' => round($totalOrderChangedQty),
    //             'order_stage_changed_value' => round($totalOrderChangedValue),
    //             'po_stage_changed_qty' => round(collect($currentMonPoData)->where('changed_qty','>',0)->sum('changed_qty')),
    //             'po_stage_changed_value' => round(collect($currentMonPoData)->where('changed_qty','>',0)->sum('changed_value')),
    //             'po_stage_qty' => round($poStageQty),
    //             'po_stage_short_qty' => round($shortQty),
    //             'po_stage_current_qty' => round($currentMonthExportedQty),
    //             'po_stage_current_value' => round($currentMonthExportedValue),
    //             'shipmentOnTimeQty' => round($shipmentOnTimeQty),
    //             'shipmentOnTimeValue' => round($shipmentOnTimeValue),
    //             'shipmentFailedQty' => round($shipmentFailedQty),
    //             'shipmentFailedValue' => round($shipmentFailedValue),
    //             'po_stage_previous_qty' => round($preMonthExportedQty),
    //             'po_stage_next_qty' => round($nextMonthExportedQty),
    //             'po_stage_short_value' => round($shortValue),
    //             'po_stage_value' => round($poStageValue),
    //             'po_stage_percent' => ($poStageQty > 0 && $poQty > 0)?round(($poStageQty/$poQty)*100, 2):0,
    //             'invoice_stage_qty' => round($noBlQty),
    //             'invoice_stage_without_excess_qty' => round($invoiceStageQty),
    //             'invoice_stage_excess_qty' => round($excessQty),
    //             'invoice_stage_value' => round($noBlValue),
    //             'invoice_stage_percent' => ($invoiceStageQty > 0 && $poQty > 0)?round(($invoiceStageQty/$poQty)*100, 2):0,
    //             'bl_stage_qty' => round($blStageQty),
    //             'bl_stage_value' => round($blStageValue),
    //             'bl_stage_percent' => ($blStageQty > 0 && $poQty > 0)?round(($blStageQty/$poQty)*100, 2):0,
    //             'received_stage_qty' => round($rdtStageQty),
    //             'received_stage_value' => round($rdtStageValue),
    //             'received_stage_percent' => ($rdtStageQty > 0 && $poQty > 0)?round(($rdtStageQty/$poQty)*100, 2):0,
    //             'courier_stage_po_qty' => $sampleCourierPoData->sum('qty') ?? 0,
    //             'courier_stage_po_value' => $sampleCourierPoData->sum('po_value') ?? 0,
    //             'courier_stage_order_qty' => $courier_order_data->sum('order_qty') ?? 0,
    //             'courier_stage_order_value' => $courier_order_data->sum('po_value') ?? 0,
    //             'invoice_bl_qty' => round(collect($invoiceBlStageData)->sum('po_qty')??0),
    //             'invoice_bl_value' => round(collect($invoiceBlStageData)->sum('value')??0),
    //             'export_receive_value' => round($exportReceiveInvValue),
    //             'export_receive_qty' => round($exportReceiveInvQty),
    //             'overdue_value' => round($totalOverDueValue),
    //             'overdue_statement_rcv_value' => round($totalOverDueStatementRcvValue),
    //             'jnf_overdue_value' => round($JNFOverDueValue),

    //             'current_rim_value' => round($currentRimValue),
    //             'due_rim_value' => round($dueRimValue),
    //             'advance_rim_value' => round($advanceRimValue),
    //         ];
    //         // dd($data['details_data']);
    //         $data['total_qty']   = collect($data['master_data'])->sum('po_qty');
    //         $data['total_value'] = number_format(collect($data['master_data'])->sum('value'),2,'.','');
    //         /*$poExpDataQty = collect($po_exfactory_data)->sum('po_qty');
    //         $poExpDataValue = collect($po_exfactory_data)->sum('value');
    //         $expecteData = collect($data['master_data'])->groupBy('po_ex_month')
    //             ->map(function($q){
    //                 return [
    //                     'qty' => $q->sum('po_qty'),
    //                     'value' => $q->sum('value'),
    //                 ];
    //             });*/

    //         /*$orderExFactory = DB::table('mr_order_entry as o')
    //             ->leftJoin('mr_order_bom_other_costing as boc', 'o.order_id', 'boc.mr_order_entry_order_id')
    //             ->whereBetween('o.order_delivery_date', [$from_date, $to_date])
    //             ->whereIn('o.order_type', [1,3])
    //             ->when($unit_id != '',function($q) use ($unit_id){
    //                 $q->where('o.unit_id',$unit_id);
    //             })
    //             ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
    //                 $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
    //             })
    //             ->selectRaw("SUM(o.order_qty) as qty, SUM(o.order_qty * boc.agent_fob) as value")
    //             ->first();*/
    //         // dd($orderExFactory);
    //         $data['run_time']   = date('d-M-Y h:i A');
    //         $data['from_date'] = $from_date;
    //         $data['to_date'] = $to_date;
    //         // if(!MonthlyReceivableHistory::where([
    //         //     'snap_date'=>date('Y-m-d'),
    //         //     'month' => date('M',strtotime($from_date)),
    //         //     'year' => date('Y',strtotime($from_date))
    //         //     ])->exists())
    //         // {
    //         //     $result = MonthlyReceivableHistory::create([
    //         //         'snap_date' => date('Y-m-d'),
    //         //         'from_date' => $from_date,
    //         //         'to_date'   => $to_date,
    //         //         'month' => date('M',strtotime($from_date)),
    //         //         'year' => date('Y',strtotime($from_date)),
    //         //         'history'   => $data
    //         //     ]);
    //         //     if(!$result)
    //         //     {
    //         //         DB::table('error')->insert(['msg' => 'Failed to take snapshot of monthly receivable report']);
    //         //     }
    //         // }
    //     } catch (\Exception $th) {
    //         dd($th->getMessage());
    //     }
    //     return $data;
    // }

    private function carry_forwarded_data($threeMonthAgoStartDate,$current_date,$unit_id,$buyer_ids)
    {
        $po_receivable_carry_forwarded_expected_date_expr = "
                DATE_ADD(
                    COALESCE(e.ex_factory_date, x.ref_ex_fty, x.po_ex_fty),
                    INTERVAL (
                        10 + COALESCE(
                            CASE 
                                WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                                WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                                WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                            END,
                            ba.ageing,
                            mb.ageing,
                            0
                        )
                    ) DAY
                )
            ";

        $po_receivable_carry_forwarded = collect(DB::table('mr_purchase_order as x')
                ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
                ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
                    e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
                    e.ex_factory_date,epo.inv_qty,epo.unit_price,x.sample_courier_document,e.is_hub,epo.hub_export_master_id,
                    DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,
                    (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,'no' as failed_status,
                    (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                    WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                    WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                    WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                    WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                    WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                    WHEN mb.b_shortname = 'Next' THEN 'NXT'
                    WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                    WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                    ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                    REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
                    COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_expected_dt,
                    DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_invoice_expected_dt,
                    DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (DATEDIFF(CURDATE(),COALESCE(x.ref_ex_fty,x.po_ex_fty)) + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_ADD(e.ex_factory_date, INTERVAL (DATEDIFF(CURDATE(),e.ex_factory_date) + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
                    null as bl_expected_dt,'yes' as carry_status
                    ")
                    ->when($unit_id != '',function($q) use ($unit_id){
                        $q->where('o.unit_id',$unit_id);
                    })
                    ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
                        $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
                    })
                    ->whereIn('o.order_type', [1,5,7,9,10])
                    ->where([['x.is_closed','<>',1],['x.close_type','<>',1]])
                    ->whereNotNull('e.ex_factory_date')
                    ->whereNull('e.bl_date')
                    // ->where('e.dad_status',2)
                    ->whereRaw("$po_receivable_carry_forwarded_expected_date_expr >= ? AND $po_receivable_carry_forwarded_expected_date_expr < ?",[$threeMonthAgoStartDate,$current_date])
                ->orderBy('x.po_ex_fty','asc')
                ->get())->where("is_hub",'<>',1)->values();

        $invoice_bl_carry_forwarded_expected_date_exp = "DATE_ADD(e.bl_date, INTERVAL COALESCE((CASE
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) DAY)";
        $invoice_bl_carry_forwarded = collect(DB::table('mr_purchase_order as x')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                ->join('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                // ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
                ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
                    e.dad_status,e.invoice_no,epo.value,e.bl_date,null as rdt, null as rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
                    e.ex_factory_date,epo.inv_qty,epo.unit_price,e.is_hub,epo.hub_export_master_id,
                    DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,x.sample_courier_document,
                    (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,'no' as failed_status,
                    (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                    WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                    WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                    WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                    WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                    WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                    WHEN mb.b_shortname = 'Next' THEN 'NXT'
                    WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                    WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                    ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                    REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
                    COALESCE((CASE 
                    WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_expected_dt,
                    DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
                    WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_invoice_expected_dt,
                    DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_bl_expected_dt,
                    GREATEST(DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),CURDATE()) as expected_dt,
                    GREATEST(DATE_ADD(e.ex_factory_date, INTERVAL (COALESCE((CASE 
                    WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),CURDATE()) as invoice_expected_dt,
                    GREATEST(DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),CURDATE()) as bl_expected_dt,'yes' as carry_status
                ")
                    ->when($unit_id != '',function($q) use ($unit_id){
                        $q->where('o.unit_id',$unit_id);
                    })
                    ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
                        $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
                    })
                    ->whereIn('o.order_type', [1,5,7,9,10])
                    ->whereNotNull('e.bl_date')
                    ->whereIn('e.lc_type',[1,2])
                    ->where('e.dad_status',2)
                    ->whereRaw("$invoice_bl_carry_forwarded_expected_date_exp >= ? AND $invoice_bl_carry_forwarded_expected_date_exp < ?",[$threeMonthAgoStartDate,$current_date])
                    ->whereRaw("DATE_FORMAT(DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY),'%Y-%b') <> ?",[date('Y-M')])
                    ->orderBy('x.po_ex_fty','asc')
                    ->get())->where("is_hub",'<>',1)->values();
        // dd($invoice_bl_carry_forwarded);
        $carry_data = collect($po_receivable_carry_forwarded)->merge($invoice_bl_carry_forwarded);
        // dd($carry_data);
        return $carry_data;
    }

    public function summaryExfactoryData($data, $qty_column, $value_column)
    {
        // return collect($data)->groupBy('po_ex_month', true)
        //     ->map(function($q, $ym)use($qty_column, $value_column){
        //         return (object)[
        //             'year_month' => date('Y-m-d', strtotime($ym.'-01')),
        //             'qty' => $q->sum($qty_column)??0,
        //             'value' => $q->sum($value_column)
        //         ];
        //     })->values();

        return collect($data)->groupBy('po_ex_month')->map(function($m,$key) use($qty_column, $value_column) {
                $month = (Object)[];
                $month->month =  date('M-y',strtotime($key));
                $month->units = collect($m)->groupBy('unit')->map(function($u,$ukey) use($qty_column, $value_column) {
                    $unit = (Object)[];
                    $unit->unit = $ukey;
                    $unit->unit_id = collect($u)->first()->unit_id;
                    // $unit->orders  = $u;
                    $unit->buyers    = collect($u)->groupBy('buyer')->map(function($b,$bkey) use($qty_column, $value_column){
                        return (Object)['buyer' => $bkey,'qty' => collect($b)->sum($qty_column)];
                    })->values()->sortBy('qty');
                    $unit->total    = collect($u)->count();
                    $unit->qty    = collect($u)->sum($qty_column);
                    $unit->value  = number_format(collect($u)->sum($value_column),2,'.','');
                    return $unit;
                })->values()->sortBy('unit_id');
                $month->total    = collect($month->units)->sum('total');
                $month->qty    = collect($month->units)->sum('qty');
                $month->value  = number_format(collect($month->units)->sum('value'),2,'.','');
                return $month;
            })->values();
    }

    public function summarizeData($data, $groupByField, $sumField) {
        return collect($data)->groupBy($groupByField, true)->map(function($group) use ($sumField) {
            return (object)[
                'data' => collect($group)->groupBy('bank', true)->map(function($bankGroup, $bank) use ($sumField) {
                    return [
                        'bank' => $bank ?? 'No Bank',
                        'value' => $bankGroup->sum($sumField) ?? 0
                    ];
                }),
                'total' => $group->sum($sumField)
            ];
        });
    }


    public function populateUnitBankData($unitData, $units, $banks, $stage) {
        return collect($units)->flatMap(function($unit) use ($unitData, $banks, $stage) {
            return collect($banks)->map(function($bank) use ($unitData, $unit, $stage) {
                $unitSummary = $unitData[$unit] ?? null;
                if ($unitSummary && isset($unitSummary->data[$bank])) {
                    return [
                        'stage' => $stage,
                        'unit' => $unit,
                        'bank' => $bank ?? 'No Bank',
                        'value' => $unitSummary->data[$bank]['value'],
                        'key' => $unit . '-' . $bank
                    ];
                }
            })->filter();
        })->values();
    }

    public function receivable_vs_shipped_report($input)
    {
        $unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        $buyer_ids = isset($input['buyers']) ? $input['buyers'] : [];
        $from_date = isset($input['from_date']) ? $input['from_date'] : date('Y-m-01');
        $to_date = isset($input['to_date']) ? $input['to_date'] : date('Y-m-t');
        $date_type = isset($input['date_type']) ? $input['date_type'] : 1;
        $master_data = DB::table('mr_purchase_order as x')
        ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
        // ->leftJoin('hr_unit as hu','o.unit_id','hu.hr_unit_id')
        ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
        ->leftJoin('mbmcomm.export_child_po_info as epo', 'x.po_id','epo.mr_purchase_order_id')
        ->leftJoin('mbmcomm.export_master as e', 'epo.export_master_id','e.id')
        ->leftJoin('cm_file as file', 'e.file_id', '=', 'file.id')
        ->leftJoin('hr_unit as hu', 'file.hr_unit', '=', 'hu.hr_unit_id')
        ->leftJoin('cm_sales_contract as sc', 'e.cm_sales_contract_id', 'sc.id')
        ->leftJoin('bank as lean_bnk', 'sc.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->selectRaw("x.po_id,hu.hr_unit_short_name as unit,(CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN mb.b_shortname = 'H&M' THEN 'HNM'
            WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
            WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN mb.b_shortname = 'Next' THEN 'NXT'
            WHEN mb.b_shortname = 'L&F' THEN 'LNF'
            WHEN mb.b_shortname = 'K&F' THEN 'KNF'
            ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,
            REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,x.po_ex_fty,
            mb.ageing as buyer_ageing,(CASE WHEN mb.b_shortname = 'LEVIS' AND (
            des.cnt_name = 'Turkey'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL 90 DAY)
            WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL 63 DAY))
            ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt,
            (CASE WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY) END) as export_expected_dt,epo.export_master_id,epo.value as export_value,
                e.invoice_no as invno,epo.inv_qty,
                CASE WHEN COALESCE(lean_bnk.short_code,leanb.short_code)='DBL' THEN 'DBM'
                WHEN COALESCE(lean_bnk.short_code,leanb.short_code)='HSBC' THEN 'HBC'
                ELSE COALESCE(lean_bnk.short_code,leanb.short_code) END
                 as bank,(CASE
                 WHEN e.invoice_date IS NOT NULL AND e.ex_factory_date IS NULL THEN 'DM'
                 WHEN e.ex_factory_date IS NOT NULL AND e.vessel_sail IS NULL THEN 'XF'
                 WHEN e.vessel_sail IS NOT NULL AND e.payment_inv_sd_date IS NULL THEN 'XBD'
                 WHEN e.payment_inv_sd_date IS NOT NULL AND e.dad_status = 2 THEN 'SFP'
                 WHEN e.payment_inv_sd_date IS NOT NULL AND e.dad_status = 1 THEN 'RIM'
                 END) as stage,e.lc_type
            ")
        ->whereRaw("(CASE WHEN mb.b_shortname = 'LEVIS' AND (
        des.cnt_name = 'Turkey'
        OR des.cnt_name = 'India'
        OR des.cnt_name = 'Pakistan'
        OR des.cnt_name = 'Brazil'
        OR des.cnt_name = 'Egypt'
        OR des.cnt_name = 'Lebanon'
        OR des.cnt_name = 'Monaco'
        OR des.cnt_name = 'China'
        OR des.cnt_name = 'Algeria'
        OR des.cnt_name = 'United Arab Emirates'
        OR des.cnt_name = 'Saudi Arabia'
        OR des.cnt_name = 'Guam'
        OR des.cnt_name = 'Libya'
        OR des.cnt_name = 'Singapore'
        OR des.cnt_name = 'Vietnam'
        OR des.cnt_name = 'Qatar'
        OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL 90 DAY)
        WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
        OR des.cnt_name = 'Taiwan'
        OR des.cnt_name = 'India'
        OR des.cnt_name = 'Philippines'
        OR des.cnt_name = 'Serbia'
        OR des.cnt_name = 'Peru'
        OR des.cnt_name = 'Korea'
        OR des.cnt_name = 'Canada'
        ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL 63 DAY))
        ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
        // ->whereIn('e.lc_type',[1,2])
        ->when($unit_id != '',function($q) use ($unit_id){
            $q->where('file.hr_unit',$unit_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
        })
        ->get();

        if($date_type == 1)
        {
            $master_data = collect($master_data)->whereNotIn('lc_type',[3,4])->groupBy('po_id')->map(function($q){
                $po = (object)[];
                $po = collect($q)->first();
                $po->unit   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('unit')->all()[0] : '';
                $po->bank   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('bank')->all()[0] : '';
                $po->invoice_list = collect($q)->where('export_master_id','<>',0)->map(function($inv){
                    return (object)[
                        'inv_no' => $inv->invno,
                        'inv_value' => number_format($inv->export_value,2,'.',''),
                        'inv_qty' => $inv->inv_qty,
                        'inv_exfty' => $inv->export_expected_dt,
                        'stage' => $inv->stage,
                    ];
                })->values();
                $po->export_value = collect($po->invoice_list)->sum('inv_value');
                $po->inv_qty   = collect($po->invoice_list)->sum('inv_qty');
                $po->export_expected_dt   = collect($po->invoice_list)->count() > 0 ? collect($po->invoice_list)->sortByDesc('inv_exfty')->first()->inv_exfty : null;
                $po->rows = count($po->invoice_list);
                return $po;
            });

        }else{
            $master_data = collect($master_data)->whereNotIn('lc_type',[3,4])->whereBetween('export_expected_dt',[$from_date,$to_date])->groupBy('po_id')->map(function($q){
                $po = (object)[];
                $po = collect($q)->first();
                // $po->export_value = collect($q)->sum('export_value') == 0 ? 0 : number_format(collect($q)->sum('export_value'),2,'.','');
                // $po->inv_qty   = collect($q)->sum('inv_qty');
                // $po->export_expected_dt   = collect($q)->count() > 0 ? collect($q)->sortByDesc('export_expected_dt')->first()->export_expected_dt : null;
                $po->unit   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('unit')->all()[0] : '';
                $po->bank   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('bank')->all()[0] : '';
                // $po->invno   = implode(',',collect($q)->pluck('invno')->all());
                $po->invoice_list = collect($q)->where('export_master_id','<>',0)->map(function($inv){
                    return (object)[
                        'inv_no' => $inv->invno,
                        'inv_value' => number_format($inv->export_value,2,'.',''),
                        'inv_qty' => $inv->inv_qty,
                        'inv_exfty' => $inv->export_expected_dt,
                        'stage' => $inv->stage,
                    ];
                })->values();
                $po->export_value = collect($po->invoice_list)->sum('inv_value');
                $po->inv_qty   = collect($po->invoice_list)->sum('inv_qty');
                $po->export_expected_dt   = collect($po->invoice_list)->count() > 0 ? collect($po->invoice_list)->sortByDesc('inv_exfty')->first()->inv_exfty : null;
                $po->rows = count($po->invoice_list);
                return $po;
            });
        }


        $not_export = collect($master_data)->whereNull('export_expected_dt')->pluck('po_no')->unique()->filter()->values()->all();

        $oracleDB = oracle_db();
        $expected_po = $oracleDB->table('EXPORT123_ERP_INT')
        ->leftJoin('EXPORT01B', function($q) {
            $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
            ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
            ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
        })
        ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
        ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.unit','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
        'EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invno',
        DB::raw("null as stage"),'bsd','rdt',
        DB::raw("CASE
        WHEN EXPORT123_ERP_INT.invdt IS NOT NULL AND EXPORT123_ERP_INT.ex_fty IS NULL THEN 'DM'
        WHEN EXPORT123_ERP_INT.ex_fty IS NOT NULL AND EXPORT123_ERP_INT.vsl_sail IS NULL THEN 'XF'
        WHEN EXPORT123_ERP_INT.vsl_sail IS NOT NULL AND EXPORT123_ERP_INT.bsd IS NULL THEN 'XBD'
        WHEN EXPORT123_ERP_INT.bsd IS NOT NULL AND EXPORT123_ERP_INT.rdt IS NULL THEN 'SFP'
        WHEN EXPORT123_ERP_INT.bsd IS NOT NULL AND EXPORT123_ERP_INT.rdt IS NOT NULL THEN 'RIM'
        END as stage"),
        DB::raw("to_char(EXPORT123_ERP_INT.invdt,'yyyy-mm-dd') AS invdt"),
        DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
        DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') as exp_vsl_sail_date"),
        DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
        OR EXPORT123_ERP_INT.dest = 'INDIA'
        OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
        OR EXPORT123_ERP_INT.dest = 'BRAZIL'
        OR EXPORT123_ERP_INT.dest = 'EGYPT'
        OR EXPORT123_ERP_INT.dest = 'LEBANON'
        OR EXPORT123_ERP_INT.dest = 'MONACO'
        OR EXPORT123_ERP_INT.dest = 'CHINA'
        OR EXPORT123_ERP_INT.dest = 'ALGERIA'
        OR EXPORT123_ERP_INT.dest = 'UAE'
        OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
        OR EXPORT123_ERP_INT.dest = 'GUAM'
        OR EXPORT123_ERP_INT.dest = 'LYBIA'
        OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
        OR EXPORT123_ERP_INT.dest = 'VIETNAM'
        OR EXPORT123_ERP_INT.dest = 'QATAR'
        OR EXPORT123_ERP_INT.dest = 'IRAQ'
        ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
        WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
        OR EXPORT123_ERP_INT.dest = 'TAIWAN'
        OR EXPORT123_ERP_INT.dest = 'INDIA'
        OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
        OR EXPORT123_ERP_INT.dest = 'SERBIA'
        OR EXPORT123_ERP_INT.dest = 'PERU'
        OR EXPORT123_ERP_INT.dest = 'KOREA'
        OR EXPORT123_ERP_INT.dest = 'CANADA'
        ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
        ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_dt"),
        DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt"),
        'EXPORT01B.exqty AS qty','EXPORT01B.upx',DB::raw("EXPORT01B.exqty * EXPORT01B.upx AS po_value"),'EXPORT01B.br4','EXPORT01B.febric_code','EXPORT01B.mbm_order'
        )
        ->whereNotNull('EXPORT123_ERP_INT.ex_fty')
        ->whereNotNull('EXPORT123_ERP_INT.invdt')
        ->where(function($q) use ($not_export){
            $q->whereIn('EXPORT01B.br4',$not_export)
            ->orWhereIn('EXPORT01B.febric_code',$not_export);
        })
        ->when($date_type == 2,function($q) use ($from_date,$to_date){
            $q->whereRaw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
            OR EXPORT123_ERP_INT.dest = 'BRAZIL'
            OR EXPORT123_ERP_INT.dest = 'EGYPT'
            OR EXPORT123_ERP_INT.dest = 'LEBANON'
            OR EXPORT123_ERP_INT.dest = 'MONACO'
            OR EXPORT123_ERP_INT.dest = 'CHINA'
            OR EXPORT123_ERP_INT.dest = 'ALGERIA'
            OR EXPORT123_ERP_INT.dest = 'UAE'
            OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
            OR EXPORT123_ERP_INT.dest = 'GUAM'
            OR EXPORT123_ERP_INT.dest = 'LYBIA'
            OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
            OR EXPORT123_ERP_INT.dest = 'VIETNAM'
            OR EXPORT123_ERP_INT.dest = 'QATAR'
            OR EXPORT123_ERP_INT.dest = 'IRAQ'
            ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
            WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
            OR EXPORT123_ERP_INT.dest = 'TAIWAN'
            OR EXPORT123_ERP_INT.dest = 'INDIA'
            OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
            OR EXPORT123_ERP_INT.dest = 'SERBIA'
            OR EXPORT123_ERP_INT.dest = 'PERU'
            OR EXPORT123_ERP_INT.dest = 'KOREA'
            OR EXPORT123_ERP_INT.dest = 'CANADA'
            ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
            ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END)  BETWEEN ? AND ?",[$from_date,$to_date]);
        })
        ->get();

        $erp_master_data = collect($master_data)->whereNotNull('export_expected_dt')->values();

        $oracle_master_data =  collect($master_data)->whereNull('export_expected_dt')->map(function($po) use ($expected_po){
            $export = collect($expected_po)->where('br4',$po->po_no);
            // $po->export_value = $export->count() > 0 ? number_format($export->sum('po_value'),2,'.','') : 0;
            // $po->inv_qty   = $export->count() > 0 ? $export->sum('qty') : 0;
            // $po->export_expected_dt   = $export->count() > 0 ? $export->sortByDesc('expected_dt')->first()->expected_dt : null;
            $po->unit   = $export->count() > 0 ? ($export->pluck('unit')->all()[0] == 'CEG' ? 'CEIL' : $export->pluck('unit')->all()[0]) : '';
            $po->bank   = $export->count() > 0 ? $export->pluck('bnk')->all()[0] : '';
            // $po->invno   = $export->count() > 0 ? rtrim(implode(',',$export->pluck('invno')->all()),',') : '';
            $po->invoice_list = $export->count() > 0 ? collect($export)->map(function($inv){

                return (object)[
                    'inv_no' => $inv->invno,
                    'inv_value' => number_format($inv->po_value,2,'.',''),
                    'inv_qty' => $inv->qty,
                    'inv_exfty' => $inv->expected_dt,
                    'stage' => $inv->stage,
                ];
            })->values() : [];
            $po->export_value = collect($po->invoice_list)->sum('inv_value');
            $po->inv_qty   = collect($po->invoice_list)->sum('inv_qty');
            $po->export_expected_dt   = collect($po->invoice_list)->count() > 0 ? collect($po->invoice_list)->sortByDesc('inv_exfty')->first()->inv_exfty : null;
            $po->rows = count($po->invoice_list);
            return $po;
        })->whereNotNull('export_expected_dt')->values();

        $ms_data = collect($erp_master_data)->merge($oracle_master_data)->values();
        $data['master_data'] = $ms_data;
        $data['total_qty']   = collect($ms_data)->sum('po_qty');
        $data['total_value'] = number_format(collect($ms_data)->sum('value'),2,'.','');
        $data['shipped_qty']   = collect($ms_data)->sum('inv_qty');
        $data['shipped_value'] = number_format(collect($ms_data)->sum('export_value'),2,'.','');
        $data['run_time']   = date('l, F d Y').' '.date('h:i A');

        return $data;
    }

    public function file_wise_bank_account_report($input)
    {
        $file_ids = isset($input['file_id']) ? $input['file_id'] : [];
        $accounts = [1	=> 'CD', 2=>'ERQ', 3=>'DAD',4=>'FCY'];

        $files = collect(DB::select("SELECT f.id,f.file_no as fno,
        (SELECT u.hr_unit_short_name FROM hr_unit as u WHERE f.hr_unit = u.hr_unit_id) as unit,
        (SELECT (CASE WHEN b.b_shortname = 'LEVIS' THEN 'LVI'
                WHEN b.b_shortname = 'H&M' THEN 'HNM'
                WHEN b.b_shortname = 'G-STAR' THEN 'GST'
                WHEN b.b_shortname = 'TOPTEN' THEN 'TEN'
                WHEN b.b_shortname = 'SANMAR' THEN 'SMR'
                WHEN b.b_shortname = 'JAAGO' THEN 'JGO'
                WHEN b.b_shortname = 'Next' THEN 'NXT'
                ELSE b.b_shortname END) FROM cm_sales_contract as sc INNER JOIN mr_buyer as b ON sc.mr_buyer_b_id = b.b_id WHERE sc.file_no_id = f.id LIMIT 1) as byr,
        (SELECT  (CASE WHEN b.short_code = 'DBL' THEN 'DBM' WHEN b.short_code = 'HSBC' THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END)
         FROM cm_sales_contract as sc INNER JOIN bank as b ON sc.lc_open_bank_id = b.id WHERE sc.file_no_id = f.id LIMIT 1) as bank FROM cm_file as f WHERE f.type=1 AND f.close_date IS NULL AND f.id IN (".implode(',', $file_ids).")"))
         ->whereNotNull('bank')
         ->sortBy('fno')
         ->all();

        $import_payment = DB::table('mbmcomm.cm_bank_acceptance_imp as c')
        ->join('mbmcomm.btb_master as b','c.btb_master_id','b.id')
        ->selectRaw("SUM(dad_amount) as amount,c.dad_erq,b.file_id,CONCAT_WS('_',b.file_id,c.dad_erq) as fkey")
        ->whereIn('b.file_id',collect($files)->pluck('id')->all())
        ->groupBy('b.file_id','c.dad_erq')
        ->get()
        ->keyBy('fkey');

        $export_receive = DB::table("mbmcomm.cm_bank_advice_child as c")
        ->join('mbmcomm.export_master as e','c.export_master_id','e.id')
        ->whereNotNull('c.rdt')
        ->whereIn('e.file_id',collect($files)->pluck('id')->all())
        ->selectRaw("SUM(c.fc_amount) as 2_amount,SUM(c.fcy_amount) as 4_amount,SUM(c.cd_amount) as 1_amount,SUM(c.dad_amount) as 3_amount,e.file_id")
        ->groupBy('e.file_id')
        ->get()->keyBy('file_id')->toArray();
        $accounts_total = [];
        $file_data = collect($files)->map(function($f) use ($import_payment,$export_receive,$accounts,&$accounts_total){
            $file = [
                'id' => $f->id,
                'file_no' => $f->fno,
                'unit' => $f->unit,
                'buyer' => $f->byr,
                'bank' => $f->bank,
                'accounts' => [],
                'total_amount' => 0
            ];
            foreach ($accounts as $key => $acc) {
                $ekey = $key.'_amount';
                $import = $import_payment[$f->id.'_'.$key]->amount ?? 0;
                $export = $export_receive[$f->id]->$ekey ?? 0;
                $file['accounts'][$key] = round($export - $import);
                if(isset($accounts_total[$key]))
                {
                    $accounts_total[$key] += $file['accounts'][$key];
                }else{
                    $accounts_total[$key] = $file['accounts'][$key];
                }
            }
            $file['total_amount'] = round(collect($file['accounts'])->values()->sum());
            return $file;
        })->values()->all();

        $data['accounts']  =$accounts;
        $data['master_data'] = $file_data;
        $data['accounts_total'] = $accounts_total;
        $data['total_amount'] = array_sum($accounts_total);
        $data['run_time'] = date('l, F d Y').' '.date('h:i A');
        return $data;
    }


    protected function buyer_names($name,$type)
    {
        if($type == 'oracle') //return buyer name on oracle format
        {
            switch ($name) {
                case 'LEVIS':
                    return 'LVI';
                    break;
                case 'H&M':
                    return 'HNM';
                    break;
                case 'G-STAR':
                    return 'GST';
                    break;
                case 'TOPTEN':
                    return 'TEN';
                    break;
                case 'SANMAR':
                    return 'SMR';
                    break;
                case 'JAAGO':
                    return 'JGO';
                    break;
                case 'Next':
                    return 'NXT';
                    break;
                default:
                    return $name;
                    break;
            }
        }else{//return buyer name on erp format
            switch ($name) {
                case 'LVI':
                    return 'LEVIS';
                    break;
                case 'HNM':
                    return 'H&M';
                    break;
                case 'GST':
                    return 'G-STAR';
                    break;
                case 'TEN':
                    return 'TOPTEN';
                    break;
                case 'SMR':
                    return 'SANMAR';
                    break;
                case 'JGO':
                    return 'JAAGO';
                    break;
                case 'NXT':
                    return 'Next';
                    break;
                default:
                    return $name;
                    break;
            }
        }
    }

    public function getOraFiles($value='')
    {
        try {
            $oracleDB = oracle_db();
            return collect($oracleDB->table('ELC')
            ->whereNull('closedt')
            ->select('fno')
            ->distinct()
            ->orderBy('fno','asc')
            ->get())
            ->pluck('fno')->unique()->all();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function poInvLog(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $startDate = date('Y-m-d', strtotime($request->from_date));
            $endDate = date('Y-m-d', strtotime($request->to_date));
            $lastRunDate = date('Y-m-d', strtotime($request->last_run_date));
            $fromLogDate = date('Y-m-d H:i:s', strtotime($request->from_log_date.' 00:00:00'));
            $toLogDate = date('Y-m-d H:i:s', strtotime($request->to_log_date.' 23:59:59'));
            $getPoIds = $request->po_ids ?: [];
            $getInvoicePoIds = $request->bl_po_ids ?: [];
            $allPoIds = array_merge($getPoIds, $getInvoicePoIds);

            // expected
            $expectedExpr = "
                DATE_ADD(
                    STR_TO_DATE(
                        NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty')), ''),
                        '%Y-%m-%d'
                    ),
                    INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY
                )
            ";
            $expectedExprNew = "
                DATE_ADD(
                    STR_TO_DATE(
                        NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')), ''),
                        '%Y-%m-%d'
                    ),
                    INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY
                )
            ";
            /*$poQtyOldExpr = "JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty'))";
            $sellOldExpr  = "JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob'))";*/
            $poQtyOldExpr = "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')), '')";
            $poQtyNewExpr = "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')), '')";
            $sellOldExpr  = "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')), '')";
            $sellNewExpr  = "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')), '')";
            $totalValueExpr = "
                CASE
                    -- if all old/new values missing → use DB defaults
                    WHEN (
                        $poQtyOldExpr IS NULL AND 
                        $poQtyNewExpr IS NULL AND 
                        $sellOldExpr IS NULL AND 
                        $sellNewExpr IS NULL
                    )
                    THEN (COALESCE(p.po_qty,0) * COALESCE(p.selling_fob,0))

                    -- else compute ABS difference
                    ELSE ABS(
                        COALESCE(NULLIF($poQtyOldExpr, '') + 0, p.po_qty) * COALESCE(NULLIF($sellOldExpr, '') + 0, p.selling_fob)
                        -
                        COALESCE(NULLIF($poQtyNewExpr, '') + 0, p.po_qty) * COALESCE(NULLIF($sellNewExpr, '') + 0, p.selling_fob)
                    )
                END
            ";
            $basePOExf = DB::table('activity_log as a')
                ->select(
                    'o.order_code',
                    'p.po_no',
                    'a.subject_id as po_id',
                    'a.description as action_type',
                    'des.cnt_name',
                    'p.po_ex_fty',
                    'mb.b_shortname',
                    'a.created_at'
                )
                ->leftJoin('mr_purchase_order as p', 'a.subject_id', 'p.po_id')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id', 'mb.b_id')
                ->leftJoin('mr_country as des', 'p.po_delivery_country', 'des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba', function ($join) {
                    $join->on('ba.buyer_id', '=', 'o.mr_buyer_b_id')
                         ->on('ba.country_id', '=', 'des.cnt_id');
                })
                ->where('a.log_name', 'po')
                ->whereBetween('a.created_at', [$fromLogDate, $toLogDate]);

            // ex-factory changed
            $getPoExfacQ = clone $basePOExf;
            $getPoExfacQ->addSelect(
                DB::raw("$totalValueExpr AS total_value"),
                DB::raw("COALESCE(NULLIF($poQtyOldExpr, '') + 0, p.po_qty) AS po_qty"),
                DB::raw("COALESCE(NULLIF($sellOldExpr, '') + 0, p.selling_fob) AS selling_fob"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')) AS po_qty_old"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS po_qty_new"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')) AS selling_old"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')) AS selling_new"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty')) AS exfty_old"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) AS exfty_new"),
                DB::raw("$expectedExpr AS expected_dt"),
                DB::raw("$expectedExprNew AS expected_dt_new"),
                DB::raw("(10 + COALESCE(ba.ageing, mb.ageing, 0)) AS ageing_days")
            );
            $getPoExfacQ->whereRaw("
                JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) 
                != JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty'))
            ");
            $getPoExfacQ->whereRaw("{$expectedExpr} IS NOT NULL AND {$expectedExpr} BETWEEN ? AND ?", [$startDate, $endDate]);

            $getPoExfacQ->orderBy('a.subject_id', 'asc')
                       ->orderBy('a.created_at', 'asc');

            $getPoExfac = $getPoExfacQ->cursor();

            // po create update log
            $getPoCreateUpdateQ = clone $basePOExf;
            $getPoCreateUpdateQ->addSelect(
                DB::raw("$totalValueExpr AS total_value"),
                DB::raw("COALESCE(NULLIF($poQtyOldExpr, '') + 0, p.po_qty) AS po_qty"),
                DB::raw("COALESCE(NULLIF($sellOldExpr, '') + 0, p.selling_fob) AS selling_fob"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')) AS po_qty_old"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS po_qty_new"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')) AS selling_old"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')) AS selling_new"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty')) AS exfty_old"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) AS exfty_new"),
                // expected based on DB column p.po_ex_fty (same as your original expectedValue)
                DB::raw("DATE_ADD(STR_TO_DATE(NULLIF(p.po_ex_fty, ''), '%Y-%m-%d'), INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY) AS expected_dt"),
                DB::raw("'' AS expected_dt_new"),
                DB::raw("(10 + COALESCE(ba.ageing, mb.ageing, 0)) AS ageing_days")
            );

            // where: qty/selling changed OR created with attributes.po_qty > 0
            $getPoCreateUpdateQ->where(function ($q) {
                $q->whereRaw("NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')), '') != NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')), '')")
                  ->orWhereRaw("NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')), '') != NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')), '')")
                  ->orWhere(function ($q2) {
                      $q2->where('a.description', 'created')
                         ->whereRaw("NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')), '') IS NOT NULL")
                         ->whereRaw("CAST(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS SIGNED) > 0");
                  });
            });

            // filter by expected date computed from p.po_ex_fty
            $getPoCreateUpdateQ->whereRaw("DATE_ADD(STR_TO_DATE(NULLIF(p.po_ex_fty, ''), '%Y-%m-%d'), INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY) BETWEEN ? AND ?", [$startDate, $endDate]);

            $getPoCreateUpdateQ->orderBy('a.subject_id', 'asc')
                                ->orderBy('a.created_at', 'asc');

            $getPoCreateUpdate = $getPoCreateUpdateQ->cursor();

            // deleted po
            $expectedPoDel = "
                DATE_ADD(
                    STR_TO_DATE(
                        NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')), ''),
                        '%Y-%m-%d'
                    ),
                    INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY
                )
            ";

            $getPoDelete = DB::table('activity_log as a')
                ->select(
                    'o.order_code',
                    // use JSON value for PO No and other attributes (delete log stores values in properties.attributes)
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_no')) AS po_no"),
                    'a.subject_id as po_id',
                    'a.description as action_type',
                    'des.cnt_name',
                    'mb.b_shortname',
                    'a.created_at',
                    // take PO details from attributes
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) AS po_ex_fty"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS po_qty"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')) AS selling_fob"),
                    // total_value: cast strings to decimal then multiply
                    DB::raw("(
                        COALESCE(
                            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')), '') AS DECIMAL(18,4)),
                            0
                        ) * COALESCE(
                            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')), '') AS DECIMAL(18,4)),
                            0
                        )
                    ) AS total_value"),
                    // old/new mapping: _old from $.old, _new from $.attributes
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')) AS po_qty_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS po_qty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')) AS selling_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')) AS selling_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty')) AS exfty_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) AS exfty_old"),
                    DB::raw("$expectedPoDel AS expected_dt"),
                    DB::raw("'' AS expected_dt_new"),
                    DB::raw("(10 + COALESCE(ba.ageing, mb.ageing, 0)) AS ageing_days")
                )
                // join mr_order_entry on JSON mr_order_entry_order_id = o.order_id
                ->leftJoin(
                    'mr_order_entry as o',
                    DB::raw("CAST(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.mr_order_entry_order_id')) AS UNSIGNED)"),
                    '=',
                    'o.order_id'
                )
                // join buyer via order_entry
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id', '=', 'mb.b_id')
                // join country using po_delivery_country from JSON attributes (cast to unsigned to match des.cnt_id)
                ->leftJoin(
                    'mr_country as des',
                    DB::raw("CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_delivery_country')), '') AS UNSIGNED)"),
                    '=',
                    'des.cnt_id'
                )
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba', function ($join) {
                    $join->on('ba.buyer_id', '=', 'o.mr_buyer_b_id')
                         ->on('ba.country_id', '=', 'des.cnt_id');
                })
                ->where('a.log_name', 'po')
                ->where('a.description', 'deleted')
                ->whereBetween('a.created_at', [$fromLogDate, $toLogDate])
                // ->whereDate('a.created_at', '>', $lastRunDate)
                ->havingRaw("expected_dt IS NOT NULL AND expected_dt BETWEEN ? AND ?", [
                    $startDate,
                    $endDate
                ])
                ->orderBy('a.subject_id', 'asc')
                ->orderBy('a.created_at', 'asc')
                ->cursor();
            $getPOStageData = LazyCollection::make(function () use ($getPoExfac, $getPoCreateUpdate, $getPoDelete) {
                foreach ($getPoExfac as $row) {
                    yield (array) $row;
                }
                foreach ($getPoCreateUpdate as $row) {
                    yield (array) $row;
                }
                foreach ($getPoDelete as $row) {
                    yield (array) $row;
                }
            })->values()->all();
            // dd($getPOStageData);
            // invoice part
            // Common ageing expression
            $ageingExpr = "COALESCE(
                (CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL 
                END),
                ba.ageing,
                mb.ageing,
                0
            )";

            // === expected_dt (still based on PO ex-factory as before) ===
            $expectedValue = "DATE_ADD(
                COALESCE(p.po_ex_fty),
                INTERVAL (10 + $ageingExpr) DAY
            )";

            // invoice ex-factory
            $exFactoryOldExpr = "NULLIF(
                NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.ex_factory_date')), 'null'),
                ''
            )";
            $exFactoryNewExpr = "NULLIF(
                NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.ex_factory_date')), 'null'),
                 ''
            )";
            // expected
            $invoiceExpectedOld = "DATE_ADD(
                COALESCE($exFactoryOldExpr, e.ex_factory_date),
                INTERVAL (10 + $ageingExpr) DAY
            )";

            $invoiceExpectedNew = "DATE_ADD(
                COALESCE($exFactoryNewExpr, 'null'),
                INTERVAL (10 + $ageingExpr) DAY
            )";

            $invoiceExpectedValue = "
                DATE_ADD(
                    COALESCE(
                        STR_TO_DATE($exFactoryOldExpr, '%Y-%m-%d'),
                        STR_TO_DATE($exFactoryNewExpr, '%Y-%m-%d'),
                        e.ex_factory_date
                    ),
                    INTERVAL (10 + $ageingExpr) DAY
                )
            ";
            
            // bl
            $blOldExpr = "NULLIF(
                NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.bl_date')), 'null'),
                ''
            )";
            $blNewExpr = "NULLIF(
                NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.bl_date')), 'null'),
                ''
            )";
            // === bl_expected_dt: use bl_date_old if NOT NULL, else e.bl_date ===
            $blExpectedValue = "DATE_ADD(
                COALESCE($blOldExpr, e.bl_date),
                INTERVAL $ageingExpr DAY
            )";
            $blExpectedNew = "DATE_ADD(
                COALESCE($blNewExpr, e.bl_date),
                INTERVAL $ageingExpr DAY
            )";
            
            $getInvoiceData = DB::table('activity_log as a')
                ->select(
                    // 'a.id',
                    // 'a.subject_id',
                    'e.invoice_no',
                    'p.po_id',
                    'p.po_no',
                    'p.po_ex_fty',
                    'ecpi.po_qty',
                    'ecpi.inv_qty',
                    'ecpi.unit_price as selling_fob',
                    'a.created_at',
                    DB::raw("ecpi.inv_qty*ecpi.unit_price as total_value"),

                    // old/new ex_factory_date
                    DB::raw("$exFactoryOldExpr AS ex_factory_date_old"),
                    DB::raw("$exFactoryNewExpr AS ex_factory_date_new"),

                    // old/new bl_date
                    DB::raw("$blOldExpr AS bl_date_old"),
                    DB::raw("$blNewExpr AS bl_date_new"),

                    'e.ex_factory_date as invoice_ex_fac_date',
                    'e.bl_date',

                    DB::raw("$ageingExpr as buyer_ageing_day"),

                    DB::raw("NULL AS rdt_date_old"),
                    DB::raw("NULL AS rdt_date_new"),

                    DB::raw("$expectedValue AS expected_dt"),

                    DB::raw("$invoiceExpectedValue AS invoice_expected_dt"),
                    DB::raw("$invoiceExpectedOld AS old_invoice_expected_dt"),
                    DB::raw("$invoiceExpectedNew AS new_invoice_expected_dt"),

                    DB::raw("$blExpectedValue AS bl_expected_dt"),
                    DB::raw("$blExpectedNew AS new_bl_expected_dt"),

                    // expected old new
                    DB::raw("
                        CASE 
                            WHEN $exFactoryNewExpr IS NOT NULL AND $exFactoryOldExpr IS NULL 
                                THEN $expectedValue

                            WHEN $exFactoryNewExpr IS NOT NULL AND $exFactoryOldExpr IS NOT NULL 
                                THEN $invoiceExpectedOld

                            WHEN $blNewExpr IS NOT NULL AND $blOldExpr IS NULL
                                THEN $invoiceExpectedOld

                            WHEN $blNewExpr IS NOT NULL AND $blOldExpr IS NOT NULL
                                THEN $blExpectedValue

                            ELSE NULL
                        END AS old_expected_date
                    "),

                    DB::raw("
                        CASE 
                            WHEN $exFactoryNewExpr IS NOT NULL
                                THEN $invoiceExpectedNew

                            WHEN $exFactoryOldExpr IS NOT NULL
                                THEN $invoiceExpectedOld

                            WHEN $blNewExpr IS NOT NULL
                                THEN $blExpectedNew

                            WHEN $blOldExpr IS NOT NULL
                                THEN $blExpectedValue

                            ELSE NULL
                        END AS new_expected_date
                    "),

                )
                ->leftJoin('mbmcomm.export_child_po_info as ecpi', 'a.subject_id', 'ecpi.export_master_id')
                ->leftJoin('mbmcomm.export_master as e', 'ecpi.export_master_id', 'e.id')
                ->leftJoin('mr_purchase_order as p', 'ecpi.mr_purchase_order_id', 'p.po_id')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id', 'mb.b_id')
                ->leftJoin('mr_country as des', 'p.po_delivery_country', 'des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba', function ($join) {
                    $join->on('ba.buyer_id', '=', 'o.mr_buyer_b_id')
                         ->on('ba.country_id', '=', 'des.cnt_id');
                })
                ->where('a.log_name', 'export_invoice')
                ->where(function ($q) {
                    $q->whereRaw(
                            "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.bl_date')), '') <> NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.bl_date')), '')"
                        )
                        ->orWhereRaw(
                            "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.ex_factory_date')), '') <> NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.ex_factory_date')), '')"
                        );
                })
                
                ->whereBetween('a.created_at', [$fromLogDate, $toLogDate])
                ->havingRaw("
                    (
                        (
                            (old_expected_date IS NOT NULL AND old_expected_date BETWEEN ? AND ?)
                            OR
                            (new_expected_date IS NOT NULL AND new_expected_date BETWEEN ? AND ?)
                        )
                        AND
                        (
                            old_expected_date IS NOT NULL
                            AND new_expected_date IS NOT NULL
                            AND DATE_FORMAT(old_expected_date, '%Y-%m') <> DATE_FORMAT(new_expected_date, '%Y-%m')
                        )
                    )
                ", [
                    $startDate, $endDate,   // old_expected_date BETWEEN
                    $startDate, $endDate    // new_expected_date BETWEEN
                ])
                ->get()
                ->toArray();
            // dd($getInvoiceData);
            $expectedValue = "DATE_ADD(COALESCE(p.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
            WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
            WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
            WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
            ELSE NULL END),ba.ageing,mb.ageing,0)) DAY)"; // as expected_dt,

            $invoiceExpectedValue = "DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
            WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
            WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
            WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
            ELSE NULL END),ba.ageing,mb.ageing,0)) DAY)"; // as invoice_expected_dt,

            $blExpectedValue = "DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
            WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
            WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
            WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
            ELSE NULL END),ba.ageing,mb.ageing,0)) DAY)"; // as bl_expected_dt

            $getRdtData = DB::table('mbmcomm.cm_bank_advice_child as bac')
                ->select(
                    'e.invoice_no',
                    'p.po_id',
                    'p.po_no',
                    'p.po_ex_fty',
                    'ecpi.po_qty',
                    'ecpi.inv_qty',
                    'ecpi.unit_price as selling_fob',
                    'bac.created_at',
                    DB::raw("ecpi.inv_qty*ecpi.unit_price as total_value"),
                    
                    // unquoted old/new ex-factory values
                    DB::raw("NULL AS ex_factory_date_old"),
                    DB::raw("NULL AS ex_factory_date_new"),
                    DB::raw("NULL AS bl_date_old"),
                    DB::raw("NULL AS bl_date_new"),
                    'e.ex_factory_date as invoice_ex_fac_date',
                    'e.bl_date',
                    DB::raw("COALESCE((CASE 
                        WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                        WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                        WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                        ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing_day"),
                    DB::raw("NULL AS rdt_date_old"),
                    'bac.rdt as rdt_date_new',
                    DB::raw("$expectedValue AS expected_dt"),
                    DB::raw("$invoiceExpectedValue AS invoice_expected_dt"),
                    DB::raw("$blExpectedValue AS bl_expected_dt"),

                    DB::raw("$blExpectedValue AS old_expected_date"),

                    DB::raw("bac.rdt AS new_expected_date"),
                )
                ->leftJoin('mbmcomm.export_child_po_info as ecpi', 'bac.export_master_id', 'ecpi.export_master_id')
                ->leftJoin('mbmcomm.export_master as e', 'ecpi.export_master_id', 'e.id')
                ->leftJoin('mr_purchase_order as p', 'ecpi.mr_purchase_order_id', 'p.po_id')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id', 'mb.b_id')
                ->leftJoin('mr_country as des', 'p.po_delivery_country', 'des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba', function ($join) {
                    $join->on('ba.buyer_id', '=', 'o.mr_buyer_b_id')
                        ->on('ba.country_id', '=', 'des.cnt_id');
                })
                /*->when(!empty($getInvoicePoIds), function ($q) use ($getInvoicePoIds) {
                    $q->whereNotIn('p.po_id', $getInvoicePoIds);
                })*/
                ->whereBetween('bac.created_at', [$fromLogDate, $toLogDate])
                // ->whereDate('bac.created_at', '>', $lastRunDate)
                ->havingRaw("
                    (
                        (
                            (old_expected_date IS NOT NULL AND old_expected_date BETWEEN ? AND ?)
                            OR
                            (new_expected_date IS NOT NULL AND new_expected_date BETWEEN ? AND ?)
                        )
                        AND
                        (
                            old_expected_date IS NOT NULL
                            AND new_expected_date IS NOT NULL
                            AND DATE_FORMAT(old_expected_date, '%Y-%m') <> DATE_FORMAT(new_expected_date, '%Y-%m')
                        )
                    )
                ", [
                    $startDate, $endDate,   // old_expected_date BETWEEN
                    $startDate, $endDate    // new_expected_date BETWEEN
                ])
                /*->havingRaw("bl_expected_dt IS NOT NULL AND bl_expected_dt NOT BETWEEN ? AND ?", [
                    $startDate,
                    $endDate
                ])*/
                ->get()
                ->toArray();
            // dd($getRdtData);
            $getInvData = array_merge($getInvoiceData, $getRdtData);
            
            $increasePoData = collect($getPOStageData)->whereIn('po_id', $allPoIds)->values();
            $decreasePoData = collect($getPOStageData)->whereNotIn('po_id', $allPoIds)->values();

            $increaseInvData = collect($getInvData)->whereIn('po_id', $allPoIds)->values();
            $sortedInceInv = $increaseInvData->sortBy(function($r){
                return $r->old_expected_date 
                    ? strtotime($r->old_expected_date) 
                    : PHP_INT_MAX;
            })->values();
            $decreaseInvData = collect($getInvData)->whereNotIn('po_id', $allPoIds)->values();
            
            // dd($decreaseInvData);
            // value
            $increase_po_value  = $increasePoData->sum('total_value');
            $increase_inv_value = $increaseInvData->sum('total_value');
            $increase_overdue_value = $increaseInvData->where('old_expected_date', '<', $request->from_date)->sum('total_value');
            $increase_earlier_value = $increaseInvData->where('old_expected_date', '>', $request->to_date)->sum('total_value');

            $decrease_po_value  = $decreasePoData->sum('total_value');
            $decrease_inv_value = $decreaseInvData->sum('total_value');

            $increaseData = [
                'name'          => 'Increase value',
                'po_stage'      => $increasePoData,
                'invoice_stage' => $sortedInceInv->values(),
                'po_value'      => round($increase_po_value, 2),
                'invoice_value' => round($increase_inv_value, 2),
                'total_value'   => round($increase_po_value + $increase_inv_value, 2),
                'overdue_value' => round($increase_overdue_value, 2),
                'earlier_value' => round($increase_earlier_value, 2),
            ];
            // dd($increaseData['invoice_stage']);
            $decreaseData = [
                'name'          => 'Decrease value',
                'po_stage'      => $decreasePoData,
                'invoice_stage' => $decreaseInvData,
                'po_value'      => round($decrease_po_value, 2),
                'invoice_value' => round($decrease_inv_value, 2),
                'total_value'   => round($decrease_po_value + $decrease_inv_value, 2),
            ];

            $finalTotal = $increaseData['total_value'] - $decreaseData['total_value'];

            $increaseValue = [];
            $decreaseValue = [];
            $data['type'] = 'success'; 
            $data['values'] = 
            [
                'data' => [
                    'increase' => $increaseData,
                    'decrease' => $decreaseData,
                ],
                'final_total' => round($finalTotal),
                // 'expected_data' => $getPoExfac,
                // 'value_data' => $getPoValue,
                // 'invoice_data' => $getInvData,
                // 'summary' => [
                //     'exfac_total' => collect($getPoExfac)->sum('total_value')??0,
                //     'value_total' => collect($getPoValue)->sum('total_value')??0,
                //     'invoice_total' => collect($getInvData)->sum('total_value')??0
                // ],
            ];
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function poInvLogOld(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $startDate = date('Y-m-d', strtotime($request->from_date));
            $endDate = date('Y-m-d', strtotime($request->to_date));
            $lastRunDate = date('Y-m-d', strtotime($request->last_run_date));
            $fromLogDate = date('Y-m-d H:i:s', strtotime($request->from_log_date.' 00:00:00'));
            $toLogDate = date('Y-m-d H:i:s', strtotime($request->to_log_date.' 23:59:59'));
            $getPoIds = $request->po_ids ?: [];
            $getInvoicePoIds = $request->bl_po_ids ?: [];
            $allPoIds = array_merge($getPoIds, $getInvoicePoIds);

            // expected
            $expectedExpr = "
                DATE_ADD(
                    STR_TO_DATE(
                        NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty')), ''),
                        '%Y-%m-%d'
                    ),
                    INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY
                )
            ";
            $expectedExprNew = "
                DATE_ADD(
                    STR_TO_DATE(
                        NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')), ''),
                        '%Y-%m-%d'
                    ),
                    INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY
                )
            ";
            /*$poQtyOldExpr = "JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty'))";
            $sellOldExpr  = "JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob'))";*/
            $poQtyOldExpr = "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')), '')";
            $poQtyNewExpr = "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')), '')";
            $sellOldExpr  = "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')), '')";
            $sellNewExpr  = "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')), '')";
            $totalValueExpr = "
                CASE
                    -- if all old/new values missing → use DB defaults
                    WHEN (
                        $poQtyOldExpr IS NULL AND 
                        $poQtyNewExpr IS NULL AND 
                        $sellOldExpr IS NULL AND 
                        $sellNewExpr IS NULL
                    )
                    THEN (COALESCE(p.po_qty,0) * COALESCE(p.selling_fob,0))

                    -- else compute ABS difference
                    ELSE ABS(
                        COALESCE(NULLIF($poQtyOldExpr, '') + 0, p.po_qty) * COALESCE(NULLIF($sellOldExpr, '') + 0, p.selling_fob)
                        -
                        COALESCE(NULLIF($poQtyNewExpr, '') + 0, p.po_qty) * COALESCE(NULLIF($sellNewExpr, '') + 0, p.selling_fob)
                    )
                END
            ";
            

            $getPoExfac = DB::table('activity_log as a')
                ->select(
                    'o.order_code',
                    'p.po_no',
                    'a.subject_id as po_id',
                    'a.description as action_type',
                    'des.cnt_name',
                    'p.po_ex_fty',
                    'mb.b_shortname',
                    // 'p.po_qty',
                    // 'p.selling_fob',
                    'a.created_at',

                    // DB::raw("p.po_qty*p.selling_fob as total_value"),
                    // DB::raw("(COALESCE(NULLIF($poQtyOldExpr, '') + 0, p.po_qty) * COALESCE(NULLIF($sellOldExpr, '') + 0, p.selling_fob)) AS total_value"),
                    DB::raw("$totalValueExpr AS total_value"),
                    DB::raw("COALESCE(NULLIF($poQtyOldExpr, '') + 0, p.po_qty) AS po_qty"),
                    DB::raw("COALESCE(NULLIF($sellOldExpr, '') + 0, p.selling_fob) AS selling_fob"),
                    // unquoted old/new ex-factory values
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')) AS po_qty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS po_qty_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')) AS selling_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')) AS selling_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty')) AS exfty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) AS exfty_new"),
                    // computed expected date (aliased)
                    DB::raw("$expectedExpr AS expected_dt"),
                    DB::raw("$expectedExprNew AS expected_dt_new"),
                    // show how many days are added (10 + ageing)
                    DB::raw("(10 + COALESCE(ba.ageing, mb.ageing, 0)) AS ageing_days")
                )
                ->leftJoin('mr_purchase_order as p', 'a.subject_id', 'p.po_id')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id', 'mb.b_id')
                ->leftJoin('mr_country as des', 'p.po_delivery_country', 'des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba', function ($join) {
                    $join->on('ba.buyer_id', '=', 'o.mr_buyer_b_id')
                         ->on('ba.country_id', '=', 'des.cnt_id');
                })
                // ->when(!empty($getPoIds), function ($q) use ($getPoIds) {
                //     $q->whereNotIn('p.po_id', $getPoIds);
                // })
                ->where('a.log_name', 'po')
                // only rows where ex-factory actually changed
                ->whereRaw("
                    JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) 
                    != JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty'))
                ")
                ->whereBetween('a.created_at', [$fromLogDate, $toLogDate])
                // ->whereDate('a.created_at', '>', $lastRunDate)
                // filter by the computed expected_dt via HAVING (exclude NULL expected_dt)
                ->havingRaw("expected_dt IS NOT NULL AND expected_dt BETWEEN ? AND ?", [
                    $startDate,
                    $endDate
                ])
                ->orderBy('a.subject_id', 'asc')
                ->orderBy('a.created_at', 'asc')
                ->cursor();
            // dd($getPoExfac);
            $expectedValue = "
                DATE_ADD(
                    STR_TO_DATE(
                        NULLIF(p.po_ex_fty, ''),
                        '%Y-%m-%d'
                    ),
                    INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY
                )
            ";
            $getPoCreateUpdate = DB::table('activity_log as a')
                ->select(
                    'o.order_code',
                    'p.po_no',
                    'a.subject_id as po_id',
                    'a.description as action_type',
                    'des.cnt_name',
                    'mb.b_shortname',
                    'p.po_ex_fty',
                    // 'p.po_qty',
                    // 'p.selling_fob',
                    'a.created_at',
                    // DB::raw("(COALESCE(p.po_qty,0) * COALESCE(p.selling_fob,0)) as total_value"),
                    // DB::raw("(COALESCE(NULLIF($poQtyOldExpr, '') + 0, p.po_qty) * COALESCE(NULLIF($sellOldExpr, '') + 0, p.selling_fob)) AS total_value"),
                    DB::raw("$totalValueExpr AS total_value"),
                    DB::raw("COALESCE(NULLIF($poQtyOldExpr, '') + 0, p.po_qty) AS po_qty"),
                    DB::raw("COALESCE(NULLIF($sellOldExpr, '') + 0, p.selling_fob) AS selling_fob"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')) AS po_qty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS po_qty_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')) AS selling_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')) AS selling_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty')) AS exfty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) AS exfty_new"),
                    DB::raw("$expectedValue AS expected_dt"),
                    DB::raw("'' AS expected_dt_new"),
                    DB::raw("(10 + COALESCE(ba.ageing, mb.ageing, 0)) AS ageing_days")
                )
                ->leftJoin('mr_purchase_order as p', 'a.subject_id', 'p.po_id')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id', 'mb.b_id')
                ->leftJoin('mr_country as des', 'p.po_delivery_country', 'des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba', function ($join) {
                    $join->on('ba.buyer_id', '=', 'o.mr_buyer_b_id')
                         ->on('ba.country_id', '=', 'des.cnt_id');
                })
                ->where('a.log_name', 'po')
                ->where(function ($q) {
                    // update where po_qty or selling_fob changed (treat empty as NULL)
                    $q->where(function ($q2) {
                        $q2->whereRaw("NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')), '') != NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')), '')")
                           ->orWhereRaw("NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')), '') != NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')), '')");
                    })
                    // OR created event where attributes.po_qty exists and > 0
                    ->orWhere(function ($q3) {
                        $q3->where('a.description', 'created')
                           ->whereRaw("NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')), '') IS NOT NULL")
                           ->whereRaw("CAST(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS SIGNED) > 0");
                    });
                })
                ->whereBetween('a.created_at', [$fromLogDate, $toLogDate])
                // ->whereDate('a.created_at', '>', $lastRunDate)
                // ->havingRaw("expected_dt IS NOT NULL AND expected_dt BETWEEN ? AND ?", [
                //     $startDate,
                //     $endDate
                // ])
                ->whereRaw("
                    DATE_ADD(
                        STR_TO_DATE(NULLIF(p.po_ex_fty, ''), '%Y-%m-%d'),
                        INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY
                    ) BETWEEN ? AND ?
                  ", [$startDate, $endDate])
                ->orderBy('a.subject_id', 'asc')
                ->orderBy('a.created_at', 'asc')
                ->cursor();
                // ->get();

            // deleted po
            $expectedPoDel = "
                DATE_ADD(
                    STR_TO_DATE(
                        NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')), ''),
                        '%Y-%m-%d'
                    ),
                    INTERVAL (10 + COALESCE(ba.ageing, mb.ageing, 0)) DAY
                )
            ";

            $getPoDelete = DB::table('activity_log as a')
                ->select(
                    'o.order_code',
                    // use JSON value for PO No and other attributes (delete log stores values in properties.attributes)
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_no')) AS po_no"),
                    'a.subject_id as po_id',
                    'a.description as action_type',
                    'des.cnt_name',
                    'mb.b_shortname',
                    'a.created_at',
                    // take PO details from attributes
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) AS po_ex_fty"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS po_qty"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')) AS selling_fob"),
                    // total_value: cast strings to decimal then multiply
                    DB::raw("(
                        COALESCE(
                            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')), '') AS DECIMAL(18,4)),
                            0
                        ) * COALESCE(
                            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')), '') AS DECIMAL(18,4)),
                            0
                        )
                    ) AS total_value"),
                    // old/new mapping: _old from $.old, _new from $.attributes
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_qty')) AS po_qty_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_qty')) AS po_qty_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.selling_fob')) AS selling_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.selling_fob')) AS selling_old"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.po_ex_fty')) AS exfty_new"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_ex_fty')) AS exfty_old"),
                    DB::raw("$expectedPoDel AS expected_dt"),
                    DB::raw("'' AS expected_dt_new"),
                    DB::raw("(10 + COALESCE(ba.ageing, mb.ageing, 0)) AS ageing_days")
                )
                // join mr_order_entry on JSON mr_order_entry_order_id = o.order_id
                ->leftJoin(
                    'mr_order_entry as o',
                    DB::raw("CAST(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.mr_order_entry_order_id')) AS UNSIGNED)"),
                    '=',
                    'o.order_id'
                )
                // join buyer via order_entry
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id', '=', 'mb.b_id')
                // join country using po_delivery_country from JSON attributes (cast to unsigned to match des.cnt_id)
                ->leftJoin(
                    'mr_country as des',
                    DB::raw("CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.po_delivery_country')), '') AS UNSIGNED)"),
                    '=',
                    'des.cnt_id'
                )
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba', function ($join) {
                    $join->on('ba.buyer_id', '=', 'o.mr_buyer_b_id')
                         ->on('ba.country_id', '=', 'des.cnt_id');
                })
                ->where('a.log_name', 'po')
                ->where('a.description', 'deleted')
                ->whereBetween('a.created_at', [$fromLogDate, $toLogDate])
                // ->whereDate('a.created_at', '>', $lastRunDate)
                ->havingRaw("expected_dt IS NOT NULL AND expected_dt BETWEEN ? AND ?", [
                    $startDate,
                    $endDate
                ])
                ->orderBy('a.subject_id', 'asc')
                ->orderBy('a.created_at', 'asc')
                ->cursor();
            $getPOStageData = LazyCollection::make(function () use ($getPoExfac, $getPoCreateUpdate, $getPoDelete) {
                foreach ($getPoExfac as $row) {
                    yield (array) $row;
                }
                foreach ($getPoCreateUpdate as $row) {
                    yield (array) $row;
                }
                foreach ($getPoDelete as $row) {
                    yield (array) $row;
                }
            })->values()->all();
            // dd($getPOStageData);
            // invoice part
            // Common ageing expression
            $ageingExpr = "COALESCE(
                (CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL 
                END),
                ba.ageing,
                mb.ageing,
                0
            )";

            // JSON-based "old" date expressions, cleaned of 'null' and ''
            $exFactoryOldExpr = "NULLIF(
                NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.ex_factory_date')), 'null'),
                ''
            )";

            $blOldExpr = "NULLIF(
                NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.bl_date')), 'null'),
                ''
            )";

            // === expected_dt (still based on PO ex-factory as before) ===
            $expectedValue = "DATE_ADD(
                COALESCE(p.po_ex_fty),
                INTERVAL (10 + $ageingExpr) DAY
            )";

            // === invoice_expected_dt: use ex_factory_date_old if NOT NULL, else e.ex_factory_date ===
            $invoiceExpectedValue = "DATE_ADD(
                COALESCE($exFactoryOldExpr, e.ex_factory_date),
                INTERVAL (10 + $ageingExpr) DAY
            )";

            // === bl_expected_dt: use bl_date_old if NOT NULL, else e.bl_date ===
            $blExpectedValue = "DATE_ADD(
                COALESCE($blOldExpr, e.bl_date),
                INTERVAL $ageingExpr DAY
            )";

            $getInvoiceData = DB::table('activity_log as a')
                ->select(
                    'e.invoice_no',
                    'p.po_id',
                    'p.po_no',
                    'p.po_ex_fty',
                    'ecpi.po_qty',
                    'ecpi.inv_qty',
                    'ecpi.unit_price as selling_fob',
                    'a.created_at',
                    DB::raw("ecpi.inv_qty*ecpi.unit_price as total_value"),

                    // old/new ex_factory_date
                    DB::raw("$exFactoryOldExpr AS ex_factory_date_old"),
                    DB::raw("
                        NULLIF(
                            NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.ex_factory_date')), 'null'),
                            ''
                        ) AS ex_factory_date_new
                    "),

                    // old/new bl_date
                    DB::raw("$blOldExpr AS bl_date_old"),
                    DB::raw("
                        NULLIF(
                            NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.bl_date')), 'null'),
                            ''
                        ) AS bl_date_new
                    "),

                    'e.ex_factory_date as invoice_ex_fac_date',
                    'e.bl_date',

                    DB::raw("$ageingExpr as buyer_ageing_day"),

                    DB::raw("NULL AS rdt_date_old"),
                    DB::raw("NULL AS rdt_date_new"),

                    DB::raw("$expectedValue AS expected_dt"),
                    DB::raw("$invoiceExpectedValue AS invoice_expected_dt"),
                    DB::raw("$blExpectedValue AS bl_expected_dt"),
                )
                ->leftJoin('mbmcomm.export_child_po_info as ecpi', 'a.subject_id', 'ecpi.export_master_id')
                ->leftJoin('mbmcomm.export_master as e', 'ecpi.export_master_id', 'e.id')
                ->leftJoin('mr_purchase_order as p', 'ecpi.mr_purchase_order_id', 'p.po_id')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id', 'mb.b_id')
                ->leftJoin('mr_country as des', 'p.po_delivery_country', 'des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba', function ($join) {
                    $join->on('ba.buyer_id', '=', 'o.mr_buyer_b_id')
                         ->on('ba.country_id', '=', 'des.cnt_id');
                })
                ->where('a.log_name', 'export_invoice')
                ->where(function ($q) {
                    $q->whereRaw(
                            "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.bl_date')), '') <> NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.bl_date')), '')"
                        )
                        ->orWhereRaw(
                            "NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.attributes.ex_factory_date')), '') <> NULLIF(JSON_UNQUOTE(JSON_EXTRACT(a.properties, '$.old.ex_factory_date')), '')"
                        );
                })
                /*->when(!empty($getInvoicePoIds), function ($q) use ($getInvoicePoIds) {
                    $q->whereNotIn('p.po_id', $getInvoicePoIds);
                })*/
                ->whereBetween('a.created_at', [$fromLogDate, $toLogDate])
                // ->whereDate('a.created_at', '>', $lastRunDate)
                ->havingRaw("
                (
                    -- 1) bl_date_old not null => use bl_expected_dt
                    (bl_date_old IS NOT NULL
                     AND bl_expected_dt IS NOT NULL
                     AND DATE_FORMAT(invoice_expected_dt, '%Y-%m') <> DATE_FORMAT(bl_expected_dt, '%Y-%m')
                     AND bl_expected_dt BETWEEN ? AND ?)

                    OR

                    -- 2) bl_date_old null AND bl_date_new not null => use invoice_expected_dt
                    (bl_date_old IS NULL
                     AND bl_date_new IS NOT NULL
                     AND invoice_expected_dt IS NOT NULL
                     AND (
                         (bl_expected_dt IS NULL) 
                         OR (DATE_FORMAT(invoice_expected_dt, '%Y-%m') <> DATE_FORMAT(bl_expected_dt, '%Y-%m'))
                     )
                     AND invoice_expected_dt BETWEEN ? AND ?)

                    OR

                    -- 3) ex_factory_date_old not null => use invoice_expected_dt
                    (ex_factory_date_old IS NOT NULL
                     AND invoice_expected_dt IS NOT NULL
                     AND invoice_expected_dt BETWEEN ? AND ?)

                    OR

                    -- 4) ex_factory_date_old null AND ex_factory_date_new not null => use expected_dt
                    -- ONLY when NO BL info exists (so BL logic already didn't apply)
                    (ex_factory_date_old IS NULL
                     AND ex_factory_date_new IS NOT NULL
                     AND expected_dt IS NOT NULL
                     AND expected_dt BETWEEN ? AND ?
                     AND bl_date_new IS NULL)
                )
                ", [
                    $startDate, $endDate, // bl_expected_dt
                    $startDate, $endDate, // invoice_expected_dt (BL branch)
                    $startDate, $endDate, // invoice_expected_dt (ex_factory_old branch)
                    $startDate, $endDate, // expected_dt
                ])
                ->get()
                ->toArray();
            // dd($getInvoiceData);
            $expectedValue = "DATE_ADD(COALESCE(p.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
            WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
            WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
            WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
            ELSE NULL END),ba.ageing,mb.ageing,0)) DAY)"; // as expected_dt,

            $invoiceExpectedValue = "DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
            WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
            WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
            WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
            ELSE NULL END),ba.ageing,mb.ageing,0)) DAY)"; // as invoice_expected_dt,

            $blExpectedValue = "DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
            WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
            WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
            WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
            ELSE NULL END),ba.ageing,mb.ageing,0)) DAY)"; // as bl_expected_dt

            $getRdtData = DB::table('mbmcomm.cm_bank_advice_child as bac')
                ->select(
                    'e.invoice_no',
                    'p.po_id',
                    'p.po_no',
                    'p.po_ex_fty',
                    'ecpi.po_qty',
                    'ecpi.inv_qty',
                    'ecpi.unit_price as selling_fob',
                    'bac.created_at',
                    DB::raw("ecpi.inv_qty*ecpi.unit_price as total_value"),
                    
                    // unquoted old/new ex-factory values
                    DB::raw("NULL AS ex_factory_date_old"),
                    DB::raw("NULL AS ex_factory_date_new"),
                    DB::raw("NULL AS bl_date_old"),
                    DB::raw("NULL AS bl_date_new"),
                    'e.ex_factory_date as invoice_ex_fac_date',
                    'e.bl_date',
                    DB::raw("COALESCE((CASE 
                        WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                        WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                        WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                        ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing_day"),
                    DB::raw("NULL AS rdt_date_old"),
                    'bac.rdt as rdt_date_new',
                    DB::raw("$expectedValue AS expected_dt"),
                    DB::raw("$invoiceExpectedValue AS invoice_expected_dt"),
                    DB::raw("$blExpectedValue AS bl_expected_dt"),
                )
                ->leftJoin('mbmcomm.export_child_po_info as ecpi', 'bac.export_master_id', 'ecpi.export_master_id')
                ->leftJoin('mbmcomm.export_master as e', 'ecpi.export_master_id', 'e.id')
                ->leftJoin('mr_purchase_order as p', 'ecpi.mr_purchase_order_id', 'p.po_id')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id', 'mb.b_id')
                ->leftJoin('mr_country as des', 'p.po_delivery_country', 'des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba', function ($join) {
                    $join->on('ba.buyer_id', '=', 'o.mr_buyer_b_id')
                        ->on('ba.country_id', '=', 'des.cnt_id');
                })
                /*->when(!empty($getInvoicePoIds), function ($q) use ($getInvoicePoIds) {
                    $q->whereNotIn('p.po_id', $getInvoicePoIds);
                })*/
                ->whereBetween('bac.created_at', [$fromLogDate, $toLogDate])
                // ->whereDate('bac.created_at', '>', $lastRunDate)
                ->havingRaw("bl_expected_dt IS NOT NULL AND bl_expected_dt NOT BETWEEN ? AND ?", [
                    $startDate,
                    $endDate
                ])
                ->get()
                ->toArray();
            // dd($getRdtData);
            $getInvData = array_merge($getInvoiceData, $getRdtData);
            
            $increasePoData = collect($getPOStageData)->whereIn('po_id', $allPoIds)->values();
            $decreasePoData = collect($getPOStageData)->whereNotIn('po_id', $allPoIds)->values();

            $increaseInvData = collect($getInvData)->whereIn('po_id', $allPoIds)->values();
            $decreaseInvData = collect($getInvData)->whereNotIn('po_id', $allPoIds)->values();
            // dd($decreaseInvData);
            // value
            $increase_po_value  = $increasePoData->unique('po_id')->sum('total_value');
            $increase_inv_value = $increaseInvData->unique('po_id')->sum('total_value');

            $decrease_po_value  = $decreasePoData->unique('po_id')->sum('total_value');
            $decrease_inv_value = $decreaseInvData->unique('po_id')->sum('total_value');

            $increaseData = [
                'name'          => 'Increase value',
                'po_stage'      => $increasePoData,
                'invoice_stage' => $increaseInvData,
                'po_value'      => round($increase_po_value, 2),
                'invoice_value' => round($increase_inv_value, 2),
                'total_value'   => round($increase_po_value + $increase_inv_value, 2),
            ];

            $decreaseData = [
                'name'          => 'Decrease value',
                'po_stage'      => $decreasePoData,
                'invoice_stage' => $decreaseInvData,
                'po_value'      => round($decrease_po_value, 2),
                'invoice_value' => round($decrease_inv_value, 2),
                'total_value'   => round($decrease_po_value + $decrease_inv_value, 2),
            ];

            $finalTotal = $increaseData['total_value'] - $decreaseData['total_value'];

            $increaseValue = [];
            $decreaseValue = [];
            $data['type'] = 'success'; 
            $data['values'] = 
            [
                'data' => [
                    'increase' => $increaseData,
                    'decrease' => $decreaseData,
                ],
                'final_total' => round($finalTotal),
                // 'expected_data' => $getPoExfac,
                // 'value_data' => $getPoValue,
                // 'invoice_data' => $getInvData,
                // 'summary' => [
                //     'exfac_total' => collect($getPoExfac)->sum('total_value')??0,
                //     'value_total' => collect($getPoValue)->sum('total_value')??0,
                //     'invoice_total' => collect($getInvData)->sum('total_value')??0
                // ],
            ];
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    private function monthly_receivable_payable_report($input)
    {
        $this->unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        $this->bank_id = isset($input['bank_id']) ? $input['bank_id'] : [];
        $this->from_date = isset($input['from_date']) ? $input['from_date'] : date('Y-m-01');
        $this->to_date = isset($input['to_date']) ? $input['to_date'] : date('Y-m-t',strtotime($this->from_date.' +2 months'));
        // $this->units = [1 => 'MBM',2=>'CEIL',3=>'AQL'];
        $payable_data = $this->payable_data();

        $receivable_data = $this->receivable_data();

        $units = DB::table('hr_unit')->whereIn('hr_unit_id',array_intersect($this->units, [1, 2, 3, 9]))->selectRaw("hr_unit_id,CASE WHEN hr_unit_id = 9 THEN 'FCL' ELSE hr_unit_short_name END as hr_unit_short_name")->get()->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $banks = DB::table('bank')->whereIn('id',array_unique($this->banks))->where('type',1)->pluck('short_code','id')->toArray();
        $months = [];
        $current_date = $this->from_date;
        while (strtotime($current_date) <= strtotime($this->to_date)) {
            $start_of_month = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month = date('Y-m',strtotime($start_of_month)) == date('Y-m') ? date('Y-m-d') : date('Y-m-t', strtotime($current_date));    // End of the month
            $month_year = date('M-Y',strtotime($start_of_month));
            $full_month_name = date('F-Y',strtotime($start_of_month));
            $months[] = [
                'start' => $start_of_month,
                'end' => $end_of_month,
                'month_year' => $month_year,
                'month_name' => $full_month_name,
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }

        $unit_data = [];

        $grand_total_receivable = 0;
        $grand_total_payable    = 0;
        $grand_months = [];

        foreach ($units as $unit_id => $unit_name) {
            if (!isset($unit_data[$unit_id])) {
                $unit_data[$unit_id] = [
                    'unit_id'          => $unit_id,
                    'unit_name'        => $unit_name,
                    'total_receivable' => 0,
                    'total_payable'    => 0,
                    'banks'            => [],   
                    'months'           => [], 
                ];
            }

            foreach ($banks as $bank_id => $bank_name) {
                $bankMonths = [];          
                $bank_total_receivable = 0;
                $bank_total_payable = 0;
                $bank_has_nonzero = false; 

                foreach ($months as $month) {
                    $mKey = $month['month_year'];
                    $grp_key = $unit_id . '_' . $bank_id . '_' . $mKey;

                    $r = $receivable_data[$grp_key] ?? null;
                    $p = $payable_data[$grp_key] ?? null;

                    $total_receivable = round($r->total_value ?? 0);
                    $total_payable    = round($p->total_value ?? 0);

                    $bankMonths[$mKey] = [
                        'total_receivable'   => $total_receivable,
                        'total_payable'      => $total_payable,
                        'receivable_records' => $r->records ?? [],
                        'payable_records'    => $p->records ?? [],
                    ];

                    $bank_total_receivable += $total_receivable;
                    $bank_total_payable    += $total_payable;

                    if ($total_receivable != 0 || $total_payable != 0) {
                        $bank_has_nonzero = true;
                    }

                    $unit_data[$unit_id]['total_receivable'] += $total_receivable;
                    $unit_data[$unit_id]['total_payable']    += $total_payable;

                    if (!isset($unit_data[$unit_id]['months'][$mKey])) {
                        $unit_data[$unit_id]['months'][$mKey] = [
                            'total_receivable' => 0,
                            'total_payable'    => 0,
                        ];
                    }
                    $unit_data[$unit_id]['months'][$mKey]['total_receivable'] += $total_receivable;
                    $unit_data[$unit_id]['months'][$mKey]['total_payable']    += $total_payable;

                    $grand_total_receivable += $total_receivable;
                    $grand_total_payable    += $total_payable;

                    if (!isset($grand_months[$mKey])) {
                        $grand_months[$mKey] = [
                            'total_receivable' => 0,
                            'total_payable'    => 0,
                        ];
                    }
                    $grand_months[$mKey]['total_receivable'] += $total_receivable;
                    $grand_months[$mKey]['total_payable']    += $total_payable;
                } 
                if ($bank_has_nonzero) {
                    $unit_data[$unit_id]['banks'][$bank_id] = [
                        'bank_id'           => $bank_id,
                        'bank_name'         => $bank_name,
                        'total_receivable'  => $bank_total_receivable,
                        'total_payable'     => $bank_total_payable,
                        'months'            => $bankMonths, // will have all months (zero-filled where needed)
                    ];
                }
            }
        }

        return [
            'units'            => $units,
            'banks'            => array_values($banks),
            'unit_data'        => $unit_data,
            'months'           => $months,
            'total_receivable' => $grand_total_receivable,
            'total_payable'    => $grand_total_payable,
            'months_total'     => $grand_months,
        ];
    }

    private function payable_data()
    {
        $btbTyeps =  [
            '0' => 'Regular',
            '1' => 'TT',
            '3' => 'Chemical',
            '4' => 'Machinaries',
            '5' => 'RTGS',
            '6' => 'Others',
            '7' => 'Trading',
        ];
        $lc_types   = DB::table('mbmcomm.setup_lc_type')->pluck('lc_type_name','id')->toArray();
        $tenor      = DB::table('mbmcomm.setup_btb_from_date')->pluck('name','id')->toArray();
        $currencies = DB::table('currencies')->pluck('currency_name','id')->toArray();
        
        $data = DB::table("mbmcomm.cm_bank_acceptance_imp as a")
        ->join('mbmcomm.btb_master as btb','a.btb_master_id','btb.id')
        ->join('bank as bnk','btb.bank_id','bnk.id')
        ->join('cm_file as f','btb.file_id','f.id')
        ->join('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->join('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->whereNull('a.dad_date')
        ->when($this->unit_id,fn($q) => $q->where('f.hr_unit', $this->unit_id))
        ->when(count($this->bank_id) > 0,fn($q) => $q->whereIn('btb.bank_id',$this->bank_id))
        ->when($this->from_date && $this->to_date,fn($q) => $q->whereBetween('a.due_date',[$this->from_date,$this->to_date]))
        ->select('btb.id','f.file_no','btb.lc_number','btb.total_amend_amount as lc_value','btb.btb_type','btb.bank_id',
        'sup.sup_name as supplier_name','bnk.short_code as bank','btb.lc_period as applicant_payment_term_at_bank','sup.cnt_id','f.hr_unit as unit_id','u.hr_unit_short_name as unit',
        'btb.supplier_period as supplier_payment_term','btb.from_date_id','btb.lc_currency as currency','btb.lc_status as status','btb.lc_type_id','btb.lc_date',
        'a.bank_bill_no','a.value','a.acceptance_date','a.due_date','a.supplier_due_date','a.exchange_rate','a.acceptance_comm','a.days_of_int','a.interest_rate',
        'a.interest_amount','a.dad_amount','a.dad_date','a.reimbursement_charge','a.id as acceptance_id',DB::raw("DATE_FORMAT(a.due_date,'%b-%Y') as month_year"),
        DB::raw("CONCAT_WS('_',f.hr_unit,btb.bank_id,DATE_FORMAT(a.due_date,'%b-%Y')) as grp_key"),
         DB::raw("CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         WHEN btb.mr_cat_id = '6' THEN 'STONE ATTACHMENT'
         ELSE 'FAB & ACC' END AS item")
        )
        ->orderBy('btb.id','asc')
        ->get();

        $this->units = array_merge($this->units,$data->pluck('unit_id')->unique()->filter()->toArray());
        $this->banks = array_merge($this->banks,$data->pluck('bank_id')->unique()->filter()->toArray());
        $acceptanceIds    = $data->pluck('acceptance_id')->toArray();
        $cntIds           = $data->pluck('cnt_id')->unique()->filter()->toArray();
        $counties         = DB::table('mr_country')->whereIn('cnt_id',$cntIds)->pluck('cnt_name','cnt_id')->toArray();
        $imports          = DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm','im.ship_mode_id','sm.id')
        ->whereIn('im.cm_bank_acpt_id',$acceptanceIds)
        ->select('im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','sm.shipping_mode_name as ship_mode',
        'im.inv_no as invoice_no','im.inv_date as invoice_date','im.cm_bank_acpt_id','im.container_unstaff_date',
        'im.package as pkg','im.pkg_value as value','im.fab_qty as fabric_qty','im.assessment as assesment_date','im.delivery as delivery_date')
        ->get()
        ->groupBy('cm_bank_acpt_id');
        if(isset($input['item']) && !empty($input['item']) && !in_array($input['item'],['Chemical','Machinaries'])){
            $data = collect($data)->where('item',$input['item']);
        }
        foreach ($data as $key => &$value) {
            $value->country         = $counties[$value->cnt_id] ?? null;
            $value->lc_type         = $lc_types[$value->lc_type_id] ?? null;
            $value->tenor           = $tenor[$value->from_date_id] ?? null;
            $value->currency        = $currencies[$value->currency] ?? null;
            $value->consignments    = $imports[$value->acceptance_id] ?? [];
            $value->lc_number = (string) $value->lc_number;
        }
        
        $group_data = $data->groupBy('grp_key')->map(function($q){
            return (Object)[
                'total_value' => number_format($q->sum('value'),2,'.',''),
                'records' => $q->values()
            ];
        });

        return $group_data;
    }

    private function receivable_data()
    {
        $banks = DB::table('bank')->where('type',1)->pluck('short_code','id')->toArray();
        $shipping_modes = DB::table('mbmcomm.setup_shipping_mode')->pluck('shipping_mode_name','id')->toArray();
        $invoice_ex_factory_data = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->join('mbmcomm.export_child_po_info as epo','epo.export_master_id','e.id')
                ->join('mr_purchase_order as x','x.po_id','epo.mr_purchase_order_id')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('mr_style as st','o.mr_style_stl_id','st.stl_id')
                ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
                ->join('mr_country as des', 'e.country_id','des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_file as f','e.file_id','f.id')
                ->selectRaw("
                    e.id as export_id, x.po_id,f.hr_unit as unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
                    des.cnt_name as country,e.invoice_date,e.elc_no,st.stl_no,f.file_no,
                    COALESCE(s.lc_open_bank_id,elc.lean_bank_id) as bank_id,
                    e.invoice_no,e.bl_date,e.total_invoice_value, e.total_invoice_qty,e.ship_mode_id,
                    e.ex_factory_date,epo.inv_qty,epo.unit_price,epo.value as inv_value, mb.b_shortname as buyer,o.order_code,x.po_no,x.po_qty,
                    COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(e.ex_factory_date, INTERVAL (10+COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,'xf' as stage,
                    CONCAT_WS(
                        '_',
                        f.hr_unit,
                        COALESCE(s.lc_open_bank_id, elc.lean_bank_id),
                        DATE_FORMAT(
                            DATE_ADD(
                            e.ex_factory_date,
                            INTERVAL (10+COALESCE(
                                CASE
                                WHEN e.ship_mode_id = 1  THEN ba.shipmode_air
                                WHEN e.ship_mode_id = 2  THEN ba.shipmode_sea
                                WHEN e.ship_mode_id = 11 THEN ba.shipmode_sea_air
                                ELSE NULL
                                END,
                                ba.ageing,
                                mb.ageing,
                                0
                            )) DAY), '%b-%Y'
                        )
                        ) AS grp_key
                ")
                ->when($this->unit_id,fn($q) => $q->where('f.hr_unit', $this->unit_id))
                ->when(count($this->bank_id) > 0, function($q) {
                    return $q->whereIn(DB::raw("COALESCE(s.lc_open_bank_id, elc.lean_bank_id)"), $this->bank_id);
                })
                ->whereNotNull('e.ex_factory_date')
                ->whereNull('e.bl_date')
                // ->where('e.dad_status',2)
                ->where("e.is_hub",'<>',1)
                ->whereRaw("DATE_ADD(e.ex_factory_date, INTERVAL (10+COALESCE((CASE 
                WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
                ->get();
        $invoice_bl_data = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->join('mbmcomm.export_child_po_info as epo','epo.export_master_id','e.id')
                ->join('mr_purchase_order as x','x.po_id','epo.mr_purchase_order_id')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('mr_style as st','o.mr_style_stl_id','st.stl_id')
                ->join('mr_buyer as mb', 'e.buyer_id','mb.b_id')
                ->join('mr_country as des', 'e.country_id','des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('cm_file as f','e.file_id','f.id')
                ->selectRaw("
                    e.id as export_id, x.po_id,f.hr_unit as unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
                    des.cnt_name as country,e.invoice_date,e.elc_no,st.stl_no,f.file_no,
                    COALESCE(s.lc_open_bank_id,elc.lean_bank_id) as bank_id,
                    e.invoice_no,e.bl_date,e.total_invoice_value, e.total_invoice_qty,e.ship_mode_id,
                    e.ex_factory_date,epo.inv_qty,epo.unit_price,epo.value as inv_value, mb.b_shortname as buyer,o.order_code,x.po_no,x.po_qty,
                    COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,'xbd' as stage,
                    CONCAT_WS(
                        '_',
                        f.hr_unit,
                        COALESCE(s.lc_open_bank_id, elc.lean_bank_id),
                        DATE_FORMAT(
                            DATE_ADD(
                            e.bl_date,
                            INTERVAL COALESCE(
                                CASE
                                WHEN e.ship_mode_id = 1  THEN ba.shipmode_air
                                WHEN e.ship_mode_id = 2  THEN ba.shipmode_sea
                                WHEN e.ship_mode_id = 11 THEN ba.shipmode_sea_air
                                ELSE NULL
                                END,
                                ba.ageing,
                                mb.ageing,
                                0
                            ) DAY
                            ),
                            '%b-%Y'
                        )
                        ) AS grp_key
                ")
                ->when($this->unit_id,fn($q) => $q->where('f.hr_unit', $this->unit_id))
                ->when(count($this->bank_id) > 0, function($q) {
                    return $q->whereIn(DB::raw("COALESCE(s.lc_open_bank_id, elc.lean_bank_id)"), $this->bank_id);
                })
                ->whereNotNull('e.bl_date')
                // ->where('e.dad_status',2)
                ->where("e.is_hub",'<>',1)
                ->whereRaw("DATE_ADD(e.bl_date, INTERVAL COALESCE((CASE 
                WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                ELSE NULL END),ba.ageing,mb.ageing,0) DAY) BETWEEN ? AND ?",[$this->from_date,$this->to_date])
                ->get();

           
            $invoice_data = collect($invoice_ex_factory_data)->merge($invoice_bl_data);
            $this->units = array_merge($this->units,$invoice_data->pluck('unit_id')->unique()->filter()->toArray());
            $this->banks = array_merge($this->banks,$invoice_data->pluck('bank_id')->unique()->filter()->toArray());
                
            return $invoice_data->sortBy('grp_key')->groupBy('grp_key')->map(function($q) use ($banks,$shipping_modes){
                $data = (Object)[];
                $data->records = $q->groupBy('export_id')->map(function($inv)  use ($banks,$shipping_modes){
                    $invoice_info = $inv->first();
                    return (Object)[
                        'invoice_no' => $invoice_info->invoice_no,
                        'invoice_date' => $invoice_info->invoice_date,
                        'ex_factory_date' => $invoice_info->ex_factory_date,
                        'bl_date' => $invoice_info->bl_date,
                        'elc_no' => $invoice_info->elc_no,
                        'unit' => $this->units[$invoice_info->unit_id] ?? null,
                        'bank' => $banks[$invoice_info->bank_id] ?? null,
                        'buyer' => $invoice_info->buyer,
                        'country' => $invoice_info->country,
                        'file_no' => $invoice_info->file_no,
                        'expected_data' => $invoice_info->expected_dt,
                        'total_qty' => $invoice_info->total_invoice_qty,
                        'total_value' => $invoice_info->total_invoice_value,
                        'shipping_mode' => $shipping_modes[$invoice_info->ship_mode_id] ?? null,
                        'buyer_aging' =>  $invoice_info->buyer_ageing,
                        'po_list' => $inv->map(function($po){
                            return (Object)[
                                'stl_no' => $po->stl_no,
                                'order_code' => $po->order_code,
                                'order_qty' => $po->order_qty,
                                'po_no' => $po->po_no,
                                'po_qty' => $po->po_qty,
                                'inv_qty' => $po->inv_qty,
                                'inv_value' => $po->inv_value,
                            ];
                        })->values()
                    ];
                })->values();
                $data->total_value = number_format(collect($data->records)->sum('total_value'),2,'.','');
                return $data;
            });
      
    }

    private function export_challan_vs_invoice_report($input)
    {
        $this->type = isset($input['type']) ? $input['type'] : 1;
        $this->unit_type = isset($input['unit_type']) ? $input['unit_type'] : null;
        $this->unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        
        $this->buyers = isset($input['buyers']) ? $input['buyers'] : [];
        if($input['date_type'] == 1)
        {
            $this->year = isset($input['year']) ? $input['year'] : null;
            $this->from_date = $this->year ? date('Y-01-01',strtotime($this->year)) : null;
            $this->to_date = $this->year ? date('Y-12-t',strtotime($this->year)) : null;
        }elseif ($input['date_type'] == 2) {
            $this->from_month = isset($input['from_month']) ? $input['from_month'] : null;
            $this->to_month = isset($input['to_month']) ? $input['to_month'] : null;
            $this->from_date = $this->from_month ? date('Y-m-01',strtotime($this->from_month)) : null;
            $this->to_date = $this->to_month ? date('Y-m-t',strtotime($this->to_month)) : null;
        }else{
            $this->from_date = isset($input['from_date']) ? $input['from_date'] : null;
            $this->to_date = isset($input['to_date']) ? $input['to_date'] : null;
        }
        $units = [1 => 'MBM',2=>'CEIL',3=>'AQL'];
        $data = $this->type == 1 ? $this->invoice_data() : $this->challan_data();
        $buyers = DB::table('mr_buyer')->whereIn('b_id',collect($data)->pluck('buyer_id')->unique()->filter()->toArray())->pluck('b_shortname','b_id')->toArray();
        ksort($buyers); 
        if($this->unit_id)
        {
            $units  = [$this->unit_id => $units[$this->unit_id]];
        }
       
        $months = [];
        $current_date = $this->from_date;
        while (strtotime($current_date) <= strtotime($this->to_date)) {
            $start_of_month = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month = date('Y-m',strtotime($start_of_month)) == date('Y-m') ? date('Y-m-d') : date('Y-m-t', strtotime($current_date));    // End of the month
            $month_year = date('M-Y',strtotime($start_of_month));
            $full_month_name = date('F-Y',strtotime($start_of_month));
            $months[] = [
                'start' => $start_of_month,
                'end' => $end_of_month,
                'month_year' => $month_year,
                'month_name' => $full_month_name,
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }
        $unit_data = [];
        $grand_total_qty = 0;
        $grand_total_value = 0;
        $grand_months = [];

        foreach ($units as $unit_id => $unit_name) {
            if (!isset($unit_data[$unit_id])) {
                $unit_data[$unit_id] = [
                    'unit_id'     => $unit_id,
                    'unit_name'   => $unit_name,
                    'total_qty'   => 0,
                    'total_value' => 0,
                    'buyers'      => [],   
                    'months'      => [], 
                ];
            }

            foreach ($buyers as $buyer_id => $buyer_name) {
                $buyerMonths = [];          
                $buyer_total_qty = 0;
                $buyer_total_value = 0;
                $buyer_has_nonzero = false; 

                foreach ($months as $month) {
                    $mKey    = $month['month_year'];
                    $grp_key = $unit_id . '_' . $buyer_id . '_' . $mKey;

                    $r = $data[$grp_key] ?? null;

                    $total_qty   = (int) ($r->total_qty ?? 0);
                    $total_value = round($r->total_value ?? 0);

                    $buyerMonths[$mKey] = [
                        'total_qty'   => $total_qty,
                        'total_value' => $total_value,
                    ];

                    $buyer_total_qty   += $total_qty;
                    $buyer_total_value += $total_value;

                    if ($total_qty != 0 || $total_value != 0) {
                        $buyer_has_nonzero = true;
                    }

                    $unit_data[$unit_id]['total_qty']   += $total_qty;
                    $unit_data[$unit_id]['total_value'] += $total_value;

                    if (!isset($unit_data[$unit_id]['months'][$mKey])) {
                        $unit_data[$unit_id]['months'][$mKey] = [
                            'total_qty'   => 0,
                            'total_value' => 0,
                        ];
                    }

                    $unit_data[$unit_id]['months'][$mKey]['total_qty']   += $total_qty;
                    $unit_data[$unit_id]['months'][$mKey]['total_value'] += $total_value;

                    $grand_total_qty   += $total_qty;
                    $grand_total_value += $total_value;

                    if (!isset($grand_months[$mKey])) {
                        $grand_months[$mKey] = [
                            'total_qty'   => 0,
                            'total_value' => 0,
                        ];
                    }

                    $grand_months[$mKey]['total_qty']   += $total_qty;
                    $grand_months[$mKey]['total_value'] += $total_value;
                } 
                if ($buyer_has_nonzero) {
                    $unit_data[$unit_id]['buyers'][$buyer_id] = [
                        'buyer_id'        => $buyer_id,
                        'buyer_name'      => $buyer_name,
                        'total_qty'       => $buyer_total_qty,
                        'total_value'     => $buyer_total_value,
                        'months'          => $buyerMonths,
                    ];
                }
            }
        }
        // $table = "<table border='1'>
        // <thead>
        // <tr>
        // <th>Month</th>
        // <th>Unit</th>
        // <th>Buyer</th>
        // <th>Qty</th>
        // <th>Value</th>
        // </tr>
        // </thead>
        // <tbody>";
        // foreach ($unit_data as $unit) {
        //     foreach ($unit['buyers'] as $buyer) {
        //         foreach ($buyer['months'] as $month => $month_data) {
        //             if($month_data['total_qty'] > 0)
        //             {
        //                 $table .= "<tr>
        //                 <td>$month</td>
        //                 <td>".$unit['unit_name']."</td>
        //                 <td>".$buyer['buyer_name']."</td>
        //                 <td>".$month_data['total_qty']."</td>
        //                 <td>".round($month_data['total_value'])."</td>
        //                 </tr>";
        //             }
                    
        //         }
        //     }
        // }
        // $table .= "</tbody>
        // </table>";
        // echo $table;
        // exit;
        return [
            'unit_data'    => $unit_data,
            'months'       => $months,
            'total_qty'    => $grand_total_qty,
            'total_value'  => $grand_total_value,
            'months_total' => $grand_months,
            'type' => $this->type == 1 ? 'Invoice' : 'Challan',
            'unit_type' => $this->unit_type == 1 ? 'Contract Unit' : 'Factory',
            'date_type' => $input['date_type'],
            'from_date' => $this->from_date,
            'to_date'   => $this->to_date,
        ];

    }

    private function invoice_data()
    {
        return DB::table('mbmcomm.export_child_po_info as a')
        ->join('mbmcomm.export_master as e', 'a.export_master_id', 'e.id')
        ->join('cm_file as f', 'e.file_id', 'f.id')
        ->when(count($this->buyers) > 0,fn($q) => $q->whereIn('e.buyer_id',$this->buyers))
        ->when($this->unit_type == 1,function($q){
            $q->where('e.is_hub','<>',1)->when($this->unit_id,fn($u) => $u->where('f.hr_unit',$this->unit_id))
            ->when($this->from_date && $this->to_date, fn($d) => $d->whereBetween('e.ex_factory_date',[$this->from_date,$this->to_date]))
            ->selectRaw("CONCAT_WS('_',f.hr_unit,e.buyer_id,DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%Y')) as grp_key,
            DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%Y') as month_year,f.hr_unit as unit_id,e.buyer_id,a.value as ship_value,
            e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value");
        })
        ->when($this->unit_type == 2,function($q){
            $q->whereNull('a.hub_export_master_id')->when($this->unit_id,fn($u) => $u->where('a.production_unit_id',$this->unit_id))
            ->when($this->from_date && $this->to_date, fn($d) => $d->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?",[$this->from_date,$this->to_date]))
            ->selectRaw("CONCAT_WS('_',a.production_unit_id,e.buyer_id,DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%Y')) as grp_key,
            DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%Y') as month_year,a.production_unit_id as unit_id,e.buyer_id,a.value as ship_value,
            e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value");
        })
        ->get()
        ->map(function($q){
             if($q->buyer_id == 51)
            {
                $q->after_discount_ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
            }elseif ($q->buyer_id == 44) {
                $q->after_discount_ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
            }elseif ($q->buyer_id == 167) {
                // dd($q->total_discount_amount/$q->invoice_value);
                $q->after_discount_ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
            }elseif ($q->buyer_id == 171) {
                $q->after_discount_ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
            }else{
                $q->after_discount_ship_value = $q->ship_value;
            }
            return $q;
        })
        ->groupBy('grp_key')->map(function($q){
            $inv_data = $q->first();
            return (Object)[
                'unit_id' => $inv_data->unit_id,
                'buyer_id' => $inv_data->buyer_id,
                'month_year' => $inv_data->month_year,
                'total_qty' => $q->sum('ship_qty'),
                'total_value' => number_format($q->sum('after_discount_ship_value'),2,'.',''),
            ];
        });

    }

    private function challan_data()
    {
        return DB::table('mbm_production.pr_challan_child as pcc')
        ->join('mbm_production.pr_challan_master as pcm','pcc.pr_challan_master_id','pcm.id')
        ->join('mr_purchase_order as po', 'pcc.po_id', '=', 'po.po_id')
        ->selectRaw("CONCAT_WS('_',pcm.unit_id,pcm.mr_buyer_b_id,DATE_FORMAT(pcm.challan_date,'%b-%Y')) as grp_key,
            DATE_FORMAT(pcm.challan_date,'%b-%Y') as month_year,pcm.unit_id,pcm.mr_buyer_b_id as buyer_id,SUM(pcc.shift_qty) as total_qty,
            SUM(pcc.shift_qty*po.selling_fob) as total_value"
        )
        ->when($this->unit_id,fn($q) => $q->where('pcm.unit_id',$this->unit_id))
        ->when(count($this->buyers) > 0,fn($q) => $q->whereIn('pcm.mr_buyer_b_id',$this->buyers))
        ->when($this->from_date && $this->to_date, fn($q) => $q->whereBetween('pcm.challan_date',[$this->from_date,$this->to_date]))
        ->groupBy('pcm.unit_id','pcm.mr_buyer_b_id',DB::raw("DATE_FORMAT(pcm.challan_date,'%b-%Y')"))
        ->get()
        ->keyBy('grp_key');
    }

    public function export_challan_invoice_details(Request $request)
    {
        $this->type         = $request->type;
        $this->unit_type    = $request->unit_type;
        $this->unit_id      = $request->unit_id == -1 ? null : $request->unit_id;
        $this->buyers       = $request->buyers ?? [];
        $this->from_date    = $request->from_date;
        $this->to_date      = $request->to_date;
        $data = $this->type == 1 ? $this->invoice_details() : $this->challan_details();
        return response()->json($data);
    }

    private function challan_details()
    {
        return DB::table('mbm_production.pr_challan_child as pcc')
        ->join('mbm_production.pr_challan_master as pcm','pcc.pr_challan_master_id','pcm.id')
        ->join('mr_purchase_order as po', 'pcc.po_id', '=', 'po.po_id')
        ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
        ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
        ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->join('mr_buyer as b', 'pcm.mr_buyer_b_id', '=', 'b.b_id')
        ->selectRaw("pcm.challan_no as invoice_no,pcm.challan_date as ex_factory_date,b.b_shortname as buyer,pcm.unit_id,pcm.mr_buyer_b_id as buyer_id,
        po.po_id,o.order_code, s.stl_no, po.po_no, c.cnt_name, cl.clr_name,null as elc_no,
        po.po_qty,po.po_ex_fty,pcc.shift_qty as inv_qty,po.selling_fob as unit_price,(pcc.shift_qty * po.selling_fob) as inv_value,
        CASE WHEN pcm.is_hub = 1 THEN 1 ELSE 2 END as is_hub"
        )
        ->when($this->unit_id,fn($q) => $q->where('pcm.unit_id',$this->unit_id))
        ->when(count($this->buyers) > 0,fn($q) => $q->whereIn('pcm.mr_buyer_b_id',$this->buyers))
        ->when($this->from_date && $this->to_date, fn($q) => $q->whereBetween('pcm.challan_date',[$this->from_date,$this->to_date]))
        ->orderBy('pcm.mr_buyer_b_id','asc')
        ->orderBy('pcm.challan_date','asc')
        ->get();
    }

    private function invoice_details()
    {
        return DB::table('mbmcomm.export_child_po_info as a')
        ->join('mbmcomm.export_master as e', 'a.export_master_id', 'e.id')
         ->leftJoin('mbmcomm.export_master as em', 'a.hub_export_master_id', '=', 'em.id')
        ->join('cm_file as f', 'e.file_id', 'f.id')
        ->join('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
        ->join('mr_purchase_order as po', 'a.mr_purchase_order_id', '=', 'po.po_id')
        ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
        ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->join('mr_buyer as b', 'e.buyer_id', '=', 'b.b_id')
        ->when(count($this->buyers) > 0,fn($q) => $q->whereIn('e.buyer_id',$this->buyers))
        ->when($this->unit_type == 1,function($q){
            $q->where('e.is_hub','<>',1)->when($this->unit_id,fn($u) => $u->where('f.hr_unit',$this->unit_id))
            ->when($this->from_date && $this->to_date, fn($d) => $d->whereBetween('e.ex_factory_date',[$this->from_date,$this->to_date]))
            ->selectRaw("CASE WHEN a.hub_export_master_id IS NOT NULL THEN CONCAT(e.invoice_no,' (',em.invoice_no,')') ELSE e.invoice_no END as invoice_no,
            COALESCE(e.ex_factory_date,e.hub_ex_factory_date) as ex_factory_date,f.hr_unit as unit_id,e.buyer_id,b.b_shortname as buyer,a.value as inv_value,
            po.po_id,o.order_code, s.stl_no, po.po_no, c.cnt_name, cl.clr_name,e.elc_no,po.po_qty,po.po_ex_fty,
            e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,a.inv_qty as inv_qty,a.unit_price,
            e.invoice_value,CASE WHEN e.is_hub = 1 THEN 1 ELSE 2 END as is_hub");
        })
        ->when($this->unit_type == 2,function($q){
            $q->whereNull('a.hub_export_master_id')->when($this->unit_id,fn($u) => $u->where('a.production_unit_id',$this->unit_id))
            ->when($this->from_date && $this->to_date, fn($d) => $d->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?",[$this->from_date,$this->to_date]))
            ->selectRaw("CASE WHEN a.hub_export_master_id IS NOT NULL THEN CONCAT(e.invoice_no,' (',em.invoice_no,')') ELSE e.invoice_no END as invoice_no,
            COALESCE(e.ex_factory_date,e.hub_ex_factory_date) as ex_factory_date,a.production_unit_id as unit_id,e.buyer_id,b.b_shortname as buyer,a.value as inv_value,
            po.po_id,o.order_code, s.stl_no, po.po_no, c.cnt_name, cl.clr_name,e.elc_no,po.po_qty,po.po_ex_fty,
            e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,a.inv_qty as inv_qty,a.unit_price,
            e.invoice_value,CASE WHEN e.is_hub = 1 THEN 1 ELSE 2 END as is_hub");
        })
        ->orderBy('e.buyer_id','asc')
        ->orderBy(DB::raw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date)"),'asc')
        ->get();
    }

    
}
