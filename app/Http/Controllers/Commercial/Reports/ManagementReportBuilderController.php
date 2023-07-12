<?php
namespace App\Http\Controllers\Commercial\Reports;
use Carbon\Carbon;
use App\Models\Merch\Brand;
use App\Models\Merch\Buyer;
use App\Models\Merch\Style;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\Merch\OrderEntry;
use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\Epz;
use App\Models\Commercial\ImportMaster;
use App\Models\Commercial\SalesContract;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Commercial\BudgetForcasting;
use App\Exports\Commercial\ReportBuilderExport;
use App\Exports\Commercial\BFOrderDetailsExport;
use App\Exports\Commercial\CanadaCustomsInvoice;
use App\Models\Commercial\Bank\CmFile;
use App\Models\Commercial\BudgetForcastingDetail;
use App\Models\Commercial\Setup\SetupShippingMode;
use DB, Excel, DateTime, DatePeriod, DateInterval, stdClass, PDF;

class ManagementReportBuilderController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }

    public function index(Request $request)
    {
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $data['input'] = $request->all();
        $data['units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get();
        $data['erp_banks'] = DB::table('bank')->select('id','bank_name')->get();
        $data['erp_files'] = DB::table('cm_file')->select('id','file_no')->orderBy('file_no','asc')->get();
        $data['buyers'] = buyer_by_id();
        $data['suppliers'] = supplier_by_id();
        $data['generator_name'] = auth()->user()->name;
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
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            }
            if ($input['report_type'] == 'monthly_receivable_monitoring') {
                $data = $this->monthly_receivable_monitoring_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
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
        $sales_contracts = SalesContract::with('last_locked_amend')
        ->when($unit_id != '',function($q) use ($unit_id){
            $q->where('hr_unit_id',$unit_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('mr_buyer_b_id',$buyer_ids);
        })
        ->orderBy('hr_unit_id','asc')
        ->orderBy('mr_buyer_b_id','asc')
        ->orderBy('id','asc')
        ->get();
        //BTB
        $cm_pi = DB::table("cm_pi_master")->whereIn('contract_id',collect($sales_contracts)->pluck('id')->all())->where('btb_status',1)->get();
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
        //Exports
        $exports = collect(DB::table('mbmcomm.export_master as e')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id','elc.id')
        ->leftJoin('contract_pi as cpi', 'elc.id','cpi.elc_id')
        ->select('e.total_invoice_value',DB::raw("(CASE WHEN e.cm_sales_contract_id = 0 THEN cpi.cm_sales_contract_id ELSE e.cm_sales_contract_id END) as contract_id"))
        ->get())->groupBy('contract_id')->map(function($q){
            return number_format(collect($q)->sum('total_invoice_value'),2,'.','');
        });

        $data['sales_contracts'] = collect($sales_contracts)->groupBy('hr_unit_id')->map(function($u,$unit_id) use ($contract_btb_value,$exports){
            $unit = (object)[];
            $unit->id = $unit_id;
            $unit->name = unit_by_id()[$unit_id]['hr_unit_short_name'];
            $unit->buyers = collect($u)->groupBy('mr_buyer_b_id')->map(function($b,$buyer_id) use ($contract_btb_value,$exports){
                $buyer = (object)[];
                $buyer->id = $buyer_id;
                $buyer->name = buyer_by_id()[$buyer_id]->b_shortname;
                $buyer->contracts = collect($b)->map(function($s) use ($contract_btb_value,$exports){
                    $sc = (object)[];
                    $sc->sc_no = $s->lc_contract_no;
                    $sc->sc_value = number_format(optional($s->last_locked_amend)->contract_value,2,'.','');
                    $sc->imp_value = number_format(isset($contract_btb_value[$s->id]) ? $contract_btb_value[$s->id] : 0,2,'.','');
                    $sc->exp_value = number_format(isset($exports[$s->id]) ? $exports[$s->id] : 0,2,'.','');
                    return $sc;
                })->values();
                $buyer->sc_value = number_format(collect($buyer->contracts)->sum('sc_value'),2,'.','');
                $buyer->imp_value = number_format(collect($buyer->contracts)->sum('imp_value'),2,'.','');
                $buyer->exp_value = number_format(collect($buyer->contracts)->sum('exp_value'),2,'.','');
                $buyer->rows = count($buyer->contracts);
                return $buyer;
            })->values();
            $unit->sc_value = number_format(collect($unit->buyers)->sum('sc_value'),2,'.','');
            $unit->imp_value = number_format(collect($unit->buyers)->sum('imp_value'),2,'.','');
            $unit->exp_value = number_format(collect($unit->buyers)->sum('exp_value'),2,'.','');
            return $unit;
        })->values();

        $data['sc_value'] = number_format(collect($data['sales_contracts'])->sum('sc_value'),2,'.','');
        $data['imp_value'] = number_format(collect($data['sales_contracts'])->sum('imp_value'),2,'.','');
        $data['exp_value'] = number_format(collect($data['sales_contracts'])->sum('exp_value'),2,'.','');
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

        $result = collect($not_received_yet)->merge($receiveable)->sortBy('sorting')->groupBy('unit_name')->map(function($u,$unit_name){
            $unit = (object)[];
            $unit->name = $unit_name;
            $unit->buyers = collect($u)->groupBy('byr')->map(function($b,$buyer_name){
                $buyer = (object)[];
                $buyer->name = $buyer_name;
                $buyer->receivable = number_format(collect($b)->where('status','1')->sum('value'),2,'.','');
                $buyer->overdue = number_format(collect($b)->where('status','2')->sum('value'),2,'.','');
                return $buyer;
            })->values();
            $unit->receivable = number_format(collect($unit->buyers)->sum('receivable'),2,'.','');
            $unit->overdue = number_format(collect($unit->buyers)->sum('overdue'),2,'.','');
            return $unit;
        })->values();

        $data['master_data'] = $result;
        $data['receivable'] = number_format(collect($result)->sum('receivable'),2,'.','');
        $data['overdue'] =number_format(collect($result)->sum('overdue'),2,'.','');
        $data['total'] = number_format($data['receivable']+$data['overdue'],2,'.','');
        $data['month'] = isset($input['month']) ? $input['month'] : date('M-Y');
        $data['run_time'] = date('l, F d Y').' '.date('h:i A');

        // dd($data);
        return $data;
    }
}
