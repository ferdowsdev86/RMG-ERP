<?php
namespace App\Http\Controllers\Commercial\Reports;
use Carbon\Carbon;
use App\Models\Merch\Brand;
use App\Models\Merch\Buyer;
use App\Models\Merch\Style;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Merch\OrderEntry;
use App\Models\Commercial\MrBuyer;
use Illuminate\Support\Facades\DB;
use App\Models\Commercial\UdMaster;
use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\Epz;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Commercial\Bank\CmFile;
use App\Models\Commercial\ImportMaster;
use App\Models\Commercial\SalesContract;
use Illuminate\Database\Eloquent\Builder;
use App\Exports\Commercial\ErpOracleExport;
use App\Models\Commercial\BudgetForcasting;
use App\Exports\Commercial\ReportBuilderExport;
use App\Exports\Commercial\BFOrderDetailsExport;
use App\Exports\Commercial\CanadaCustomsInvoice;
use App\Exports\Commercial\ExportVatReportExport;
use App\Exports\Commercial\ImportVatReportExport;
use App\Models\Commercial\BudgetForcastingDetail;
use App\Models\Commercial\Setup\SetupShippingMode;
use App\Models\Commercial\Bank\BankAcceptanceImport;
use Maatwebsite\Excel\Facades\Excel as FacadesExcel;
use DateTime, DatePeriod, DateInterval, stdClass, PDF;
use App\Exports\Commercial\ConsignmentMonitoringFocReport;

// use Box\Spout\Writer\Style\Style as DesignStyle;

class ReportBuilderController extends Controller
{
    public $suppliers = [];
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index(Request $request)
    {
        // $oracleDB = oracle_db();
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $data['input'] = $request->all();
        $data['export_report_from_date'] = date('Y-m-d',strtotime('-180 days',strtotime(date('Y-m-d'))));
        $data['export_report_to_date'] = date('Y-m-d');
        $data['units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->where('hr_unit_id','<>',5)->orderBy('hr_unit_id','asc')->get();
        $data['erp_banks'] = DB::table('bank')->select('id','bank_name','short_code')->get();
        $data['export_master'] = DB::table('mbmcomm.export_master')->select('invoice_no','id')->whereNotNull('invoice_no')->get();
        $data['lc_no'] = DB::table('mbmcomm.btb_master')->select('lc_number','id')->whereNotNull('lc_number')->get();
        $data['erp_files'] = DB::table('cm_file')->select('id','file_no')->orderBy('file_no','asc')->get();
        $data['from_month_year'] = date('Y-m').'-01';
        $to_month_year   = date("Y-m-d", strtotime("110 DAYS", strtotime($data['from_month_year'])));
        $date = new DateTime($to_month_year);
        $date->modify('last day of this month');
        $data['to_month_year'] = $date->format('Y-m-d');
        // $data['oracle_files']  = $this->getOraFile();
        // $data['banks'] = $this->getOraBanks();
        $data['oracle_files']  = [];
        $data['banks'] = [];
        // $data['oracle_files']  = $oracleDB->table('ELC')->select('fno')->whereNull('closedt')->distinct()->get();
        // $data['banks'] = $oracleDB->table('DAD')->select('bnk')->whereNotNull('bnk')->distinct('bnk')->get();
        $data['buyers'] = buyer_by_id();
        $data['suppliers'] = supplier_by_id();
        $data['currencies'] = currency_by_id();
        $data['generator_name'] = auth()->user()->name;
        $data['export_prc_from_date'] = date('Y-01-01');
        $data['export_prc_to_date'] = date('Y-m-d');
        $data['user'] = auth()->user()->name;
        $data['shipping_companies'] = DB::table('mbmcomm.setup_shipping_company_name')->select('id','ship_company_name as name')->get();
        $data['uds'] = DB::table('mbmcomm.ud_master')->select('id as value', 'ud_no as label')->get()->toArray();
        $data['apparel_contract'] = DB::table('cm_sales_contract')
            ->select('id', 'lc_contract_no')
            ->where('lsa_status', 1)
            ->get();
        return view('commercial.reports.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        try {

            if ($input['report_type'] == 'import_bill_due_monitoring') {
                $data = $this->import_bills_due_monitoring($input);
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
            } elseif ($input['report_type'] == 'import_bill_due_summary') {
                $data = $this->import_bill_due_summary($input);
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
            } elseif ($input['report_type'] == 'import_payment_monitoring') {
                $data = $this->import_payment_monitoring($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';

                    return Excel::download(new ImportVatReportExport($data), $filename);
                    // return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'import_vat_report') {
                // dd(isset($input['export']) && $input['export'] == 'excel');
                $data = $this->_importVatReport($input);

                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])));
                    $filename .= '.xlsx';

                    return Excel::download(new ImportVatReportExport($result, 'report_builder'), $filename);
                }

                return response()->json($result);
            } elseif ($input['report_type'] == 'export_vat_report') {
                // dd(isset($input['export']) && $input['export'] == 'excel');
                $data = $this->_exportVatReport($input);

                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])));
                    $filename .= '.xlsx';

                    return Excel::download(new ExportVatReportExport($result, 'report_builder'), $filename);
                }

                return response()->json($result);
            } elseif ($input['report_type'] == 'export_apparel_payment_monitoring') {
                $data = $this->export_apparel_payment_monitoring($input);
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
            } elseif ($input['report_type'] == 'lcaf') {
                $data = $this->lcafReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'lc') {
                $data = $this->lcReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'export_bill_receive') {
                $data = $this->export_bill_receive($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['total_value']     = number_format(collect($data)->sum('value'),2,'.',',');
                $result['date_range'] = "";
                if (isset($input['from_bill_date']) && isset($input['to_bill_date'])) {
                    if(!empty($input['from_bill_date']) && !empty($input['to_bill_date']))
                    {
                        $from_date = $input['from_bill_date'];
                        $to_date   = $input['to_bill_date'];
                        $result['date_range'] = date('d-m-Y',strtotime($input['from_bill_date'])).' To '.date('d-m-Y',strtotime($input['to_bill_date']));
                    }
                }
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            }elseif ($input['report_type'] == 'export_bill_receive_summary') {
                $data = $this->export_bill_receive_summary($input);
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
            } elseif ($input['report_type'] == 'bank_advise_monitoring') {
                $data = $this->bank_advise_monitoring($input);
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
                return response()->json($result);
            } elseif ($input['report_type'] == 'import_bank_charge_monitoring') {
                $data = $this->import_bank_charge_monitoring($input);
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
            } elseif ($input['report_type'] == 'fund_position_summary') {
                $data = $this->fund_position_summary($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['data_time']     = date('d-M-Y h:i A');
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'budgeting_and_forcasting') {
                $data = $this->budgeting_and_forcasting($input);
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
            }elseif ($input['report_type'] == 'proceeds_realization_certificate') {
                $data = $this->proceeds_realization_certificate($input);
                $urldata = http_build_query($input) . "\n";
                $result['data']     = $data;
                $result['file']     = DB::table('cm_file')->where('id', $input['file_id'])->pluck('file_no');
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }

                return response()->json($result);
            }elseif ($input['report_type'] == 'certificate_of_origin') {
                $data = $this->certificate_of_origin($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'GSP') {
                $data = $this->getGspReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'chiles_certificate_of_origin') {
                $data = $this->getchiles_certificate_of_originReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'manufacturers_decleration') {
                $data = $this->manufacturers_decleration($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            }  elseif ($input['report_type'] == 'dad_transaction') {
                $data = $this->dad_transaction_report($input);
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
            }  elseif ($input['report_type'] == 'fcy_transaction') {
                $data = $this->fcy_transaction_report($input);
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
            }elseif ($input['report_type'] == 'import_vat_return') {
                $data = $this->import_vat_return_report($input);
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
            }elseif ($input['report_type'] == 'import_monitoring') {
                $data = $this->import_monitoring_report($input);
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
            }elseif ($input['report_type'] == 'import_outstanding') {
                $data = $this->import_outstanding_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['total_value']     = collect($data)->sum('value');
                $result['total_paid']     = collect($data)->whereNotNull('dad_date')->sum('value');
                $result['total_outstanding']     = $result['total_value'] - $result['total_paid'] ;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            }elseif ($input['report_type'] == 'import_acceptance_monitoring') {
                $data = $this->import_acceptance_monitoring_report($input);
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
            }elseif ($input['report_type'] == 'import_export_performance') {
                $data = $this->import_export_performance_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) .'-'.$data['fno']. ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            }elseif ($input['report_type'] == 'ud_accessories_import_summary') {
                $data = $this->ud_accessories_import_summary_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) .'-'.$data['fno']. ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            }elseif ($input['report_type'] == 'sales_contract_monitoring') {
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
            }elseif ($input['report_type'] == 'file_wise_sales_contract_monitoring') {
                $data = $this->file_wise_sales_contract_monitoring_report($input);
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
            }elseif ($input['report_type'] == 'import_history') {
                $data = $this->import_history_report($input);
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
            }elseif ($input['report_type'] == 'import_delivery_not_done') {
                $data = $this->import_delivery_not_done($input);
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
            }elseif ($input['report_type'] == 'file_wise_import_monitoring') {
                $data = $this->file_wise_import_monitoring_report($input);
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
            }elseif ($input['report_type'] == 'cash_incentive_monitoring') {
                $data = $this->cash_incentive_monitoring_report($input);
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
            }elseif ($input['report_type'] == 'export_monitoring') {
                $data = $this->export_monitoring_report($input);
                $urldata = http_build_query($input) . "\n";
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            }elseif ($input['report_type'] == 'export_hub_monitoring') {
                $data = $this->export_hub_monitoring_report($input);
                $urldata = http_build_query($input) . "\n";
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'po_wise_ex_fty' || $input['report_type'] == 'po_wise_ex_bd') {
                $data = $this->po_wise_export_report($input);
                $monthWise = collect($data)->groupBy('po_delivery_month')->map(function($q){
                    return number_format($q->sum('ship_value'),2,'.','');
                })->toArray();
                $result['current_month_value'] = 0;
                $result['others_month_value'] = 0;
                $result['after_discount_ship_value'] = number_format(collect($data)->sum('after_discount_ship_value'),2,'.','');
                $result['total_ship_qty'] = (int) collect($data)->sum('ship_qty');
                $currentMonth = date('M-Y');
                if(isset($monthWise[$currentMonth]))
                {
                    $result['current_month_value'] = $monthWise[$currentMonth];
                    unset($monthWise[$currentMonth]);
                }
                $result['others_month_value'] = number_format(array_sum(array_values($monthWise)),2,'.','');
                $result['total_ship_value'] = number_format($result['others_month_value'] + $result['current_month_value'],2,'.','');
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
            } elseif ($input['report_type'] == 'export_commercial_history' || $input['report_type'] == 'export_sms_and_photo_sample_history' || $input['report_type'] == 'export_outstanding' || $input['report_type'] == 'export_xbd_not_done') {
                $data =  $this->export_commercial_history_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['total_invoice_value']     = number_format(collect($data)->sum('value'),2,'.',',');
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'export_history') {
                $data =  $this->export_history_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['total_invoice_value']     = number_format(collect($data)->sum('value'),2,'.',',');
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'export_apparel_history') {
                $data =  $this->export_apparel_history_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['total_invoice_value']     = number_format(collect($data)->sum('value'),2,'.',',');
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'export_epp_charge') {
                $data =  $this->export_epp_charge_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['total_invoice_value']     = number_format(collect($data)->sum('value'),2,'.',',');
                $result['total_ram_value']     = number_format(collect($data)->sum('ram'),2,'.',',');
                $result['total_epp_value']     = number_format(collect($data)->sum('epp_charge'),2,'.',',');
                $result['total_fcc_value']     = number_format(collect($data)->sum('fcc_charge'),2,'.',',');
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'erp_oracle_export_monitoring') {
                $data =  $this->erp_oracle_export_monitoring_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    // $filename .= '.xlsx';

                    $master = collect($result['data']['master'])->map(function($q){
                        $q->po_list = collect($q->po_list)->map(function($p){
                            return (array) $p;
                        })->values()->all();
                        return (array) $q;
                    })->values()->all();
                    // dd($master);
                    $result['data']['master'] = collect($master)->chunk(100);


                    header("Content-Type: application/xls");
                    header("Content-Disposition: attachment; filename=$filename.xls");
                    header("Pragma: no-cache");
                    header("Expires: 0");
                    $i = 1;
                    $output = '<table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        <tbody>
                        <tr>
                            <td colspan="18" style="text-align: center;font-size:16px;"><b>ERP &amp; ORACLE EXPORT MONITORING</b></td>
                        </tr>
                        <tr>
                            <td colspan="6" style="text-align: left;"><b>Run Time: </b>'.$result['data']['run_time'].'</td>
                            <td colspan="6" style="text-align: center;"><b>Total Qty: </b>'. $result['data']['total_qty'].' Pcs</td>
                            <td colspan="6" style="text-align: right;"><b>Total Value: </b>'. $result['data']['total_value'] .'</td>
                        </tr>
                        <tr>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>SL</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>BUYER</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>BANK</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>FILE</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>INVOICE NO</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>INVOICE DATE</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>EXP NO.</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>EXP DATE</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>ELC NO.</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>COUNTRY</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>EX-FTY DATE</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>VSL SAIL DATE</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>BL DATE</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>INVOICE QTY</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>INVOICE VALUE (USD)</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>RDT</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>RAM (USD)</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>Rate</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>INCENTIVE (%)</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>PO NO</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>PO SHIPPED QTY</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>EX-FTY DATE</b></td>
                            <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>EXPECTED DATE</b></td>
                        </tr>';
                    foreach ($result['data']['master'] as $chunk_invoice){
                        foreach ($chunk_invoice as $invoice){
                            if($invoice['rowspan'] == 1)
                            {
                                $output .= "<tr>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". ($i++) ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['buyer'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['bank'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['file_no'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['invoice_no'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['invoice_date']) ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['exp_no'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['exp_date']) ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['elc_no'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['destination'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['ex_factory_date']) ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['vessel_sail']) ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['bl_date']) ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['qty'] ."</td>
                                <td style='text-align:right;white-space: nowrap;border:1px solid black;'>". $invoice['value'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['rdt']) ."</td>
                                <td style='text-align:right;white-space: nowrap;border:1px solid black;'>". ($invoice['ram'] ?? 0) ."</td>
                                <td style='text-align:right;white-space: nowrap;border:1px solid black;'>". $invoice['ex_rate'] ."</td>
                                <td style='text-align:right;white-space: nowrap;border:1px solid black;'>". ($invoice['pct'] == 4 ? 4 : 1) ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>".$invoice['po_list'][0]['po_no'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>".$invoice['po_list'][0]['inv_qty'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>".$invoice['po_list'][0]['po_ex_fty'] ."</td>
                                <td style='text-align:center;white-space: nowrap;border:1px solid black;'>".$invoice['po_list'][0]['expected_dt'] ."</td>
                            </tr>";
                            }else if($invoice['rowspan'] > 1)
                            {
                                foreach ($invoice['po_list'] as $key => $po){

                                    if ($key == 0)
                                    {
                                        $output .= "<tr>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;'>". ($i++)."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['buyer'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['bank'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['file_no'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". $invoice['invoice_no'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". Str::upper($invoice['invoice_date']) ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". $invoice['exp_no'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". Str::upper($invoice['exp_date']) ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". $invoice['elc_no'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". $invoice['destination'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". Str::upper($invoice['ex_factory_date']) ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". Str::upper($invoice['vessel_sail']) ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". Str::upper($invoice['bl_date']) ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". $invoice['qty'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:right;border:1px solid black;'>". $invoice['value'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;'>". Str::upper($invoice['rdt']) ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:right;border:1px solid black;'>". ($invoice['ram'] ?? 0) ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:right;border:1px solid black;'>". $invoice['ex_rate'] ."</td>
                                        <td rowspan='".$invoice['rowspan']."' style='vertical-align: top !important;white-space: nowrap;text-align:right;border:1px solid black;'>". ($invoice['pct'] == 4 ? 4 : 1) ."</td>
                                        <td style='text-align:center;white-space: nowrap;text-align:center;border:1px solid black;'>".$po['po_no'] ."</td>
                                        <td style='text-align:center;white-space: nowrap;text-align:center;border:1px solid black;'>".$po['inv_qty'] ."</td>
                                        <td style='text-align:center;white-space: nowrap;text-align:center;border:1px solid black;'>".$po['po_ex_fty'] ."</td>
                                        <td style='text-align:center;white-space: nowrap;text-align:center;border:1px solid black;'>".$po['expected_dt'] ."</td>
                                        </tr>";
                                    }else{
                                        $output .= "<tr>
                                        <td style='text-align:center;white-space: nowrap;text-align:center;border:1px solid black;'>".$po['po_no']."</td>
                                        <td style='text-align:center;white-space: nowrap;text-align:center;border:1px solid black;'>".$po['inv_qty']."</td>
                                        <td style='text-align:center;white-space: nowrap;text-align:center;border:1px solid black;'>".$po['po_ex_fty']."</td>
                                        <td style='text-align:center;white-space: nowrap;text-align:center;border:1px solid black;'>".$po['expected_dt']."</td>
                                        </tr>";
                                    }

                                }
                            }else if($invoice['rowspan'] == 0){
                                $output .= "<tr>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". ($i++) ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['buyer'] ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['bank'] ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['file_no'] ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['invoice_no'] ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['invoice_date']) ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['exp_no'] ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['exp_date']) ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['elc_no'] ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['destination'] ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['ex_factory_date']) ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['vessel_sail']) ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['bl_date']) ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". $invoice['qty'] ."</td>
                                    <td style='text-align:right;white-space: nowrap;border:1px solid black;'>". $invoice['value'] ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'>". Str::upper($invoice['rdt']) ."</td>
                                    <td style='text-align:right;white-space: nowrap;border:1px solid black;'>". ($invoice['ram'] ?? 0) ."</td>
                                    <td style='text-align:right;white-space: nowrap;border:1px solid black;'>". $invoice['ex_rate'] ."</td>
                                    <td style='text-align:right;white-space: nowrap;border:1px solid black;'>". ($invoice['pct'] == 4 ? 4 : 1) ."</td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'></td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'></td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'></td>
                                    <td style='text-align:center;white-space: nowrap;border:1px solid black;'></td>
                                </tr>";
                            }
                        }
                    }
                    $output .= '</tbody>
                    </table>';
                    return $output;
                    // exit;
                    // dd($result['data']['master'][0]);
                    // return (new FastExcel(new ErpOracleExport($master)))->download($filename);
                    // return (new FastExcel(new ErpOracleExport))->data($data)->download($filename);
                    // return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'file_wise_export_monitoring') {
                $data = $this->file_wise_export_report($input);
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
            } elseif ($input['report_type'] == 'export_prc') {
                $data = $this->export_prc_report($input);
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
            } elseif ($input['report_type'] == 'export_elc_monitoring') {
                $data = $this->export_elc_monitoring_report($input);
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
            } elseif ($input['report_type'] == 'B255E') {
                $data = $this->getB255EReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'canada_customs_invoice') {
                $data = $this->getCanadaCustomsInvoiceReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'ldc') {
                $data = $this->ldc($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'btb_certificate') {
                $data = $this->getBtbCertificateReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'main_ud_forwarding') {
                $data = $this->_getMainUDForwardingReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'ud_amendment_certificate') {
                $data = $this->_getUdAmendmentCertificate($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            } elseif ($input['report_type'] == 'Shipping_Guarantee_Submission') {
                $data = $this->getShippingGuaranteeSubmissionReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            }elseif ($input['report_type'] == 'consignment_import_monitoring'){
                $data = [];

                // dd($data);
                if (!isset($input['foc']) || (isset($input['foc']) && $input['foc'] != "1")) {
                    $data = $this->consignmentMonitoringReport($input);
                    $result['data'] = $data;
                }

                $focData = $this->consignmentMonitoringReportFoc($input);
                $result['foc_data'] = $focData;
                $result['input'] = $input;
                if (isset($input['pdf']) && $input['pdf'] == 'true' && !isset($input['foc'])) {
                    $result['timeRef'] = time();
                    $filename = 'consignment_monitoring_'.($input['monitoring_type'] == 'epz_wise_report' ? 'epz_wise_report' : $input['monitoring_type']).'_'.$result['timeRef'];

                    $template = 'commercial.reports.consignment_monitoring_report_pdf';
                    if ($input['monitoring_type'] == 'air_wise_report') {
                        $template = 'commercial.reports.consignment-monitoring-report.air-wise-report-pdf';
                    }
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($template, $result)
                        ->setPaper('a4', 'landscape');

                    return $pdf->download($filename.'.pdf');
                dd($data);

                } elseif (isset($input['print']) && $input['print'] == 'true' && !isset($input['foc'])){
                    $template = 'commercial.reports.consignment_monitoring_report_print';

                    if ($input['monitoring_type'] == 'air_wise_report') {
                        $template = 'commercial.reports.consignment-monitoring-report.air-wise-report-print';
                    }

                    return view($template, $result);

                } elseif (isset($input['export']) && $input['export'] == 'excel' && !isset($input['foc'])) {
                    $filename = 'consignment_monitoring_'.$input['monitoring_type'].'_'.time();
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                } elseif (isset($input['export']) && $input['export'] == 'excel' && isset($input['foc']) && $input['foc'] == "1" && (!isset($input['pdf']) || (isset($input['pdf']) && $input['pdf'] != 'true')) && (!isset($input['print']) || (isset($input['print']) && $input['print'] != 'true'))) { // foc excel export
                    $filename = 'consignment_monitoring_'.$input['monitoring_type'].'_foc'.'_'.time();
                    $filename .= '.xlsx';
                    return FacadesExcel::download(new ConsignmentMonitoringFocReport($focData, $input), $filename);
                } elseif (isset($input['pdf']) && $input['pdf'] == 'true' && isset($input['foc']) && $input['foc'] == "1") { // export foc pdf
                    $foc['timeRef'] = time();
                    $filename = 'consignment_monitoring_'.($input['monitoring_type'] == 'epz_wise_report' ? 'epz_wise_report' : $input['monitoring_type']).'_foc_'.$foc['timeRef'];
                    $foc['data'] = $result['foc_data'];
                    $foc['input'] = $result['input'];
                    // return view('commercial.reports.consignment-foc-report-pdf', $foc);
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('commercial.reports.consignment-foc-report-pdf', $foc)
                        ->setPaper('a4', 'landscape');

                    return $pdf->download($filename.'.pdf');
                } elseif (isset($input['print']) && $input['print'] == 'true' && isset($input['foc']) && $input['foc'] == "1") { // print foc

                    $foc['data'] = $result['foc_data'];
                    $foc['input'] = $result['input'];
                    return view('commercial.reports.consignment-foc-report-print', $foc);

                }
                // dd($result);
                return response()->json($result);
            } else if ($input['report_type'] == 'payment_statement_gsl') {
                $data = $this->_paymentStatementOfGslReport($input);
                $result['data']     = $data;
                $result['input']    = $input;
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

    private function _paymentStatementOfGslReport($input)
    {
        

        // return DB::table("mbmcomm.export_master as m")
        //             ->select(
        //                 "m.invoice_no", 
        //                 DB::raw("GROUP_CONCAT(po.po_no SEPARATOR ', ') as po"),
        //                 DB::raw("SUM(epo.total_export_qty) as qty"),
        //                 DB::raw("AVG(epo.gs_unit_price) as gs_unit_price"),
        //                 DB::raw("SUM(epo.gs_value) as gs_value"),
        //                 DB::raw("(SUM(epo.gs_value) / 100) * 2.5 as sp_value"),
        //                 DB::raw("(SUM(epo.gs_value) / 100) * 0.5 as pli_value"),
        //                 DB::raw("0 as shf_value"),
        //                 DB::raw("0 as oc_value"),
        //                 DB::raw("0 as dn_value"),
        //                 DB::raw("SUM(epo.gs_value) - ((SUM(epo.gs_value) / 100) * 2.5) - ((SUM(epo.gs_value) / 100) * 0.5) as gs_fob_value"),
        //                 DB::raw("SUM(epo.value) as value"),
        //                 DB::raw("(SUM(epo.gs_value) - ((SUM(epo.gs_value) / 100) * 2.5) - ((SUM(epo.gs_value) / 100) * 0.5)) - SUM(epo.value) as gs_commision")
        //             )
        //             ->leftJoin("mbmcomm.export_child_po_info as epo", "epo.export_master_id", "m.id")
        //             ->leftJoin("mr_purchase_order as po", "po.po_id", "epo.mr_purchase_order_id")
        //             ->whereIn("m.id", $input['invoices'])
        //             ->groupBy("m.id")
        //             ->get();

        $invoices = collect(explode(' ', $input['export_invoices']))->map(function ($item) {
            $item = trim($item);

            return $item;
        })->toArray();

        $data = DB::table("mbmcomm.export_master as m")
                    ->select([
                        "m.invoice_no",
                        DB::raw("GROUP_CONCAT(po.po_no SEPARATOR ', ') as po"),
                        DB::raw("SUM(epo.total_export_qty) as qty"),
                        DB::raw("ROUND(SUM(epo.gs_value)/SUM(epo.total_export_qty), 2) as gs_unit_price"),
                        DB::raw("ROUND(SUM(epo.gs_value), 2) as gs_value"),
                        DB::raw("ROUND((SUM(epo.gs_value) / 100) * 2.5, 2) as sp_value"),
                        DB::raw("ROUND((SUM(epo.gs_value) / 100) * 0.5, 2) as pli_value"),
                        DB::raw("0.00 as shf_value"),
                        DB::raw("0.00 as oc_value"),
                        DB::raw("0.00 as dn_value"),
                        DB::raw("ROUND(SUM(epo.gs_value) - ((SUM(epo.gs_value) / 100) * 2.5) - ((SUM(epo.gs_value) / 100) * 0.5), 2) as gs_fob_value"),
                        DB::raw("ROUND(SUM(epo.value), 2) as value"),
                        DB::raw("ROUND(
                            (SUM(epo.gs_value) - ((SUM(epo.gs_value) / 100) * 2.5) - ((SUM(epo.gs_value) / 100) * 0.5)) - SUM(epo.value)
                        , 2) as gs_commision")
                    ])
                    ->leftJoin("mbmcomm.export_child_po_info as epo", "epo.export_master_id", "m.id")
                    ->leftJoin("mr_purchase_order as po", "po.po_id", "epo.mr_purchase_order_id")
                    ->when(count($invoices) && $invoices[0] != '', function($q) use ($invoices) {
                        $q->whereIn('m.invoice_no', $invoices);
                    })
                    ->when(!empty($input['invoices']), function($q) use ($input) {
                        $q->whereIn("m.id", $input['invoices']);
                    })
                    ->groupBy("m.id")
                    ->get();
        
        return $data;
    }

    public function _importVatReport($input)
    {
        $formDate = $input['from_date'];
        $toDate = $input['to_date'];
        $unit = $input['unit'];

        $unitData = DB::table('hr_unit')->select('hr_unit_name', 'hr_unit_address')->where('hr_unit_id', $unit)->get()->first();
        $data = [];
        $data['unit_title'] = $unitData->hr_unit_name;
        $data['unit_address'] = $unitData->hr_unit_address;

        // $data['unit_title'] = '';
        $data['bin_number'] = '';

        switch ($unit) {
            case 1:
                $data['bin_number'] = '000450295-0401';
                break;

            case 2:
                $data['bin_number'] = '000449599-0103';
                break;

            case 3:
                $data['bin_number'] = '000450735-0103';
                break;

            case 4:
                $data['bin_number'] = '000450392-0401';
                break;

            case 9:
            case 10:
                $data['bin_number'] = '003016256-0401';
                break;

            case 19:
                $data['bin_number'] = '005864597-0401';
                break;

            case 20:
                $data['bin_number'] = '006277217-0401';
                break;
        }

        $results = DB::table('mbmcomm.import_master as im')
            ->join('mbmcomm.btb_master as bm', 'im.btb_master_id', '=', 'bm.id')
            ->join('cm_file as f', 'f.id', 'bm.file_id')
            ->select('im.hscode', DB::raw('SUM(im.pkg_value) as total_pkg_value'),
                DB::raw("CASE WHEN bm.mr_cat_id = '2,3' OR bm.mr_cat_id = '3,2' THEN 'accessories'
                WHEN bm.mr_cat_id = '1' THEN 'fabric'
                WHEN bm.mr_cat_id = '2' THEN 'accessories'
                WHEN bm.mr_cat_id = '3' THEN 'accessories'
                WHEN bm.mr_cat_id = '4' THEN 'machinery'
                WHEN bm.mr_cat_id = '5' THEN 'chemical'
                ELSE 'fabric & accessories' END AS item"))
            ->where('f.hr_unit', $unit)
            ->where('im.hscode', '<>', '')
            ->whereBetween('im.transp_doc_date', [$formDate, $toDate])
            ->groupBy('im.hscode', 'bm.mr_cat_id')
            ->orderBy('item', 'asc')
            ->orderBy('im.transp_doc_date', 'asc')
            ->get();

        $itemWiseGrp = $results->groupBy('item')->map(function ($d) {
            return round($d->sum('total_pkg_value'), 2);
        });

        $total = round($results->sum('total_pkg_value'), 2);

        $serial = 0;
        $data['data'] = $results->map(function ($d) use (&$serial) {
            $serial++;

            return [
                'serial' => $serial,
                'item' => $d->item,
                'hs_code' => $d->hscode,
                'name' => '',
                'value' => $d->total_pkg_value,
                'sd' => '',
                'vat' => '',
                'notes' => ''
            ];
        });
        $data['item_wise_total'] = $itemWiseGrp;
        $data['item_total'] = $total;

        return $data;
    }

    public function _exportVatReport($input)
    {
        $formDate = $input['from_date'];
        $toDate = $input['to_date'];
        $unit = $input['unit'];

        $unitData = DB::table('hr_unit')->select('hr_unit_short_name', 'hr_unit_name', 'hr_unit_address')->where('hr_unit_id', $unit)->get()->first();
        $data = [];
        $data['unit_title'] = $unitData->hr_unit_name;
        $data['unit_address'] = $unitData->hr_unit_address;

        // $data['unit_title'] = '';
        $data['bin_number'] = '';

        switch ($unit) {
            case 1:
                $data['bin_number'] = '000450295-0401';
                break;

            case 2:
                $data['bin_number'] = '000449599-0103';
                break;

            case 3:
                $data['bin_number'] = '000450735-0103';
                break;

            case 4:
                $data['bin_number'] = '000450392-0401';
                break;

            case 9:
            case 10:
                $data['bin_number'] = '003016256-0401';
                break;

            case 19:
                $data['bin_number'] = '005864597-0401';
                break;

            case 20:
                $data['bin_number'] = '006277217-0401';
                break;
        }

        $hs_codes = collect(DB::table('mbmcomm.garment_hs_code')->select('hs_code','id')->orderBy('id','asc')->get())->all();

        $po_list = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
            ->join('cm_file as f', 'e.file_id', '=', 'f.id')
            ->join("mr_order_entry as o", "o.order_id", "a.mr_order_entry_order_id")
            ->join("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            ->join("mr_product_type as pt", "pt.prd_type_id", "s.prd_type_id")
            ->selectRaw("a.id,a.value,a.inv_qty,a.hs_code_id,a.garment_description,e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.invoice_value, e.buyer_id, CONCAT_WS(' ', s.stl_description, pt.prd_type_name) as sd")
            ->when($formDate && $toDate,function($q) use ($formDate, $toDate){
                $q->whereBetween('e.ex_factory_date',[$formDate, $toDate]);
            })
            ->when($unit,function($q) use ($unit){
                $q->where('f.hr_unit', $unit);
            })
            ->get();

            // dd($po_list);

        $serial = 0;
        $data['data'] = collect($po_list)->map(function($q) use ($hs_codes){
            // dd($q);
            $q->ship_value = $q->value;
            if($q->buyer_id == 51) {
                $q->ship_value = number_format($q->value - ($q->inspection_charge/100 * $q->value),2,'.','');
            } elseif ($q->buyer_id == 44) {
                $q->ship_value = number_format($q->value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->value) + ($q->inv_qty * ($q->transport_charge??0)),2,'.','');
            } elseif ($q->buyer_id == 167) {
                // dd($q->total_discount_amount/$q->invoice_value);
                $q->ship_value = number_format($q->value - ($q->value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
            } elseif ($q->buyer_id == 171) {
                $q->ship_value = number_format($q->value - (($q->value*0.05)+($q->value*0.011)),2,'.','');
            }

            if($q->hs_code_id) {
                $hscodes = explode(',',$q->hs_code_id);
                $filteredData = array_filter($hs_codes, function ($item) use ($hscodes) {
                    return in_array($item->id, $hscodes);
                });
                $q->hs_code = implode(', ', array_column($filteredData, 'hs_code'));
            } else {
                $q->hs_code = '';
            }

            return $q->hs_code ? $q : null;
        })->filter()->groupBy('hs_code')->map(function($q,$code) use (&$serial, $unitData) {
            $_des = [];
            $descriptions = $q->pluck('sd')
            ->map(function ($item) use (&$_des) {
                $x = explode(' ', $item);
                unset($x[0]);
                foreach($x as $_x) {
                    $_x = strtolower($_x);

                    array_push($_des, $_x);
                }
            });

            $serial++;
            $des = implode(' ', collect($_des)->unique()->toArray());

            return [
                'serial' => $serial,
                'unit' => $unitData->hr_unit_short_name,
                'garment_description' => $des,
                'hs_code' => $code,
                'name' => $des,
                'value' => number_format($q->sum('ship_value'),2,'.',''),
                'sd' => '',
                'vat' => '',
                'notes' => ''
            ];
        })->values();

        $data['item_total'] = round($po_list->sum('value'), 2);

        // dd($data);

        return $data;
    }

    public function import_bank_charge_monitoring($input)
    {
        $from_date = $input['from_date'] ?? null;
        $to_date = $input['to_date'] ?? null;
        $lc_id = $input['lc_no'] ?? null;
        $file_id = $input['file_no'] ?? [];
        $bank_id = $input['bank'] ?? [];


        $importMasters = DB::table('mbmcomm.import_master as im')
        ->join('mbmcomm.cm_bank_acceptance_imp as acc', 'im.cm_bank_acpt_id', 'acc.id')
        ->join('mbmcomm.btb_master as btb', 'im.btb_master_id', 'btb.id')
        ->leftJoinSub(
            DB::table('mbmcomm.import_child as ic')
                ->join('mbmcomm.btb_child_pi as bcp', 'ic.cm_pi_master_id', 'bcp.cm_pi_master_id')
                ->selectRaw("ic.import_id, MIN(bcp.btb_child_id) as btb_child_id")
                ->groupBy('ic.import_id'),
            'ic',
            'ic.import_id',
            'im.id'
        )
        ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
            $q->whereBetween('acc.acceptance_date', [$from_date, $to_date]);
        })
        ->when($lc_id,function($q) use ($lc_id){
            $q->where('im.btb_master_id',$lc_id);
        })
        ->when(count($bank_id) > 0,function($q) use ($bank_id){
            $q->whereIn('btb.bank_id',$bank_id);
        })
        ->when(count($file_id) > 0,function($q) use ($file_id){
            $q->whereIn('btb.file_id',$file_id);
        })
        ->selectRaw("
            acc.acceptance_date,
            acc.btb_master_id,
            im.cm_bank_acpt_id,
            im.transp_doc_no1,
            acc.value,
            acc.acceptance_comm,
            acc.acceptance_comm_date,
            ic.btb_child_id,acc.bank_bill_no
        ")
        ->get()->whereNotNull('btb_child_id')->groupBy('btb_child_id')->map(function($q){
            return $q->groupBy('cm_bank_acpt_id')->map(function($m){
                $acpt = $m->first();
                return (Object)[
                    'bank_bill_no' => $acpt->bank_bill_no,
                    'acceptance_date' => $acpt->acceptance_date,
                    'value' => $acpt->value,
                    'acceptance_comm' => $acpt->acceptance_comm,
                    'acceptance_comm_date' => $acpt->acceptance_comm_date,
                    'bl_no' => implode(', ',$m->pluck('transp_doc_no1')->all())
                ];
            })->all();
        })->all();

    $btbMasters = DB::table("mbmcomm.btb_master as btb")
    ->join("mbmcomm.btb_child as bc",'btb.id','bc.btb_master_id')
    ->leftJoin('bank as bnk', 'btb.bank_id', 'bnk.id')
    ->leftJoin('mr_supplier as sup', 'btb.mr_supplier_id', 'sup.sup_id')
    ->leftJoin('cm_file as f', 'btb.file_id', 'f.id')
    ->leftJoin('hr_unit as u', 'f.hr_unit', 'u.hr_unit_id')
    ->leftJoin('mbmcomm.setup_lc_type as slt', 'btb.lc_type_id', 'slt.id')
    ->leftJoin('mbmcomm.setup_btb_from_date as sfd', 'btb.from_date_id', 'sfd.id')
    ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
        $q->whereBetween('bc.lc_charge_date', [$from_date, $to_date]);
    })
    ->when($lc_id,function($q) use ($lc_id){
        $q->where('btb.id',$lc_id);
    })
    ->when(count($bank_id) > 0,function($q) use ($bank_id){
        $q->whereIn('btb.bank_id',$bank_id);
    })
    ->when(count($file_id) > 0,function($q) use ($file_id){
        $q->whereIn('btb.file_id',$file_id);
    })
    ->selectRaw("btb.id,btb.lc_number,btb.lc_date,bc.amend_no,bc.id as amend_id,
        bc.amend_date,
        bc.lc_charge,
        bc.lc_charge_date,
        slt.lc_type_name, sfd.name as from_date_name,
        sup.sup_name,btb.lc_status,bnk.short_code as bank,f.file_no,u.hr_unit_short_name as unit")
    ->get()->groupBy('id')->map(function($q) use ($importMasters){
        $btb = collect($q)->first();
        $btb->amends = collect($q)->sortBy('amend_no')->map(function($a) use ($importMasters){
            $amend = (Object)[];
            $amend->amend_no = $a->amend_no;
            $amend->amend_date = $a->amend_date;
            $amend->lc_charge = $a->lc_charge;
            $amend->lc_charge_date = $a->lc_charge_date;
            $amend->acceptances = $importMasters[$a->amend_id] ?? [];
            $amend->total_row = count($amend->acceptances) > 1 ? count($amend->acceptances) : 0;
            return $amend;
        })->values()->all();
        $btb->total_row = count($btb->amends) + collect($btb->amends)->sum('total_row');
        unset($btb->amend_no);
        unset($btb->amend_id);
        unset($btb->amend_date);
        return $btb;
    })->values()->all();

        $data = [
            'master_data' => $btbMasters,
            'user' => auth()->user()->name,
            'run_time' => date('l, M d Y').' '.date('h:i A')
        ];
        return $data;
    }

    protected function getFilterAll($input, $dataRow)
    {
        $collection = collect($dataRow);

        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                if($input['report_type'] == 'import_bill_due_monitoring'){
                    // dd($input['from_date'],$input['to_date']);
                    $collection = collect($collection)->whereBetween('acpdt',[$input['from_date'],$input['to_date']]);
                }

            }
        }
        if (isset($input['file_no']) && !empty($input['file_no'])){
            if($input['report_type'] == 'import_bill_due_monitoring'){
                $collection = collect($collection)->whereIn('fno',$input['file_no']);
            }
        }
        if (isset($input['bank']) && !empty($input['bank'])){
            if($input['report_type'] == 'import_bill_due_monitoring'){
                $collection = collect($collection)->whereIn('bnk',$input['bank']);
            }
        }

        if (isset($input['supplier']) && !empty($input['supplier'])){
            if($input['report_type'] == 'import_bill_due_monitoring'){
                $collection = collect($collection)->whereIn('supplier',$input['supplier']);
            }
        }

        return $collection;
    }

    public function import_bills_due_monitoring($input)
    {
        $query = "SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
        a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6,
        a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
        a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1,
        b.name, SUBSTR(a.fno, 1, 1) AS unit
        FROM IMPORT a, comp_lb b, ELC_F_MAIN c
        WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL --AND  CCS6 IS NOT NULL
        AND ILC_NBR<>'FOC' AND
        ITEM<>'MCH'
         AND c.f_closedt IS NULL";
        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                $from_date = $input['from_date'];
                $to_date   = $input['to_date'];
                $query .= " AND a.DUEDT BETWEEN '$from_date' AND '$to_date'";

            }
        }
        // if (isset($input['file_no']) && !empty($input['file_no'])){
        //     $file_no = $input['file_no'];
        //     $query .= " AND a.FNO = '$file_no'";
        // }
        // if (isset($input['bank']) && !empty($input['bank'])){
        //     $bank = $input['bank'];
        //     $query .= " AND a.BNK = '$bank'";
        // }
        if (isset($input['file_no']) && !empty($input['file_no'])){
            $file_no = "'" . implode ( "','", $input['file_no']) . "'";
            $query .= " AND a.FNO IN ($file_no)";
        }
        if (isset($input['bank']) && !empty($input['bank'])){
            $bank = "'" . implode ( "','", $input['bank']) . "'";
            $query .= " AND a.BNK IN ($bank)";
        }
        if (isset($input['supplier']) && !empty($input['supplier'])){
            $supplier = "'" . implode ( "','", $input['supplier']) . "'";
            $query .= " AND a.SUPPLIER IN ($supplier)";
        }

        $query .= " GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P,
        a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
        ORDER BY ILC_NBR, CCS6";

        $data = oracle_db()
        ->select(DB::raw($query));

        // "SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
        //         a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6,
        //         a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
        //         a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1,
        //         b.name, SUBSTR(a.fno, 1, 1) AS unit
        //         FROM IMPORT a, comp_lb b, ELC_F_MAIN c
        //         WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL AND  CCS6 IS NOT NULL  AND ILC_NBR<>'FOC' AND
        //         ITEM<>'MCH' --AND (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%')
        //          AND c.f_closedt IS NULL
        //         GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P,
        //         a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
        //         ORDER BY ILC_NBR, CCS6"
        // if (isset($input['supplier']) && !empty($input['supplier'])){
            // $supplier = "'" . implode ( "','", $input['supplier']) . "'";
            // $data = collect($data)->whereIn('supplier',$input['supplier']);

        // }
        $data = collect($data)->map(function($q){
            $q->file_no = $q->fno ?? '';
            $q->bank = $q->bnk ?? '';
            $q->import_l_c_number = $q->ilc_nbr ?? '';
            $q->mod = $q->s_mode ?? '';
            $q->fab_qty = $q->fab_qty ?? '';
            $q->inv_no = $q->inv_no ?? '';
            $q->pkg = $q->pkg ?? '';
            $q->up = $q->up ?? '';
            $q->acpt_date = $q->acpdt ? date('d-m-Y',strtotime($q->acpdt)) : '';
            $q->due_date = $q->duedt ? date('d-m-Y',strtotime($q->duedt)) : '';
            $q->ship_date = $q->tdd ? date('d-m-Y',strtotime($q->tdd)) : '';
            $q->f_acv_dt = $q->ccs6 ? date('d-m-Y',strtotime($q->ccs6)) : '';
            return $q;
        });
        return $data;
    }

    public function import_payment_monitoring($input)
    {
        $file_ids = isset($input['file_no']) ? $input['file_no'] : [];
        $bank_ids = isset($input['bank']) ? $input['bank'] : [];
        $supplier_ids = isset($input['erp_suppliers']) ? $input['erp_suppliers'] : [];
        $unit_id = isset($input['unit']) ? $input['unit'] : null;
        $btb_master_id = isset($input['lc_no']) ? $input['lc_no'] : null;
        $data = BankAcceptanceImport::with(['btb_master:id,lc_number,lc_status,file_id,bank_id,mr_supplier_id,lc_currency,lc_type_id,from_date_id,lc_period,supplier_period','btb_master.from_date','btb_master.lc_type','btb_master.file.buyer','import_masters:id,transp_doc_no1,cm_bank_acpt_id'])
        ->when(count($file_ids) > 0,function($query) use ($file_ids){
            $query->whereHas('btb_master',function($q) use ($file_ids){
                $q->whereIn('file_id',$file_ids);
            });
        })
        ->when(count($bank_ids) > 0,function($query) use ($bank_ids){
            $query->whereHas('btb_master',function($q) use ($bank_ids){
                $q->whereIn('bank_id',$bank_ids);
            });
        })
        ->when(count($supplier_ids) > 0,function($query) use ($supplier_ids){
            $query->whereHas('btb_master',function($q) use ($supplier_ids){
                $q->whereIn('mr_supplier_id',$supplier_ids);
            });
        })
        ->when(!empty($unit_id),function($query) use ($unit_id){
            $query->whereHas('btb_master.file',function($q) use ($unit_id){
                $q->where('hr_unit',$unit_id);
            });
        })
        ->when(!empty($btb_master_id),function($q) use ($btb_master_id){
            $q->where('btb_master_id',$btb_master_id);
        });
        if(isset($input['import_search_dates']) && count($input['import_search_dates']) > 0)
        {
            foreach ($input['import_search_dates'] as $value) {
                // dd($value);
                if(isset($input['export']) && $input['export'] == 'excel')
                {
                    $value = json_decode(collect($value));
                }else{
                    $value = json_decode($value);
                }
                $data = $data->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value){
                    $q->whereBetween($value->search_key,[$value->from_value,$value->to_value])->orderBy($value->search_key,'asc');
                });
            }
        }

        return $data->get();
    }

    public function import_bill_due_summary($input)
    {
        //     $imports = oracle_db()
        //     ->select(
        //             DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
        //             a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6,
        //             a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
        //             a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1,
        //             b.name, SUBSTR(a.fno, 1, 1) AS unit
        //             FROM IMPORT a, comp_lb b, ELC_F_MAIN c
        //             WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL --AND  CCS6 IS NOT NULL
        //             AND ILC_NBR<>'FOC' AND  ITEM<>'MCH'
        //             --and a.FNO=:ff
        //             --AND (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%' OR a.FNO LIKE 'CB%') --
        //             AND c.f_closedt IS NULL
        //             GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P,
        //             a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
        //             ORDER BY ILC_NBR, CCS6")
        //         );

        $query = "SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
        a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6,
        a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
        a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1,
        b.name, SUBSTR(a.fno, 1, 1) AS unit
        FROM IMPORT a, comp_lb b, ELC_F_MAIN c
        WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL --AND  CCS6 IS NOT NULL
         AND ILC_NBR<>'FOC' AND
        ITEM<>'MCH'
            AND c.f_closedt IS NULL";

        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                $from_date = $input['from_date'];
                $to_date   = $input['to_date'];
                $query .= " AND a.ACPDT BETWEEN '$from_date' AND '$to_date'";
            }
        }
        if (isset($input['from_due_date']) && isset($input['to_due_date'])) {
            if(!empty($input['from_due_date']) && !empty($input['to_due_date']))
            {
                $from_due_date = $input['from_due_date'];
                $to_due_date   = $input['to_due_date'];
                $query .= " AND a.DUEDT BETWEEN '$from_due_date' AND '$to_due_date'";
            }
        }

        if (isset($input['file_no']) && !empty($input['file_no'])){
            // $file_no = $input['file_no'];
            $file_no = "'" . implode ( "','", $input['file_no']) . "'";
            $query .= " AND a.FNO IN ($file_no)";
        }
        if (isset($input['bank']) && !empty($input['bank'])){
            // $bank = $input['bank'];
            $bank = "'" . implode ( "','", $input['bank']) . "'";
            $query .= " AND a.BNK IN ($bank)";
        }
        if (isset($input['supplier']) && !empty($input['supplier'])){
            $supplier = "'" . implode ( "','", $input['supplier']) . "'";
            $query .= " AND a.SUPPLIER IN ($supplier)";
        }
        $query .= " GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P,
        a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
        ORDER BY ILC_NBR, CCS6";
        $oracleDB = oracle_db();
        // dd($query);
        $imports = $oracleDB->select(DB::raw($query));
        // $imports = oracle_db()
        // ->select(
        //         DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
        //         a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6,
        //         a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
        //         a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1,
        //         b.name, SUBSTR(a.fno, 1, 1) AS unit
        //         FROM IMPORT a, comp_lb b, ELC_F_MAIN c
        //         WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL --AND  CCS6 IS NOT NULL
        //         AND ILC_NBR<>'FOC' AND  ITEM<>'MCH'
        //         --and a.FNO=:ff
        //         --AND (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%' OR a.FNO LIKE 'CB%') --
        //         AND c.f_closedt IS NULL
        //         GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P,
        //         a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
        //         ORDER BY ILC_NBR, CCS6")
        //     );
        // if (isset($input['supplier']) && !empty($input['supplier'])){
        //     // $supplier = "'" . implode ( "','", $input['supplier']) . "'";
        //     $imports = collect($imports)->whereIn('supplier',$input['supplier']);

        // }
        $imports = collect($imports)->groupBy('fno',true);
        $imports = $imports->map(function ($imports)use($oracleDB) {
            $sales_contracts = $oracleDB->table("ELC_numdt")->where('fno',collect($imports)->first()->fno)->get();
            return [
                'fno' => collect($imports)->first()->fno,
                'sales_contracts' => $sales_contracts ? implode(', ',collect($sales_contracts)->pluck('elcno')->all()) : '',
                'items' => array_values(collect($imports)->all()),
                'total_value' => $imports->sum('value'),
            ];
        });
        // dd($imports);
        return $imports;
    }

    public function bank_advise_monitoring($input)
    {
        $oracleDB = oracle_db();
        //AND (ACPDT IS NOT NULL OR DUEDT IS NOT NULL)
        $imports = $oracleDB->select(
                DB::raw("SELECT DISTINCT  FNO, BYR, ILC_NBR,
                        a.SUPPLIER, ITEM, SUM(FAB_QTY) FAB_QTY, SUM(PKG)PKG, CCS6, NNDDT,
                        ACPDT,DUEDT,A.COD, NEGO_DT, DISCRP_INI_P,
                        DISCRP_INI_D,DISCRP_ACP_D, SUM(VALUE) VALUE, S_MODE, TDD, PMTDT, TDNO1, b.name
                        FROM IMPORT a, comp_lb b
                        WHERE a.supplier=b.cod(+)  and PMTDT IS NULL AND  CCS6 IS NOT NULL AND NNDDT IS NOT NULL AND ILC_NBR<>'FOC' AND ITEM<>'MCH' AND (FNO>'GA905' OR FNO LIKE 'FA%' OR FNO LIKE 'AA%' OR FNO LIKE 'CA%')
                        GROUP BY FNO, BYR, ILC_NBR, SUPPLIER, ITEM, CCS6, NNDDT,ACPDT, DUEDT,A.COD,NEGO_DT,DISCRP_INI_P, DISCRP_INI_D, DISCRP_ACP_D,  S_MODE, TDD, PMTDT, TDNO1, b.name
                        ORDER BY ILC_NBR, CCS6"));

        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                $imports = collect($imports)->whereBetween('nnddt',[$input['from_date'],date('Y-m-d',strtotime('+1 day',strtotime($input['to_date'])))]);
            }
        }

        if (isset($input['file_no']) && !empty($input['file_no'])){
            $imports = collect($imports)->whereIn('fno',$input['file_no']);
        }
        if (isset($input['lc_no']) && !empty($input['lc_no'])){
            $imports = collect($imports)->where('ilc_nbr',$input['lc_no']);
        }
        if (isset($input['supplier']) && !empty($input['supplier'])){
            $imports = collect($imports)->whereIn('supplier',$input['supplier']);
        }

        $imports = collect($imports)->groupBy('fno',true);
        // dd($imports);
        $imports = $imports->map(function ($imports)use($oracleDB) {
            $sales_contracts = $oracleDB->table("ELC_numdt")->where('fno',collect($imports)->first()->fno)->get();


            $import = new stdClass;
            $import->fno = collect($imports)->first()->fno;
            // $import->sales_contracts = $sales_contracts ? implode(', ',collect($sales_contracts)->pluck('elcno')->all()) : '';
            $import->total_value = $imports->sum('value');
            $items = array_values(collect($imports)->map(function($item){

                // $start_date = date('Y-m-d',strtotime($item->nnddt));
                $start_date = date('Y-m-d',strtotime('+3 days',strtotime($item->nnddt)));
                $end_date = date('Y-m-d',strtotime('+20 days',strtotime($start_date)));
                if(!$start_date >= $item->acpdt  && !$item->acpdt <= $end_date)
                {
                    return $item;
                }elseif(!$start_date >= $item->duedt  && !$item->duedt <= $end_date){
                    return $item;
                }
                return null;
            })->filter()->all());
            if(collect($items)->count() > 0)
            {
                $import->items =  $items;
                $imports = $import;
                return $imports;
                // return [
                //     'fno' => collect($imports)->first()->fno,
                //     'sales_contracts' => $sales_contracts ? implode(', ',collect($sales_contracts)->pluck('elcno')->all()) : '',
                //     'items' => array_values(collect($imports)->all()),
                //     'total_value' => $imports->sum('value'),
                // ];
            }
            return null;

        })->filter();
        // dd($imports);
        return $imports;
    }

    public function export_bill_receive($input)
    {

        $data = oracle_db()->table('EXPORT as e')
        // ->join('ELC_F_MAIN as f','e.fno','=','f.fno')
        ->leftjoin('BYER_PAYMENT_PLAN as b','e.byr','=','b.buyer_name')
        ->select('e.*',
            'b.ageing',
            DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as expected_estimate_date"),

        )
        // ->whereNull('f.f_closedt')
        ->where('e.value','>',0)
        ->whereNoTNull('e.vsl_sail');

        if (isset($input['from_bill_date']) && isset($input['to_bill_date'])) {
            if(!empty($input['from_bill_date']) && !empty($input['to_bill_date']))
            {
                $data->whereRaw("to_char(e.vsl_sail,'yyyy-mm-dd') BETWEEN ? AND ?",[$input['from_bill_date'],$input['to_bill_date']]);
            }
        }
        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                $data->whereRaw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') BETWEEN ? AND ?",[$input['from_date'],$input['to_date']]);
            }
        }
        if (isset($input['file_no']) && !empty($input['file_no'])) {
            $data->whereIn('e.fno',$input['file_no']);
        }
        if (isset($input['bank']) && !empty($input['bank'])) {
            $data->whereIn('e.bnk',$input['bank']);
        }
        $data = collect($data->get())->map(function($q){
            $q->file_no = $q->fno ?? ''  ;
            $q->inv_no = $q->invno ?? ''  ;
            $q->inv_dt = $q->invdt ?  date('Y-m-d',strtotime($q->invdt)) : ''  ;
            $q->exp_no = $q->expno ?? ''  ;
            $q->exp_dt = $q->expdt ?  date('Y-m-d',strtotime($q->expdt)) : ''  ;
            $q->buyer = $q->byr ?? ''  ;
            $q->bank = $q->bnk ?? ''  ;
            $q->elc_no = $q->elcno ?? ''  ;
            $q->qy = $q->qy ?? ''  ;
            $q->q_cat = $q->qcat ?? ''  ;
            $q->item = $q->item ?? ''  ;
            $q->gdes = $q->gdes ?? ''  ;
            $q->fb_des = $q->fbdes ?? ''  ;
            $q->pkg = $q->pkg ?? ''  ;
            $q->weight = $q->weight ?? ''  ;
            $q->cbm = $q->cbm ?? ''  ;
            $q->mode = $q->smode ?? ''  ;
            $q->value = $q->value ?? ''  ;
            $q->dest = $q->dest ?? ''  ;
            $q->qty = $q->qty ?? ''  ;
            $q->ex_fty = $q->ex_fty ?  date('Y-m-d',strtotime($q->ex_fty)) : ''  ;
            $q->stfg = $q->stfg ?  date('Y-m-d',strtotime($q->stfg)) : ''  ;
            $q->vsl1 = $q->vsl1 ?? ''  ;
            $q->eta_bd = $q->eta_bd ?? ''  ;
            $q->etd_bd = $q->etd_bd ?? ''  ;
            $q->sco1 = $q->sco1 ?? ''  ;
            $q->tdn1 = $q->tdn1 ?? ''  ;
            $q->td1dt = $q->td1dt ?  date('Y-m-d',strtotime($q->td1dt)) : ''  ;
            $q->sco2 = $q->sco2 ?? ''  ;
            $q->tdn2 = $q->tdn2 ?? ''  ;
            $q->td2_dt = $q->td2dt ?? ''  ;
            $q->hub = $q->hub ?? ''  ;
            $q->vsl2 = $q->vsl2 ?? ''  ;
            $q->etd_hub = $q->etd_hub ?  date('Y-m-d',strtotime($q->etd_hub)) : ''  ;
            $q->eta_dest = $q->eta_dest ?  date('Y-m-d',strtotime($q->eta_dest)) : ''  ;
            $q->doc2consol = $q->doc2consol ?  date('Y-m-d',strtotime($q->doc2consol)) : ''  ;
            $q->tdrdt = $q->tdrdt ?? ''  ;
            $q->icrd = $q->icrd ?? ''  ;
            $q->ds_la = $q->ds_la ?? ''  ;
            $q->la_rd = $q->la_rd ?? ''  ;
            $q->vrd = $q->vrd ?? ''  ;
            $q->visa_no = $q->visano ?? ''  ;
            $q->bsd = $q->bsd ?  date('Y-m-d',strtotime($q->bsd)) : ''  ;
            $q->input_dt = $q->inputdt ?  date('Y-m-d',strtotime($q->inputdt)) : ''  ;
            $q->user_id = $q->userid ?? ''  ;
            $q->cus_noting = $q->cus_noting ?  date('Y-m-d',strtotime($q->cus_noting)) : ''  ;
            $q->vsl_berth = $q->vsl_berth ?  date('Y-m-d',strtotime($q->vsl_berth)) : ''  ;
            $q->bl_date = $q->vsl_sail ?  date('Y-m-d',strtotime($q->vsl_sail)) : ''  ;
            $q->shp_dt = $q->shp_dt ?  date('Y-m-d',strtotime($q->shp_dt)) : ''  ;
            $q->shpline = $q->shpline ?? ''  ;
            $q->ship_bill_no = $q->ship_bill_no ?? ''  ;
            $q->ship_bill_dt = $q->ship_bill_dt ?  date('Y-m-d',strtotime($q->ship_bill_dt)) : ''  ;
            $q->pb_pg_no = $q->pb_pg_no ?? ''  ;
            $q->pb_vl_no = $q->pb_vl_no ?? ''  ;
            $q->doc_sub_2_byr = $q->doc_sub_2_byr ?  date('Y-m-d',strtotime($q->doc_sub_2_byr)) : ''  ;
            $q->ex_dt = $q->ex_dt ?? ''  ;
            $q->cnf_bill_rcv_dt = $q->cnf_bill_rcv_dt ?? ''  ;
            $q->billno = $q->billno ?? ''  ;
            $q->neg_col_dt = $q->negcoldt ?  date('Y-m-d',strtotime($q->negcoldt)) : ''  ;
            $q->dhl_no_bnk = $q->dhlno_bnk ?? ''  ;
            $q->dhl_dt_bnk = $q->dhldt_bnk ?  date('Y-m-d',strtotime($q->dhldt_bnk)) : ''  ;
            $q->discrp_dt = $q->discrpdt ?  date('Y-m-d',strtotime($q->discrpdt)) : ''  ;
            $q->rdt = $q->rdt ?  date('Y-m-d',strtotime($q->rdt)) : ''  ;
            $q->ram = $q->ram ??  '';
            $q->exrate = $q->exrate ?? ''  ;
            $q->fc_amt = $q->fcamt ?? ''  ;
            $q->st_dt = $q->st_dt ?  date('Y-m-d',strtotime($q->st_dt)) : ''  ;
            $q->epz = $q->epz ?? ''  ;
            $q->remrks = $q->remrks ?? ''  ;
            return $q;
        });
        return $data;
    }

    public function export_bill_receive_summary($input)
    {

        $exports = oracle_db()->table('EXPORT as e')
        // ->join('ELC_F_MAIN as f','e.fno','=','f.fno')
        ->leftjoin('BYER_PAYMENT_PLAN as b','e.byr','=','b.buyer_name')
        ->select('e.*',
            'b.ageing',
            DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as expected_estimate_date")
        )
        // ->whereNull('f.f_closedt')
        ->where('e.value','>',0)
        ->whereNoTNull('e.vsl_sail');

        if (isset($input['from_bill_date']) && isset($input['to_bill_date'])) {
            if(!empty($input['from_bill_date']) && !empty($input['to_bill_date']))
            {
                $exports->whereRaw("to_char(e.vsl_sail,'yyyy-mm-dd') BETWEEN ? AND ?",[$input['from_bill_date'],$input['to_bill_date']]);
            }
        }
        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                $exports->whereRaw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') BETWEEN ? AND ?",[$input['from_date'],$input['to_date']]);
            }
        }



        if (isset($input['file_no']) && !empty($input['file_no'])) {
            $exports->whereIn('e.fno',$input['file_no']);
        }
        if (isset($input['bank']) && !empty($input['bank'])) {
            $exports->whereIn('e.bnk',$input['bank']);
        }
        // if (isset($input['inv_no']) && !empty($input['inv_no'])) {
        //     $exports->where('invno',$input['inv_no']);
        // }

        $exports = $exports->get();
        // dd($exports);
        $exports = collect($exports)->groupBy('fno',true)->map(function ($q) {

            return [
                'fno' => collect($q)->first()->fno,
                'buyer' => collect($q)->first()->byr,
                'bank' => collect($q)->first()->bnk,
                'items' => array_values(collect($q)->all()),
                'total_value' => $q->sum('value'),
            ];
        });

        return $exports;
    }

    private function consignmentMonitoringReportFoc($input)
    {
        $foc_lists = DB::table('mbmcomm.import_foc as imfc')
                            ->join('mr_foc as mrfc','imfc.mr_foc_id','mrfc.id')
                            ->join('cm_file as f','imfc.file_id','f.id')
                            ->join('mr_buyer as b','mrfc.buyer_id','b.b_id')
                            ->join('mr_supplier as s','mrfc.supplier_id','s.sup_id')
                            ->leftJoin('mr_country as c', 'c.cnt_id', 'imfc.country')
                            ->leftJoin('mr_foc_item as if', 'if.id', 'imfc.item_id')
                            ->leftJoin('mr_cat_item as i', 'i.id', 'if.item_id')
                            ->leftJoin('currencies as cur', 'cur.id', 'currency_id')
                            ->leftJoin('mbmcomm.setup_shipping_mode as sm','imfc.ship_mode_id','sm.id')
                            ->leftJoin('mbmcomm.setup_vessel_name as fvn','imfc.feeder_vessel','fvn.id')
                            ->leftJoin('mbmcomm.setup_vessel_name as mvn','imfc.mother_vessel','mvn.id')
                            ->leftJoin('mr_port as port','imfc.loading_port','port.id')
                            ->leftJoin('mbmcomm.setup_shipping_company_name as ssc','imfc.ship_co_id','ssc.id')
                            ->where('imfc.fire_incident', '<>',1)
                            ->select('imfc.id',
                            'imfc.fire_incident',
                            'f.file_no',
                            'b.b_shortname as buyer',
                            'imfc.package',
                            's.sup_name as supplier',
                            'c.cnt_name as country',
                            'mrfc.foc_no',
                            'i.item_name as item',
                            'imfc.value',
                            'imfc.doc_type',
                            'imfc.doc_date as doc_recv_date',
                            'imfc.doc_entry_date',
                            'imfc.freight',
                            'imfc.bl_no as master_bl',
                            'imfc.hbl_no as hbl',
                            'imfc.bl_date',
                            'imfc.cbm',
                            'imfc.weight',
                            'fvn.vessel_name as feeder_vessel',
                            'mvn.vessel_name as mother_vessel',
                            'imfc.doc_dispatch_date',
                            'imfc.fac_arrive_date as eta',
                            'imfc.fac_arrive_date as arriving_date',
                            // 'imfc.vsl_berth',
                            'imfc.container_unstuff_date as container_unload_date',
                            'imfc.goods_unstuff_date',
                            'imfc.noting_date',
                            'imfc.assesment_date',
                            'imfc.examine_date',
                            'imfc.delivery_date',
                            'imfc.quantity',
                            'imfc.bank_sub_date',
                            'imfc.outer_vsl as outer',
                            'imfc.doc_date',
                            'imfc.invoice_date',
                            'imfc.invoice_no',
                            'imfc.feeder_voyage_no',
                            'imfc.mother_voyage_no',
                            'imfc.fcl','imfc.epz_id','imfc.ship_mode_id','imfc.fac_arrive_date','imfc.berth_date as vsl_berth',
                            'port.port_name as loading_port',
                            'cur.currency_name as currency',
                            'sm.shipping_mode_name','imfc.unit_id','ssc.ship_company_name as shipping_company');
                                    // ->orderBy('b.b_shortname', 'ASC');

        // Ship mode
        $monitoring_type = array_key_exists('monitoring_type', $input) ? $input['monitoring_type'] : '';

        $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();

        if ($monitoring_type == 'land_road_wise_report') {
            $foc_lists = $foc_lists->where('imfc.ship_mode_id', 4);
        } elseif ($monitoring_type == 'sea_ship_wise_report') {
            $foc_lists = $foc_lists->where('imfc.ship_mode_id', 2);

        } elseif ($monitoring_type == 'air_wise_report') {
            $foc_lists = $foc_lists->where('imfc.ship_mode_id', 1);
        } elseif ($monitoring_type == 'epz_wise_report') {
            $foc_lists = $foc_lists->where('imfc.ship_mode_id', 5);
        }

        // Delivery Date
        if (isset($input['delivery_date']) && $input['delivery_date'] != '') {
            if ($input['delivery_date'] == 'already_delivered') {
                $foc_lists = $foc_lists->where('imfc.delivery_date', '<', date('Y-m-d'));
            }
            if ($input['delivery_date'] == 'not_delivered') {
                $foc_lists = $foc_lists->where(function($q){
                    $q->where('imfc.delivery_date', '>=', date('Y-m-d'))
                    ->orWhere('imfc.delivery_date', '=', null);
                });
            }
        }

        // freight
        if (isset($input['freight']) && $input['freight'] != '') {
            $foc_lists = $foc_lists->where('freight', $input['freight']);
        }
        if (isset($input['shipping_company_id']) && count($input['shipping_company_id']) > 0) {
            $foc_lists = $foc_lists->whereIn('imfc.ship_co_id', $input['shipping_company_id']);
        }

        // bill date
        if (isset($input['from_month_year']) && isset($input['to_month_year']) && $input['from_month_year'] != '' && $input['to_month_year'] != '') {
            $foc_lists = $foc_lists->whereBetween('bl_date', [$input['from_month_year'], $input['to_month_year']]);
        }
        $epzs = Epz::select('id','name')->get()->keyBy('id');
        $foc_lists = $foc_lists->get();
        $containers = DB::table('mbmcomm.import_foc_container')->selectRaw("CONCAT_WS('/',name,size) as name,import_foc_id")->whereIn('import_foc_id',collect($foc_lists)->pluck('id')->all())->get()->groupBy('import_foc_id');


        // Age calculation
        $now = Carbon::now();

        $foc_lists = $foc_lists->map(function($foc) use ($now,$epzs,$units,$containers) {
            $foc->age = 0;
            $foc->fcl_lcl = $foc->fcl == 1 ? 'FCl' : 'LCL';
            // $foc->outer = '';
            $foc->container = isset($containers[$foc->id]) ? implode(', ',collect($containers[$foc->id])->pluck('name')->all()) : null;
            $foc->delivery_point = $foc->unit_id ? (isset($units[$foc->unit_id]) ? $units[$foc->unit_id] : null) : null;
            $foc->epz = $foc->epz_id ? (isset($epzs[$foc->epz_id]) ? $epzs[$foc->epz_id]->name : '') : '';
            if ($foc->ship_mode_id == 1) { // Air: now - fac_arrive_date
                if (!is_null($foc->fac_arrive_date)) {
                    $date = Carbon::createFromFormat('Y-m-d', $foc->fac_arrive_date);
                    $foc->age = $now->diffInDays($date);
                }
            }
            if ($foc->ship_mode_id == 2) { // ship: now - berth_date
                if (!is_null($foc->vsl_berth)) {
                    $date = Carbon::createFromFormat('Y-m-d', $foc->vsl_berth);
                    $foc->age = $now->diffInDays($date);
                }
            }
            if ($foc->ship_mode_id == 5) { // Epz: now - doc_dispatch_date
                if (!is_null($foc->doc_dispatch_date)) {
                    $date = Carbon::createFromFormat('Y-m-d', $foc->doc_dispatch_date);
                    $foc->age = $now->diffInDays($date);
                }
            }

            if ($foc->ship_mode_id == 4) { // Land: now - fac_arrive_date
                if (!is_null($foc->fac_arrive_date)) {
                    $date = Carbon::createFromFormat('Y-m-d', $foc->fac_arrive_date);
                    $foc->age = $now->diffInDays($date);
                }
            }

            return $foc;
        });

        $foc_lists = $foc_lists->sortByDesc('age');

        if ($monitoring_type == 'buyer_wise_report') {
            $foc_lists = $foc_lists->groupBy('buyer');
        }
        return $foc_lists;
    }

    public function consignmentMonitoringReport($input)
    {
        $files = collect(DB::select("SELECT f.file_no as fno,
        (SELECT b.b_shortname FROM cm_sales_contract as sc INNER JOIN mr_buyer as b
        ON sc.mr_buyer_b_id = b.b_id WHERE sc.file_no_id = f.id LIMIT 1) as byr FROM cm_file as f"))->whereNotNull('byr')->pluck('byr','fno')->all();

        $monitoring_type = array_key_exists('monitoring_type', $input) ? $input['monitoring_type'] : '';
        if ($monitoring_type == 'land_road_wise_report') {
            $import_master = ImportMaster::query()
                ->with([
                    'btb_master.file',
                    'btb_master.bank',
                    'btb_master.supplier',
                    'ship_mode',
                    'feeder_vessel',
                    'uom',
                    'epz',
                    'btb_master.has_btb_child_pi.cm_pi',
                    'import_container',
                    'import_child.cm_pi_master_for_buyer',
                    'import_child_manual_pi.cm_pi_master_for_buyer',
                    'shipping_company',
                ])
                ->whereHas('btb_master')
                ->where('ship_mode_id', '=', 4)
                ->where('fire_incident', '<>',1)
                // ->where(function (Builder $builder) {
                //     $builder->where('vsl_berth', '!=', null)
                //     ->orWhere('document_dsp', '!=', null);
                // })
                ->when($input['delivery_date'] != '', function (Builder $builder) use ($input) {
                    if ($input['delivery_date'] == 'already_delivered') {
                        $builder->where('delivery', '<', date('Y-m-d'));
                    } elseif ($input['delivery_date'] == 'not_delivered') {
                        $builder->where(function (Builder $builder) {
                            $builder->where('delivery', '>=', date('Y-m-d'))
                            ->orWhere('delivery', '=', null);
                        });
                    }
                })
                ->when(isset($input['shipping_company_id']) && count($input['shipping_company_id']) > 0, function (Builder $builder) use ($input) {
                    $builder->whereHas('shipping_company', function ($q) use ($input) {
                        $q->whereIn('id', $input['shipping_company_id']);
                    });
                })
                ->when(isset($input['lc_type']) && $input['lc_type'] != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master', function ($q) use ($input) {
                        $q->where('lc_status', $input['lc_type']);
                    });
                })
                ->when(isset($input['file_no']) && isset($input['file_no']) != [], function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.file', function ($q) use ($input) {
                        $q->whereIn('id', $input['file_no']);
                    });
                })
                ->when(isset($input['bank']) && isset($input['bank']) != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.bank', function ($q) use ($input) {
                        $q->where('id', $input['bank']);
                    });
                })
                ->when(isset($input['freight']) && $input['freight'] != '', function (Builder $builder) use ($input) {
                    $builder->where('freight', $input['freight']);
                })
                ->when(isset($input['from_month_year']) && isset($input['to_month_year']) &&$input['from_month_year'] != ''&&$input['to_month_year'] != '', function (Builder $builder) use ($input) {
                    $builder->whereBetween('transp_doc_date', [$input['from_month_year'], $input['to_month_year']]);
                })
                ->get()
                ->groupBy('ship_mode_id');
            return $this->makeShipModeAndEpzReportData($import_master, $files);
        } elseif ($monitoring_type == 'sea_ship_wise_report') {
            $import_master = ImportMaster::query()
                ->with([
                    'btb_master.file',
                    'btb_master.bank',
                    'btb_master.supplier',
                    'ship_mode',
                    'feeder_vessel',
                    'uom',
                    'epz',
                    'btb_master.has_btb_child_pi.cm_pi',
                    'import_container',
                    'import_child.cm_pi_master_for_buyer',
                    'import_child_manual_pi.cm_pi_master_for_buyer',
                    'shipping_company'
                ])
                ->whereHas('btb_master')
                ->where('ship_mode_id', '=', 2)
                ->where('fire_incident', '<>',1)
                // ->where(function (Builder $builder) {
                //     $builder->where('vsl_berth', '!=', null)
                //     ->orWhere('document_dsp', '!=', null);
                // })
                ->when($input['delivery_date'] != '', function (Builder $builder) use ($input) {
                    if ($input['delivery_date'] == 'already_delivered') {
                        $builder->where('delivery', '<', date('Y-m-d'));
                    } elseif ($input['delivery_date'] == 'not_delivered') {
                        $builder->where(function (Builder $builder) {
                            $builder->where('delivery', '>=', date('Y-m-d'))
                            ->orWhere('delivery', '=', null);
                        });
                    }
                })
                ->when(isset($input['shipping_company_id']) && count($input['shipping_company_id']) > 0, function (Builder $builder) use ($input) {
                    $builder->whereHas('shipping_company', function ($q) use ($input) {
                        $q->whereIn('id', $input['shipping_company_id']);
                    });
                })
                ->when(isset($input['lc_type']) && $input['lc_type'] != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master', function ($q) use ($input) {
                        $q->where('lc_status', $input['lc_type']);
                    });
                })
                ->when(isset($input['file_no']) && isset($input['file_no']) != [], function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.file', function ($q) use ($input) {
                        $q->whereIn('id', $input['file_no']);
                    });
                })
                ->when(isset($input['bank']) && isset($input['bank']) != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.bank', function ($q) use ($input) {
                        $q->where('id', $input['bank']);
                    });
                })
                ->when(isset($input['freight']) && $input['freight'] != '', function (Builder $builder) use ($input) {
                    $builder->where('freight', $input['freight']);
                })
                ->when(isset($input['from_month_year']) && isset($input['to_month_year']) &&$input['from_month_year'] != ''&&$input['to_month_year'] != '', function (Builder $builder) use ($input) {
                    $builder->whereBetween('transp_doc_date', [$input['from_month_year'], $input['to_month_year']]);
                })
                ->get()
                ->groupBy('ship_mode_id');

            return $this->makeShipModeAndEpzReportData($import_master,$files);
        } elseif ($monitoring_type == 'air_wise_report') {
            $import_master = ImportMaster::query()
                ->with([
                    'btb_master.file',
                    'btb_master.bank',
                    'btb_master.supplier',
                    'ship_mode',
                    'feeder_vessel',
                    'uom',
                    'epz',
                    'btb_master.has_btb_child_pi.cm_pi',
                    'import_container',
                    'import_child.cm_pi_master_for_buyer',
                    'import_child_manual_pi.cm_pi_master_for_buyer',
                    'shipping_company'
                ])
                ->whereHas('btb_master')
                ->where('ship_mode_id', 1)
                ->where('fire_incident', '<>',1)
                // ->where(function (Builder $builder) {
                //     $builder->where('vsl_berth', '!=', null)
                //     ->orWhere('document_dsp', '!=', null);
                // })
                ->when($input['delivery_date'] != '', function (Builder $builder) use ($input) {
                    if ($input['delivery_date'] == 'already_delivered') {
                        $builder->where('delivery', '<', date('Y-m-d'));
                    } elseif ($input['delivery_date'] == 'not_delivered') {
                        $builder->where(function (Builder $builder) {
                            $builder->where('delivery', '>=', date('Y-m-d'))
                            ->orWhere('delivery', '=', null);
                        });
                    }
                })
                ->when(isset($input['shipping_company_id']) && count($input['shipping_company_id']) > 0, function (Builder $builder) use ($input) {
                    $builder->whereHas('shipping_company', function ($q) use ($input) {
                        $q->whereIn('id', $input['shipping_company_id']);
                    });
                })
                ->when(isset($input['lc_type']) && $input['lc_type'] != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master', function ($q) use ($input) {
                        $q->where('lc_status', $input['lc_type']);
                    });
                })
                ->when(isset($input['file_no']) && isset($input['file_no']) != [], function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.file', function ($q) use ($input) {
                        $q->whereIn('id', $input['file_no']);
                    });
                })
                ->when(isset($input['bank']) && isset($input['bank']) != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.bank', function ($q) use ($input) {
                        $q->where('id', $input['bank']);
                    });
                })
                ->when(isset($input['freight']) && $input['freight'] != '', function (Builder $builder) use ($input) {
                    $builder->where('freight', $input['freight']);
                })
                ->when(isset($input['from_month_year']) && isset($input['to_month_year']) &&$input['from_month_year'] != ''&&$input['to_month_year'] != '', function (Builder $builder) use ($input) {
                    $builder->whereBetween('transp_doc_date', [$input['from_month_year'], $input['to_month_year']]);
                })
                ->get()
                ->groupBy('ship_mode_id');
                // dd($import_master->toArray());
                return $this->airWiseConsignmentReport($import_master, $files);
            // return $this->makeShipModeAndEpzReportData($import_master,$files);
        } elseif ($monitoring_type == 'epz_wise_report') {
            $import_master = ImportMaster::query()
                ->with([
                    'btb_master.file',
                    'btb_master.bank',
                    'btb_master.supplier',
                    'ship_mode',
                    'epz',
                    'feeder_vessel',
                    'uom',
                    'btb_master.has_btb_child_pi.cm_pi',
                    'import_container',
                    'import_child.cm_pi_master_for_buyer',
                    'import_child_manual_pi.cm_pi_master_for_buyer',
                    'shipping_company'
                ])
                ->whereHas('btb_master')
                ->where('ship_mode_id', '=', 5)
                ->where('fire_incident', '<>',1)
                // ->where(function (Builder $builder) {
                //     $builder->where('vsl_berth', '!=', null)
                //     ->orWhere('document_dsp', '!=', null);
                // })
                ->when($input['delivery_date'] != '', function (Builder $builder) use ($input) {
                    if ($input['delivery_date'] == 'already_delivered') {
                        $builder->where('delivery', '<', date('Y-m-d'));
                    } elseif ($input['delivery_date'] == 'not_delivered') {
                        $builder->where(function (Builder $builder) {
                            $builder->where('delivery', '>=', date('Y-m-d'))
                            ->orWhere('delivery', '=', null);
                        });
                    }
                })
                ->orderByDesc('epz_id')
                ->when(isset($input['shipping_company_id']) && count($input['shipping_company_id']) > 0, function (Builder $builder) use ($input) {
                    $builder->whereHas('shipping_company', function ($q) use ($input) {
                        $q->whereIn('id', $input['shipping_company_id']);
                    });
                })
                ->when(isset($input['lc_type']) && $input['lc_type'] != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master', function ($q) use ($input) {
                        $q->where('lc_status', $input['lc_type']);
                    });
                })
                ->when(isset($input['file_no']) && isset($input['file_no']) != [], function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.file', function ($q) use ($input) {
                        $q->whereIn('id', $input['file_no']);
                    });
                })
                ->when(isset($input['bank']) && isset($input['bank']) != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.bank', function ($q) use ($input) {
                        $q->where('id', $input['bank']);
                    });
                })
                ->when(isset($input['freight']) && $input['freight'] != '', function (Builder $builder) use ($input) {
                    $builder->where('freight', $input['freight']);
                })
                ->when(isset($input['from_month_year']) && isset($input['to_month_year']) &&$input['from_month_year'] != ''&&$input['to_month_year'] != '', function (Builder $builder) use ($input) {
                    $builder->whereBetween('transp_doc_date', [$input['from_month_year'], $input['to_month_year']]);
                })
                ->get()
                ->groupBy('epz_id');

            return $this->makeEpzReportData($import_master,$files);
        } elseif ($monitoring_type == 'buyer_wise_report') {
            $import_master = ImportMaster::query()
                ->with([
                    'btb_master.file',
                    'btb_master.supplier',
                    'btb_master.bank',
                    'ship_mode',
                    'epz',
                    'feeder_vessel',
                    'mother_vessel',
                    'uom',
                    'btb_master.has_btb_child_pi.cm_pi',
                    'import_container',
                    'import_child.cm_pi_master_for_buyer',
                    'import_child_manual_pi.cm_pi_master_for_buyer',
                    'shipping_company'
                ])
                ->whereHas('btb_master')
                ->where('fire_incident', '<>',1)
                ->when($input['delivery_date'] != '', function (Builder $builder) use ($input) {
                    if ($input['delivery_date'] == 'already_delivered') {
                        $builder->where('delivery', '<', date('Y-m-d'));
                    } elseif ($input['delivery_date'] == 'not_delivered') {
                        $builder->where(function (Builder $builder) {
                            $builder->where('delivery', '>=', date('Y-m-d'))
                            ->orWhere('delivery', '=', null);
                        });
                    }
                })
                ->when(isset($input['shipping_company_id']) && count($input['shipping_company_id']) > 0, function (Builder $builder) use ($input) {
                    $builder->whereHas('shipping_company', function ($q) use ($input) {
                        $q->whereIn('id', $input['shipping_company_id']);
                    });
                })
                ->when(isset($input['lc_type']) && $input['lc_type'] != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master', function ($q) use ($input) {
                        $q->where('lc_status', $input['lc_type']);
                    });
                })
                ->when(isset($input['file_no']) && isset($input['file_no']) != [], function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.file', function ($q) use ($input) {
                        $q->whereIn('id', $input['file_no']);
                    });
                })
                ->when(isset($input['bank']) && isset($input['bank']) != '', function (Builder $builder) use ($input) {
                    $builder->whereHas('btb_master.bank', function ($q) use ($input) {
                        $q->where('id', $input['bank']);
                    });
                })
                ->when(isset($input['freight']) && $input['freight'] != '', function (Builder $builder) use ($input) {
                    $builder->where('freight', $input['freight']);
                })
                ->when(isset($input['from_month_year']) && isset($input['to_month_year']) &&$input['from_month_year'] != ''&&$input['to_month_year'] != '', function (Builder $builder) use ($input) {
                    $builder->whereBetween('transp_doc_date', [$input['from_month_year'], $input['to_month_year']]);
                })
                ->get();

            return $this->makeBuyerWiseReport($import_master,$files);
        }
    }

    private function airWiseConsignmentReport($queryData, $files) {
        $return = [];
        $queryData->map(function($data, $key) use ($files, &$return) {
            // dump($key);
            collect($data)->map(function($item, $x) use ($files, &$return) {
                $fclInfo = ['0' => 'LCL', '1'=>'FCL'];
                $vesselBerth = $item->ship_mode_id == 3 ? Carbon::createFromDate($item->transp_doc_date) : Carbon::createFromDate($item->vsl_berth);
                $today = Carbon::now();
                $age = ($item->vsl_berth != '' || $item->transp_doc_date != '') && $vesselBerth < $today ? $vesselBerth->diffInDays($today) : 0;
                $return[] = [
                    'ship_mode' => optional($item->ship_mode)->shipping_mode_name,
                    'file_no' => optional(optional($item->btb_master)->file)->file_no,
                    'buyer' => isset($files[optional(optional($item->btb_master)->file)->file_no]) ? $files[optional(optional($item->btb_master)->file)->file_no] : '',
                    'l_c_number' => optional($item->btb_master)->lc_number,
                    'epz' => optional($item->epz)->name,
                    'supplier' => optional(optional($item->btb_master)->supplier)->sup_name,
                    'value' => $item->pkg_value,
                    'container' => $item->import_container->toArray(),
                    'master_bl' => $item->transp_doc_no1,
                    'hbl' => $item->transp_doc_no2,
                    'fcl_lcl' => isset($fclInfo[$item->fcl]) ? $fclInfo[$item->fcl] : null,
                    'cbm' => $item->cubic_measurement,
                    'weight' => $item->weight,
                    'mother_vessel' => optional($item->mother_vessel)->vessel_name,
                    'feeder_vessel' => optional($item->feeder_vessel)->vessel_name,
                    'package' => $item->package .' '.optional($item->uom)->measurement_short_name,
                    'doc_dispatch_date' => $item->document_dsp,
                    'eta' => $item->eta_ctg,
                    'outer' => $item->outer_vsl,
                    'vsl_berth' => $item->vsl_berth,
                    'bl_date' => $item->transp_doc_date,
                    'container_unload_date' => $item->container_unstaff_date,
                    'goods_unstuff_date' => $item->goods_unstaff_date,
                    'age' => $age,
                    'noting_date' => $item->noting,
                    'assesment_date' => $item->assessment,
                    'examine_date' => $item->examine,
                    'delivery_date' => $item->delivery,
                    'arriving_date' => $item->arriving_date,
                    'doc_type' => $item->doc_type,
                    'doc_recv_date' => $item->doc_recv_date,
                    'doc_entry_date' => $item->doc_entry_date,
                    'bank_sub_date' => $item->bank_sub_date,
                    'outer_vsl' => $item->outer_vsl,
                    'invoice_no' => $item->inv_no,
                    'invoice_date' => $item->inv_date,
                    'mother_voyage_no' => $item->mother_voyage_vessel_no,
                    'feeder_voyage_no' => $item->feeder_voyage_vessel_no,
                    'quantity' => $item->fab_qty ?? "",
                    'freight' => $item->freight ?? "",
                    'doc_date' => $item->original_doc_rcv_date ?? "",
                    'country' => $item->country_id ? get_country_name_by_id($item->country_id) : '',
                    'loading_port' => $item->port_id ? (isset($ports[$item->port_id]) ? $ports[$item->port_id] : "") : '',
                    'epz' => optional($item->epz)->name,
                    'shipping_company' => optional($item->shipping_company)->ship_company_name,
                    'currency' => get_currency_name_by_id($item->pkg_currency_id),
                    'item' => isset($item->btb_master) && isset($item->btb_master->mr_cat_id) ? $this->item_name($item->btb_master->mr_cat_id) : '',
                    // 'file_no' => isset($item->btb_master) && isset($item->btb_master->file) && isset($item->btb_master->file->file_no) ?$item->btb_master->file->file_no : '',
                    // 'l_c_number' => optional($item->btb_master)->lc_number,
                    // 'buyer_name' => isset($item->btb_master) && isset($item->btb_master->has_btb_child_pi[0]) && isset($item->btb_master->has_btb_child_pi[0]->cm_pi) && isset($item->btb_master->has_btb_child_pi[0]->cm_pi->mr_buyer_b_id) ? get_buyer_name_by_id($item->btb_master->has_btb_child_pi[0]->cm_pi->mr_buyer_b_id) : '',
                    // 'age' => $age,
                    // 'sup_name' => isset($item->btb_master) && isset($item->btb_master->supplier) && isset($item->btb_master->supplier->sup_name) ? $item->btb_master->supplier->sup_name : '',
                    // 'country' => get_country_name_by_id($item->country_id),
                    // 'item' => isset($item->btb_master) && isset($item->btb_master->mr_cat_id) ? get_item_cat_name_by_id($item->btb_master->mr_cat_id) : '',
                    // 'package' => $item->package ?? "",
                    // 'value' => $item->pkg_value ?? "",
                    // 'weight' => $item->weight ?? "",
                    // 'quantity' => $item->fab_qty ?? "",
                    // 'bl_no' => $item->transp_doc_no1 ?? "",
                    // 'hbl_no' => $item->transp_doc_no2 ?? "",
                    // 'bl_date' => $item->transp_doc_date ?? "",
                    // 'doc_type' => $item->doc_type ?? "",
                    // 'doc_recv_date' => $item->doc_recv_date ?? "",
                    // 'doc_dispatch_date' => $item->document_dsp ?? "",
                    // 'bank_sub_date' => $item->bank_sub_date ?? "",
                    // 'cargo_arrive_date' => $item->eta_ctg ?? "",
                    // 'berth_date' => $item->vsl_berth ?? "",
                    // 'noting_date' => $item->noting ?? "",
                    // 'assesment_date' => $item->assessment ?? "",
                    // 'examine_date' => $item->examine ?? "",
                    // 'delivery_date' => $item->delivery ?? "",
                    // 'eta_ctg' => $item->eta_ctg ?? "",
                    // 'outer_vsl' => $item->outer_vsl ?? "",
                    // // 'consignment_unstuff_date' => '',
                    // // 'goods_unstuff_date' => '',
                    // 'doc_date' => $item->original_doc_rcv_date ?? "",
                    // 'freight' => $item->freight ?? "",
                    // 'invoice_date' => $item->inv_date ?? "",
                    // 'feede_vessel_name' => isset($item->feeder_vessel) && isset($item->feeder_vessel->vessel_name) ? $item->feeder_vessel->vessel_name : '',
                    // 'feeder_voyage_no' => $item->feeder_voyage_vessel_no ?? "",
                    // // 'mother_vessel_name' => '',
                    // 'mother_voyage_no' => $item->mother_voyage_vessel_no ?? "",
                    // 'vsl_berth' => $item->vsl_berth ?? "",
                    // 'loading_port' => $item->port_id ?? "",
                    // 'currency' => get_currency_name_by_id($item->pkg_currency_id)

                ];

            });

        });
        return $return;

    }

    private function makeBuyerWiseReport($queryData,$files)
    {
        $report_data = [];
        $buyers = [];
        foreach ($queryData ?? [] as $key => $import_data) {
            $item_array = optional($import_data->btb_master)->mr_cat_id;
            if($item_array == '1')
            {
                $item = 'FAB';
            }elseif ($item_array == 2) {
                $item = 'ACC';
            }elseif ($item_array == '1,2') {
               $item = 'FAB & ACC';
            }elseif ($item_array == '1,3') {
                $item = 'FAB & ACC';
            }else{
                $item = 'ACC';
            }
            // $item = '';
            // if (count($item_array) > 1){
            //     $item = $item_array[0] == 1 && $item_array[1] == 2 ? 'Fab & Acc' : 'Acc & Fab';
            // }else{
            //     $item = $item_array[0] == 1 ? 'Fab' : ($item_array[0] == 2 ? 'Acc' : '');
            // }
            /*$buyer_id = optional(optional(optional(optional($import_data->btb_master)->has_btb_child_pi)->first())->cm_pi_master)->mr_buyer_b_id;*/
            // if ($import_data->pi_type == 1){
            //     $buyer_id = optional(optional(optional($import_data->import_child_manual_pi)->first())->cm_pi_master_for_buyer)->mr_buyer_b_id;
            // }else{
            //     $buyer_id = optional(optional(optional($import_data->import_child)->first())->cm_pi_master_for_buyer)->mr_buyer_b_id;
            // }
            $buyer = isset($files[optional(optional($import_data->btb_master)->file)->file_no]) ? $files[optional(optional($import_data->btb_master)->file)->file_no] : '';
            $report_data[] = [
                'buyer' => $buyer,
                'file_no' => optional(optional($import_data->btb_master)->file)->file_no,
                'bank' => optional(optional($import_data->btb_master)->bank)->short_code,
                'lc_number' => optional($import_data->btb_master)->lc_number,
                'supplier' => optional(optional($import_data->btb_master)->supplier)->sup_name,
                'consignment_value' => $import_data->pkg_value,
                'item' => $item,
                'pkg' => $import_data->package .' '.optional($import_data->uom)->measurement_short_name,
                'mother_vessel' => optional($import_data->mother_vessel)->vessel_name,
                'container_and_size' => $import_data->import_container->toArray(),
                'bl' => $import_data->transp_doc_no1,
                'bl_date' => $import_data->transp_doc_date,
                'feeder_vessel' => optional($import_data->feeder_vessel)->vessel_name,
                'eta' => $import_data->eta_ctg,
                'outer' => $import_data->outer_vsl,
                'cbm' => $import_data->cubic_measurement,
                'weight' => $import_data->weight,
                'document_dispatch' => $import_data->document_dsp,
                'delivery_date' => $import_data->delivery,
                'shipping_company' => optional($import_data->shipping_company)->ship_company_name,
            ];
            array_push($buyers, $buyer);
        }


        // $buyers = Buyer::query()->whereIn('b_shortname', $buyers)->select('b_id', 'b_name', 'b_shortname')->get();
        // $report_format_data = [];
        $report_format_data = collect($report_data)->groupBy('buyer')->all();
        // foreach ($buyerGroup as $key => $report){
        //     $buyer_name = optional($buyers->where('b_id', $key)->first())->b_shortname??'';
        //     $report_format_data[$buyer_name] = $report;
        // }
        return $report_format_data;
    }

    private function makeEpzReportData($queryData,$files)
    {
        $data = [];
        $data['report_data'] = [];
        $epzs = Epz::query()->get();
        // $buyers = Buyer::query()->get(['b_shortname', 'b_id']);

        foreach ($queryData as $key => $epz_group){
            foreach ($epz_group as $import_data){

                $epz_name = optional($epzs->where('id', $key)->first())->name ?? '';
                $fclInfo = ['0'=>'LCL','1' => 'FCL'];
                $vesselBerth = $import_data->ship_mode_id == 3 ? Carbon::createFromDate($import_data->transp_doc_date) : Carbon::createFromDate($import_data->vsl_berth);
                $today = Carbon::now();
                $age = ($import_data->vsl_berth != '' || $import_data->transp_doc_date != '') && $vesselBerth < $today ? $vesselBerth->diffInDays($today) : 0;

                $data['report_data'][$epz_name][] = [
                    'ship_mode' => optional($import_data->ship_mode)->shipping_mode_name,
                    'file_no' => optional(optional($import_data->btb_master)->file)->file_no,
                    'buyer' => isset($files[optional(optional($import_data->btb_master)->file)->file_no]) ? $files[optional(optional($import_data->btb_master)->file)->file_no] : '',
                    'l_c_number' => optional($import_data->btb_master)->lc_number,
                    'epz' => optional($import_data->epz)->name,
                    'supplier' => optional(optional($import_data->btb_master)->supplier)->sup_name,
                    'value' => $import_data->pkg_value,
                    'container' => $import_data->import_container->toArray(),
                    'delivery_challan_no' => $import_data->transp_doc_no1,
                    'hbl' => $import_data->transp_doc_no2,
                    'fcl_lcl' => isset($fclInfo[$import_data->fcl]) ? $fclInfo[$import_data->fcl] : null,
                    'cbm' => $import_data->cubic_measurement,
                    'weight' => $import_data->weight,
                    'mother_vessel' => optional($import_data->mother_vessel)->vessel_name,
                    'feeder_vessel' => optional($import_data->feeder_vessel)->vessel_name,
                    'package' => $import_data->package .' '.optional($import_data->uom)->measurement_short_name,
                    'doc_dispatch_date' => $import_data->document_dsp,
                    'eta' => $import_data->eta_ctg,
                    'outer' => $import_data->outer_vsl,
                    'vsl_berth' => $import_data->vsl_berth,
                    'challan_date' => $import_data->transp_doc_date,
                    'container_unload_date' => $import_data->container_unstaff_date,
                    'goods_unstuff_date' => $import_data->goods_unstaff_date,
                    'age' => $age,
                    'noting_date' => $import_data->noting,
                    'assesment_date' => $import_data->assessment,
                    'examine_date' => $import_data->examine,
                    'delivery_date' => $import_data->delivery,
                    'arriving_date' => $import_data->arriving_date,
                    'doc_type' => $import_data->doc_type,
                    'doc_recv_date' => $import_data->doc_recv_date,
                    'doc_entry_date' => $import_data->doc_entry_date,
                    'bank_sub_date' => $import_data->bank_sub_date,
                    'outer_vsl' => $import_data->outer_vsl,
                    'invoice_no' => $import_data->inv_no,
                    'invoice_date' => $import_data->inv_date,
                    'mother_voyage_no' => $import_data->mother_voyage_vessel_no,
                    'feeder_voyage_no' => $import_data->feeder_voyage_vessel_no,
                    'quantity' => $import_data->fab_qty ?? "",
                    'freight' => $import_data->freight ?? "",
                    'doc_date' => $import_data->original_doc_rcv_date ?? "",
                    'country' => $import_data->country_id ? get_country_name_by_id($import_data->country_id) : '',
                    'loading_port' => $import_data->port_id ? (isset($ports[$import_data->port_id]) ? $ports[$import_data->port_id] : "") : '',
                    'epz' => optional($import_data->epz)->name,
                    'currency' => get_currency_name_by_id($import_data->pkg_currency_id),
                    'shipping_company' => optional($import_data->shipping_company)->ship_company_name,
                    'item' => isset($import_data->btb_master) && isset($import_data->btb_master->mr_cat_id) ? $this->item_name($import_data->btb_master->mr_cat_id) : '',
                ];
            }
        }

        return $data['report_data'];
    }

    private function makeShipModeAndEpzReportData($queryData,$files)
    {
        $data = [];
        $data['report_data'] = [];
        $ports = DB::table('mr_port')->pluck('port_name','id');
        $ship_mode = SetupShippingMode::query()->get();
        // $buyers = Buyer::query()->get(['b_shortname', 'b_id']);

        foreach ($queryData as $key => $ship_mode_group){
            foreach ($ship_mode_group as $import_data){

                $shipping_mode_name = $ship_mode->where('id', $key)->first()->shipping_mode_name;
                /*$buyer_id = optional(optional(optional(optional($import_data->btb_master)->has_btb_child_pi)->first())->cm_pi_master)->mr_buyer_b_id;
                $buyer_info = optional($buyers->where('b_id', $buyer_id))->first()->b_shortname??''; //optional(buyer_by_id()->get($buyer_id))->b_shortname;*/

                /*$buyer_id = optional(optional(optional($import_data->import_child)->first())->cm_pi_master_for_buyer)->mr_buyer_b_id;*/
                // if ($import_data->pi_type == 1){
                //     $buyer_id = optional(optional(optional($import_data->import_child_manual_pi)->first())->cm_pi_master_for_buyer)->mr_buyer_b_id;
                // }else{
                //     $buyer_id = optional(optional(optional($import_data->import_child)->first())->cm_pi_master_for_buyer)->mr_buyer_b_id;
                // }
                // $buyer_info = optional($buyers->where('b_id', $buyer_id))->first()->b_shortname??'';

                $fclInfo = ['0'=>'LCL','1'=> 'FCL'];
                $vesselBerth = $import_data->ship_mode_id == 3 ? Carbon::createFromDate($import_data->transp_doc_date) : Carbon::createFromDate($import_data->vsl_berth);
                $today = Carbon::now();
                $age = ($import_data->vsl_berth != '' || $import_data->transp_doc_date != '') && $vesselBerth < $today ? $vesselBerth->diffInDays($today) : 0;

                $data['report_data'][$shipping_mode_name][] = [
                    'ship_mode' => optional($import_data->ship_mode)->shipping_mode_name,
                    'file_no' => optional(optional($import_data->btb_master)->file)->file_no,
                    'buyer' => isset($files[optional(optional($import_data->btb_master)->file)->file_no]) ? $files[optional(optional($import_data->btb_master)->file)->file_no] : '',
                    'l_c_number' => optional($import_data->btb_master)->lc_number,
                    'epz' => optional($import_data->epz)->name,
                    'supplier' => optional(optional($import_data->btb_master)->supplier)->sup_name,
                    'value' => $import_data->pkg_value,
                    'container' => $import_data->import_container->toArray(),
                    'master_bl' => $import_data->transp_doc_no1,
                    'hbl' => $import_data->transp_doc_no2,
                    'fcl_lcl' => isset($fclInfo[$import_data->fcl]) ? $fclInfo[$import_data->fcl] : null,
                    'cbm' => $import_data->cubic_measurement,
                    'weight' => $import_data->weight,
                    'mother_vessel' => optional($import_data->mother_vessel)->vessel_name,
                    'feeder_vessel' => optional($import_data->feeder_vessel)->vessel_name,
                    'package' => $import_data->package .' '.optional($import_data->uom)->measurement_short_name,
                    'doc_dispatch_date' => $import_data->document_dsp,
                    'eta' => $import_data->eta_ctg,
                    'outer' => $import_data->outer_vsl,
                    'vsl_berth' => $import_data->vsl_berth,
                    'bl_date' => $import_data->transp_doc_date,
                    'container_unload_date' => $import_data->container_unstaff_date,
                    'goods_unstuff_date' => $import_data->goods_unstaff_date,
                    'age' => $age,
                    'noting_date' => $import_data->noting,
                    'assesment_date' => $import_data->assessment,
                    'examine_date' => $import_data->examine,
                    'delivery_date' => $import_data->delivery,
                    'arriving_date' => $import_data->arriving_date,
                    'doc_type' => $import_data->doc_type,
                    'doc_recv_date' => $import_data->doc_recv_date,
                    'doc_entry_date' => $import_data->doc_entry_date,
                    'bank_sub_date' => $import_data->bank_sub_date,
                    'outer_vsl' => $import_data->outer_vsl,
                    'invoice_no' => $import_data->inv_no,
                    'invoice_date' => $import_data->inv_date,
                    'mother_voyage_no' => $import_data->mother_voyage_vessel_no,
                    'feeder_voyage_no' => $import_data->feeder_voyage_vessel_no,
                    'quantity' => $import_data->fab_qty ?? "",
                    'freight' => $import_data->freight ?? "",
                    'doc_date' => $import_data->original_doc_rcv_date ?? "",
                    'country' => $import_data->country_id ? get_country_name_by_id($import_data->country_id) : '',
                    'loading_port' => $import_data->port_id ? (isset($ports[$import_data->port_id]) ? $ports[$import_data->port_id] : "") : '',
                    'epz' => optional($import_data->epz)->name,
                    'currency' => get_currency_name_by_id($import_data->pkg_currency_id),
                    'shipping_company' => optional($import_data->shipping_company)->ship_company_name,
                    'item' => isset($import_data->btb_master) && isset($import_data->btb_master->mr_cat_id) ? $this->item_name($import_data->btb_master->mr_cat_id) : '',
                ];
            }
        }

        return $data['report_data'];
    }

    private function item_name($mr_cat_id)
    {
        $item = '';
        if($mr_cat_id == 1)
        {
            $item = 'Fabric';
        }elseif (in_array($mr_cat_id,[2,3]) || in_array($mr_cat_id,[3,2]) ) {
            $item = 'Accessories';
        }elseif (in_array($mr_cat_id,[1,2,3]) || in_array($mr_cat_id,[1,2]) || in_array($mr_cat_id,[1,3]) || in_array($mr_cat_id,[2,1]) || in_array($mr_cat_id,[3,1]) ) {
            $item = 'Fabric &amp; Accessories';
        }elseif ($mr_cat_id == 4) {
            $item = 'Machine';
        }elseif ($mr_cat_id == 5) {
            $item = 'Chemical';
        }
        return $item;
    }


    public function import_vat_return_report($input)
    {

        $data = collect([]);
        $from_date = $to_date = '';
        $type = isset($input['consignment_type']) ? ($input['consignment_type'] == 1 ? 'Local' : 'Foreign') : 'Local';

        if(isset($input['from_date']) && !empty($input['from_date']))
        {
            $from_date = $input['from_date'];
        }
        if(isset($input['to_date']) && !empty($input['to_date']))
        {
            $to_date = $input['to_date'];
        }
        $consignments = DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
        ->leftJoin('bank as bnk','btb.bank_id','bnk.id')
        ->leftJoin('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->leftJoin('cm_file as f','btb.file_id','f.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm','im.ship_mode_id','sm.id')
        ->leftJoin('mbmcomm.bill_of_entries as be','im.id','be.import_master_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as sc','im.ship_company_id','sc.id')
        ->select('f.file_no','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','btb.lc_number as ilc_number',
        'sm.shipping_mode_name as ship_mode','sup.sup_name as supplier_name','im.inv_no as invoice_no','im.inv_date as invoice_date',
        'im.package as pkg','im.pkg_value as value','im.fab_qty as fabric_qty','sc.ship_company_name as company','be.entry_no as ben',
        'be.entry_date as bed',DB::raw("CASE WHEN im.assessment IS NULL THEN im.hscode ELSE be.hs_code END as hs_code"),'im.assessment as assesment_date','bnk.short_code as bank',DB::raw("CASE WHEN btb.mr_cat_id = '2,3' THEN 'ACC'
        WHEN btb.mr_cat_id = '1' THEN 'FAB' WHEN btb.mr_cat_id = '2' THEN 'ACC' WHEN btb.mr_cat_id = '3' THEN 'ACC' ELSE 'FAB & ACC' END AS item"),
        DB::raw("(SELECT b.b_shortname FROM cm_sales_contract as s LEFT JOIN mr_buyer as b ON s.mr_buyer_b_id=b.b_id
        WHERE s.file_no_id = btb.file_id LIMIT 1) as buyer"))

        ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
            $q->whereIn('btb.file_id',$input['file_no']);
        });
        if($type == 'Foreign')
        {
            $consignments->whereNotNull('im.assessment')
            ->when(!empty($from_date) && !empty($to_date),function($q) use ($from_date,$to_date){
                $q->whereBetween('im.assessment',[$from_date,$to_date]);
            })
            ->orderBy('im.assessment','asc');
        }else{
            $consignments->whereNull('im.assessment')->where('btb.lc_status','Local')
            ->when(!empty($from_date) && !empty($to_date),function($q) use ($from_date,$to_date){
                $q->whereBetween('im.transp_doc_date',[$from_date,$to_date]);
            })
            ->orderBy('im.transp_doc_date','asc');
        }
        $consignments = $consignments->get();

        $focs = DB::table('mbmcomm.import_foc as imf')
        ->leftJoin('cm_file as f','imf.file_id','f.id')
        ->leftJoin('cm_sales_contract as s','imf.sales_contract_id','s.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm','imf.ship_mode_id','sm.id')
        ->leftJoin('mr_supplier as sup','imf.supplier_sup_id','sup.sup_id')
        ->select('f.file_no','imf.bl_no','imf.bl_date',DB::raw("'FOC' as ilc_number"),
        'sm.shipping_mode_name as ship_mode','sup.sup_name as supplier_name','imf.invoice_no','imf.invoice_date',
        'imf.package as pkg','imf.value','imf.quantity as fabric_qty',DB::raw("'-' as company"),DB::raw("'-' as ben"),
        DB::raw("'-' as bed"),DB::raw("'-' as hs_code"),'imf.assesment_date',DB::raw("'-' as bank"),DB::raw("CASE WHEN imf.item_id = '2' THEN 'ACC'
        WHEN imf.item_id = '1' THEN 'FAB' ELSE 'FAB & ACC' END AS item"),DB::raw("(SELECT b.b_shortname FROM cm_sales_contract as s LEFT JOIN mr_buyer as b ON s.mr_buyer_b_id=b.b_id WHERE s.file_no_id = imf.file_id LIMIT 1) as buyer"))

        ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
            $q->whereIn('imf.file_id',$input['file_no']);
        });
        if($type == 'Foreign')
        {
            $focs->whereNotNull('imf.assesment_date')
            ->when(!empty($from_date) && !empty($to_date),function($q) use ($from_date,$to_date){
                $q->whereBetween('imf.assesment_date',[$from_date,$to_date]);
            })
            ->orderBy('imf.assesment_date');
        }else{
            $focs->whereNull('imf.assesment_date')
            ->when(!empty($from_date) && !empty($to_date),function($q) use ($from_date,$to_date){
                $q->whereBetween('imf.bl_date',[$from_date,$to_date]);
            })
            ->orderBy('imf.bl_date','asc');
        }
        $focs = $focs->get();
        $data = $data->merge($consignments);
        $data = $data->merge($focs);
        return $type == 'Foreign' ? collect($data)->sortBy(function($col) {
            return $col->assesment_date;
        })->values() : collect($data)->sortBy(function($col) {
            return $col->bl_date;
        })->values();

    }

    public function import_delivery_not_done($input)
    {
        $LcAmendDate = isset($input['from_date']) && !empty($input['from_date']) ? $input['from_date'] : null;
        // $receiveDate = isset($input['to_date']) && !empty($input['to_date']) ? $input['to_date'] : null;

        $amend_data = DB::table('mbmcomm.import_child_pi as icp')
        ->join('mbmcomm.import_child as ic','icp.import_child_id','ic.id')
        ->join('mbmcomm.btb_child_pi as bcp','icp.cm_pi_master_id','bcp.cm_pi_master_id')
        ->join('mbmcomm.btb_child as bc','bcp.btb_child_id','bc.id')
        ->when($LcAmendDate,function($q) use ($LcAmendDate){
            $q->where('bc.amend_date','<=',$LcAmendDate);
        })
        ->groupBy('ic.import_id')
        ->select('bc.amend_date','ic.import_id','bc.amend_no','bc.id as amend_id','bc.lc_charge','bc.amend_value')
        ->get()->keyBy('import_id');
        $amendIds = collect($amend_data)->pluck('amend_id')->unique()->filter()->toArray();
        $insurance_data = DB::table('mbmcomm.btb_child_insurance')->whereIn('btb_child_id',$amendIds)
        ->selectRaw("btb_child_id,SUM(insurance_charge) as insurance_charge")->where('insurance_charge','>',0)->groupBy('btb_child_id')->get()->keyBy('btb_child_id');

        $ImportIds = $amend_data->pluck('import_id')->unique()->toArray();

        $imports = DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.cm_bank_acceptance_imp as ba','im.cm_bank_acpt_id','ba.id')
        ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
        ->leftJoin('bank as bnk','btb.bank_id','bnk.id')
        ->leftJoin('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->leftJoin('cm_file as f','btb.file_id','f.id')
        ->leftJoin('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm','im.ship_mode_id','sm.id')
        ->leftJoin('mbmcomm.bill_of_entries as be','im.id','be.import_master_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as sc','im.ship_company_id','sc.id')
        ->leftJoin('currencies as c','btb.lc_currency','c.id')
        ->select('f.file_no','im.id','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','im.btb_master_id','btb.lc_number as ilc_number','btb.total_amend_amount as lc_value',
        'u.hr_unit_short_name as unit','btb.lc_period as applicant_payment_term_at_bank','ba.acceptance_date','ba.bank_bill_no','ba.due_date','ba.supplier_due_date',
        'sm.shipping_mode_name as ship_mode','sup.sup_name as supplier_name','im.inv_no as invoice_no','im.inv_date as invoice_date',
        'im.package as pkg','im.pkg_value as value','im.fab_qty as fabric_qty','sc.ship_company_name as company','be.entry_no as ben',
        'be.entry_date as bed','be.hs_code','im.assessment as assesment_date','bnk.short_code as bank','c.currency_name as currency',
        'ba.acceptance_comm','btb.lc_status','btb.lc_currency','ba.value as accp_value',
        'im.delivery as delivery_date','btb.lc_date','btb.lc_type_id',
        DB::raw("CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         ELSE 'FAB & ACC' END AS item"),)
         ->when(count($ImportIds) > 0, function ($q) use ($ImportIds) {
            $q->whereIn('im.id', $ImportIds);
        })
        ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
            $q->whereIn('btb.file_id',$input['file_no']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->whereIn('btb.bank_id',$input['bank']);
        })
        ->when(isset($input['erp_suppliers']) && !empty($input['erp_suppliers']),function($q) use ($input){
            $q->whereIn('btb.mr_supplier_id',$input['erp_suppliers']);
        })
        ->when(isset($input['unit_id']) && !empty($input['unit_id']),function($q) use ($input){
            $q->whereIn('f.hr_unit',$input['unit_id']);
        })
        ->when($LcAmendDate,function($q) use ($LcAmendDate){
            $q->where(function($p) use ($LcAmendDate){
                $p->whereNull('im.delivery')->orWhere('im.delivery','>',$LcAmendDate);
            });
        })
        ->orderBy('im.id')
        ->get();

        $currencies = DB::table('currencies')->pluck('currency_name','id')->toArray();
        $lc_types = DB::table('mbmcomm.setup_lc_type')->pluck('lc_type_name','id')->toArray();

        return [
            'imports' => $imports,
            'total_value' => $imports->sum('value'),
            'amend_data' => $amend_data,
            'insurance_data' => $insurance_data,
            'currencies' => $currencies,
            'lc_types' => $lc_types,
        ];
    }
    public function import_history_report($input)
    {
        $exchange_rates = [];
        if(isset($input['import_date_type']) && !empty($input['import_date_type']) && !empty($input['from_date']) && !empty($input['to_date']))
        {
            $exchange_rates = DB::table("pms.exchange_rates")->whereBetween('datetime',[$input['from_date'].' 00:00:01',$input['to_date'].' 23:59:59'])
            ->selectRaw("DATE_FORMAT(datetime,'%Y-%m-%d') as date,currency_id,rates")->get()->groupBy('date')->map(function($q){
                $data =  $q->first();
                return [
                    'currency_id' => $data->currency_id,
                    'date' => $data->date,
                    'rates' => $data->rates ? collect(json_decode($data->rates,true))->map(function($r){
                        return  isset($r['rate']) ? $r['rate'] : (isset($r['buying_rate']) ? $r['buying_rate'] : 0);
                    }) : [],
                ];
            });
        }

        $imports = DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
        ->leftJoin('bank as bnk','btb.bank_id','bnk.id')
        ->leftJoin('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->leftJoin('mr_country as cnt','sup.cnt_id','cnt.cnt_id')
        ->leftJoin('cm_file as f','btb.file_id','f.id')
        ->leftJoin('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm','im.ship_mode_id','sm.id')
        ->leftJoin('mbmcomm.bill_of_entries as be','im.id','be.import_master_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as sc','im.ship_company_id','sc.id')
        ->leftJoin('currencies as c','btb.lc_currency','c.id')
        ->select('f.file_no','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','im.btb_master_id','btb.lc_number as ilc_number','btb.total_amend_amount as lc_value','cnt.cnt_name as country',
        'u.hr_unit_short_name as unit','btb.lc_period as applicant_payment_term_at_bank',
        'sm.shipping_mode_name as ship_mode','sup.sup_name as supplier_name','im.inv_no as invoice_no','im.inv_date as invoice_date',
        'im.package as pkg','im.pkg_value as value','im.fab_qty as fabric_qty','sc.ship_company_name as company','be.entry_no as ben','btb.lc_currency',
        'be.entry_date as bed','be.hs_code','im.assessment as assesment_date','bnk.short_code as bank','c.currency_name as currency','im.delivery as delivery_date',
        DB::raw("CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         ELSE 'FAB & ACC' END AS item"))
        ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
            $q->whereIn('btb.file_id',$input['file_no']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->whereIn('btb.bank_id',$input['bank']);
        })
        ->when(isset($input['erp_suppliers']) && !empty($input['erp_suppliers']),function($q) use ($input){
            $q->whereIn('btb.mr_supplier_id',$input['erp_suppliers']);
        })
        ->when(isset($input['unit_id']) && !empty($input['unit_id']),function($q) use ($input){
            $q->whereIn('f.hr_unit',$input['unit_id']);
        })
        ->when(isset($input['import_date_type']) && !empty($input['import_date_type']) && !empty($input['from_date']) && !empty($input['to_date']),function($q) use ($input){
            if($input['import_date_type'] == 1)
            {
                $q->whereBetween('im.transp_doc_date',[$input['from_date'],$input['to_date']]);
            }elseif($input['import_date_type'] == 2)
            {
                $q->whereBetween('im.delivery',[$input['from_date'],$input['to_date']]);
            }
        })
        ->orderBy('im.id')
        ->get()->map(function($q) use ($exchange_rates){
            $q->exc_rate = $q->lc_currency &&  $q->lc_currency == 1 ? ($exchange_rates[$q->bl_date]['rates'][2] ?? 0) : ($exchange_rates[$q->bl_date]['rates'][$q->lc_currency] ?? 0);
            $q->bdt_value = number_format($q->exc_rate * $q->value,2,'.','');
            return $q;
        });

        return [
            'imports' => $imports,
            'total_value' => $imports->sum('value'),
        ];
    }

    public function import_acceptance_monitoring_report($input)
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
        $units      = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $data = DB::table("mbmcomm.cm_bank_acceptance_imp as a")
        ->join('mbmcomm.btb_master as btb','a.btb_master_id','btb.id')
        ->join('bank as bnk','btb.bank_id','bnk.id')
        ->join('cm_file as f','btb.file_id','f.id')
        ->join('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
            $q->whereIn('btb.file_id',$input['file_no']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->whereIn('btb.bank_id',$input['bank']);
        })
        ->when(isset($input['erp_suppliers']) && !empty($input['erp_suppliers']),function($q) use ($input){
            $q->whereIn('btb.mr_supplier_id',$input['erp_suppliers']);
        })
        ->when(isset($input['lc_no']) && !empty($input['lc_no']),function($q) use ($input){
            $q->whereIn('btb.id',$input['lc_no']);
        })
        ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
            $q->where('f.hr_unit', $input['unit']);
        })
        ->when(isset($input['item']) && !empty($input['item']) && in_array($input['item'],['Chemical','Machinaries']),function($q) use ($input,$btbTyeps){
            $q->where('btb.btb_type',array_search($input['item'], $btbTyeps));
        });
        if(isset($input['import_search_dates']) && count($input['import_search_dates']) > 0)
        {
            foreach ($input['import_search_dates'] as $value) {
                // dd($value);
                if(isset($input['export']) && $input['export'] == 'excel')
                {
                    $value = json_decode(collect($value));
                }else{
                    $value = json_decode($value);
                }
                $data = $data->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value){
                    $q->whereBetween('a.'.$value->search_key,[$value->from_value,$value->to_value])->orderBy($value->search_key,'asc');
                });
            }
        }
        $data = $data->select('btb.id','f.file_no','btb.lc_number','btb.total_amend_amount as lc_value','btb.btb_type',
        'sup.sup_name as supplier_name','bnk.short_code as bank','btb.lc_period as applicant_payment_term_at_bank','sup.cnt_id','f.hr_unit as unit_id',
        'btb.supplier_period as supplier_payment_term','btb.from_date_id','btb.lc_currency as currency','btb.lc_status as status','btb.lc_type_id','btb.lc_date',
        'a.bank_bill_no','a.value','a.acceptance_date','a.due_date','a.supplier_due_date','a.exchange_rate','a.acceptance_comm','a.days_of_int','a.interest_rate',
        'a.interest_amount','a.dad_amount','a.dad_date','a.reimbursement_charge','a.id as acceptance_id',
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
            $value->unit            = $units[$value->unit_id] ?? null;
            $value->country         = $counties[$value->cnt_id] ?? null;
            $value->lc_type         = $lc_types[$value->lc_type_id] ?? null;
            $value->tenor           = $tenor[$value->from_date_id] ?? null;
            $value->currency        = $currencies[$value->currency] ?? null;
            $value->consignments    = $imports[$value->acceptance_id] ?? [];
            $value->lc_number = (string) $value->lc_number;
        }
        unset($value);

        return $data;
    }
    public function import_outstanding_report($input)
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
        $units      = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $data = DB::table("mbmcomm.cm_bank_acceptance_imp as a")
        ->join('mbmcomm.btb_master as btb','a.btb_master_id','btb.id')
        ->join('bank as bnk','btb.bank_id','bnk.id')
        ->join('cm_file as f','btb.file_id','f.id')
        ->join('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
            $q->whereIn('btb.file_id',$input['file_no']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->whereIn('btb.bank_id',$input['bank']);
        })
        ->when(isset($input['erp_suppliers']) && !empty($input['erp_suppliers']),function($q) use ($input){
            $q->whereIn('btb.mr_supplier_id',$input['erp_suppliers']);
        })
        ->when(isset($input['lc_no']) && !empty($input['lc_no']),function($q) use ($input){
            $q->whereIn('btb.id',$input['lc_no']);
        })
        ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
            $q->where('f.hr_unit', $input['unit']);
        })
        ->when(isset($input['item']) && !empty($input['item']) && in_array($input['item'],['Chemical','Machinaries']),function($q) use ($input,$btbTyeps){
            $q->where('btb.btb_type',array_search($input['item'], $btbTyeps));
        })
        ->when(isset($input['acceptance_date']) && !empty($input['acceptance_date']),function($q) use ($input){
            $q->where('a.acceptance_date','<=',$input['acceptance_date'])
            ->where(function($r) use ($input){
                $r->whereNull('a.dad_date')->orWhere('a.dad_date','>',$input['acceptance_date']);
            });
        });
      
        $data = $data->select('btb.id','f.file_no','btb.lc_number','btb.total_amend_amount as lc_value','btb.btb_type',
        'sup.sup_name as supplier_name','bnk.short_code as bank','btb.lc_period as applicant_payment_term_at_bank','sup.cnt_id','f.hr_unit as unit_id',
        'btb.supplier_period as supplier_payment_term','btb.from_date_id','btb.lc_currency as currency','btb.lc_status as status','btb.lc_type_id','btb.lc_date',
        'a.bank_bill_no','a.value','a.acceptance_date','a.due_date','a.supplier_due_date','a.exchange_rate','a.acceptance_comm','a.days_of_int','a.interest_rate',
        'a.interest_amount','a.dad_amount','a.dad_date','a.reimbursement_charge','a.id as acceptance_id',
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
            $value->unit            = $units[$value->unit_id] ?? null;
            $value->country         = $counties[$value->cnt_id] ?? null;
            $value->lc_type         = $lc_types[$value->lc_type_id] ?? null;
            $value->tenor           = $tenor[$value->from_date_id] ?? null;
            $value->currency        = $currencies[$value->currency] ?? null;
            $value->consignments    = $imports[$value->acceptance_id] ?? [];
            $value->lc_number = (string) $value->lc_number;
        }
        unset($value);

        return $data;
    }

    public function import_monitoring_report($input)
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

        $lc_types = DB::table('mbmcomm.setup_lc_type')->select('id','lc_type_name')->get()->keyBy('id');
        $tenor = DB::table('mbmcomm.setup_btb_from_date')->select('id','name')->get()->keyBy('id');
        $currencies = DB::table('currencies')->select('id','currency_name')->get()->keyBy('id');
        $btb_master = DB::table('mbmcomm.btb_master as btb')
        ->leftJoin('bank as bnk','btb.bank_id','bnk.id')
        ->leftJoin('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->leftJoin('mr_country as cnt','sup.cnt_id','cnt.cnt_id')
        ->leftJoin('cm_file as f','btb.file_id','f.id')
        ->leftJoin('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
            $q->whereIn('btb.file_id',$input['file_no']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->whereIn('btb.bank_id',$input['bank']);
        })
        ->when(isset($input['erp_suppliers']) && !empty($input['erp_suppliers']),function($q) use ($input){
            $q->whereIn('btb.mr_supplier_id',$input['erp_suppliers']);
        })
        ->when(isset($input['ilc_id']) && !empty($input['ilc_id']),function($q) use ($input){
            $q->whereIn('btb.id',$input['ilc_id']);
        })
        ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
            $q->where('f.hr_unit', $input['unit']);
        })
        ->when(isset($input['item']) && !empty($input['item']) && in_array($input['item'],['Chemical','Machinaries']),function($q) use ($input,$btbTyeps){
            $q->where('btb.btb_type',array_search( $input['item'], $btbTyeps));
        })
        ->select('btb.id','u.hr_unit_short_name as unit','f.file_no','btb.lc_number','btb.total_amend_amount as lc_value','btb.btb_type',
        'sup.sup_name as supplier_name','bnk.short_code as bank','btb.lc_period as applicant_payment_term_at_bank','cnt.cnt_name as country',
        'btb.supplier_period as supplier_payment_term','btb.from_date_id','btb.lc_currency as currency','btb.lc_status as status','btb.lc_type_id','btb.lc_date',
        DB::raw("CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         WHEN btb.mr_cat_id = '6' THEN 'STONE ATTACHMENT'
         ELSE 'FAB & ACC' END AS item"),
        DB::raw("(SELECT b.b_shortname FROM cm_sales_contract as s LEFT JOIN mr_buyer as b ON s.mr_buyer_b_id=b.b_id WHERE s.file_no_id = btb.file_id LIMIT 1) as buyer"),
        DB::raw("(SELECT s.mr_buyer_b_id FROM cm_sales_contract as s LEFT JOIN mr_buyer as b ON s.mr_buyer_b_id=b.b_id WHERE s.file_no_id = btb.file_id LIMIT 1) as buyer_id")
        )
        ->orderBy('btb.id','asc')
        ->get();

        $btbIds = $btb_master->pluck('id')->toArray();

        $imports = DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.cm_bank_acceptance_imp as acc','im.cm_bank_acpt_id','acc.id')
        ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
        ->leftJoin('bank as bnk','btb.bank_id','bnk.id')
        ->leftJoin('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->leftJoin('cm_file as f','btb.file_id','f.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as sm','im.ship_mode_id','sm.id')
        ->leftJoin('mbmcomm.bill_of_entries as be','im.id','be.import_master_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as sc','im.ship_company_id','sc.id')
        ->select('f.file_no','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','im.btb_master_id','btb.lc_number as ilc_number','btb.total_amend_amount as lc_value',
        'acc.acceptance_date','im.cm_bank_acpt_id',
        'sm.shipping_mode_name as ship_mode','sup.sup_name as supplier_name','im.inv_no as invoice_no','im.inv_date as invoice_date',
        'im.package as pkg','im.pkg_value as value','im.fab_qty as fabric_qty','sc.ship_company_name as company','be.entry_no as ben',
        'be.entry_date as bed','be.hs_code','im.assessment as assesment_date','bnk.short_code as bank',
        DB::raw("IFNULL(acc.value,0) AS accpt_value"),
        DB::raw("IFNULL(acc.dad_amount,0) AS dad_amount"),
        DB::raw("DATE_FORMAT(acc.dad_date,'%d-%b-%Y') as dad_date"),
        DB::raw("CASE WHEN btb.mr_cat_id = '2,3' THEN 'ACC'
        WHEN btb.mr_cat_id = '1' THEN 'FAB' WHEN btb.mr_cat_id = '2' THEN 'ACC' WHEN btb.mr_cat_id = '3' THEN 'ACC' ELSE 'FAB & ACC' END AS item"),
        DB::raw("(SELECT b.b_shortname FROM cm_sales_contract as s LEFT JOIN mr_buyer as b ON s.mr_buyer_b_id=b.b_id WHERE s.file_no_id = btb.file_id LIMIT 1) as buyer"))
        ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
            $q->whereIn('btb.file_id',$input['file_no']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->whereIn('btb.bank_id',$input['bank']);
        })
        ->when(isset($input['erp_suppliers']) && !empty($input['erp_suppliers']),function($q) use ($input){
            $q->whereIn('btb.mr_supplier_id',$input['erp_suppliers']);
        })
        ->when(count($btbIds) > 0,function($q) use ($btbIds){
            $q->whereIn('btb.id',$btbIds);
        })
        ->when(isset($input['ilc_id']) && !empty($input['ilc_id']),function($q) use ($input){
            $q->whereIn('btb.id',$input['ilc_id']);
        })
        ->orderBy('im.id')
        ->get();

        $imports = collect($imports)->groupBy('btb_master_id')->map(function($q){
            $accpt_data = collect($q)->groupBy('cm_bank_acpt_id')->map(function($q){
                return [
                    'dad_amount' => $q->first()->dad_amount ?? 0,
                    'acceptance_value' => $q->first()->accpt_value ?? 0
                ];
            })->values();

            return (object)[
                'consignment_value'  => number_format(collect($q)->sum('value'),2,'.',''),
                'fabric_qty'  => round(collect($q)->sum('fabric_qty')),
                'acceptance_value'  => number_format($accpt_data->sum('acceptance_value'),2,'.',''),
                'dad_amount'  => number_format($accpt_data->sum('dad_amount'),2,'.',''),
                'dad_date'  => collect($q)->whereNotNull('dad_date')->count() > 0 ? collect($q)->whereNotNull('dad_date')->sortByDesc('dad_date')->first()->dad_date : '',
                'consignments' => $q,
                'rowspan' => collect($q)->count()
            ];
        });
        $btb_master = collect($btb_master)->map(function($q) use ($imports,$tenor,$currencies,$lc_types,$btbTyeps){
            $import = isset($imports[$q->id]) ? $imports[$q->id] : [];
            if(collect($import)->count() > 0)
            {
                $q->consignment_value = $import->consignment_value;
                $q->fabric_qty = $import->fabric_qty;
                $q->acceptance_value = $import->acceptance_value;
                $q->paid_amount = $import->dad_amount;
                $q->payment_date = $import->dad_date;
                $q->consignments = $import->consignments;
                $q->rowspan = $import->rowspan;
            }else{
                $q->consignment_value = 0;
                $q->fabric_qty = 0;
                $q->acceptance_value = 0;
                $q->paid_amount = 0;
                $q->payment_date = '';
                $q->consignments = [];
                $q->rowspan = 0;
            }
            $q->tenor = isset($tenor[$q->from_date_id]) ? $tenor[$q->from_date_id]->name : '';
            $q->currency = isset($$currencies[$q->currency]) ? $$currencies[$q->currency]->currency_name : '';
            $q->type = isset($lc_types[$q->lc_type_id]) ? $lc_types[$q->lc_type_id]->lc_type_name : '';
            $q->btb_type = $btbTyeps[$q->btb_type] ?? null;
            return $q;
        });

        if(isset($input['erp_buyers']) && !empty($input['erp_buyers'])){
            $btb_master = collect($btb_master)->whereIn('buyer_id',$input['erp_buyers']);
        }

        if(isset($input['item']) && !empty($input['item']) && !in_array($input['item'],['Chemical','Machinaries'])){
            $btb_master = collect($btb_master)->where('item',$input['item']);
        }

        return  $btb_master;

    }

    public function file_wise_sales_contract_monitoring_report($input)
    {
        $file_id = $input['file_id'];
        $data['file'] = DB::table('cm_file as f')->join('hr_unit as h','f.hr_unit','h.hr_unit_id')->select('f.file_no','f.close_date','f.closed_by','h.hr_unit_short_name as unit')->where('f.id',$file_id)->first();
        $sales_contract = SalesContract::with('mr_unit','mr_buyer','last_locked_amend','bank_info','branch_info')->where('file_no_id', $file_id)->get();
        $cm_pi = DB::table("cm_pi_master")->whereIn('contract_id',collect($sales_contract)->pluck('id')->all())->where('btb_status',1)->get();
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

        $data['buyer'] = collect($sales_contract)->first()->mr_buyer->b_shortname;
        $data['bank'] = collect($sales_contract)->first()->bank_info->bank_name;
        $data['bank_address'] = collect($sales_contract)->first()->branch_info->address;
        $data['sales_contracts'] = collect([]);
        if(!$sales_contract->isEmpty())
        {
            $data['sales_contracts'] = collect($sales_contract)->map(function($q) use ($contract_btb_value){
                $sc = (object)[];
                $sc->id = $q->id;
                $sc->unit = $q->mr_unit->hr_unit_short_name;
                $sc->buyer = $q->mr_buyer->b_shortname;
                $sc->sc_no = $q->lc_contract_no;
                $sc->bank = $q->bank_info->short_code;
                $sc->contract_date = date('d-M-Y',strtotime($q->contract_issue_date));
                $sc->sc_value = number_format(optional($q->last_locked_amend)->contract_value,2,'.','');
                $sc->btb_value = isset($contract_btb_value[$q->id]) ? $contract_btb_value[$q->id] : 0;
                $sc->percentage = $sc->sc_value > 0 ? number_format(($sc->btb_value/$sc->sc_value) * 100,2,'.','') : 0;
                return $sc;
            });
        }

        $data['total_sc_value'] = $data['sales_contracts']->count() > 0 ?  number_format($data['sales_contracts']->sum('sc_value'),2,'.','') : 0;
        $data['total_btb_value'] = $data['sales_contracts']->count() > 0 ?  number_format($data['sales_contracts']->sum('btb_value'),2,'.','') : 0;
        $data['percentage'] =  $data['total_sc_value'] > 0 ? number_format(($data['total_btb_value']/$data['total_sc_value']) * 100,2,'.','') : 0;
        $data['run_time'] = date('l, F d Y').' '.date('h:i A');
        $data['username'] = auth()->user()->name;
        return $data;
    }

    public function file_wise_import_monitoring_report($input)
    {
        $file_id = $input['file_id'];
        $data['file'] = DB::table('cm_file as f')->join('hr_unit as h','f.hr_unit','h.hr_unit_id')->select('f.file_no','f.close_date','f.closed_by','h.hr_unit_short_name as unit')->where('f.id',$file_id)->first();
        $sales_contract = SalesContract::with('mr_unit','mr_buyer','last_locked_amend','bank_info','branch_info')->where('file_no_id', $file_id)->get();
        $data['buyer'] = collect($sales_contract)->first()->mr_buyer->b_shortname;
        $data['bank'] = collect($sales_contract)->first()->bank_info->bank_name;
        $data['bank_address'] = collect($sales_contract)->first()->branch_info->address;
        $data['sales_contracts'] = collect([]);
        if(!$sales_contract->isEmpty())
        {
            $data['sales_contracts'] = collect($sales_contract)->map(function($q){
                return (object)[
                    'unit' => $q->mr_unit->hr_unit_short_name,
                    'buyer' => $q->mr_buyer->b_shortname,
                    'sc_no' => $q->lc_contract_no,
                    'bank' => $q->bank_info->bank_name,
                    'bank_address' => $q->branch_info->address,
                    'contract_date' => date('d-M-Y',strtotime($q->contract_issue_date)),
                    'sc_value' => number_format($q->last_locked_amend->contract_value,2,'.',''),
                ];
            });
        }
        $data['total_sc_value'] = $data['sales_contracts']->count() > 0 ?  number_format($data['sales_contracts']->sum('sc_value'),2,'.',',') : 0;

        $imports = DB::table('mbmcomm.btb_master as btb')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
        ->select('btb.id','btb.mr_cat_id','btb.lc_status','btb.lc_number',DB::raw("DATE_FORMAT(btb.lc_date,'%d-%b-%y') as lc_date"),DB::raw("REPLACE(FORMAT(btb.total_amend_amount,2),',','') as lc_value"),
        's.sup_name as supplier_name',DB::raw("CASE WHEN btb.mr_cat_id = '2,3' THEN 'ACC'
        WHEN btb.mr_cat_id = '1' THEN 'FAB' WHEN btb.mr_cat_id = '2' THEN 'ACC' WHEN btb.mr_cat_id = '3' THEN 'ACC' ELSE 'FAB & ACC' END AS item"),
        DB::raw("(SELECT bc.last_ship_date FROM mbmcomm.btb_child as bc WHERE bc.btb_master_id = btb.id AND bc.last_ship_date IS NOT NULL ORDER BY bc.id DESC LIMIT 1) as lsd"),
        )
        ->where('btb.file_id',$file_id)
        ->whereNull('btb.cancel_date')
        ->orderBy('btb.id','asc')
        ->get();

        $import_ids = collect($imports)->pluck('id')->unique()->all();

        $consignments = DB::table('mbmcomm.import_master as i')
        ->leftJoin('mbmcomm.btb_master as btb','i.btb_master_id','btb.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
        ->leftJoin('mbmcomm.cm_bank_acceptance_imp as b','i.cm_bank_acpt_id','b.id')
        ->select('btb.lc_number','s.sup_name as supplier_name',DB::raw("CASE WHEN btb.mr_cat_id = '2,3' THEN 'ACC'
        WHEN btb.mr_cat_id = '1' THEN 'FAB' WHEN btb.mr_cat_id = '2' THEN 'ACC' WHEN btb.mr_cat_id = '3' THEN 'ACC' ELSE 'FAB & ACC' END AS item"),
        DB::raw("REPLACE(FORMAT(i.pkg_value,2),',','') as pkg_value"),'i.fab_qty','i.package as pkg_qty',DB::raw("DATE_FORMAT(i.transp_doc_date,'%d-%b-%y') as ship_date"),
        DB::raw("DATE_FORMAT(i.delivery,'%d-%b-%y') as factory_arrived"),DB::raw("DATE_FORMAT(b.supplier_due_date,'%d-%b-%y') as due_date"),
        DB::raw("(CASE WHEN b.dad_date IS NOT NULL THEN REPLACE(FORMAT(b.value,2),',','') ELSE NULL END) as amount_paid"),DB::raw("REPLACE(FORMAT(b.interest_amount,2),',','') as interest_paid"),
        DB::raw("DATE_FORMAT(b.dad_date,'%d-%b-%y') as payment_date"),'i.transp_doc_no1 as bl_no')
        ->orderBy('btb.id','asc')
        ->whereIn('i.btb_master_id',$import_ids)
        ->get();

        $foc_list = DB::table('mbmcomm.import_foc as i')
        ->leftJoin('mr_supplier as s','i.supplier_sup_id','s.sup_id')
        ->select('s.sup_name as supplier_name','i.value','i.bl_no','i.hbl_no',DB::raw("DATE_FORMAT(i.bl_date,'%d-%b-%y') as hbl_date"),
        DB::raw("CASE WHEN i.item_id = '1' THEN 'FAB' WHEN i.item_id = '2' THEN 'ACC' ELSE 'FAB & ACC' END AS item"),'i.quantity','i.package',
        DB::raw("DATE_FORMAT(i.delivery_date,'%d-%b-%y') as delivery_date"))
        ->where('i.file_id',$file_id)
        ->orderBy('i.id','asc')
        ->get();

        $btb_fab_quantities = DB::table('cm_pi_details as pid')
        ->leftJoin('mbmcomm.btb_child_pi as btbpi','pid.pi_id','btbpi.cm_pi_master_id')
        ->whereIn('btbpi.btb_master_id',$import_ids)
        ->where('pid.mr_cat_item_mcat_id',1)
        ->select('btbpi.btb_master_id','pid.pi_qty')
        ->get();


        $imports = collect($imports)->map(function($q) use ($btb_fab_quantities,$consignments){
            $q->fab_qty = number_format(collect($btb_fab_quantities)->where('btb_master_id',$q->id)->sum('pi_qty'),2,'.','');
            $q->ship_qty = number_format(collect($consignments)->where('lc_number',$q->lc_number)->sum('fab_qty'),2,'.','');
            // dd($q->fab_qty,$q->ship_qty);
            $q->ship_amount = number_format(collect($consignments)->where('lc_number',$q->lc_number)->sum('pkg_value'),2,'.','');
            $q->total_ship = collect($consignments)->where('lc_number',$q->lc_number)->count();
            $q->ship_percentage = $q->ship_qty > 0 ? ($q->fab_qty > 0 ? round(($q->ship_qty/$q->fab_qty) * 100) : 0) : ($q->item == 'ACC' ? 100 : 0);
            $q->fab_short =  number_format(($q->fab_qty ?? 0) -  ($q->ship_qty ?? 0),2,'.','');
            return $q;
        })->values();

        $data['btb_list'] = $imports;
        $data['total_lc_value'] = number_format(collect($imports)->sum('lc_value'),2,'.',',');
        $data['total_fab_qty'] = number_format(collect($imports)->sum('fab_qty'),2,'.',',');
        $data['total_ship_value'] = number_format(collect($imports)->sum('ship_amount'),2,'.',',');
        $data['avg_percentage'] = round(collect($imports)->avg('ship_percentage'));
        $data['total_fab_short'] = number_format(collect($imports)->sum('fab_short'),2,'.',',');
        $data['import_list'] = $consignments;
        $data['total_consignment_value'] = number_format(collect($consignments)->sum('pkg_value'),2,'.',',');
        $data['total_consignment_qty'] = number_format(collect($consignments)->sum('fab_qty'),2,'.',',');
        $data['total_consignment_paid_value'] = number_format(collect($consignments)->sum('amount_paid'),2,'.',',');
        $data['total_consignment_interest_paid'] = number_format(collect($consignments)->sum('interest_paid'),2,'.',',');
        $data['total_consignment_dad_amount'] = number_format((collect($consignments)->sum('amount_paid') - collect($consignments)->sum('interest_paid')),2,'.',',');
        $data['foc_list'] = $foc_list;
        $data['total_foc_qty'] = number_format(collect($foc_list)->sum('quantity'),2,'.',',');
        $data['run_time'] = date('l, F d Y').' '.date('h:i A');
        $data['username'] = auth()->user()->name;
        // dd($data);
        return $data;
    }

    public function cash_incentive_monitoring_report($input)
    {
        $file_id = isset($input['file_id']) ? $input['file_id'] : '';
        $bank_id = isset($input['bank']) ? $input['bank'] : '';
        $unit_id = isset($input['unit']) ? $input['unit'] : '';
        $cash_incentive_invoices = DB::table('mbmcomm.cm_cash_incentive_child as cic')
        ->join("mbmcomm.cm_cash_incentive_master as cim","cic.cash_incentive_master_id","cim.id")
        ->selectRaw("cic.invoice_no,cic.fread_amount,cic.insurance_amount,cic.net_fob_value,cic.incentive_value,cic.invoice_value,
        cim.incentive_type,cim.bs_dt,cim.cr_dt,cim.fc_dt,cim.afn,CONCAT_WS('_',cic.invoice_no,cim.incentive_type) as group_key,cic.rim_value,
        cim.total_incentive_value,cim.rcv_amount_bdt")
        ->when($file_id,fn($q) => $q->where('cim.file_id',$file_id))
        ->when($unit_id,fn($q) => $q->where('cim.unit_id',$unit_id))
        ->when($bank_id,fn($q) => $q->where('cim.lean_bank_id',$bank_id))
        ->where('cic.invoice_source',1);
        if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
        {
            foreach ($input['export_search_dates'] as $value) {
                if(isset($input['export']) && $input['export'] == 'excel')
                {
                    $value = json_decode(collect($value));
                }else{
                    $value = json_decode($value);
                }
                $cash_incentive_invoices = $cash_incentive_invoices->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value,$input){
                    $column = $value->search_key == 'rdt' ? "cic.rdt" : "cic.vsl_sail";
                    $q->whereBetween($column,[$value->from_value,$value->to_value])->orderBy($column,'asc');
                });
            }
        }
         $cash_incentive_invoices = $cash_incentive_invoices->orderBy('cic.id','desc')
        ->get()->keyBy('group_key');

        $export_invoices = DB::table("mbmcomm.cm_bank_advice_child as bac")
            ->join('mbmcomm.export_master as em','bac.export_master_id','em.id')
            ->join('cm_file as f', 'em.file_id', 'f.id')
            ->join('hr_unit as c', 'f.hr_unit', 'c.hr_unit_id')
            ->join('mr_buyer as g', 'em.buyer_id', 'g.b_id')
            ->leftJoin('cm_sales_contract as b', 'em.cm_sales_contract_id', 'b.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', 'lean_bnk.id')
            ->leftJoin('mbmcomm.elc as elc', 'em.elc_id', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', 'leanb.id')
            ->join('mr_country as des', 'em.country_id', 'des.cnt_id')
            ->when($file_id,fn($q) => $q->where('em.file_id',$file_id))
            ->when($unit_id,fn($q) => $q->where('f.hr_unit',$unit_id))
            ->when($bank_id,fn($q) => $q->whereRaw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) = ? ",[$bank_id]))
            ->select('em.invoice_no','em.invoice_date','em.exp_no','em.exp_date','em.elc_no','em.total_invoice_qty as invoice_qty','em.total_invoice_value as invoice_value',
            'des.cnt_name as country','em.vessel_sail as vsl_sail','bac.rim_value','bac.rdt','em.feeder_dollar_amount as fread_amount','em.insurance_dollar_amount as insurance_amount',
            DB::raw("null as incentive_value"),'c.hr_unit_short_name as unit','f.file_no',
            'em.shipping_bill_no as ship_bill_no','em.shipping_bill_date as ship_bill_date',
            DB::raw("COALESCE(lean_bnk.short_code,leanb.short_code) as bank"),
                'g.b_shortname as buyer',DB::raw("(CASE 
                WHEN em.vessel_sail BETWEEN '2020-01-01' AND '2024-01-31' AND des.incentive_type = 4 THEN '4'
                WHEN em.vessel_sail BETWEEN '2020-01-01' AND '2024-01-31' AND des.incentive_type <> 4 THEN '1'
                WHEN em.vessel_sail BETWEEN '2024-02-01' AND '2024-06-30' AND des.incentive_type = 4 THEN '3'
                WHEN em.vessel_sail BETWEEN '2024-02-01' AND '2024-06-30' AND des.incentive_type <> 4 THEN '0.5'
                WHEN em.vessel_sail >= '2024-07-01' AND des.incentive_type = 4 THEN '2'
                WHEN em.vessel_sail >= '2024-07-01' AND des.incentive_type <> 4 THEN '0.3' END) as incentive_type
                "),
                DB::raw("GREATEST(bac.rim_value - (IFNULL(em.feeder_dollar_amount,0)+IFNULL(em.insurance_dollar_amount,0)),0) AS net_fob_value")
            );
        if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
        {
            foreach ($input['export_search_dates'] as $value) {
                if(isset($input['export']) && $input['export'] == 'excel')
                {
                    $value = json_decode(collect($value));
                }else{
                    $value = json_decode($value);
                }
                $export_invoices = $export_invoices->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value,$input){
                    $column = ($value->search_key != 'rdt' ? "em." : "bac.").$value->search_key;
                    $q->whereBetween($column,[$value->from_value,$value->to_value])->orderBy($column,'asc');
                });
            }
        }
        $invoices = [];
        $export_invoices = $export_invoices->orderBy('em.id','desc')
        ->get();

            // Prepare totals (keep numeric until final formatting)
    $data = [];
    $data['total_invoice_value'] = (float) $export_invoices->sum('invoice_value');
    $data['total_rim_value'] = (float) $export_invoices->sum('rim_value');
    $data['total_fread_value'] = (float) $export_invoices->sum('fread_amount');
    $data['total_insurance_value'] = (float) $export_invoices->sum('insurance_amount');
    $data['total_net_fob_value'] = (float) $export_invoices->sum('net_fob_value');

    $invoices = [];

    // Helper to build row (unchanged)
    $makeRow = function ($baseValueObj, $incentivePercentStr, $cashInvoicesByGroupKey) {
        $incentivePercent = (float) $incentivePercentStr;
        $invoiceNo = $baseValueObj->invoice_no;
        $groupKey = $invoiceNo . '_' . $incentivePercentStr;

        $row = [
            'unit' => $baseValueObj->unit,
            'bank' => $baseValueObj->bank,
            'file_no' => $baseValueObj->file_no,
            'buyer' => $baseValueObj->buyer,
            'exp_no' => $baseValueObj->exp_no,
            'country' => $baseValueObj->country,
            'invoice_no' => $baseValueObj->invoice_no,
            'invoice_value' => $baseValueObj->invoice_value,
            'rim_value' => null,
            'fread_amount' => null,
            'insurance_amount' => null,
            'rdt' => $baseValueObj->rdt,
            'vsl_sail' => $baseValueObj->vsl_sail,
            'net_fob_value' =>  null,
            'incentive_type' => null,
            'incentive_value' =>  null,
            'application_amount' =>  null,
            'application_date' =>  null,
            'diiferents_amount' =>  null,
            'certificate_rcv_amount_bdt' =>  null,
            'certificate_rcv_amount_usd' =>  null,
            'certificate_rcv_date' =>  null,
            'fund_credit_date' =>  null,
            'audit_firm' =>  null,
            'status' => null
        ];

        $rim_value = $baseValueObj->rim_value ?? 0;
        $fread = $baseValueObj->fread_amount ?? 0;
        $insurance = $baseValueObj->insurance_amount ?? 0;
        $net_fob_value = max($rim_value - ($fread + $insurance),0);

        $incentive_value = number_format(round($net_fob_value * ($incentivePercent / 100), 2), 2, '.', '');

        $application_amount = 0;
        $application_date = $certificate_rcv_date = $fund_credit_date = $audit_firm = null;
        $certificate_rcv_amount_bdt = 0;
        $status = 'Pending';

        if (isset($cashInvoicesByGroupKey[$groupKey])) {
            $ci = $cashInvoicesByGroupKey[$groupKey];

            $rim_value = $ci->rim_value ?? $rim_value;
            $net_fob_value = $ci->net_fob_value ?? $net_fob_value;

            $incentive_value = number_format((float) ($ci->incentive_value ?? $incentive_value), 2, '.', '');

            $application_amount = (float) $incentive_value;
            $application_date = $ci->bs_dt ?? null;
            $certificate_rcv_date = $ci->cr_dt ?? null;
            $fund_credit_date = $ci->fc_dt ?? null;
            $audit_firm = $ci->afn ?? null;

            $exchange_rate = ($ci->rcv_amount_bdt > 0 && $ci->total_incentive_value > 0) ? ($ci->rcv_amount_bdt / $ci->total_incentive_value) : 0;
            $certificate_rcv_amount_bdt = number_format(((float) $incentive_value * $exchange_rate), 2, '.', '');

            if ($fund_credit_date) {
                $status = 'Payment Setteled';
            } elseif ($certificate_rcv_date) {
                $status = 'Certificate Received';
            } elseif ($application_date) {
                $status = 'Bank Observation';
            } else {
                $status = 'Work In Process';
            }
        }

        $diiferents_amount = number_format(((float) $incentive_value - (float) $application_amount), 2, '.', '');

        $row['incentive_type'] = $incentivePercentStr;
        $row['rim_value'] = $rim_value;
        $row['fread_amount'] = $fread;
        $row['insurance_amount'] = $insurance;
        $row['net_fob_value'] = $net_fob_value;
        $row['incentive_value'] = $incentive_value;
        $row['application_amount'] = $application_amount;
        $row['application_date'] = $application_date;
        $row['diiferents_amount'] = $diiferents_amount;
        $row['certificate_rcv_amount_bdt'] = $certificate_rcv_amount_bdt;
        $row['certificate_rcv_date'] = $certificate_rcv_date;
        $row['fund_credit_date'] = $fund_credit_date;
        $row['audit_firm'] = $audit_firm;
        $row['status'] = $status;

        return $row;
    };

    $allTypes = ['4', '1', '3', '0.5', '2', '0.3'];
    $paired = [
        '4'   => ['1'],
        '3'   => ['0.5'],
        '2'   => ['0.3'],
    ];

    foreach ($export_invoices as $key => $value) {
        $baseInvoice = (object) [
            'unit' => $value->unit,
            'bank' => $value->bank,
            'file_no' => $value->file_no,
            'buyer' => $value->buyer,
            'exp_no' => $value->exp_no,
            'country' => $value->country,
            'invoice_no' => $value->invoice_no,
            'invoice_value' => $value->invoice_value,
            'rim_value' => $value->rim_value ?? 0,
            'rdt' => $value->rdt,
            'vsl_sail' => $value->vsl_sail,
            'fread_amount' => $value->fread_amount ?? 0,
            'insurance_amount' => $value->insurance_amount ?? 0,
        ];

        // ------------- NEW logic: prefer applied types if any exist -------------
        // discover applied types recorded in cash_incentive_invoices for this invoice_no
        $appliedTypes = [];
        foreach ($allTypes as $t) {
            $gk = $value->invoice_no . '_' . $t;
            if (isset($cash_incentive_invoices[$gk])) {
                $appliedTypes[] = $t;
            }
        }

        if (count($appliedTypes) > 0) {
            // If any applied types exist, ONLY include those (this removes "applicable" types that are valueless)
            $candidateTypes = array_values(array_unique($appliedTypes));
        } else {
            // No applied cash entries: fall back to original logic (applicable + its natural pair + any recorded applied types)
            $applicableTypeStr = (string) $value->incentive_type;
            $candidateTypes = [$applicableTypeStr];

            if (isset($paired[$applicableTypeStr])) {
                foreach ($paired[$applicableTypeStr] as $p) {
                    $candidateTypes[] = $p;
                }
            }

            // Also include any applied types (though in this branch we expect none)
            foreach ($allTypes as $t) {
                $gk = $value->invoice_no . '_' . $t;
                if (isset($cash_incentive_invoices[$gk]) && !in_array($t, $candidateTypes, true)) {
                    $candidateTypes[] = $t;
                }
            }

            $candidateTypes = array_values(array_unique($candidateTypes));
        }
        // -----------------------------------------------------------------------

        // Build rows for candidate types
        foreach ($candidateTypes as $t) {
            $row = $makeRow($baseInvoice, $t, $cash_incentive_invoices);
            $invoices[$key][(string)$t] = $row;
        }
    }

    $invoicesCollection = collect($invoices);
    $data['invoices'] = $invoicesCollection->values();

    $mergedData = $invoicesCollection->flatMap(function ($q) {
        return $q;
    });

    $total_incentive_value = $mergedData->sum(function ($item) {
        return (float) ($item['incentive_value'] ?? 0);
    });
    $total_application_amount = $mergedData->sum(function ($item) {
        return (float) ($item['application_amount'] ?? 0);
    });
    $total_certificate_rcv_amount_bdt = $mergedData->sum(function ($item) {
        return (float) ($item['certificate_rcv_amount_bdt'] ?? 0);
    });

    $data['total_incentive_value'] = number_format($total_incentive_value, 2, '.', '');
    $data['total_application_amount'] = number_format($total_application_amount, 2, '.', '');
    $data['total_certificate_rcv_amount_bdt'] = number_format($total_certificate_rcv_amount_bdt, 2, '.', '');
    $data['total_diiferents_amount'] = number_format(($total_incentive_value - $total_application_amount), 2, '.', '');

    $data['total_invoice_value'] = number_format($data['total_invoice_value'], 2, '.', '');
    $data['total_rim_value'] = number_format($data['total_rim_value'], 2, '.', '');
    $data['total_net_fob_value'] = number_format($data['total_net_fob_value'], 2, '.', '');

    return $data;
    }

    // public function cash_incentive_monitoring_report($input)
    // {
    //     $file_id = isset($input['file_id']) ? $input['file_id'] : '';

    //     $incentive_one_not_submitted_invoices = DB::table("mbmcomm.cm_bank_advice_child as bac")
    //     ->join('mbmcomm.export_master as em','bac.export_master_id','em.id')
    //     ->join('cm_file as f', 'em.file_id', 'f.id')
    //     ->join('mr_country as des', 'em.country_id', 'des.cnt_id')
    //     ->select('em.invoice_no','des.incentive_type','f.file_no',DB::raw("CONCAT(f.file_no,'_','1') as file_incentive"))
    //     ->where('em.incentive_1','0')
    //     ->whereNotNull('bac.rim_value')
    //     ->when(!empty($file_id),function($q) use ($file_id){
    //         $q->where('em.file_id',$file_id);
    //     })
    //     ->get();

    //     if(!$incentive_one_not_submitted_invoices->isEmpty())
    //     {
    //         $incentive_one_not_submitted_invoices = collect($incentive_one_not_submitted_invoices)->groupBy('file_incentive')->map(function($q){
    //             return collect($q)->count();
    //         });
    //     }else{
    //         $incentive_one_not_submitted_invoices = collect([]);
    //     }

    //     $incentive_four_not_submitted_invoices = DB::table("mbmcomm.cm_bank_advice_child as bac")
    //     ->join('mbmcomm.export_master as em','bac.export_master_id','em.id')
    //     ->join('cm_file as f', 'em.file_id', 'f.id')
    //     ->join('mr_country as des', 'em.country_id', 'des.cnt_id')
    //     ->select('em.invoice_no','des.incentive_type','f.file_no',DB::raw("CONCAT(f.file_no,'_','4') as file_incentive"))
    //     ->where('des.incentive_type',4)
    //     ->where('em.incentive_4','0')
    //     ->whereNotNull('bac.rim_value')
    //     ->when(!empty($file_id),function($q) use ($file_id){
    //         $q->where('em.file_id',$file_id);
    //     })
    //     ->get();

    //     if(!$incentive_four_not_submitted_invoices->isEmpty())
    //     {
    //         $incentive_four_not_submitted_invoices = collect($incentive_four_not_submitted_invoices)->groupBy('file_incentive')->map(function($q){
    //             return collect($q)->count();
    //         });
    //     }else{
    //         $incentive_four_not_submitted_invoices = collect([]);
    //     }

    //     $incentives = DB::table('mbmcomm.cm_cash_incentive_master as cim')
    //     ->leftJoin('cm_file as f','cim.file_id','f.id')
    //     ->leftJoin('mr_buyer as b','cim.buyer_id','b.b_id')
    //     ->leftJoin('bank as bnk','cim.lean_bank_id','bnk.id')
    //     ->select('cim.id','cim.code','cim.total_rim_value','cim.total_fread_value','cim.total_insurance_value','cim.total_net_fob_value',
    //     'cim.total_incentive_value','f.file_no','cim.incentive_type',
    //     DB::raw("(CASE WHEN bnk.short_code='DBL' THEN 'DBM' WHEN bnk.short_code='HSBC' THEN 'HBC' ELSE bnk.short_code END) as bank"),
    //     DB::raw("(CASE WHEN b.b_shortname = 'LEVIS' THEN 'LVI'
    //     WHEN b.b_shortname = 'H&M' THEN 'HNM'
    //     WHEN b.b_shortname = 'G-STAR' THEN 'GST'
    //     WHEN b.b_shortname = 'TOPTEN' THEN 'TEN'
    //     WHEN b.b_shortname = 'SANMAR' THEN 'SMR'
    //     WHEN b.b_shortname = 'JAAGO' THEN 'JGO'
    //     WHEN b.b_shortname = 'Next' THEN 'NXT'
    //      ELSE b.b_shortname END) as buyer"),
    //      DB::raw("(SELECT REPLACE(FORMAT(SUM(cc.invoice_value),2),',','') FROM mbmcomm.cm_cash_incentive_child as cc WHERE
    //       cc.cash_incentive_master_id = cim.id) as total_invoice_value"),
    //      DB::raw("(SELECT DATE_FORMAT(cc.vsl_sail,'%d-%b-%y') FROM mbmcomm.cm_cash_incentive_child as cc WHERE cc.cash_incentive_master_id = cim.id ORDER BY cc.vsl_sail ASC LIMIT 1) as first_shipped_dt"),
    //      DB::raw("CONCAT(f.file_no,'_',cim.incentive_type) as file_incentive"),
    //      DB::raw("DATE_FORMAT(cim.bs_dt,'%d-%b-%y') as bs_dt"),
    //      DB::raw("DATE_FORMAT(cim.cr_dt,'%d-%b-%y') as cr_dt"),
    //      DB::raw("DATE_FORMAT(cim.fc_dt,'%d-%b-%y') as fc_dt"),
    //      'cim.rcv_amount_bdt','cim.afn',
    //      DB::raw("(CASE WHEN cim.status = 1 THEN 'Work In Process' WHEN cim.status = 2 THEN  'At Bank'
    //      WHEN cim.status = 3 THEN 'Observation Received' WHEN cim.status = 4 THEN 'Waiting For Certificate' WHEN cim.status = 5 THEN 'Certificate Received' ELSE NULL END) as status")
    //     )
    //     ->when(!empty($file_id),function($q) use ($file_id){
    //         $q->where('cim.file_id',$file_id);
    //     })
    //     ->orderBy('id','asc')
    //     ->get();

    //     $data['incentives'] = collect($incentives)->groupBy('file_no')->map(function($q,$file_no) use ($incentive_one_not_submitted_invoices,$incentive_four_not_submitted_invoices){
    //         $file = (object)[];
    //         $file->file_no = $file_no;
    //         $file_data = collect($q)->first();
    //         $file->buyer = $file_data->buyer;
    //         $file->bank = $file_data->bank;
    //         $file->total_invoice_value = number_format(collect($q)->sum('total_invoice_value'),2,'.',',');
    //         $file->total_rim_value = number_format(collect($q)->sum('total_rim_value'),2,'.',',');
    //         $file->total_fread_value = number_format(collect($q)->sum('total_fread_value'),2,'.',',');
    //         $file->total_insurance_value = number_format(collect($q)->sum('total_insurance_value'),2,'.',',');
    //         $file->total_net_fob_value = number_format(collect($q)->sum('total_net_fob_value'),2,'.',',');
    //         $file->total_incentive_value = number_format(collect($q)->sum('total_incentive_value'),2,'.',',');
    //         $file->total_rcv_amount_bdt = number_format(collect($q)->sum('rcv_amount_bdt'),2,'.',',');
    //         $file->incentive_one_under_process = isset($incentive_one_not_submitted_invoices[$file_no.'_1']) ? $incentive_one_not_submitted_invoices[$file_no.'_1'] : 0;
    //         $file->incentive_four_under_process = isset($incentive_four_not_submitted_invoices[$file_no.'_4']) ? $incentive_four_not_submitted_invoices[$file_no.'_4'] : 0;
    //         $file->applied_incentives = collect($q)->values();
    //         $file->rowspan = collect($q)->count();
    //         return $file;
    //     })->values();

    //     $data['total_invoice_value'] = number_format(collect($incentives)->sum('total_invoice_value'),2,'.',',');
    //     $data['total_rim_value'] = number_format(collect($incentives)->sum('total_rim_value'),2,'.',',');
    //     $data['total_fread_value'] = number_format(collect($incentives)->sum('total_fread_value'),2,'.',',');
    //     $data['total_insurance_value'] = number_format(collect($incentives)->sum('total_insurance_value'),2,'.',',');
    //     $data['total_net_fob_value'] = number_format(collect($incentives)->sum('total_net_fob_value'),2,'.',',');
    //     $data['total_incentive_value'] = number_format(collect($incentives)->sum('total_incentive_value'),2,'.',',');
    //     $data['total_rcv_amount_bdt'] = number_format(collect($incentives)->sum('rcv_amount_bdt'),2,'.',',');
    //     $data['run_time'] = date('l, F d Y').' '.date('h:i A');
    //     return $data;
    // }

    public function export_monitoring_report($input)
    {
        if ($input['export_invoice_type'] == 4) {
            $invoice_type = "'3','4'";//3=SMS,4=Photo Sample
        } elseif($input['export_invoice_type'] == 3){
            $invoice_type = "'4'";//4=Photo Smaple
        } elseif($input['export_invoice_type'] == 2){
            $invoice_type = "'3'";//3=SMS
        }else{
            $invoice_type = "'1','2'";//1=Sales Contract,2=ELC
        }

        $buyers = DB::select("SELECT b.b_id,b.b_shortname as buyer,
        (SELECT COUNT(e.id) FROM mbmcomm.export_master as e WHERE e.buyer_id = b.b_id AND e.mr_sample_courier <> 1 AND (e.invoice_date IS NOT NULL AND e.ex_factory_date IS NULL AND e.is_hub <> 1) AND e.lc_type IN ($invoice_type)) as dm,
        (SELECT COUNT(e.id) FROM mbmcomm.export_master as e WHERE e.buyer_id = b.b_id AND e.mr_sample_courier <> 1 AND (e.ex_factory_date IS NOT NULL AND e.vessel_sail IS NULL AND e.is_hub <> 1) AND e.lc_type IN ($invoice_type)) as xf,
        (SELECT COUNT(e.id) FROM mbmcomm.export_master as e WHERE e.buyer_id = b.b_id AND e.mr_sample_courier <> 1 AND (e.vessel_sail IS NOT NULL AND e.payment_inv_sd_date IS NULL AND e.is_hub <> 1) AND e.lc_type IN ($invoice_type)) as xbd,
        (SELECT COUNT(e.id) FROM mbmcomm.export_master as e WHERE e.buyer_id = b.b_id AND e.mr_sample_courier <> 1 AND (e.payment_inv_sd_date IS NOT NULL AND e.dad_status = 2  AND e.is_hub <> 1) AND e.lc_type IN ($invoice_type)) as sfp,
        (SELECT REPLACE(FORMAT((IFNULL(SUM(e.total_invoice_value),0)/1000),2),',','') FROM mbmcomm.export_master as e WHERE e.buyer_id = b.b_id AND e.mr_sample_courier <> 1 AND (e.payment_inv_sd_date IS NOT NULL AND e.dad_status = 2) AND e.lc_type IN ($invoice_type) AND e.is_hub <> 1) as total_amount
        FROM mr_buyer as b WHERE EXISTS (SELECT e.id FROM mbmcomm.export_master as e WHERE e.buyer_id = b.b_id) ORDER BY b.b_id ASC");
        $buyers = collect($buyers);
        $data = (object)[];
        $data->total_dm = $buyers->sum('dm');
        $data->total_xf = $buyers->sum('xf');
        $data->total_xbd = $buyers->sum('xbd');
        $data->buyer_total =  $data->total_dm + $data->total_xf + $data->total_xbd;
        $data->total_sfp = $buyers->sum('sfp');
        $data->total_amount = number_format($buyers->sum('total_amount'),2,'.','');
        $data->buyers = $buyers;
        $data->run_time = date('l, F d Y').' '.date('h:i A');
        return  $data;
    }

    public function export_monitoring_details_report(Request $request)
    {
        $result = (object)[];
        $result->status = 'error';
        try {
            $stage = $request->stage;

            $buyer_id = $request->buyer_id;
            $current_date = date('Y-m-d',strtotime(date('Y-m-d').' +1 day'));
            if ($request->invoice_type == 2) {
                $invoice_type = [3];//3=SMS
            } elseif($request->invoice_type == 3){
                $invoice_type = [4];//4=Photo Sample
            } elseif($request->invoice_type == 4){
                $invoice_type = [3,4];//3=SMS,4=Photo Smaple
            }else{
                $invoice_type = [1,2];//1= Sales Contract,2=ELC
            }
            $export_invoices = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_file as f','e.file_id','f.id')
            ->leftJoin('mr_buyer as b','e.buyer_id','b.b_id')
            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->select('f.file_no','b.b_id','b.b_shortname as buyer','e.invoice_no','c.cnt_name as country','ssm.shipping_mode_name as ship_mode',
            'e.total_invoice_qty as qty',DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = e.id) ctn_qty"),
            DB::raw("REPLACE(FORMAT(e.total_invoice_value,2),',','') as value"),  DB::raw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
            DB::raw("DATE_FORMAT(e.invoice_date,'%d-%b-%y') as invoice_date"),
            DB::raw("DATEDIFF('$current_date',e.invoice_date) as dm_days_count"),
            DB::raw("DATE_FORMAT(e.ex_factory_date,'%d-%b-%y') as ex_factory_date"),
            DB::raw("DATEDIFF('$current_date',e.ex_factory_date) as xf_days_count"),
            DB::raw("DATE_FORMAT(e.vessel_sail,'%d-%b-%y') as vessel_sail"),
            DB::raw("DATE_FORMAT(e.doc_sub_buyer_date,'%d-%b-%y') as doc_sub_buyer_date"),
            DB::raw("DATEDIFF('$current_date',e.vessel_sail) as xbd_days_count"),
            DB::raw("DATE_FORMAT(e.payment_inv_sd_date,'%d-%b-%y') as payment_inv_sd_date"),
            DB::raw("DATEDIFF('$current_date',e.payment_inv_sd_date) as sef_days_count"),
            DB::raw("DATE_FORMAT(e.fr_dt,'%d-%b-%y') as fr_dt"),
            DB::raw("DATEDIFF(e.fr_dt,e.payment_inv_sd_date) as psef_days_count"),
            DB::raw("DATE_FORMAT(e.bl_date,'%d-%b-%y') as bl_date"),
            DB::raw("DATEDIFF('$current_date',e.bl_date) as bld_days_count"),
            DB::raw("DATE_FORMAT(e.bank_sub_date,'%d-%b-%y') as bank_sub_date"),
            DB::raw("DATE_FORMAT(e.statement_date,'%d-%b-%y') as st_date"),
            DB::raw("DATE_FORMAT(e.eta_destination_date,'%d-%b-%y') as eta_date"),
            DB::raw("DATE_FORMAT(e.payment_due_date,'%d-%b-%y') as pd_date"),
            DB::raw("DATE_FORMAT(e.certificate_origin_date,'%d-%b-%y') as co_date"),
            DB::raw("DATE_FORMAT(e.fr_dt,'%d-%b-%y') as fr_date"),
            )
            ->where('e.is_hub','<>',1)
            ->where('e.mr_sample_courier','<>',1)
            ->when($stage == 'dm',function($q){
                $q->whereNotNull('e.invoice_date')->whereNull('e.ex_factory_date');
            })
            ->when($stage == 'xf',function($q){
                $q->whereNotNull('e.ex_factory_date')->whereNull('e.vessel_sail');
            })
            ->when($stage == 'xbd',function($q){
                $q->whereNotNull('e.vessel_sail')->whereNull('e.payment_inv_sd_date');
            })
            ->when($stage == 'sfp',function($q){
                $q->whereNotNull('e.payment_inv_sd_date')->where('e.dad_status',2);
            })
            ->when($buyer_id,function($q) use ($buyer_id){
                $q->where('e.buyer_id',$buyer_id);
            })
            ->whereIn('e.lc_type',$invoice_type)
            ->orderBy('f.file_no','asc')
            ->orderBy('e.id','asc')
            ->get();
            // dd($export_invoices);
            $data = [];
            $gtotal_value = $gtotal_qty = $gtotal_ctn_qty = 0;
            if($buyer_id)
            {
                $buyers = buyer_by_id();
                $result->buyer = isset($buyers[$buyer_id]) ? $buyers[$buyer_id]->b_shortname : "";
                $export_invoices = collect($export_invoices)->groupBy('file_no');
                $counter = 1;
                foreach ($export_invoices as $file_no => $invoices) {
                    $total_value = $total_qty = $total_ctn_qty = 0;
                    foreach ($invoices as $invoice) {
                        $data[$file_no]['invoices'][] = collect($invoice)->merge(['serial'=>$counter,'ship_mode' =>  str_replace(['/Ship', 'Land/'], ['', ''], $invoice->ship_mode)]);
                        $total_qty += $invoice->qty;
                        $total_ctn_qty += $invoice->ctn_qty;
                        $total_value += $invoice->value;
                        $gtotal_qty += $invoice->qty;
                        $gtotal_ctn_qty += $invoice->ctn_qty;
                        $gtotal_value += $invoice->value;
                        $counter++;
                    }
                    $data[$file_no]['total_qty'] = $total_qty;
                    $data[$file_no]['total_ctn_qty'] = $total_ctn_qty;
                    $data[$file_no]['total_amount'] = number_format($total_value,2,'.',',');
                }
            }else{
                $result->buyer = "";
                $export_invoices = collect($export_invoices)->sortBy('b_id')->groupBy('buyer')->map(function($b,$buyer){
                        return collect($b)->groupBy('file_no');
                    });
                foreach ($export_invoices as $buyer => $files) {
                    $counter = 1;
                    $buyer_total_value = $buyer_total_qty = $buyer_total_ctn_qty = 0;
                    foreach ($files as $file_no =>  $invoices) {
                        $total_value = $total_qty = $total_ctn_qty = 0;
                        foreach ($invoices as $invoice) {
                            $data[$buyer]['files'][$file_no]['invoices'][] = collect($invoice)->merge(['serial'=>$counter,'ship_mode' =>  str_replace(['/Ship', 'Land/'], ['', ''], $invoice->ship_mode)]);
                            $total_qty += $invoice->qty;
                            $total_ctn_qty += $invoice->ctn_qty;
                            $total_value += $invoice->value;
                            $buyer_total_qty += $invoice->qty;
                            $buyer_total_ctn_qty += $invoice->ctn_qty;
                            $buyer_total_value += $invoice->value;
                            $gtotal_qty += $invoice->qty;
                            $gtotal_ctn_qty += $invoice->ctn_qty;
                            $gtotal_value += $invoice->value;
                            $counter++;

                            $data[$buyer]['files'][$file_no]['total_qty'] = $total_qty;
                            $data[$buyer]['files'][$file_no]['total_ctn_qty'] = $total_ctn_qty;
                            $data[$buyer]['files'][$file_no]['total_amount'] = number_format($total_value,2,'.',',');
                            $data[$buyer]['total_qty'] = $buyer_total_qty;
                            $data[$buyer]['total_ctn_qty'] = $buyer_total_ctn_qty;
                            $data[$buyer]['total_amount'] = number_format($buyer_total_value,2,'.',',');
                        }
                    }
                }
            }


            $result->invoice_data  = collect($data)->all();
            $result->stage = $stage;
            $result->total_qty = $gtotal_qty;
            $result->total_ctn_qty = $gtotal_ctn_qty;
            $result->total_amount = number_format($gtotal_value,2,'.',',');
            $result->run_time = date('l, F d Y').' '.date('h:i A');
            $result->status = 'success';
            // foreach ($result->invoice_data as $buyer => $buyer_files) {
            //     foreach ($buyer_files['files'] as $file => $file_invoices) {
            //         foreach ($file_invoices['invoices'] as $invoice) {
            //             dd($buyer,$file,$invoice);
            //         }
            //     }
            // }

        } catch (\Throwable $th) {
            $result->message = $th->getMessage();
        }

        return response()->json($result);
    }

    public function export_hub_monitoring_report($input)
    {
        $buyers = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        $banks = DB::table('bank')->where('type',1)->pluck('short_code','id')->toArray();
        $exports = DB::table('mbmcomm.export_master as e')
        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        ->select('e.id','f.file_no','f.hr_unit as unit_id','e.buyer_id','e.invoice_no','e.hub_ex_factory_date as ex_factory_date',
        DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as hub_value"),'e.total_invoice_qty as hub_qty',
        DB::raw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) as bank_id"))
        ->whereIn('e.lc_type',[1,2])//1=Sales Contract,2=ELC
        ->where('e.is_hub',1)
        ->where('e.mr_sample_courier','<>',1)
        ->when(isset($input['export_invoices']) && !empty($input['export_invoices']),function($q) use ($input){
            $q->whereIn('e.invoice_no',preg_split("/,|:| |;/", $input['export_invoices']));
        })
        ->when(isset($input['file_no']) && count($input['file_no']) > 0,function($q) use ($input){
            $q->whereIn('f.file_no',$input['file_no']);
        })
        ->when(isset($input['erp_buyers']) && count($input['erp_buyers']) > 0,function($q) use ($input){
            $q->whereIn('e.buyer_id',$input['erp_buyers']);
        })
        ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
            $q->where('f.hr_unit', $input['unit']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->whereRaw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) IN (?)",$input['bank']);
        });
        if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
        {
            foreach ($input['export_search_dates'] as $value) {
                if(isset($input['export']) && $input['export'] == 'excel')
                {
                    $value = json_decode(collect($value));
                }else{
                    $value = json_decode($value);
                }

                $exports = $exports->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value,$input){

                    $column = ($value->search_key != 'rdt' ? "e." : "ba.").$value->search_key;
                    if($input['report_type'] == 'export_outstanding')
                    {
                        $q->where($column,'<=',$value->from_value)->where(function($r) use ($value){
                            $r->whereNull('ba.rdt')->orWhere('ba.rdt','>',$value->from_value);
                        })->orderBy($column,'asc');
                    }else{
                        if($value->search_key == 'ex_factory_date')
                        {
                            $q->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?",[$value->from_value,$value->to_value])->orderByRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) asc");
                        }else{
                            $q->whereBetween($column,[$value->from_value,$value->to_value])->orderBy($column,'asc');
                        }

                    }

                });
            }
        }

        $exports = $exports->orderBy('e.id','asc')
        ->get();
        $exportIds = $exports->pluck('id')->toArray();

        $subQuery = "SELECT
            epo.mr_purchase_order_id,
            SUM(epo.inv_qty) AS inv_transfer_qty,SUM(epo.value) as inv_transfer_value,GROUP_CONCAT(DISTINCT em.invoice_no SEPARATOR ', ') as invoice_no
            FROM mbmcomm.export_child_po_info as epo
            INNER JOIN mbmcomm.export_master as em ON epo.export_master_id = em.id
            WHERE epo.hub_export_master_id IN (" . implode(',', $exportIds) . ")
            GROUP BY epo.mr_purchase_order_id";

        $po_list = DB::table('mbmcomm.export_child_po_info as x')
            ->leftJoin(DB::raw("($subQuery) as t"), 'x.mr_purchase_order_id', '=', 't.mr_purchase_order_id')
            ->leftJoin('mr_order_entry as o', 'x.mr_order_entry_order_id', '=', 'o.order_id')
            ->leftJoin('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
            ->leftJoin('mr_brand as br', 'st.mr_brand_br_id', '=', 'br.br_id')
            ->join('mr_purchase_order as d', 'x.mr_purchase_order_id', '=', 'd.po_id')
            ->leftJoin('mr_material_color as clr', 'd.clr_id', '=', 'clr.clr_id')
            ->select(
                'x.id',
                'x.export_master_id',
                'x.mr_purchase_order_id',
                'x.inv_qty','x.value',
                'x.transfer_qty',
                'x.transfer_ctn_qty',
                DB::raw('IFNULL(t.inv_transfer_qty, 0) as inv_transfer_qty'),
                DB::raw('IFNULL(t.inv_transfer_value, 0) as inv_transfer_value'),
                't.invoice_no',
                'st.stl_no as style',
                'o.order_code as order_no','clr.clr_name as color','d.po_no','d.po_qty',
            )
            ->whereIn('x.export_master_id', $exportIds)
            ->get()->groupBy('export_master_id');

        return collect($exports)->map(function($q) use ($buyers,$banks,$po_list){
            // dd($q,$po_list);
            $q->buyer = isset($buyers[$q->buyer_id]) ? $buyers[$q->buyer_id] : '';
            $q->bank = isset($banks[$q->bank_id]) ? $banks[$q->bank_id] : '';
            $q->po_list = isset($po_list[$q->id]) ? collect($po_list[$q->id])->all() : [];
            $q->remaining_qty = $q->hub_qty;
            $q->remaining_value = $q->hub_value;
            $q->export_qty = 0;
            $q->export_value = 0;
            if(count($q->po_list) > 0)
            {
                $q->po_list = collect($q->po_list)->map(function($p) use ($q){
                    $p->remaining_qty = max($p->inv_qty - $p->inv_transfer_qty,0);
                    $p->remaining_value = number_format(max($p->value - $p->inv_transfer_value,0),2,'.','');
                    $p->inv_transfer_value = number_format($p->inv_transfer_value,2,'.','');
                    return $p;
                })->values();
                $q->export_qty = collect($q->po_list)->sum('inv_transfer_qty');
                $q->export_value = number_format(collect($q->po_list)->sum('inv_transfer_value'),2,'.','');
                $q->remaining_qty = max(collect($q->po_list)->sum('remaining_qty'),0);
                $q->remaining_value = number_format(collect($q->po_list)->sum('remaining_value'),2,'.','');
            }
            return $q;
        })->values();


    }

    public function po_wise_export_report($input)
    {
        $hs_codes = collect(DB::table('mbmcomm.garment_hs_code')->select('hs_code','id')->get())->all();
        $po_list = DB::table('mbmcomm.export_child_po_info as a')
        ->leftJoin('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
        ->leftJoin('mr_style as st', 'o.mr_style_stl_id', '=', 'st.stl_id')
        ->leftjoin('mr_garment_type as gmt', 'st.gmt_id', '=', 'gmt.gmt_id')
        ->leftJoin('mr_brand as br', 'st.mr_brand_br_id', '=', 'br.br_id')
        ->leftJoin('mr_order_bom_other_costing as bom', 'o.order_id', '=', 'bom.mr_order_entry_order_id')
        ->join('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')

        ->leftJoin('hr_unit as unit','a.production_unit_id','=','unit.hr_unit_id')
        // ->leftJoin('mr_material_color as m','d.clr_id','=','m.clr_id')

        ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->leftJoin('hr_unit as funit','f.hr_unit','=','funit.hr_unit_id')
        // ->leftJoin('hr_unit as factory_unit','o.factory_unit_id','=','factory_unit.hr_unit_id')
        ->join('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')

        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')

        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')

        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->leftJoin('mr_material_color as clr', 'd.clr_id', '=', 'clr.clr_id')
        ->select('a.mr_purchase_order_id as po_id',
            'f.file_no','funit.hr_unit_short_name as contract_unit','e.buyer_id','byr.b_shortname as buyer',DB::raw("COALESCE(b.bank_name,leanb.bank_name) as bank"),'e.invoice_no','e.elc_no',
            DB::raw("DATE_FORMAT(e.ex_factory_date,'%d-%b-%y') as ex_fty"),
            DB::raw("DATE_FORMAT(d.po_ex_fty,'%d-%b-%y') as actual_ex_fty"),
            DB::raw("DATE_FORMAT(d.po_ex_fty,'%b-%Y') as po_delivery_month"),
            DB::raw("CASE WHEN e.finance_vessel_sail IS NOT NULL THEN DATE_FORMAT(e.finance_vessel_sail,'%d-%b-%y') ELSE '' END as finance_vessel_sail"),
            DB::raw("DATE_FORMAT(e.vessel_sail,'%d-%b-%y') as vessel_sail"),'gmt.gmt_name as item','st.stl_no as style','a.garment_description','bom.post_cm',
            'o.order_code as order_no', 'o.os_status','o.order_status as status','o.mr_season_se_id','o.unit_id as contract_unit_id', 'o.prod_unit','o.order_id', 'o.order_qty',
            'd.po_no','a.inv_qty as ship_qty','a.value as ship_value','d.po_qty',
            DB::raw("REPLACE(FORMAT((d.po_qty * a.unit_price),2),',','') as po_value"),
            DB::raw("IFNULL((a.inv_qty - d.po_qty),0) as excess_short"),
            DB::raw("REPLACE(FORMAT(d.po_qty * a.unit_price,2),',','') as excess_short_value"),
            'c.cnt_name as destination','a.unit_price as actual_fob','a.unit_price as discount_fob',
            'unit.hr_unit_short_name as production_unit',
            // 'factory_unit.hr_unit_short_name as factory_unit',
            DB::raw("(CASE WHEN d.po_type= 'regular' THEN clr.clr_name ELSE d.remarks END) as pc9"),
            'br.br_name as brand','a.fabric_description','a.garment_description',
            'e.inspection_charge','e.pli_discount','e.spl_discount','a.hs_code_id','a.gs_value','a.gs_unit_price as gs_fob',
            'e.gs_invoice_no','e.transport_charge','e.total_discount_amount','e.total_invoice_value','e.invoice_value',
            DB::raw("CASE WHEN o.factory_unit_id = 16 THEN o.unit_id WHEN o.factory_unit_id IN (1,2,3) THEN o.factory_unit_id ELSE o.prod_unit END as _unit_id")
        )
        ->when(isset($input['file_no']) && count($input['file_no']) > 0,function($q) use ($input){
            $q->whereIn('e.file_id',$input['file_no']);
        })
        ->when(isset($input['order_id']) && !empty($input['order_id']) ,function($q) use ($input){
            $q->where('o.order_id',$input['order_id']);
        })
        ->when(isset($input['po_id']) && !empty($input['po_id']),function($q) use ($input){
            $q->where('d.po_id',$input['po_id']);
        })
        ->when(isset($input['erp_buyers']) && count($input['erp_buyers']) > 0,function($q) use ($input){
            $q->whereIn('e.buyer_id',$input['erp_buyers']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->whereRaw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) = ?",$input['bank']);
        })
        ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
            if($input['unit_type'] == 1)
            {
                $q->where('f.hr_unit',$input['unit']);
            }elseif($input['unit_type'] == 2){
                $q->where('a.production_unit_id',$input['unit']);
            }
        })
        ->when(isset($input['factory_commercial']) && !empty($input['factory_commercial']),function($q) use ($input){
            // if($input['factory_commercial'] == 1)
            // {
                $q->where('e.is_hub','<>',1);
            // }else{
            //     $q->whereNull('a.hub_export_master_id');
            // }
        })
        ->when($input['report_type'] == 'po_wise_ex_fty' && !empty($input['from_date']) && !empty($input['to_date']),function($q) use ($input){
            $q->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?",[$input['from_date'],$input['to_date']]);
            if($input['factory_commercial'] != 1){
                 $q->whereNull('a.hub_export_master_id');
            }
        })
        ->when($input['report_type'] == 'po_wise_ex_bd' && !empty($input['from_date']) && !empty($input['to_date']),function($q) use ($input){
            if($input['factory_commercial'] == 1)
            {
                    $q->whereBetween('e.vessel_sail',[$input['from_date'],$input['to_date']]);
            }else{
                    $q->whereBetween('e.finance_vessel_sail',[$input['from_date'],$input['to_date']]);
            }
           
        })
        ->when($input['report_type'] == 'po_wise_ex_fty',function($q){
            $q->where(function($e){
                $e->whereNotNull('e.ex_factory_date')
                ->orWhereNotNull('e.hub_ex_factory_date');
            })
            ->orderByRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) ASC");
        })
        ->when($input['report_type'] == 'po_wise_ex_bd',function($q){
            $q->whereNotNull('e.vessel_sail')
            ->orderBy('e.vessel_sail','asc');
        })
        ->orderBy('f.file_no','asc')
        ->orderBy('e.invoice_no','asc')
        ->get();
        $orderIds = $po_list->pluck('order_id')->unique()->filter()->toArray();
        $orderBomCostingBooking = DB::table('mr_order_entry as o')
            ->join('mr_order_bom_costing_booking as bom','bom.order_id','o.order_id')
            ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
            ->whereIn('o.order_id', $orderIds)
            ->selectRaw("o.order_id,o.order_qty,bom.id as bom_id,bom.post_price,bom.mr_material_category_mcat_id as cat_id,COALESCE(i.ref_item,'others') as ref_item")
            ->get();
        $OrderWisePreCostingFabricAccessoriesUnitPrice = $orderBomCostingBooking->groupBy('order_id')->map(function($q){
            $order_qty = $q->first()->order_qty;
            return [
                'fabric' => $order_qty > 0 ? $q->whereIn("ref_item",['fabric','pocketing','interlining'])->sum('post_price') : 0,
                'accessories' => $order_qty > 0 ? $q->whereNotIn("ref_item",['fabric','pocketing','interlining'])->sum('post_price') : 0
            ];
        })->toArray();
        $valueAddedCosts = DB::table("mr_order_operation_n_cost")
            ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(post_price) as price"))
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->where('opr_type', 2)
            ->where('mr_operation_opr_id', 11)
            ->groupBy('mr_order_entry_order_id')
            ->pluck('price','order_id')
            ->toArray();
        $stoneOprCost = DB::table("mr_order_operation_n_cost")
            ->select("mr_order_entry_order_id as order_id", DB::raw("SUM(post_price) as price"))
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->where('opr_type', 2)
            ->where('mr_operation_opr_id', 16)
            ->groupBy('mr_order_entry_order_id')
            ->pluck('price','order_id')
            ->toArray();
        $orderPreCmAndPostCm = DB::table('mr_order_entry as o')
            ->leftJoin('mr_order_operation_n_cost as wash_cost', function ($join) {
                $join->on('wash_cost.mr_order_entry_order_id', '=', 'o.order_id')
                    ->where('wash_cost.mr_operation_opr_id', '=', 9); //Wash Operation
            })
            ->whereIn('o.order_id', $orderIds)
            ->select(
                'o.order_id',
                DB::raw("IFNULL(wash_cost.post_price,0) as wash_unit_price"),
                 )
            ->groupBy('o.order_id')
            ->pluck('wash_unit_price','order_id')
            ->toArray();
        $osOrdIds = collect($po_list)->where('os_status', 1)->pluck('order_id')->unique();
        $gslUnit = [];
        if(count($osOrdIds) > 0) {
            $gslUnit = DB::table('mbm_os.os_orders as oo')
                ->select(
                    'oo.mr_order_id',
                    DB::raw("
                        GROUP_CONCAT(
                            DISTINCT TRIM(ou.shortcode)
                            ORDER BY TRIM(ou.shortcode)
                            SEPARATOR ', '
                        ) as unit
                    ")
                )
                ->leftJoin('mbm_os.os_units as ou', 'oo.os_unit_id', '=', 'ou.id')
                ->whereIn('oo.mr_order_id', $osOrdIds)
                ->groupBy('oo.mr_order_id')
                ->pluck('unit', 'mr_order_id');
        }
        // dd($gslUnit);
        $ovs_po = collect($po_list)->where('buyer_id',51)->pluck('po_id')->all();

        $packing_info = collect(DB::table("mbm_production.pr_po_packing")->whereIn('po_id',$ovs_po)->selectRaw("po_id,gender")->get())->groupBy('po_id')->map(function($q){
            return collect($q)->groupBy('gender')->map(function($g){
                return $g->first()->gender;
            })->values();
        })->all();
        $getSeason = season_by_id();
        $units = [1=>'MBM',2=>'CEIL',3=>'AQL', 16=>'GSL'];
      
        $po_list = collect($po_list)->map(function($q) use ($hs_codes,$packing_info, $getSeason, $gslUnit, $units,$OrderWisePreCostingFabricAccessoriesUnitPrice,$valueAddedCosts,$orderPreCmAndPostCm,$stoneOprCost){
            if($q->buyer_id == 51)
            {
                $q->garment_description = isset($packing_info[$q->po_id]) ? implode(', ',collect($packing_info[$q->po_id])->map(function($g) use ($q){
                    return $g."' ".$q->garment_description;
                })->all()) : $q->garment_description;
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

            if($q->after_discount_ship_value > 0)
            {
                $q->discount_fob = number_format($q->after_discount_ship_value/$q->ship_qty,4,'.','');
            }else{
                $q->discount_fob= number_format($q->actual_fob,4,'.','');
            }

            $fabric_unit_price = $OrderWisePreCostingFabricAccessoriesUnitPrice[$q->order_id]['fabric'] ?? 0;
            $fabric_cost = number_format($fabric_unit_price * $q->ship_qty,4,'.','');
            $accessories_unit_price = $OrderWisePreCostingFabricAccessoriesUnitPrice[$q->order_id]['accessories'] ?? 0;
            $accessories_cost = number_format($accessories_unit_price * $q->ship_qty,4,'.','');
            $value_added_unit_price = $valueAddedCosts[$q->order_id] ?? 0;
            $value_added_cost = number_format($value_added_unit_price * $q->ship_qty,4,'.','');
            $wash_unit_price = $orderPreCmAndPostCm[$q->order_id] ?? 0;
            $wash_cost =  number_format($wash_unit_price * $q->ship_qty,4,'.','');
            $stone_unit_price = $stoneOprCost[$q->order_id] ?? 0;
            // dd($fabric_unit_price,$accessories_unit_price,$value_added_unit_price,$wash_unit_price,$stone_unit_price);
            $stone_cost =  number_format($stone_unit_price * $q->ship_qty,4,'.','');
            $total_materials_cost = number_format($fabric_cost + $accessories_cost + $value_added_cost + $wash_cost + $stone_cost,4,'.','');
            $per_unit_material_price = number_format($total_materials_cost/$q->ship_qty,4,'.','');
            // dd($q->discount_fob,$per_unit_material_price);
            $q->ship_cm = number_format($q->discount_fob -  $per_unit_material_price,4,'.','');
            if($q->hs_code_id)
            {
                $hscodes = explode(',',$q->hs_code_id);
                $filteredData = array_filter($hs_codes, function ($item) use ($hscodes) {
                    return in_array($item->id, $hscodes);
                });
                $q->hs_code = implode(', ', array_column($filteredData, 'hs_code'));
            }else{
                $q->hs_code = '';
            }
            $q->excess_short_value = number_format($q->ship_value - $q->excess_short_value,2,'.','');
            $q->season = $getSeason[$q->mr_season_se_id]->se_name??null;
            if ($q->_unit_id == 1) {
                $q->factory_unit = 'MBM';
            }
            if ($q->_unit_id == 2) {
                $q->factory_unit = 'CEIL';
            }
            if ($q->_unit_id == 3) {
                $q->factory_unit = 'AQL';
            }
            if($q->prod_unit == '16' && $q->os_status > 0) {
                $osUnit = $gslUnit[$q->order_id]??null;
                if(in_array($osUnit, ['MBM', 'CEIL', 'AQL'])) {
                    $q->factory_unit = $osUnit;
                }else{
                    $q->factory_unit = $units[$q->contract_unit_id]??null;
                }
            } elseif($q->prod_unit == '16') {
                $q->factory_unit = '';
            }
            $q->contract_unit = $units[$q->contract_unit_id]??null;
            $q->production_unit = $units[$q->prod_unit]??null;
            return $q;
        });
        if(isset($input['unit']) && !empty($input['unit']))
        {
            if($input['unit_type'] == 3)
            {
                $factory_unit = $units[$input['unit']]; 
                $po_list = $po_list->where('factory_unit',$factory_unit);
            }
        }
        return $po_list;
    }

    public function file_wise_export_report($input)
    {
        $file_no = DB::table('cm_file')->where('id',$input['file_id'])->value('file_no');
        $exports = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')

            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')

            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')

            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as sc', 'e.shipping_company_id', '=', 'sc.id')
            ->leftJoin('mbmcomm.setup_export_hub_name as h', 'e.hub_id', '=', 'h.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select(
                'f.file_no','e.invoice_no','e.exp_no',DB::raw("COALESCE(b.short_code,leanb.short_code) as bank"),
                'byr.b_shortname as buyer','e.elc_no',DB::raw("SUBSTRING(ssm.shipping_mode_name,1,3)  as shipping_mode")
                ,DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'c.cnt_name as destination','e.total_invoice_qty as qty',
                DB::raw("DATE_FORMAT(e.ex_factory_date,'%d-%b-%y') as ex_factory_date"),
                DB::raw("DATE_FORMAT(e.vessel_sail,'%d-%b-%y') as vessel_sail"),'e.shipping_bill_no as ship_bill_no',
                DB::raw("DATE_FORMAT(e.shipping_bill_date,'%d-%b-%y') as ship_bill_date"),'e.bank_bill_no',
                DB::raw("(REPLACE(FORMAT(IFNULL(ba.rim_value,0),2),',','')) as ram"),
                DB::raw("DATE_FORMAT(ba.rdt,'%d-%b-%y') as rdt"),
                DB::raw("DATE_FORMAT(e.invoice_date,'%d-%b-%y') as invoice_date"),
                DB::raw("DATE_FORMAT(e.exp_date,'%d-%b-%y') as exp_date"),
                DB::raw("DATE_FORMAT(e.bl_surrender_date,'%d-%b-%y') as bl_surrender_date"),
                DB::raw("DATE_FORMAT(e.bank_sub_date,'%d-%b-%y') as bank_sub_date"),
                DB::raw("DATE_FORMAT(e.payment_due_date,'%d-%b-%y') as payment_due_date"),
                DB::raw("DATE_FORMAT(e.statement_date,'%d-%b-%y') as statement_date"),
                DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = e.id) as carton_qty"),
            )
            // ->whereIn('e.lc_type',[1,2])//1=Sales Contract,2=ELC
            ->whereNotNull('e.ex_factory_date')
            ->when(isset($input['file_id']) && !empty($input['file_id']),function($q) use ($input){
                $q->where('e.file_id',$input['file_id']);
            })
            ->when(isset($input['export_master_id']) && !empty($input['export_master_id']),function($q) use ($input){
                $q->where('e.id',$input['export_master_id']);
            });
        if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
        {
            foreach ($input['export_search_dates'] as $value) {
                if(isset($input['export']) && $input['export'] == 'excel')
                {
                    $value = json_decode(collect($value));
                }else{
                    $value = json_decode($value);
                }
                $exports = $exports->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value){
                    $column = "e.".$value->search_key;
                    // dd($column,$value->from_value,$value->to_value);
                    $q->whereBetween($column,[$value->from_value,$value->to_value]);
                });
            }
        }
        $data = (object)[];
        $exports = $exports->orderBy('e.id','asc')->get();
        $data->total_qty = $exports->sum('qty');
        $exports = $exports->groupBy('elc_no');
        
        $data->file_no = $file_no;
        $data->exports = $exports;
        return $data;
    }

    public function erp_oracle_export_monitoring_report($input)
    {
        $buyer_ids = isset($input['erp_buyers']) ? $input['erp_buyers'] : [];
        $bank_ids = isset($input['bank']) ? $input['bank'] : [];

        if(count($buyer_ids) > 0)
        {
            $buyer_names = DB::table('mr_buyer')->whereIn('b_id',$buyer_ids)->select(DB::raw("(CASE WHEN b_shortname = 'LEVIS' THEN 'LVI'
            WHEN b_shortname = 'H&M' THEN 'HNM'
            WHEN b_shortname = 'G-STAR' THEN 'GST'
            WHEN b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN b_shortname = 'SANMAR' THEN 'SMR'
            WHEN b_shortname = 'JAAGO' THEN 'JGO'
            WHEN b_shortname = 'Next' THEN 'NXT'
            WHEN b_shortname = 'L&F' THEN 'LNF'
            WHEN b_shortname = 'K&F' THEN 'KNF'
            ELSE b_shortname END) as b_shortname"))->pluck('b_shortname')->toArray();
        }else{
            $buyer_names = [];
        }
        if(count($buyer_ids) > 0)
        {
            $banks = DB::table('bank')->whereIn('id',$bank_ids)->select(DB::raw("(CASE WHEN short_code='DBL' THEN 'DBM'
            WHEN short_code='HSBC' THEN 'HBC' ELSE short_code END) as bnk"))->pluck('short_code')->toArray();
        }else{
            $banks = [];
        }
        $exports = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->leftJoin('hr_unit as unit','f.hr_unit','=','unit.hr_unit_id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as sc', 'e.shipping_company_id', '=', 'sc.id')
            ->leftJoin('mbmcomm.setup_export_hub_name as h', 'e.hub_id', '=', 'h.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select('e.id',
            'f.file_no','e.invoice_no','e.exp_no',DB::raw("COALESCE(b.short_code,leanb.short_code) as bank"),
            'unit.hr_unit_short_name as unit',
            'byr.b_shortname as buyer',
            'e.elc_no as elc_no','e.gs_invoice_no',
            //  DB::raw("REPLACE(byr.b_shortname,'&','&amp;') as buyer"),
            //  DB::raw("REPLACE(e.elc_no,'&','&amp;') as elc_no"),
            // 'e.item','e.garment_description','e.fabric_description',
            // DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = e.id) as pkg"),
            // 'ssm.shipping_mode_name as shipping_mode',
            DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
            DB::raw("(REPLACE(FORMAT(e.total_actual_invoice_value,2),',','')) as actual_value"),
            'c.cnt_name as destination',
            'e.total_invoice_qty as qty',
            DB::raw("DATE_FORMAT(e.invoice_date,'%d-%b-%Y') as invoice_date"),
            DB::raw("DATE_FORMAT(e.exp_date,'%d-%b-%Y') as exp_date"),
            DB::raw("DATE_FORMAT(e.bl_date,'%d-%b-%Y') as bl_date"),
            DB::raw("DATE_FORMAT(e.ex_factory_date,'%d-%b-%Y') as ex_factory_date"),
            DB::raw("DATE_FORMAT(e.vessel_sail,'%d-%b-%Y') as vessel_sail"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rim_value,0),2),',','')) as ram"),
            DB::raw("DATE_FORMAT(ba.rdt,'%d-%b-%y') as rdt"),'c.incentive_type as pct',
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rate,0),2),',','')) as ex_rate"),
            )
            ->whereIn('e.lc_type',[1,2])//1=Sales Contract,2=ELC
            ->where('e.is_hub','<>',1)
            ->when(isset($input['export_invoices']) && !empty($input['export_invoices']),function($q) use ($input){
                $q->whereIn('e.invoice_no',preg_split("/,|:| |;/", $input['export_invoices']));
            })
            ->when(isset($input['file_no']) && count($input['file_no']) > 0,function($q) use ($input){
                $q->whereIn('f.file_no',$input['file_no']);
            })
            ->when(isset($input['erp_buyers']) && count($input['erp_buyers']) > 0,function($q) use ($input){
                $q->whereIn('e.buyer_id',$input['erp_buyers']);
            })
            ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
                $q->whereRaw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) IN (?)",$input['bank']);
            });
            if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
            {
                foreach ($input['export_search_dates'] as $value) {
                    // dd($value);
                    if(isset($input['export']) && $input['export'] == 'excel')
                    {
                        $value = json_decode(collect($value));
                    }else{
                        $value = json_decode($value);
                    }

                    $exports = $exports->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value){
                        $column = ($value->search_key != 'rdt' ? "e." : "ba.").$value->search_key;
                        $q->whereBetween($column,[$value->from_value,$value->to_value])->orderBy($column,'asc');
                    });
                }
            }
        $exports = $exports->orderBy('e.id','asc')->get();

        $exp_po = DB::table('mbmcomm.export_child_po_info as epo')
        ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_country as des', 'po.po_delivery_country','des.cnt_id')
        ->select('po.po_no','po.po_qty','s.stl_no','epo.inv_qty', 'epo.value','epo.export_master_id','epo.gs_unit_price','epo.gs_value',
        'epo.lsa_status',
        DB::raw("(CASE WHEN mb.b_shortname = 'LEVIS' AND (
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
            OR des.cnt_name = 'Iraq') THEN DATE_ADD(po.po_ex_fty,INTERVAL 90 DAY)
            WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(po.po_ex_fty,INTERVAL 63 DAY))
            ELSE DATE_ADD(po.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt"),'po.po_ex_fty')
        ->whereIn('epo.export_master_id',collect($exports)->pluck('id')->all())
        ->get()->groupBy('export_master_id');

        $exports = collect($exports)->map(function($p) use ($exp_po){
            $p->po_list = isset($exp_po[$p->id]) ?  $exp_po[$p->id] : [];
            $p->rowspan = count($p->po_list);
            $p->buyer = str_replace('&','&amp;',$p->buyer);
            $p->elc_no = str_replace('&','&amp;',$p->elc_no);
            return $p;
        });

        $oracleDB = oracle_db();
        $oracle_invoices = $oracleDB->table('EXPORT123_ERP_INT as e')
            ->select('e.fno as file_no',DB::raw("null as gs_invoice_no"),
            DB::raw("CASE WHEN e.unit = 'CEG' THEN 'CEIL' ELSE e.unit END as unit"),
            'e.bnk as bank','e.qty_pcs as qty','e.value','e.ram','e.invdt as invoice_date',
            'e.invno as invoice_no','e.expno as exp_no','e.elcno as elc_no','e.dest as destination',
            DB::raw("to_char(e.invdt,'DD-MON-YYYY') AS invoice_date"),
            DB::raw("to_char(e.expdt,'DD-MON-YYYY') AS exp_date"),
            DB::raw("to_char(e.ex_fty,'DD-MON-YYYY') AS ex_factory_date"),
            DB::raw("to_char(e.vsl_sail,'DD-MON-YYYY') AS vessel_sail"),
            DB::raw("to_char(e.td1dt,'DD-MON-YYYY') AS bl_date"),
            DB::raw("to_char(e.rdt,'DD-MON-YYYY') AS rdt"),'e.exrate as ex_rate',
            DB::raw("(CASE WHEN e.byr = 'LVI' THEN 'LEVIS'
            WHEN e.byr = 'HNM' THEN 'H&M'
            WHEN e.byr = 'GST' THEN 'G-STAR'
            WHEN e.byr = 'TEN' THEN 'TOPTEN'
            WHEN e.byr = 'SMR' THEN 'SANMAR'
            WHEN e.byr = 'JGO' THEN 'JAAGO'
            WHEN e.byr = 'NXT' THEN 'Next'
            WHEN e.byr = 'LNF' THEN 'L&F'
            WHEN e.byr = 'L&F' THEN 'K&F'
            ELSE e.byr END) as buyer")
            )
            ->where('e.byr','<>','DBN')
            ->when(isset($input['file_no']) && count($input['file_no']) > 0,function($q) use ($input){
                $q->whereIn('e.fno',$input['file_no']);
            })
            ->when(count($buyer_names),function($q) use ($buyer_names){
                $q->where('e.byr',$buyer_names);
            })
            ->when(count($banks),function($q) use ($banks){
                $q->where('e.bnk',$banks);
            });
            if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
            {
                foreach ($input['export_search_dates'] as $value) {

                    if(isset($input['export']) && $input['export'] == 'excel')
                    {
                        $value = json_decode(collect($value));
                    }else{
                        $value = json_decode($value);
                    }
                    $date = ['ex_factory_date' => 'ex_fty','vessel_sail'=>'vsl_sail','rdt'=>'rdt','invoice_date'=>'invdt','exp_date'=>'expdt','bl_date'=>'td1dt'];
                    if(isset($date[$value->search_key]))
                    {
                        $oracle_invoices = $oracle_invoices->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value,$date){
                            $column = "e.".$date[$value->search_key];
                            $q->whereBetween($column,[$value->from_value,$value->to_value]);
                        });
                    }
                }
            }
        $oracle_invoices = $oracle_invoices->get();

        if(count(collect($oracle_invoices)->pluck('invoice_no')->all()) > 0)
        {
            $incentives = $oracleDB->table('EXPORT_CASH_INCENTIVE')
            ->whereIn("invno",collect($oracle_invoices)->pluck('invoice_no')->all())
            ->where('pct',4)
            ->select('invno','pct')
            ->get()->keyBy('invno');

            $oracle_po = collect($oracleDB->table('EXPORT123_ERP_INT as inv')
            ->leftJoin('EXPORT01B', function($q) {
                $q->on('EXPORT01B.fno', 'inv.fno')
                ->on('EXPORT01B.invno','inv.invno' )
                ->on('EXPORT01B.invdt', 'inv.invdt');
            })
            ->select('inv.invno','EXPORT01B.exqty AS inv_qty','EXPORT01B.upx','EXPORT01B.unit_price_gs as gr_unit_price',
            DB::raw("EXPORT01B.exqty * EXPORT01B.upx AS po_value"),
            DB::raw("EXPORT01B.exqty * EXPORT01B.unit_price_gs AS gs_value"),
            DB::raw("COALESCE(EXPORT01B.br4,EXPORT01B.febric_code) as po_no"),DB::raw("(CASE WHEN inv.byr = 'LVI' AND (inv.dest = 'TURKEY'
            OR inv.dest = 'INDIA'
            OR inv.dest = 'PAKISTAN'
            OR inv.dest = 'BRAZIL'
            OR inv.dest = 'EGYPT'
            OR inv.dest = 'LEBANON'
            OR inv.dest = 'MONACO'
            OR inv.dest = 'CHINA'
            OR inv.dest = 'ALGERIA'
            OR inv.dest = 'UAE'
            OR inv.dest = 'SAUDI ARABIA'
            OR inv.dest = 'GUAM'
            OR inv.dest = 'LYBIA'
            OR inv.dest = 'SINGAPORE'
            OR inv.dest = 'VIETNAM'
            OR inv.dest = 'QATAR'
            OR inv.dest = 'IRAQ'
            ) THEN to_char(inv.ex_fty + 90,'yyyy-mm-dd')
            WHEN inv.byr = 'HNM' AND (inv.dest = 'CHILE'
            OR inv.dest = 'TAIWAN'
            OR inv.dest = 'INDIA'
            OR inv.dest = 'PHILIPPINE'
            OR inv.dest = 'SERBIA'
            OR inv.dest = 'PERU'
            OR inv.dest = 'KOREA'
            OR inv.dest = 'CANADA'
            ) THEN to_char(LAST_DAY(inv.ex_fty + 63),'yyyy-mm-dd')
            ELSE to_char(inv.ex_fty + 10 + NUMTODSINTERVAL((select ageing from BYER_PAYMENT_PLAN where buyer_name = inv.byr),'DAY'),'yyyy-mm-dd') END) as expected_dt"),'inv.ex_fty as po_ex_fty'
            )
            ->whereIn("EXPORT01B.invno",collect($oracle_invoices)->pluck('invoice_no')->all())
            ->get())->groupBy('invno');

            $oracle_invoices = collect($oracle_invoices)->map(function($q) use ($oracle_po,$incentives){
                $q->pct = isset($incentives[$q->invoice_no]) ? $incentives[$q->invoice_no]->pct : 1;
                $q->actual_value = '0.00';
                $q->po_list = isset($oracle_po[$q->invoice_no]) ? $oracle_po[$q->invoice_no] : [];
                $q->rowspan = count($q->po_list);
                $q->buyer = str_replace('&','&amp;',$q->buyer);
                $q->elc_no = str_replace('&','&amp;',$q->elc_no);
                return $q;
            });
        }

        $exports              = collect($exports)->merge($oracle_invoices)->sortBy('invoice_date')->values();
        $data['master']       = $exports;
        $data['total_qty']    = number_format(collect($exports)->sum('qty'),0,'.',',');
        $data['total_value']  = number_format(collect($exports)->sum('value'),2,'.',',');
        $data['run_time']     = date('l, F d Y').' '.date('h:i A');
        return $data;
    }

    public function export_history_report($input)
    {

        $hs_codes = DB::table('mbmcomm.garment_hs_code')->select('id','hs_code')->get();

        $buyers = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        // $files = DB::table('cm_file')->select('file_no','id','hr_unit')->get()->keyBy('id');
        $banks = DB::table('bank')->where('type',1)->pluck('short_code','id')->toArray();
        $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $shipping_modes = DB::table('mbmcomm.setup_shipping_mode')->pluck('shipping_mode_name','id')->toArray();
        $shipping_companies = DB::table('mbmcomm.setup_shipping_company_name')->pluck('ship_company_name','id')->toArray();

        $exports = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->leftJoin('mbmcomm.setup_export_hub_name as h', 'e.hub_id', '=', 'h.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select('e.id','f.file_no','f.hr_unit as unit_id','e.buyer_id','e.ship_mode_id','e.shipping_company_id',
           'e.invoice_no','e.exp_no',DB::raw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) as bank_id"),'e.elc_no',
            'e.item','e.garment_description','e.fabric_description','e.is_hub',
            DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as export_value"),
            DB::raw("(REPLACE(FORMAT(e.total_actual_invoice_value,2),',','')) as actual_value"),
            'c.cnt_name as destination','e.total_invoice_qty as export_qty',
            'e.invoice_date',
            'e.exp_date',
            'e.ex_factory_date',
            'e.vessel_sail',
            'e.staffing_date',
            'e.eta_feeder as eta_bd',
            'e.etd_feeder as etd_bd',
            'e.mother_vessel','e.feeder_vessel','e.forwarder_name','e.bl_no','e.feeder_mode',
            'e.bl_date as bl_date','h.hub_name as hub',
            'e.etd_hub_date as etd_hub',
            'e.eta_destination_date as eta_dest',
            'e.bank_sub_date as bank_sub_date',
            'e.cus_noting as cus_noting',
            'e.vessel_berth','e.shipping_bill_no as ship_bill_no',
            'e.shipping_bill_date as ship_bill_date',
            'e.doc_sub_buyer_date as doc_sub_to_buyer',
            'e.examine_date','e.bank_bill_no','e.insurance_no',
            'e.insurance_charge as insurance_charge_bdt','e.insurance_exc_rate','e.insurance_dollar_amount as insurance_charge_usd',
            'e.feeder_amount as freight_charge_bdt','e.feeder_exc_rate as freight_exc_rate','e.feeder_dollar_amount as freight_charge_usd',
            'e.freight_rcv_usd','e.mother_voyage_no','e.feeder_voyage_no',
            'e.certificate_origin_date',
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rim_value,0),2),',','')) as ram"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.fc_amount,0),2),',','')) as fc_amount"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.cd_amount,0),2),',','')) as cd_amount"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.fcy_amount,0),2),',','')) as fcy_amount"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.tax_at_source,0),2),',','')) as tax_at_source"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rmg_fund,0),2),',','')) as rmg_fund"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.fcc_charge,0),2),',','')) as fcc_charge"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.dad_amount,0),2),',','')) as dad"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rate,0),2),',','')) as ex_rate"),
            'ba.rdt','e.fcr_no','e.courier_no','e.fcr_date',
            'e.courier_date',
            'e.payment_inv_sd_date as payment_sub_date',
            'e.bl_surrender_date as bl_surrender_date',
            'e.assessment_date as assessment_date',
            'e.payment_due_date as payment_due_date',
            'e.statement_date'
            )
            ->when(in_array($input['report_type'],['export_history','export_outstanding']),function($q){
                $q->whereIn('e.lc_type',[1,2]);//1=Sales Contract,2=ELC
            })
            ->when($input['report_type'] == 'export_sms_and_photo_sample_history',function($q){
                $q->whereIn('e.lc_type',[3,4]);//3=SMS,4=Photo Sample
            })
            ->when(isset($input['export_invoices']) && !empty($input['export_invoices']),function($q) use ($input){
                $q->whereIn('e.invoice_no',preg_split("/,|:| |;/", $input['export_invoices']));
            })
            ->when(isset($input['file_no']) && count($input['file_no']) > 0,function($q) use ($input){
                $q->whereIn('f.file_no',$input['file_no']);
            })
            ->when(isset($input['erp_buyers']) && count($input['erp_buyers']) > 0,function($q) use ($input){
                $q->whereIn('e.buyer_id',$input['erp_buyers']);
            })
            ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
                $q->where('f.hr_unit', $input['unit']);
            })
            ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
                $q->whereRaw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) IN (?)",$input['bank']);
            });
            if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
            {
                foreach ($input['export_search_dates'] as $value) {
                    if(isset($input['export']) && $input['export'] == 'excel')
                    {
                        $value = json_decode(collect($value));
                    }else{
                        $value = json_decode($value);
                    }

                    $exports = $exports->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value,$input){

                        $column = ($value->search_key != 'rdt' ? "e." : "ba.").$value->search_key;
                        if($input['report_type'] == 'export_outstanding')
                        {
                            $q->where($column,'<=',$value->from_value)->where(function($r) use ($value){
                                $r->whereNull('ba.rdt')->orWhere('ba.rdt','>',$value->from_value);
                            })->orderBy($column,'asc');
                        }else{
                            if($value->search_key == 'ex_factory_date')
                            {
                                $q->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?",[$value->from_value,$value->to_value])->orderByRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) asc");
                            }else{
                                $q->whereBetween($column,[$value->from_value,$value->to_value])->orderBy($column,'asc');
                            }

                        }

                    });
                }
            }

            $exports = $exports->orderBy('e.id','asc')
            ->get();
            $exp_po = DB::table('mbmcomm.export_child_po_info as epo')
            ->leftJoin('mbmcomm.export_master as e','epo.hub_export_master_id','e.id')
            ->select('epo.cbm', 'epo.gross_weight', 'epo.net_weight','epo.net_net_weight','epo.hub_export_master_id','epo.value',
                'epo.carton_qty', 'epo.hs_code_id','epo.export_master_id','epo.lsa_status','epo.actual_unit_price','epo.inv_qty',
                DB::raw("(epo.actual_unit_price*epo.inv_qty) as actual_value"),'e.invoice_no as hub_invoice_no')
            ->where('epo.export_master_id','<>',0)
            ->whereIn('epo.export_master_id',$exports->pluck('id')->all())
            ->get();

            $export_po = $exp_po->groupBy('export_master_id');


            $hub_exp_po = $exp_po->whereNotNull('hub_export_master_id')->groupBy('hub_export_master_id');

            $exports = collect($exports)->map(function($p) use ($export_po,$hub_exp_po,$hs_codes,$buyers,$banks,$units,$shipping_modes,$shipping_companies){
                    $po_list = isset($export_po[$p->id]) ?  $export_po[$p->id] : [];
                    // $actual_value = number_format(collect($po_list)->where('lsa_status','LSA')->sum('actual_value'),2,'.','');
                    $p->hs_code = "";
                    $p->gross_weight = 0;
                    $p->net_weight = 0;
                    $p->cbm = 0;
                    // $p->file_no = $files[$p->file_id]->file_no ?? null;
                    $p->buyer   = $buyers[$p->buyer_id] ?? null;
                    $p->bank    = $banks[$p->bank_id] ?? null;
                    $p->unit = $units[$p->unit_id] ?? null;
                    $p->shipping_mode = $shipping_modes[$p->ship_mode_id] ?? null;
                    $p->shipping_company = $shipping_companies[$p->shipping_company_id] ?? null;
                    $p->pkg = collect($po_list)->sum('carton_qty') ?? 0;
                    $p->hub_invoice_no = null;
                    if(count($po_list) > 0)
                    {
                        $hs_codes = collect($hs_codes)->whereIn('id', collect($po_list)->pluck('hs_code_id')->unique()->all())->pluck('hs_code')->all();
                        $p->hs_code = rtrim(implode(', ', $hs_codes), ',');
                        $p->gross_weight = number_format(collect($po_list)->sum('gross_weight'),2,'.','');
                        $p->net_weight = number_format(collect($po_list)->sum('net_weight'),2,'.','');
                        $p->cbm = number_format(collect($po_list)->sum('cbm'),2,'.','');
                        $p->hub_invoice_no = implode(', ', $po_list->pluck('hub_invoice_no')->unique()->all());
                    }
                    $p->shipping_mode = str_replace(['/Ship', 'Land/'], ['', ''], $p->shipping_mode);
                    // $p->actual_value = $actual_value;
                    $p->hub_qty = 0;
                    $p->hub_export_qty = 0;
                    $p->hub_remaining_qty = 0;
                    $p->hub_value = 0;
                    $p->hub_export_value = 0;
                    $p->hub_remaining_value = 0;
                    if($p->is_hub == 1)
                    {

                        $p->hub_qty = $p->export_qty;
                        $p->export_qty = 0;
                        $p->hub_value = $p->export_value;
                        $p->export_value = 0;
                        $hub_po_list = isset($hub_exp_po[$p->id]) ?  $hub_exp_po[$p->id] : [];

                        if(count($hub_po_list) > 0)
                        {
                            $p->hub_export_qty = collect($hub_po_list)->sum('inv_qty');
                            $p->hub_remaining_qty = max(0,$p->hub_qty - $p->hub_export_qty);
                            $p->hub_export_value = number_format(collect($hub_po_list)->sum('value'),2,'.','');
                            $p->hub_remaining_value = number_format(max(0,$p->hub_value - $p->hub_export_value),2,'.','');
                        }else{
                            $p->hub_remaining_qty = $p->hub_qty;
                            $p->hub_remaining_value = number_format($p->hub_value,2,'.','');
                        }
                    }

                    return $p;
                });
        return $exports;
    }

    public function export_commercial_history_report($input)
    {

        $hs_codes = DB::table('mbmcomm.garment_hs_code')->select('id','hs_code')->get();

        $buyers = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        // $files = DB::table('cm_file')->select('file_no','id','hr_unit')->get()->keyBy('id');
        $banks = DB::table('bank')->where('type',1)->pluck('short_code','id')->toArray();
        $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $shipping_modes = DB::table('mbmcomm.setup_shipping_mode')->pluck('shipping_mode_name','id')->toArray();
        $shipping_companies = DB::table('mbmcomm.setup_shipping_company_name')->pluck('ship_company_name','id')->toArray();

        $exports = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->leftJoin('mbmcomm.setup_export_hub_name as h', 'e.hub_id', '=', 'h.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select('e.id','f.file_no','f.hr_unit as unit_id','e.buyer_id','e.ship_mode_id','e.shipping_company_id',
           'e.invoice_no','e.exp_no',DB::raw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) as bank_id"),'e.elc_no',
            'e.item','e.garment_description','e.fabric_description','e.is_hub',
            DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
            DB::raw("(REPLACE(FORMAT(e.total_actual_invoice_value,2),',','')) as actual_value"),
            'c.cnt_name as destination','e.total_invoice_qty as qty',
            'e.invoice_date',
            'e.exp_date',
            'e.ex_factory_date',
            'e.vessel_sail',
            'e.staffing_date',
            'e.eta_feeder as eta_bd',
            'e.etd_feeder as etd_bd',
            'e.mother_vessel','e.feeder_vessel','e.forwarder_name','e.bl_no','e.feeder_mode as freight_mode',
            'e.bl_date as bl_date','h.hub_name as hub',
            'e.etd_hub_date as etd_hub',
            'e.eta_destination_date as eta_dest',
            'e.bank_sub_date as bank_sub_date',
            'e.cus_noting as cus_noting',
            'e.vessel_berth','e.shipping_bill_no as ship_bill_no',
            'e.shipping_bill_date as ship_bill_date',
            'e.doc_sub_buyer_date as doc_sub_to_buyer',
            'e.examine_date','e.bank_bill_no','e.insurance_no',
            'e.insurance_charge as insurance_charge_bdt','e.insurance_exc_rate','e.insurance_dollar_amount as insurance_charge_usd',
            'e.feeder_amount as freight_charge_bdt','e.feeder_exc_rate as freight_exc_rate','e.feeder_dollar_amount as freight_charge_usd',
            'e.freight_rcv_usd','e.mother_voyage_no','e.feeder_voyage_no',
            'e.certificate_origin_date',
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rim_value,0),2),',','')) as ram"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.fc_amount,0),2),',','')) as fc_amount"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.cd_amount,0),2),',','')) as cd_amount"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.fcy_amount,0),2),',','')) as fcy_amount"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.tax_at_source,0),2),',','')) as tax_at_source"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rmg_fund,0),2),',','')) as rmg_fund"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.fcc_charge,0),2),',','')) as fcc_charge"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.dad_amount,0),2),',','')) as dad"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rate,0),2),',','')) as ex_rate"),
            'ba.rdt','e.fcr_no','e.courier_no','e.fcr_date',
            'e.courier_date',
            'e.payment_inv_sd_date as payment_sub_date',
            'e.bl_surrender_date as bl_surrender_date',
            'e.assessment_date as assessment_date',
            'e.payment_due_date as payment_due_date',
            'e.statement_date'
            )
            ->where('e.is_hub','<>',1)
            ->when(in_array($input['report_type'],['export_commercial_history','export_outstanding','export_xbd_not_done']),function($q){
                $q->whereIn('e.lc_type',[1,2]);//1=Sales Contract,2=ELC
            })
            ->when($input['report_type'] == 'export_sms_and_photo_sample_history',function($q){
                $q->whereIn('e.lc_type',[3,4]);//3=SMS,4=Photo Sample
            })
            ->when(isset($input['export_invoices']) && !empty($input['export_invoices']),function($q) use ($input){
                $q->whereIn('e.invoice_no',preg_split("/,|:| |;/", $input['export_invoices']));
            })
            ->when(isset($input['file_no']) && count($input['file_no']) > 0,function($q) use ($input){
                $q->whereIn('f.file_no',$input['file_no']);
            })
            ->when(isset($input['erp_buyers']) && count($input['erp_buyers']) > 0,function($q) use ($input){
                $q->whereIn('e.buyer_id',$input['erp_buyers']);
            })
            ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
                $q->where('f.hr_unit', $input['unit']);
            })
            ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
                $q->whereRaw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) IN (?)",$input['bank']);
            });
            if($input['report_type'] == 'export_xbd_not_done')
                {
                    $exports = $exports->whereNotNull('e.ex_factory_date')->when(isset($input['from_date']) && !empty($input['from_date']),function($q) use ($input){
                        $q->where('e.ex_factory_date','<=',$input['from_date']);
                    })
                    ->where(function($q) use ($input){
                        $q->whereNull('e.vessel_sail');
                        if(isset($input['from_date']) && !empty($input['from_date'])){
                            $q->orWhere('e.vessel_sail','>',$input['from_date']);
                        }
                    });
                    // ->whereNull('e.vessel_sail')
                    // ->when(isset($input['from_date']) && isset($input['to_date']) && !empty($input['from_date']) && !empty($input['to_date']),function($q) use ($input){
                    //     $q->whereBetween('e.ex_factory_date',[$input['from_date'],$input['to_date']]);
                    // });

                }
            if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
            {

                foreach ($input['export_search_dates'] as $value) {
                    // dd($value);
                    if(isset($input['export']) && $input['export'] == 'excel')
                    {
                        $value = json_decode(collect($value));
                    }else{
                        $value = json_decode($value);
                    }

                    $exports = $exports->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value,$input){
                        $column = ($value->search_key != 'rdt' ? "e." : "ba.").$value->search_key;
                        if($input['report_type'] == 'export_outstanding')
                        {
                            $q->where($column,'<=',$value->from_value)->where(function($r) use ($value){
                                $r->whereNull('ba.rdt')->orWhere('ba.rdt','>',$value->from_value);
                            })->orderBy($column,'asc');
                        }else{
                            $q->whereBetween($column,[$value->from_value,$value->to_value])->orderBy($column,'asc');
                        }

                    });
                }


            }

            $exports = $exports->orderBy('e.id','asc')
            ->get();

            $exp_po = DB::table('mbmcomm.export_child_po_info')
            ->select('cbm', 'gross_weight', 'net_weight','net_net_weight',
                'carton_qty', 'hs_code_id','export_master_id','lsa_status','actual_unit_price','inv_qty',DB::raw("(actual_unit_price*inv_qty) as actual_value"))
            ->where('export_master_id','<>',0)
            ->whereIn('export_master_id',$exports->pluck('id')->all())
            ->get()->groupBy('export_master_id');

            $exports = collect($exports)->map(function($p) use ($exp_po,$hs_codes,$buyers,$banks,$units,$shipping_modes,$shipping_companies){
                    $po_list = isset($exp_po[$p->id]) ?  $exp_po[$p->id] : [];
                    // $actual_value = number_format(collect($po_list)->where('lsa_status','LSA')->sum('actual_value'),2,'.','');
                    $p->hs_code = "";
                    $p->gross_weight = 0;
                    $p->net_weight = 0;
                    $p->cbm = 0;
                    // $p->file_no = $files[$p->file_id]->file_no ?? null;
                    $p->buyer   = $buyers[$p->buyer_id] ?? null;
                    $p->bank    = $banks[$p->bank_id] ?? null;
                    $p->unit = $units[$p->unit_id] ?? null;
                    $p->shipping_mode = $shipping_modes[$p->ship_mode_id] ?? null;
                    $p->shipping_company = $shipping_companies[$p->shipping_company_id] ?? null;
                    $p->pkg = collect($po_list)->sum('carton_qty') ?? 0;
                    if(count($po_list) > 0)
                    {
                        $hs_codes = collect($hs_codes)->whereIn('id', collect($po_list)->pluck('hs_code_id')->unique()->all())->pluck('hs_code')->all();
                        $p->hs_code = rtrim(implode(', ', $hs_codes), ',');
                        $p->gross_weight = number_format(collect($po_list)->sum('gross_weight'),2,'.','');
                        $p->net_weight = number_format(collect($po_list)->sum('net_weight'),2,'.','');
                        $p->cbm = number_format(collect($po_list)->sum('cbm'),2,'.','');
                    }
                    $p->shipping_mode = str_replace(['/Ship', 'Land/'], ['', ''], $p->shipping_mode);
                    // $p->actual_value = $actual_value;
                    return $p;
                });
        return $exports;
    }

    public function export_apparel_history_report($input)
    {
        $exports = DB::table('mbmcomm.export_master as e')
            ->join('cm_file as f', 'e.file_id', 'f.id')
            ->join('hr_unit as u', 'f.hr_unit', 'u.hr_unit_id')
            ->join('cm_sales_contract as s', 'e.cm_sales_contract_id', 's.id')
            ->join('bank as b', 's.lc_open_bank_id', 'b.id')
            ->join('mr_country as c', 'e.country_id', 'c.cnt_id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', 'ba.export_master_id')
            ->leftJoin('mbmcomm.apparel_invoice_tracking as ait', 'e.ait_id', 'ait.id')
            ->leftJoin('mbmcomm.apparel_payment_release as apr', 'e.apr_id', 'apr.id')
            ->selectRaw("e.id, f.file_no, f.hr_unit as unit_id,u.hr_unit_short_name as unit_name, e.buyer_id, e.invoice_no, e.cm_sales_contract_id as sc_id,
                s.lc_contract_no, c.cnt_name as destination,e.total_invoice_qty, e.ex_factory_date,s.lc_open_bank_id as bank_id,b.short_code as bank_name,
                e.vessel_sail,  e.total_actual_invoice_value,e.total_invoice_value,e.buyer_adjustment_value,
                e.buyer_approved_value,e.ifc_received_value as apparel_received_value,e.ifc_charge_value as apparel_rcv_bank_charge_value,
                e.apparel_adjustment_value,
                e.apparel_paid_value,buyer_adjustment_type,apparel_adjustment_type,ait.code,ait.tt_charge,e.payment_due_date,
                ait.apparel_dad_date,apr.paid_date,e.ait_id,(REPLACE(FORMAT(IFNULL(ba.rim_value,0),2),',','')) as ram,
                (REPLACE(FORMAT(IFNULL(ba.fc_amount,0),2),',','')) as fc_amount,
                (REPLACE(FORMAT(IFNULL(ba.cd_amount,0),2),',','')) as cd_amount,
                (REPLACE(FORMAT(IFNULL(ba.fcy_amount,0),2),',','')) as fcy_amount,
                (REPLACE(FORMAT(IFNULL(ba.tax_at_source,0),2),',','')) as tax_at_source,
                (REPLACE(FORMAT(IFNULL(ba.rmg_fund,0),2),',','')) as rmg_fund,
                (REPLACE(FORMAT(IFNULL(ba.fcc_charge,0),2),',','')) as fcc_charge,
                (REPLACE(FORMAT(IFNULL(ba.dad_amount,0),2),',','')) as dad,
                (REPLACE(FORMAT(IFNULL(ba.rate,0),2),',','')) as ex_rate,
                ba.rdt"
            )
            ->where([['s.lsa_status',1],['e.total_invoice_qty','>',0]])
            ->whereNotNull('e.buyer_approved_value')
            ->when(isset($input['export_invoices']) && !empty($input['export_invoices']),function($q) use ($input){
                $q->whereIn('e.invoice_no',preg_split("/,|:| |;/", $input['export_invoices']));
            })
            ->when(isset($input['file_no']) && count($input['file_no']) > 0,function($q) use ($input){
                $q->whereIn('f.file_no',$input['file_no']);
            })
            ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
                $q->where('f.hr_unit', $input['unit']);
            })
            ->when(isset($input['sc_id']) && !empty($input['sc_id']),function($q) use ($input){
                $q->where('e.cm_sales_contract_id', $input['sc_id']);
            })
            ->when(isset($input['reference_code']) && !empty($input['reference_code']),function($q) use ($input){
                $q->where('ait.code', $input['reference_code']);
            })
            ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
                $q->whereIn("s.lc_open_bank_id",$input['bank']);
            });

        if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
        {
            foreach ($input['export_search_dates'] as $value) {
                // dd($value);
                if(isset($input['export']) && $input['export'] == 'excel')
                {
                    $value = json_decode(collect($value));
                }else{
                    $value = json_decode($value);
                }

                $exports = $exports->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value,$input){
                    if($value->search_key == 'rdt')
                    {
                        $column = "ba.".$value->search_key;
                    }elseif ($value->search_key == 'apparel_dad_date') {
                        $column = "ait.".$value->search_key;
                    }elseif ($value->search_key == 'paid_date') {
                        $column = "apr.".$value->search_key;
                    }else{
                        $column = "e.".$value->search_key;
                    }
                    $q->whereBetween($column,[$value->from_value,$value->to_value])->orderBy($column,'asc');
                });
            }
        }
        $exports = $exports->orderBy('e.id','asc')
            ->get();
        // dd($exports);
        $contractIds = $exports->pluck('sc_id')->unique()->values()->all();
        $contract_data = DB::table('cm_sales_contract as sc')
        ->leftJoin('cm_sales_contract_amend as sca', function ($join) {
            $join->on('sc.id', '=', 'sca.cm_sales_contract_id')
                ->where('sca.lock_status', 1);
        })
        ->select(
            'sc.id',
            'sc.lc_contract_no',
            DB::raw('DATE_FORMAT(sc.contract_issue_date,"%d-%b-%Y") as contract_date'),
            DB::raw('DATE_FORMAT(sc.lsd,"%d-%b-%Y") as lsd'),
            DB::raw('DATE_FORMAT(sc.close_date,"%d-%b-%Y") as expiry_date'),
            'sc.lc_contract_type',
            'sca.amend_no','sca.lsa_value','sca.contract_value'
        )
        ->whereIn('sc.id',$contractIds)
        ->whereIn('sca.amend_no', function($query) {
            $query->select(DB::raw('MAX(amend_no)'))
                ->from('cm_sales_contract_amend')
                ->whereColumn('cm_sales_contract_id', 'sc.id')
                ->where('lock_status', 1)
                ->groupBy('cm_sales_contract_id');
        })
        ->orderBy('sca.amend_no', 'desc')
        ->orderBy('sc.contract_issue_date','asc')
        ->get();
        $exports = $exports->groupBy('sc_id');
        foreach ($contract_data as $key => $sc) {
            $sc->invoices = isset($exports[$sc->id]) ? collect($exports[$sc->id])->map(function($q){
                if(empty($q->paid_date))
                {
                    $q->apparel_adjustment_value = 0;
                    $q->apparel_paid_value = 0;
                    $q->ram = 0;
                    $q->fc_amount = 0;
                    $q->cd_amount = 0;
                    $q->fcy_amount = 0;
                    $q->fcc_charge = 0;
                    $q->tax_at_source = 0;
                    $q->rmg = 0;
                    $q->dad  = 0;
                    $q->ex_rate  = 0;
                    $q->rdt  = '';
                }
                $q->apparel_profit = number_format(($q->apparel_received_value??0) - ($q->apparel_paid_value ?? 0),2,'.','');
                $q->apparel_profit_pct = $q->apparel_profit > 0 && $q->total_actual_invoice_value > 0 ? number_format(($q->apparel_profit / $q->total_actual_invoice_value) * 100,2,'.','') : 0;
                return $q;
            })->values() : [];
            $sc->total_actual_invoice_value = number_format(collect($sc->invoices)->sum('total_actual_invoice_value'),2,'.','');
            $sc->total_invoice_value = number_format(collect($sc->invoices)->sum('total_invoice_value'),2,'.','');
            // $sc->buyer_adjustment_value = number_format(collect($sc->invoices)->sum('buyer_adjustment_value'),2,'.','');
            $sc->buyer_approved_value = number_format(collect($sc->invoices)->sum('buyer_approved_value'),2,'.','');
            $sc->apparel_received_value = number_format(collect($sc->invoices)->sum('apparel_received_value'),2,'.','');
            $sc->apparel_rcv_bank_charge_value = number_format(collect($sc->invoices)->sum('apparel_rcv_bank_charge_value'),2,'.','');
            // $sc->apparel_adjustment_value = number_format(collect($sc->invoices)->sum('apparel_adjustment_value'),2,'.','');
            $sc->apparel_paid_value = number_format(collect($sc->invoices)->sum('apparel_paid_value'),2,'.','');
            $sc->ram = number_format(collect($sc->invoices)->sum('ram'),2,'.','');
            $sc->fc_amount = number_format(collect($sc->invoices)->sum('fc_amount'),2,'.','');
            $sc->cd_amount = number_format(collect($sc->invoices)->sum('cd_amount'),2,'.','');
            $sc->fcy_amount = number_format(collect($sc->invoices)->sum('fcy_amount'),2,'.','');
            $sc->tax_at_source = number_format(collect($sc->invoices)->sum('tax_at_source'),2,'.','');
            $sc->rmg_fund = number_format(collect($sc->invoices)->sum('rmg_fund'),2,'.','');
            $sc->fcc_charge = number_format(collect($sc->invoices)->sum('fcc_charge'),2,'.','');
            $sc->dad = number_format(collect($sc->invoices)->sum('dad'),2,'.','');
            $sc->apparel_profit = number_format(collect($sc->invoices)->sum('apparel_profit'),2,'.','');
            $sc->total_invoice_qty = (int) collect($sc->invoices)->sum('total_invoice_qty');
        }
        return $contract_data;
    }

    public function export_epp_charge_report($input)
    {


        $exports = DB::table('mbmcomm.export_master as e')

            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('hr_unit as unit','f.hr_unit','=','unit.hr_unit_id')
            ->leftJoin('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')

            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')

            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')

            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select('e.id','unit.hr_unit_short_name as unit','byr.b_shortname as buyer',DB::raw("COALESCE(b.short_code,leanb.short_code) as bank"),
            'f.file_no','e.invoice_no',DB::raw("DATE_FORMAT(e.invoice_date,'%d-%b-%y') as invoice_date"),
             'e.elc_no',DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
            'c.cnt_name as country','e.total_invoice_qty as qty',
            DB::raw("DATE_FORMAT(e.ex_factory_date,'%d-%b-%y') as ex_factory_date"),
            DB::raw("DATE_FORMAT(e.vessel_sail,'%d-%b-%y') as vessel_sail"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rim_value,0),2),',','')) as ram"),
            DB::raw("(REPLACE(FORMAT((CASE WHEN e.buyer_id = 68 OR e.buyer_id = 51 OR e.buyer_id = 47
            THEN (e.total_invoice_value - IFNULL(ba.rim_value,0)) ELSE 0 END),2),',','')) as epp_charge"),'ba.fcc_charge',
            DB::raw("DATE_FORMAT(ba.rdt,'%d-%b-%y') as rdt")
            )
            ->where('dad_status',1)
            ->whereIn('e.lc_type',[1,2])
            ->when(isset($input['export_invoices']) && !empty($input['export_invoices']),function($q) use ($input){
                $q->whereIn('e.invoice_no',preg_split("/,|:| |;/", $input['export_invoices']));
            })
            ->when(isset($input['file_no']) && count($input['file_no']) > 0,function($q) use ($input){
                $q->whereIn('f.file_no', $input['file_no']);
            })
            ->when(isset($input['erp_buyers']) && count($input['erp_buyers']) > 0,function($q) use ($input){
                $q->whereIn('e.buyer_id', $input['erp_buyers']);
            })
            ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
                $q->where('f.hr_unit', $input['unit']);
            })
            ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
                $q->whereRaw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) IN (?)", $input['bank']);
            });
            if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
            {
                foreach ($input['export_search_dates'] as $value) {
                    // dd($value);
                    if(isset($input['export']) && $input['export'] == 'excel')
                    {
                        $value = json_decode(collect($value));
                    }else{
                        $value = json_decode($value);
                    }

                    $exports = $exports->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value){
                        $column = ($value->search_key != 'rdt' ? "e." : "ba.").$value->search_key;
                        $q->whereBetween($column,[$value->from_value,$value->to_value])->orderBy($column,'asc');
                    });
                }
            }
        $exports = $exports->orderBy('e.id','asc')->get();
        return $exports;
    }

    public function export_prc_report($input)
    {

        $amount_type = $input['amount_type'];
        $date_type = $input['prc_date_type'];
        $start = $input['from_date'];
        $end   = $input['to_date'];
        $buyer_ids = isset($input['erp_buyers']) ? $input['erp_buyers'] : [];
        $bank_ids = isset($input['bank']) ? $input['bank'] : [];
        $unit_id = isset($input['unit']) ? $input['unit'] : '';

        $exports = DB::table('mbmcomm.cm_bank_advice_child as bac')
        ->join('mbmcomm.export_master as e','bac.export_master_id','e.id')
        ->join('cm_file as f','bac.file_id','f.id')
        ->join('mr_buyer as byr', 'bac.buyer_id', '=', 'byr.b_id')
        ->join('bank as b', 'bac.bank_id', '=', 'b.id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("bac.rdt,bac.rim_value,REPLACE(FORMAT((IFNULL(e.total_invoice_qty,0)/12),2),',','') as qty_dzn,
        REPLACE(FORMAT(bac.rim_value * bac.rate,2),',','') as amount_bdt,b.short_code as bank,
        byr.b_shortname as buyer,f.file_no,e.invoice_no,e.invoice_date,e.bl_date,e.elc_no,
        e.total_invoice_value as value,
        REPLACE(FORMAT(e.total_invoice_value * bac.rate,2),',','') as value_bdt,
        des.cnt_name as country,bac.rate as exrate")
        ->whereNotNull('bac.rdt')
        ->whereIn('e.lc_type',[1,2])//1=Sales Contract,2=ELC
        ->when(!empty($unit_id),function($q) use ($unit_id){
            $q->where('f.hr_unit',$unit_id);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
            $q->whereIn('bac.buyer_id',$buyer_ids);
        })
        ->when(!empty($bank_ids),function($q) use ($bank_ids){
            $q->whereIn('bac.bank_id',$bank_ids);
        })
        ->when($date_type == 1,function($q) use ($input){
            $q->whereBetween('e.invoice_date',[$input['from_date'],$input['to_date']]);
        })
        ->when($date_type == 2,function($q) use ($input){
            $q->whereBetween('e.bl_date',[$input['from_date'],$input['to_date']]);
        })
        ->when($date_type == 3,function($q) use ($input){
            $q->whereBetween('bac.rdt',[$input['from_date'],$input['to_date']]);
        })
        ->get();
        $data = [];
        $data['unit'] = !empty($unit_id) ? unit_by_id()[$unit_id]['hr_unit_short_name'] : 'ALL';
        $data['buyers'] = count($buyer_ids) > 0 ? implode(', ',collect(buyer_by_id())->whereIn('b_id',$buyer_ids)->pluck('b_shortname')->unique()->all()) : 'ALL';
        $data['banks'] = count($bank_ids) > 0 ? implode(', ',collect($exports)->pluck('bank')->unique()->all()) : 'ALL';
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
        if(count($bank_ids) > 0)
        {
            $bank_names = DB::table('bank')->whereIn('id',$bank_ids)->select(DB::raw("(CASE WHEN short_code = 'DBL' THEN 'DBM'
                WHEN short_code = 'HSBC' THEN 'HBC'
                WHEN short_code = 'CTB' THEN 'CITI'
                ELSE short_code END) as short_code"))->pluck('short_code')->toArray();
        }else{
            $bank_names = [];
        }

        $unit = $data['unit'] == 'CEIL' ? 'CEG' : $data['unit'];
        $oracleDB = oracle_db();
        // dd($oracleDB->table('EXPORT123_ERP_INT')->select('invno','ram','byr','bnk','fno')->whereBetween('rdt',[$input['from_date'],$input['to_date']])->get());
        $oracle_exports = $oracleDB->table('EXPORT123_ERP_INT')
        ->selectRaw("to_char(rdt,'yyyy-mm-dd') as rdt,ram as rim_value,(qty_pcs/12) as qty_dzn,
            (exrate * ram) as amount_bdt,
            (CASE WHEN bnk = 'DBM' THEN 'DBL' WHEN bnk = 'HBC' THEN 'HSBC' ELSE bnk END) as bank,
            (CASE WHEN byr = 'LVI' THEN 'LEVIS'
            WHEN byr = 'HNM' THEN 'H&M'
            WHEN byr = 'GST' THEN 'G-STAR'
            WHEN byr = 'TEN' THEN 'TOPTEN'
            WHEN byr = 'SMR' THEN 'SANMAR'
            WHEN byr = 'JGO' THEN 'JAAGO'
            WHEN byr = 'NXT' THEN 'Next'
            ELSE byr END) as buyer,fno as file_no,invno as invoice_no,to_char(invdt,'yyyy-mm-dd') as invoice_date,to_char(td1dt,'yyyy-mm-dd') as bl_date,elcno as elc_no,value,(exrate * value) as value_bdt,dest as country,exrate")
        ->whereNotNull('rdt')
        ->when(!empty($unit_id),function($q) use ($unit){
            $q->where('unit',$unit);
        })
        ->when(count($buyer_ids) > 0,function($q) use ($buyer_names){
            $q->whereIn('byr',$buyer_names);
        })
        ->when(!empty($bank_ids),function($q) use ($bank_names){
            $q->whereIn('bnk',$bank_names);
        })
        ->when($date_type == 1,function($q) use ($input){
            $q->whereBetween('invdt',[$input['from_date'],$input['to_date']]);
        })
        ->when($date_type == 2,function($q) use ($input){
            $q->whereBetween('td1dt',[$input['from_date'],$input['to_date']]);
        })
        ->when($date_type == 3,function($q) use ($input){
            $q->whereBetween('rdt',[$input['from_date'],$input['to_date']]);
        })
        ->get();

        if($date_type == 1)
        {
            $exports = collect($exports)->merge($oracle_exports)->sortBy('invoice_date');
        }elseif ($date_type == 2) {
            $exports = collect($exports)->merge($oracle_exports)->sortBy('bl_date');
        }else{
            $exports = collect($exports)->merge($oracle_exports)->sortBy('rdt');
        }

        $total_inv_value = $total_amount_usd = $total_qty_dzn = $total_doc = $total_amount_bdt = $total_value_bdt = $total_percent = 0;
        while ($start < $end) {
            $start_date  = date('Y',strtotime($start)).'-'.date('m',strtotime($start)).'-01';
            $end_date  = (date('Y-m',strtotime($start_date)) == date('Y-m',strtotime($end))) ? $end : date('Y-m-t',strtotime($start_date));
            if($date_type == 1)
            {
                $export_data = collect($exports)->whereBetween('invoice_date',[$start_date,$end_date])->values();
            }elseif ($date_type == 2) {
                $export_data = collect($exports)->whereBetween('bl_date',[$start_date,$end_date])->values();
            }else{
                $export_data = collect($exports)->whereBetween('rdt',[$start_date,$end_date])->values();
            }

            $data['master_data'][] = [
                'month' => date('F',strtotime($start)),
                'year' => date('Y',strtotime($start)),
                'start_date' => $start_date,
                'end_date' => $end_date,
                'inv_value' => number_format($export_data->sum('value'),2,'.',','),
                'amount_usd' => number_format($export_data->sum('rim_value'),2,'.',','),
                'qty_dzn' => number_format($export_data->sum('qty_dzn'),2,'.',','),
                'total_doc' =>$export_data->count(),
                'amount_bdt' => number_format($export_data->sum('amount_bdt'),2,'.',','),
                'value_bdt' => number_format($export_data->sum('value_bdt'),2,'.',','),
                'percent' => 0,
                'export_data' => $export_data
            ];
            $total_inv_value += $export_data->sum('value');
            $total_amount_usd += $export_data->sum('rim_value');
            $total_qty_dzn += $export_data->sum('qty_dzn');
            $total_doc += $export_data->count();
            $total_amount_bdt += $export_data->sum('amount_bdt');
            $total_value_bdt += $export_data->sum('value_bdt');
            $start = date("Y-m-d", strtotime("+1 month", strtotime($start)));
            $total_percent += 0;
        }
        $data['total_inv_value'] = number_format($total_inv_value,2,'.',',');
        $data['total_amount_usd'] = number_format($total_amount_usd,2,'.',',');
        $data['total_qty_dzn'] = number_format($total_qty_dzn,2,'.',',');
        $data['total_doc'] = $total_doc;
        $data['total_amount_bdt'] = number_format($total_amount_bdt,2,'.',',');
        $data['total_value_bdt'] = number_format($total_value_bdt,2,'.',',');
        $data['total_percent'] = $total_percent;
        $data['total_amount_usd_text'] = number_format_eng_short($total_amount_usd,2);
        $data['total_amount_bdt_text'] = number_format_bng_short($total_amount_bdt,2);
        $data['total_inv_value_text'] = number_format_eng_short($total_inv_value,2);
        $data['total_value_bdt_text'] = number_format_bng_short($total_value_bdt,2);
        $data['run_time'] = date('l, F d Y').' '.date('h:i A');
        $data['day_range'] = date('d-M-y',strtotime($input['from_date'])).' To '.date('d-M-y',strtotime($input['to_date']));
        $data['amount_type'] = (int) $amount_type;
        $data['date_type'] = (int) $date_type;
        return $data;
    }

    public function export_elc_monitoring_report($input)
    {
        $file_ids = isset($input['file_no']) ? $input['file_no'] : [];
        $buyer_ids = isset($input['erp_buyers']) ? $input['erp_buyers'] : [];
        $bank_ids = isset($input['bank']) ? $input['bank'] : [];
        $elc_id = isset($input['elc_id']) ? $input['elc_id'] : '';
        $elc = collect(DB::table('mbmcomm.elc as e')
            ->leftJoin('mr_buyer as byr','e.buyer_id','byr.b_id')
            ->leftJoin('cm_file as f','e.file_id','f.id')
            ->leftJoin('bank as b','e.lean_bank_id','b.id')
            ->selectRaw("e.id,e.elc_no,DATE_FORMAT(e.elc_date,'%d-%b-%y') as elc_date,DATE_FORMAT(e.expiry_date,'%d-%b-%y') as expiry_date,e.total_value,byr.b_shortname as buyer,f.file_no,b.short_code as bank,
            (SELECT IFNULL(SUM(epo.elc_po_qty),0) FROM mbmcomm.elc_amend_po as epo WHERE epo.elc_id = e.id) as total_qty,
            (SELECT IFNULL(SUM(exp.total_invoice_value),0) FROM mbmcomm.export_master as exp WHERE exp.elc_id = e.id) as export_value,
            (SELECT IFNULL(SUM(exp.total_invoice_qty),0) FROM mbmcomm.export_master as exp WHERE exp.elc_id = e.id) as export_qty
            ")
            ->when(count($file_ids) > 0,function($q) use ($file_ids){
                $q->whereIn('e.file_id',$file_ids);
            })
            ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
                $q->whereIn('e.buyer_id',$buyer_ids);
            })
            ->when(count($bank_ids) > 0,function($q) use ($bank_ids){
                $q->whereIn('e.lean_bank_id',$bank_ids);
            })
            ->when(!empty($elc_id),function($q) use ($elc_id){
                $q->where('e.id',$elc_id);
            })
            ->orderBy('e.buyer_id','asc')
            ->orderBy('e.file_id','asc')
            ->orderBy('e.id','asc')
            ->get())->groupBy('buyer')->map(function($q){
                $byr = (object)[];
                $byr->files = collect($q)->groupBy('file_no')->map(function($f){
                    $file                     = (object)[];
                    $file->elc_list           = collect($f)->values();
                    $file->total_value        = collect($f)->sum('total_value');
                    $file->export_value       = collect($f)->sum('export_value');
                    $file->remaining_value    = ($file->total_value ?? 0) - ($file->export_value ?? 0);
                    $file->total_qty          = collect($f)->sum('total_qty');
                    $file->export_qty         = collect($f)->sum('export_qty');
                    $file->remaining_qty      = ($file->total_qty ?? 0) - ($file->export_qty ?? 0);
                    $file->rows               = collect($f)->count();
                    return $file;
                });
                $byr->total_value       = collect($q)->sum('total_value');
                $byr->export_value      = collect($q)->sum('export_value');
                $byr->remaining_value   = ($byr->total_value ?? 0) - ($byr->export_value ?? 0);
                $byr->total_qty         = collect($q)->sum('total_qty');
                $byr->export_qty        = collect($q)->sum('export_qty');
                $byr->remaining_qty     = ($byr->total_qty ?? 0) - ($byr->export_qty ?? 0);
                $byr->rows              = collect($q)->count();
                return $byr;
            });
        $data['master_data']        = $elc;
        $data['total_value']        = collect($elc)->sum('total_value');
        $data['export_value']       = collect($elc)->sum('export_value');
        $data['remaining_value']    = ($data['total_value'] ?? 0) - ($data['export_value'] ?? 0);
        $data['total_qty']          = collect($elc)->sum('total_qty');
        $data['export_qty']         = collect($elc)->sum('export_qty');
        $data['remaining_qty']      = collect($elc)->sum('remaining_qty');
        $data['run_time']           = date('l, F d Y').' '.date('h:i A');
        return $data;
    }

    public function export_elc_monitoring_details_report(Request $request)
    {
        $export_po = DB::table('mbmcomm.export_child_po_info as epo')
        ->join('mbmcomm.export_master as em','epo.export_master_id','em.id')
        ->select('epo.mr_purchase_order_id as po_id','epo.inv_qty','epo.unit_price','epo.value','em.invoice_no','em.ex_factory_date')
        ->where('em.elc_id',$request->elc_id)
        ->get();

        $elc_po = collect(DB::table('mbmcomm.elc_amend_po as epo')
        ->leftJoin('mbmcomm.elc_amends as ea', 'epo.amend_id', '=', 'ea.id')
        ->leftJoin('mr_purchase_order as po', 'epo.po_id', '=', 'po.po_id')
        ->leftJoin('mr_order_entry as ord', 'po.mr_order_entry_order_id', '=', 'ord.order_id')
        ->leftJoin('mr_style as st', 'ord.mr_style_stl_id', '=', 'st.stl_id')
        ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
        ->leftJoin('cm_sales_contract as sc', 'epo.sc_id', '=', 'sc.id')
        ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->select(
           'epo.po_id', 'po.po_no', 'po.po_ex_fty', 'ord.order_code',
            'c.cnt_name','st.stl_no','m.clr_name','po.material_group','ea.amend_no','ea.total_value',
            'epo.elc_po_qty as po_qty','epo.elc_po_price as po_price','epo.elc_po_value as po_value'
        )
        ->where('epo.elc_id',$request->elc_id)
        // ->where('epo.po_id',17571)
        ->orderBy('epo.po_id','asc')
        ->get())->map(function($q) use ($export_po){
            $exportPo = collect($export_po)->where('po_id',$q->po_id);
            $q->export_qty   = $exportPo->count() > 0 ? $q->po_qty : 0;
            $q->export_value = $exportPo->count() > 0 ? $q->po_value : 0;
            $q->due_qty = ($q->po_qty - $q->export_qty) > 0 ? ($q->po_qty - $q->export_qty) : 0;
            $q->due_value = ($q->po_value - $q->export_value) > 0 ? number_format($q->po_value - $q->export_value,2,'.','') : 0;
            $q->invoice_no =  $exportPo->count() > 0 ? rtrim(implode(',',collect($exportPo)->pluck('invoice_no')->unique()->all()),',') : '';
            $q->export_ex_fty = $exportPo->count() > 0 ? collect($exportPo)->sortByDesc('ex_factory_date')->pluck('ex_factory_date')->all()[0] : '';
            return $q;
        })->groupBy('amend_no')->map(function($q){
            $amend = (object)[];
            $amend->total_value = collect($q)->first()->total_value;
            $amend->po_list = collect($q)->values();
            $amend->po_qty = collect($q)->sum('po_qty');
            $amend->po_value = number_format(collect($q)->sum('po_value'),2,'.','');
            $amend->export_qty = collect($q)->sum('export_qty');
            $amend->export_value = number_format(collect($q)->sum('export_value'),2,'.','');
            $amend->due_qty = collect($q)->sum('due_qty');
            $amend->due_value = number_format(collect($q)->sum('due_value'),2,'.','');
            return $amend;
        });
        $data['master_data'] = $elc_po;
        $data['po_qty'] = collect($elc_po)->sum('po_qty');
        $data['po_value'] = number_format(collect($elc_po)->sum('po_value'),2,'.','');
        $data['export_qty'] = collect($elc_po)->sum('export_qty');
        $data['export_value'] = number_format(collect($elc_po)->sum('export_value'),2,'.','');
        $data['due_qty'] = collect($elc_po)->sum('due_qty');
        $data['due_value'] = number_format(collect($elc_po)->sum('due_value'),2,'.','');
        $data['buyer'] = $request->buyer;
        $data['file_no'] = $request->file_no;
        $data['elc_no'] = $request->elc_no;
        $data['elc_date'] = $request->elc_date;
        return $data;
    }

    public function sales_contract_monitoring_report($input)
    {
        $unit_id = isset($input['unit']) ? $input['unit'] : null;
        $buyer_ids = isset($input['erp_buyers']) ? $input['erp_buyers'] : [];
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

    public function fund_position_summary($input)
    {
        $oracleDB = oracle_db();
        $elc_files = collect($oracleDB->table('ELC')
        ->whereNull('closedt')
        ->select('fno','byr','bbbnk as bank',DB::raw("SUBSTR(fno, 1, 1) AS unit"))
        ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
            $q->whereIn('fno',$input['file_no']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->whereIn('bbbnk',$input['bank']);
        })
        ->distinct()
        ->orderBy('fno','asc')
        ->get())
        ->unique();

        $btb = $oracleDB->table('BTB_CHILD')->select('amount','fno','bnk')->whereIn('fno',collect($elc_files)->pluck('fno')->all())->get();


        $bills = $oracleDB->table('IMPORT')->select('fno','bnk','pmtdt','duedt','ilc_nbr','value')->whereIn('fno',collect($elc_files)->pluck('fno')->all())->get();

        $export = $oracleDB->table('EXPORT123_ERP_INT')->select('fno','bnk','value','ram','bsd','rdt','vsl_sail','ex_fty','REMRKS')->whereIn('fno',collect($elc_files)->pluck('fno')->all())->get();

        $dad = $oracleDB->table('DAD')->select('fno','bnk','amount')->whereIn('fno',collect($elc_files)->pluck('fno')->all())->get();

        $elcFiles = [];
        foreach ($elc_files as $file) {

            if($file->unit == 'G')
            {
                $file->unit_name = 'MBM';
            }elseif ($file->unit == 'C') {
                $file->unit_name = 'CEIL';
            }elseif ($file->unit == 'A') {
                $file->unit_name = 'AQL';
            }else{
                $file->unit_name = 'HO';
            }

            $btb_amount = collect($btb)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('amount');

            $lcAmount = $oracleDB->select("SELECT SUM(elc_amount) AS lc_amount
            FROM ELC_AMND
            WHERE elcno IN (SELECT  DISTINCT ELC_NO FROM elc_f_main WHERE fno = '$file->fno' AND bbbnk= '$file->bank')
            ");
            $lc_amount = $lcAmount[0]->lc_amount;
            $btb_percentage = $lc_amount > 0 && $btb_amount > 0 ? (int) round(($btb_amount * 100) / $lc_amount) : 0;

            $bills_due = collect($bills)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNull('pmtdt')
            ->whereNotNull('duedt')
            ->where('ilc_nbr','<>','FOC')
            ->sum('value');

            $bills_paid = collect($bills)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('pmtdt')
            ->where('ilc_nbr','<>','FOC')
            ->sum('value');

            $accp_due = $btb_amount - $bills_paid - $bills_due;

            $export_done = collect($export)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('value');

            $export_realize = collect($export)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('ram');


            $exp_percentage = $lc_amount > 0 && $export_done > 0 ? (int) round(($export_done * 100) / $lc_amount) : 0;

            $ex_percentage = $exp_percentage >= 80 ? 0 : 75;

            $x = $ex_percentage - $btb_percentage;

            $btb_due = $x > 0 ? (($lc_amount) * ($x/100)) : 0;

            $total_lib = $bills_due + $accp_due + $btb_due;

            $sfp = collect($export)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('bsd')
            ->whereNull('rdt')
            ->sum('value');

            $xbd = collect($export)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('vsl_sail')
            ->whereNull('bsd')
            ->sum('value');

            $xf = collect($export)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNotNull('ex_fty')
            ->whereNull('vsl_sail')
            ->sum('value');

            $dm =  collect($export)
            ->where('fno',$file->fno)
            ->where('bnk',$file->bank)
            ->whereNull('ex_fty')
            ->whereNull('remarks')
            ->sum('value');

            $exp_s_ship = 0;
            if($exp_percentage >= 79)
            {
                $ss = $lc_amount - $export_done;
                if($ss < 0)
                {
                    $exp_s_ship = 0;
                }else{
                    $exp_s_ship = $ss;
                }
            }
            $y = $lc_amount - ($export_done + $exp_s_ship);
            $export_due = $y > 0 ? ($y * .95) : 0;

            $dad_balance = collect($dad)->where('fno',$file->fno)->where('bnk',$file->bank)->sum('amount');

            $total_fund = (($sfp + $xbd + $xf + $dm + $export_due)  * .90) + $dad_balance;

            $net_position = $total_fund - $total_lib;


            $file->btb_opened = (int) round($btb_amount/1000);
            $file->btb_percentage = (int) $btb_percentage;
            $file->ex_percentage = (int) $ex_percentage;
            $file->bills_due = (int) round($bills_due/1000);
            $file->bills_paid = (int) round($bills_paid/1000);
            $file->accp_due = (int) round($accp_due/1000);
            $file->btb_due = (int) round($btb_due/1000);
            $file->total_lib = (int) round($total_lib/1000);
            $file->exp_order_value = (int) round($lc_amount/1000);
            $file->export_done = (int) round($export_done/1000);
            $file->export_realize = (int) round($export_realize/1000);
            $file->exp_percentage = (int) $exp_percentage;
            $file->sfp = (int) round($sfp/1000);
            $file->xbd = (int) round($xbd/1000);
            $file->xf = (int) round($xf/1000);
            $file->dm = (int) round($dm/1000);
            $file->exp_s_ship = (int) round($exp_s_ship/1000);
            $file->export_due = (int) round($export_due/1000);
            $file->dad_balance = (int) round($dad_balance/1000);
            $file->total_fund = (int) round($total_fund/1000);
            $file->net_position = (int) round($net_position/1000);

            // dd($file);
            if(isset($input['unit'])){
                if(collect($input['unit'])->contains($file->unit_name))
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
                $unit->unit_total_btb_opened = collect($u)->sum('btb_opened');
                $unit->unit_total_bills_due = collect($u)->sum('bills_due');
                $unit->unit_total_lib = collect($u)->sum('total_lib');
                $unit->unit_total_exp_order_value = collect($u)->sum('exp_order_value');
                $unit->unit_total_sfp = collect($u)->sum('sfp');
                $unit->unit_total_xbd = collect($u)->sum('xbd');
                $unit->unit_total_xf = collect($u)->sum('xf');
                $unit->unit_total_dm = collect($u)->sum('dm');
                $unit->unit_total_exp_s_ship = collect($u)->sum('exp_s_ship');
                $unit->unit_total_export_due = collect($u)->sum('export_due');
                $unit->unit_total_dad_balance = collect($u)->sum('dad_balance');
                $unit->unit_total_total_fund = collect($u)->sum('total_fund');
                $unit->unit_total_net_position = collect($u)->sum('net_position');
                return $unit;

            })->filter()->all();
            $bank->bank_total_btb_opened = collect($q)->sum('btb_opened');
            $bank->bank_total_bills_due = collect($q)->sum('bills_due');
            $bank->bank_total_lib = collect($q)->sum('total_lib');
            $bank->bank_total_exp_order_value = collect($q)->sum('exp_order_value');
            $bank->bank_total_sfp = collect($q)->sum('sfp');
            $bank->bank_total_xbd = collect($q)->sum('xbd');
            $bank->bank_total_xf = collect($q)->sum('xf');
            $bank->bank_total_dm = collect($q)->sum('dm');
            $bank->bank_total_exp_s_ship = collect($q)->sum('exp_s_ship');
            $bank->bank_total_export_due = collect($q)->sum('export_due');
            $bank->bank_total_dad_balance = collect($q)->sum('dad_balance');
            $bank->bank_total_total_fund = collect($q)->sum('total_fund');
            $bank->bank_total_net_position = collect($q)->sum('net_position');
            return $bank;



        })->filter()->all();

        $fund_position_report = new stdClass;
        $fund_position_report->banks = $report_data;
        $fund_position_report->grand_total_btb_opened = collect($report_data)->sum('bank_total_btb_opened');
        $fund_position_report->grand_total_bills_due = collect($report_data)->sum('bank_total_bills_due');
        $fund_position_report->grand_total_lib = collect($report_data)->sum('bank_total_lib');
        $fund_position_report->grand_total_exp_order_value = collect($report_data)->sum('bank_total_exp_order_value');
        $fund_position_report->grand_total_sfp = collect($report_data)->sum('bank_total_sfp');
        $fund_position_report->grand_total_xbd = collect($report_data)->sum('bank_total_xbd');
        $fund_position_report->grand_total_xf = collect($report_data)->sum('bank_total_xf');
        $fund_position_report->grand_total_dm = collect($report_data)->sum('bank_total_dm');
        $fund_position_report->grand_total_exp_s_ship = collect($report_data)->sum('bank_total_exp_s_ship');
        $fund_position_report->grand_total_export_due = collect($report_data)->sum('bank_total_export_due');
        $fund_position_report->grand_total_dad_balance = collect($report_data)->sum('bank_total_dad_balance');
        $fund_position_report->grand_total_total_fund = collect($report_data)->sum('bank_total_total_fund');
        $fund_position_report->grand_total_net_position = collect($report_data)->sum('bank_total_net_position');

        return $fund_position_report;
    }

    // public function fund_position_summary($input)
    // {
    //     $elc_files = collect(oracle_db()->table('ELC')
    //     ->whereNull('closedt')
    //     ->select('fno','byr','bbbnk as bank',DB::raw("SUBSTR(fno, 1, 1) AS unit"))
    //     ->when(isset($input['file_no']) && !empty($input['file_no']),function($q) use ($input){
    //         $q->whereIn('fno',$input['file_no']);
    //     })
    //     ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
    //         $q->whereIn('bbbnk',$input['bank']);
    //     })
    //     ->distinct()
    //     ->orderBy('fno','asc')
    //     ->get())
    //     ->unique();

    //     $elcFiles = [];
    //     foreach ($elc_files as $file) {

    //         if($file->unit == 'G')
    //         {
    //             $file->unit_name = 'MBM';
    //         }elseif ($file->unit == 'C') {
    //             $file->unit_name = 'CEIL';
    //         }elseif ($file->unit == 'A') {
    //             $file->unit_name = 'AQL';
    //         }else{
    //             $file->unit_name = 'HO';
    //         }

    //         $btb_amount = oracle_db()->table('BTB_CHILD')->where('fno',$file->fno)->where('bnk',$file->bank)->sum('amount');
    //         $lc_amount = oracle_db()->select("SELECT SUM(elc_amount) AS lc_amount
    //         FROM ELC_AMND
    //         WHERE elcno IN (SELECT  DISTINCT ELC_NO FROM elc_f_main WHERE fno = '$file->fno' AND bbbnk= '$file->bank')
    //         ");

    //         $btb_percentage = $lc_amount[0]->lc_amount > 0 && $btb_amount > 0 ? (int) round(($btb_amount * 100) / $lc_amount[0]->lc_amount) : 0;

    //         $bills_due = oracle_db()->table('IMPORT')
    //         ->where('fno',$file->fno)
    //         ->where('bnk',$file->bank)
    //         ->whereNull('pmtdt')
    //         ->whereNotNull('DUEDT')
    //         ->where('ILC_NBR','<>','FOC')
    //         ->sum('value');

    //         $bills_paid = oracle_db()
    //         ->table('IMPORT')
    //         ->where('fno',$file->fno)
    //         ->where('bnk',$file->bank)
    //         ->whereNotNull('pmtdt')
    //         ->where('ILC_NBR','<>','FOC')
    //         ->sum('value');

    //         $accp_due = $btb_amount - $bills_paid - $bills_due;

    //         $export_done = oracle_db()->table('EXPORT123')->where('fno',$file->fno)->where('bnk',$file->bank)->sum('value');

    //         $export_realize = oracle_db()->table('EXPORT123')->where('fno',$file->fno)->where('bnk',$file->bank)->sum('ram');



    //         $exp_percentage = $lc_amount[0]->lc_amount > 0 && $export_done > 0 ? (int) round(($export_done * 100) / $lc_amount[0]->lc_amount) : 0;

    //         $ex_percentage = $exp_percentage >= 80 ? 0 : 75;
    //         // $btbp = $lc_amount[0]->lc_amount > 0 ? (round(($btb_amount*100)/$lc_amount[0]->lc_amount)) : 0;

    //         $x = $ex_percentage - $btb_percentage;

    //         $btb_due = $x > 0 ? (($lc_amount[0]->lc_amount) * ($x/100)) : 0;

    //         $total_lib = $bills_due + $accp_due + $btb_due;

    //         $sfp = oracle_db()
    //         ->table('EXPORT123')
    //         ->where('fno',$file->fno)
    //         ->where('bnk',$file->bank)
    //         ->whereNotNull('BSD')
    //         ->whereNull('rdt')
    //         ->sum('value');

    //         $xbd = oracle_db()
    //         ->table('EXPORT123')
    //         ->where('fno',$file->fno)
    //         ->where('bnk',$file->bank)
    //         ->whereNotNull('vsl_sail')
    //         ->whereNull('BSD')
    //         ->sum('value');

    //         $xf = oracle_db()
    //         ->table('EXPORT123')
    //         ->where('fno',$file->fno)
    //         ->where('bnk',$file->bank)
    //         ->whereNotNull('EX_FTY')
    //         ->whereNull('VSL_SAIL')
    //         ->sum('value');

    //         $dm =  oracle_db()
    //         ->table('EXPORT123')
    //         ->where('fno',$file->fno)
    //         ->where('bnk',$file->bank)
    //         ->whereNull('EX_FTY')
    //         ->whereNull('REMRKS')
    //         ->sum('value');

    //         $exp_s_ship = 0;
    //         if($exp_percentage >= 79)
    //         {
    //             $ss = $lc_amount[0]->lc_amount - $export_done;
    //             if($ss < 0)
    //             {
    //                 $exp_s_ship = 0;
    //             }else{
    //                 $exp_s_ship = $ss;
    //             }
    //         }
	//         $y = $lc_amount[0]->lc_amount - ($export_done + $exp_s_ship);
    //         $export_due = $y > 0 ? ($y * .95) : 0;

    //         $dad_balance = oracle_db()->table('DAD')->where('fno',$file->fno)->where('bnk',$file->bank)->sum('amount');

    //         $total_fund = (($sfp + $xbd + $xf + $dm + $export_due)  * .90) + $dad_balance;

    //         $net_position = $total_fund - $total_lib;


    //         $file->btb_opened = (int) round($btb_amount/1000);
    //         $file->btb_percentage = (int) $btb_percentage;
    //         $file->ex_percentage = (int) $ex_percentage;
    //         $file->bills_due = (int) round($bills_due/1000);
    //         $file->bills_paid = (int) round($bills_paid/1000);
    //         $file->accp_due = (int) round($accp_due/1000);
    //         $file->btb_due = (int) round($btb_due/1000);
    //         $file->total_lib = (int) round($total_lib/1000);
    //         $file->exp_order_value = (int) round($lc_amount[0]->lc_amount/1000);
    //         $file->export_done = (int) round($export_done/1000);
    //         $file->export_realize = (int) round($export_realize/1000);
    //         $file->exp_percentage = (int) $exp_percentage;
    //         $file->sfp = (int) round($sfp/1000);
    //         $file->xbd = (int) round($xbd/1000);
    //         $file->xf = (int) round($xf/1000);
    //         $file->dm = (int) round($dm/1000);
    //         $file->exp_s_ship = (int) round($exp_s_ship/1000);
    //         $file->export_due = (int) round($export_due/1000);
    //         $file->dad_balance = (int) round($dad_balance/1000);
    //         $file->total_fund = (int) round($total_fund/1000);
    //         $file->net_position = (int) round($net_position/1000);

    //         if(isset($input['unit'])){ // 1 1 1
    //             if(collect($input['unit'])->contains($file->unit_name))
    //             {
    //                 $elcFiles[] = $file;
    //             }
    //         }else{
    //             $elcFiles[] = $file;
    //         }

    //     }

    //     $report_data = collect($elcFiles)->groupBy('bank',true)->map(function($q,$key) use ($input){

    //         $bank = new stdClass;
    //         $bank->name = $key;
    //         $bank->units = collect($q)->groupBy('unit_name')->map(function($u) use ($input){
    //             $unit = new stdClass;
    //             $unit->unit_name = collect($u)->first()->unit_name;
    //             $unit->files = collect($u)->all();
    //             $unit->unit_total_btb_opened = collect($u)->sum('btb_opened');
    //             $unit->unit_total_bills_due = collect($u)->sum('bills_due');
    //             $unit->unit_total_lib = collect($u)->sum('total_lib');
    //             $unit->unit_total_exp_order_value = collect($u)->sum('exp_order_value');
    //             $unit->unit_total_sfp = collect($u)->sum('sfp');
    //             $unit->unit_total_xbd = collect($u)->sum('xbd');
    //             $unit->unit_total_xf = collect($u)->sum('xf');
    //             $unit->unit_total_dm = collect($u)->sum('dm');
    //             $unit->unit_total_exp_s_ship = collect($u)->sum('exp_s_ship');
    //             $unit->unit_total_export_due = collect($u)->sum('export_due');
    //             $unit->unit_total_dad_balance = collect($u)->sum('dad_balance');
    //             $unit->unit_total_total_fund = collect($u)->sum('total_fund');
    //             $unit->unit_total_net_position = collect($u)->sum('net_position');
    //             return $unit;

    //         })->filter()->all();
    //         $bank->bank_total_btb_opened = collect($q)->sum('btb_opened');
    //         $bank->bank_total_bills_due = collect($q)->sum('bills_due');
    //         $bank->bank_total_lib = collect($q)->sum('total_lib');
    //         $bank->bank_total_exp_order_value = collect($q)->sum('exp_order_value');
    //         $bank->bank_total_sfp = collect($q)->sum('sfp');
    //         $bank->bank_total_xbd = collect($q)->sum('xbd');
    //         $bank->bank_total_xf = collect($q)->sum('xf');
    //         $bank->bank_total_dm = collect($q)->sum('dm');
    //         $bank->bank_total_exp_s_ship = collect($q)->sum('exp_s_ship');
    //         $bank->bank_total_export_due = collect($q)->sum('export_due');
    //         $bank->bank_total_dad_balance = collect($q)->sum('dad_balance');
    //         $bank->bank_total_total_fund = collect($q)->sum('total_fund');
    //         $bank->bank_total_net_position = collect($q)->sum('net_position');
    //         return $bank;



    //     })->filter()->all();

    //     $fund_position_report = new stdClass;
    //     $fund_position_report->banks = $report_data;
    //     $fund_position_report->grand_total_btb_opened = collect($report_data)->sum('bank_total_btb_opened');
    //     $fund_position_report->grand_total_bills_due = collect($report_data)->sum('bank_total_bills_due');
    //     $fund_position_report->grand_total_lib = collect($report_data)->sum('bank_total_lib');
    //     $fund_position_report->grand_total_exp_order_value = collect($report_data)->sum('bank_total_exp_order_value');
    //     $fund_position_report->grand_total_sfp = collect($report_data)->sum('bank_total_sfp');
    //     $fund_position_report->grand_total_xbd = collect($report_data)->sum('bank_total_xbd');
    //     $fund_position_report->grand_total_xf = collect($report_data)->sum('bank_total_xf');
    //     $fund_position_report->grand_total_dm = collect($report_data)->sum('bank_total_dm');
    //     $fund_position_report->grand_total_exp_s_ship = collect($report_data)->sum('bank_total_exp_s_ship');
    //     $fund_position_report->grand_total_export_due = collect($report_data)->sum('bank_total_export_due');
    //     $fund_position_report->grand_total_dad_balance = collect($report_data)->sum('bank_total_dad_balance');
    //     $fund_position_report->grand_total_total_fund = collect($report_data)->sum('bank_total_total_fund');
    //     $fund_position_report->grand_total_net_position = collect($report_data)->sum('bank_total_net_position');
    //     // dd($fund_position_report);

    //     return $fund_position_report;

    // }

    public function budgeting_and_forcasting($input)
    {

        $start = isset($input['from_month_year']) ? $input['from_month_year'] : date('Y-m-d');
        $end   = isset($input['to_month_year']) ? $input['to_month_year'] : date("Y-m-d", strtotime("+4 month", strtotime($start)));
        $oracleDB = oracle_db();

        // $data = BudgetForcasting::where([['start_date',$start],['end_date',$end]])->first();
        $data = null;
        if($data)
        {
            $report = json_decode($data->summary);
        }else{

            $fromSearchDate = $start;
            $toSearchDate = $end;

            $payable_amount = $oracleDB->select(
                DB::raw("SELECT SUBSTR(f.fno,1,1) UNIT , f.BNK ,--0 export_proble_amount ,
                to_char(f.DUEDT,'yyyy-mm-dd') AS DUE_DATE,sum(f.value) AS BTB_DUE--,0 DAD_AMOUNT
                FROM IMPORT f
                WHERE f.pmtdt IS  NULL
                AND f.ILC_NBR<>'FOC'
                AND f.DUEDT IS NOT NULL
                AND f.item <> 'MCH'
                AND f.DUEDT BETWEEN '$start' AND '$end'
                GROUP BY to_char(f.DUEDT,'yyyy-mm-dd'),SUBSTR(f.fno,1,1),f.BNK"));

            $erp_orders_without_po = collect(OrderEntry::whereDoesntHave('po_list')->with('bom_costing')
            ->whereBetween('order_delivery_date',[$start,$end])
            ->where('order_qty','<>',0)
            ->whereNotNull('order_qty')
            ->orderBy('order_delivery_date','asc')
            ->get())->map(function($q){
                return (object)[
                    'order_id' => $q->order_id,
                    'order_code' => $q->order_code,
                    'order_qty' => $q->order_qty,
                    'order_fob' => $q->bom_costing->agent_fob,
                    'order_value' => number_format($q->order_qty * $q->bom_costing->agent_fob,2,'.',''),
                    'order_delivery_date' => $q->order_delivery_date
                ];
            });

            $erp_orders_with_po = collect(DB::table('mr_purchase_order as p')
            ->leftJoin('mr_order_entry as o','p.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_order_bom_other_costing as b','p.mr_order_entry_order_id','b.mr_order_entry_order_id')
            ->select('p.*','o.order_code','b.agent_fob','o.mr_buyer_b_id','o.order_delivery_date','o.order_qty')
            ->whereNotNull('p.po_ex_fty')
            ->where('p.po_qty','<>',0)
            ->whereBetween('p.po_ex_fty',[$start,$end])
            ->orderBy('p.po_ex_fty','asc')
            ->get())->map(function($q){
                return (object)[
                    'order_code'=> $q->order_code,
                    'order_delivery_date' => $q->order_delivery_date,
                    'po_no'  => $q->po_no,
                    'po_ex_fty' => $q->po_ex_fty,
                    'order_qty' => $q->order_qty,
                    'po_qty' => $q->po_qty,
                    'order_fob' => $q->agent_fob,
                    'po_value' => number_format($q->po_qty * $q->agent_fob,2,'.',''),
                ];
            });

            ///////////////////////////////
            $from_start_date = '2022-10-01';
            $mbm_order = $oracleDB->table('mbm_order as o')
            ->select('o.*','b.ageing',DB::raw("to_char(o.gdd + 10 + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as expected_date"))
            ->leftJoin('BYER_PAYMENT_PLAN as b','o.byr','b.buyer_name')
            ->where('o.gdd','>=',$from_start_date)
            ->whereNotNull('o.qty')
            ->where('o.qty','<>',0)
            ->whereNotNull('o.erp_id')
            ->get();
            $orders = collect($mbm_order)->groupBy('erp_id')->map(function($q){
                return collect($q)->first();
            });
            $exp_orders = collect(OrderEntry::whereDoesntHave('po_list')->with('bom_costing')
            ->whereIn('order_id',collect($mbm_order)->pluck('erp_id')->all())->get())->map(function($q) use ($orders){
                $order_qty = isset($orders[$q->order_id]) ? $orders[$q->order_id]->qty : 0;
                return (object)[
                    'order_code' => $q->order_code,
                    'order_qty' => isset($orders[$q->order_id]) ? $orders[$q->order_id]->qty : 0,
                    'order_fob' => $q->bom_costing->agent_fob,
                    'order_value' => number_format($order_qty * $q->bom_costing->agent_fob,2,'.',''),
                    'order_delivery_date' => isset($orders[$q->order_id]) ? $orders[$q->order_id]->gdd : '',
                    'exp_date'  => isset($orders[$q->order_id]) ? $orders[$q->order_id]->expected_date : '',
                ];
            });

            $received = $oracleDB->table('EXPORT123_ERP_INT')
                ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
                'EXPORT123_ERP_INT.vsl_sail','EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invdt','EXPORT123_ERP_INT.invno',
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
                ->whereRaw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') BETWEEN ? AND ?",[$start,$end])
                ->get();

                $erp_rcv_exports = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->join('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                 ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                 DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                // 'e.ex_factory_date as exp_fty_date',
                'e.vessel_sail as vsl_sail',
                DB::raw("DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) as exp_vsl_sail_date"),
                'e.bank_sub_date as bsd',
               'ba.rdt','ba.rdt as expected_dt',
               'ba.rim_value as ram',
               DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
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
                ->whereBetween('ba.rdt',[$start,$end])
                ->orderBy('e.id','asc')
                ->get();


            $received = collect($received)->merge($erp_rcv_exports);


            $transit_one = $oracleDB->table('EXPORT123_ERP_INT')
            ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
            ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
            'EXPORT123_ERP_INT.vsl_sail','EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invdt','EXPORT123_ERP_INT.invno',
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

            $erp_transit_one_exports = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                 ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                 DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                // 'e.ex_factory_date as exp_fty_date',
                'e.vessel_sail as vsl_sail','e.vessel_sail as exp_vsl_sail_date',
                'e.bank_sub_date as bsd',
               'ba.rdt',
            //    'e.vessel_sail as expected_dt',
               'ba.rim_value as ram',
               DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
               WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
               OR des.cnt_name = 'Taiwan'
               OR des.cnt_name = 'India'
               OR des.cnt_name = 'Philippines'
               OR des.cnt_name = 'Serbia'
               OR des.cnt_name = 'Peru'
               OR des.cnt_name = 'Korea'
               OR des.cnt_name = 'Canada'
               ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
               ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) as expected_dt"),
               DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
               WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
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
                // ->whereBetween('e.vessel_sail',[$start,$end])
                ->whereRaw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) < ?",[$start])
                ->orderBy('e.id','asc')
                ->get();
            $transit_one = collect($transit_one)->merge($erp_transit_one_exports);

            $transit_two = $oracleDB->table('EXPORT123_ERP_INT')
            ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
            ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
            'EXPORT123_ERP_INT.vsl_sail','EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invdt','EXPORT123_ERP_INT.invno',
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

            $erp_transit_two_exports = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                 ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                 DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                // 'e.ex_factory_date as exp_fty_date',
                'e.vessel_sail as vsl_sail','e.vessel_sail as exp_vsl_sail_date',
                'e.bank_sub_date as bsd',
               'ba.rdt',

               'ba.rim_value as ram',
               DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
               WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
               OR des.cnt_name = 'Taiwan'
               OR des.cnt_name = 'India'
               OR des.cnt_name = 'Philippines'
               OR des.cnt_name = 'Serbia'
               OR des.cnt_name = 'Peru'
               OR des.cnt_name = 'Korea'
               OR des.cnt_name = 'Canada'
               ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
               ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) as expected_dt"),
               DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
               WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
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
                // ->whereBetween('e.vessel_sail',[$start,$end])
                ->whereRaw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) BETWEEN ? AND ?",[$start,$end])
                ->orderBy('e.id','asc')
                ->get();
            $transit_two = collect($transit_two)->merge($erp_transit_two_exports);

            $transit = collect($transit_one)->map(function($q) use ($start){
                $q->expected_dt = $start;
                return $q;
            })->merge($transit_two);


            $expected = $oracleDB->table('EXPORT123_ERP_INT')
            ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
            ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.dest','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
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
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                 ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                'e.ex_factory_date as exp_fty_date',
                'e.vessel_sail as vsl_sail',
                DB::raw("DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) as exp_vsl_sail_date"),
                'e.bank_sub_date as bsd',
                'ba.rdt',
                'ba.rim_value as ram',
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE(mr_buyer.ageing,buyer.ageing)) DAY) END) as expected_dt")
                    )
                    ->whereNotNull('e.ex_factory_date')
                    ->whereNotNull('e.invoice_date')
                    ->whereNull('e.vessel_sail')
                    ->whereRaw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE(mr_buyer.ageing,buyer.ageing)) DAY) END) BETWEEN ? AND ?",[$start,$end])
                    ->orderBy('e.id','asc')
                    ->get();

            // dd(collect($expected)->whereBetween('expected_dt',['2023-05-01','2023-05-31'])->sum('value'),
            // collect($erp_expected_exports)->whereBetween('expected_dt',['2023-05-01','2023-05-31'])->sum('value'));

            $expected = collect($expected)->merge($erp_expected_exports);

            $oracle_po_orders = collect($received)->merge($transit);
            $oracle_po_orders = collect($oracle_po_orders)->merge($expected);



            $merchandise_po = $oracleDB->table('order_po_info as po')
            ->select('po.*','o.gdd AS order_delivery_date','o.erp_id','b.ageing','o.byr',
            DB::raw("to_char(po.po_gdd,'yyyy-mm-dd') AS po_delivery_date"),
            // DB::raw("to_char(po.po_gdd + 10 + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as expected_date")
            DB::raw("(CASE WHEN o.byr = 'LVI' AND (LOWER(po.country) = LOWER('TURKEY')
            OR LOWER(po.country) = LOWER('INDIA')
            OR LOWER(po.country) = LOWER('PAKISTAN')
            OR LOWER(po.country) = LOWER('BRAZIL')
            OR LOWER(po.country) = LOWER('EGYPT')
            OR LOWER(po.country) = LOWER('LEBANON')
            OR LOWER(po.country) = LOWER('MONACO')
            OR LOWER(po.country) = LOWER('CHINA')
            OR LOWER(po.country) = LOWER('ALGERIA')
            OR LOWER(po.country) = LOWER('UAE')
            OR LOWER(po.country) = LOWER('SAUDI ARABIA')
            OR LOWER(po.country) = LOWER('GUAM')
            OR LOWER(po.country) = LOWER('LYBIA')
            OR LOWER(po.country) = LOWER('SINGAPORE')
            OR LOWER(po.country) = LOWER('VIETNAM')
            OR LOWER(po.country) = LOWER('QATAR')
            OR LOWER(po.country) = LOWER('IRAQ')
            ) THEN to_char(po.po_gdd + 90,'yyyy-mm-dd')
            WHEN o.byr = 'HNM' AND (LOWER(po.country) = 'CHILE'
            OR LOWER(po.country) = LOWER('TAIWAN')
            OR LOWER(po.country) = LOWER('INDIA')
            OR LOWER(po.country) = LOWER('PHILIPPINE')
            OR LOWER(po.country) = LOWER('SERBIA')
            OR LOWER(po.country) = LOWER('PERU')
            OR LOWER(po.country) = LOWER('KOREA')
            OR LOWER(po.country) = LOWER('CANADA')
            ) THEN to_char(LAST_DAY(po.po_gdd + 63),'yyyy-mm-dd')
            ELSE to_char(po.po_gdd + 10 + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') END) as expected_date")
            )
            ->leftJoin('mbm_order as o','po.mbm_order','o.mbm_order')
            ->leftJoin('BYER_PAYMENT_PLAN as b','o.byr','b.buyer_name')
            ->whereRaw("(CASE WHEN o.byr = 'LVI' AND (LOWER(po.country) = LOWER('TURKEY')
            OR LOWER(po.country) = LOWER('INDIA')
            OR LOWER(po.country) = LOWER('PAKISTAN')
            OR LOWER(po.country) = LOWER('BRAZIL')
            OR LOWER(po.country) = LOWER('EGYPT')
            OR LOWER(po.country) = LOWER('LEBANON')
            OR LOWER(po.country) = LOWER('MONACO')
            OR LOWER(po.country) = LOWER('CHINA')
            OR LOWER(po.country) = LOWER('ALGERIA')
            OR LOWER(po.country) = LOWER('UAE')
            OR LOWER(po.country) = LOWER('SAUDI ARABIA')
            OR LOWER(po.country) = LOWER('GUAM')
            OR LOWER(po.country) = LOWER('LYBIA')
            OR LOWER(po.country) = LOWER('SINGAPORE')
            OR LOWER(po.country) = LOWER('VIETNAM')
            OR LOWER(po.country) = LOWER('QATAR')
            OR LOWER(po.country) = LOWER('IRAQ')
            ) THEN to_char(po.po_gdd + 90,'yyyy-mm-dd')
            WHEN o.byr = 'HNM' AND (LOWER(po.country) = 'CHILE'
            OR LOWER(po.country) = LOWER('TAIWAN')
            OR LOWER(po.country) = LOWER('INDIA')
            OR LOWER(po.country) = LOWER('PHILIPPINE')
            OR LOWER(po.country) = LOWER('SERBIA')
            OR LOWER(po.country) = LOWER('PERU')
            OR LOWER(po.country) = LOWER('KOREA')
            OR LOWER(po.country) = LOWER('CANADA')
            ) THEN to_char(LAST_DAY(po.po_gdd + 63),'yyyy-mm-dd')
            ELSE to_char(po.po_gdd + 10 + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",[$start,$end])
            ->where('po.qty','<>',0)
            ->whereNull('po.flx1')
            ->get();

            $comm_po = collect($oracleDB->select(DB::raw("
            SELECT * FROM (
                SELECT A.PO_CODE
                FROM ORDER_PO_INFO A , MBM_ORDER B
                WHERE A.MBM_ORDER = B.MBM_ORDER
                MINUS
            select EXPORT01B.PO_CODE
                from EXPORT01B left join EXPORT123_ERP_INT on EXPORT123_ERP_INT.FNO = EXPORT01B.FNO and EXPORT123_ERP_INT.INVNO = EXPORT01B.INVNO
                and EXPORT123_ERP_INT.INVDT = EXPORT01B.INVDT where (EXPORT123_ERP_INT.RDT >= '01-JAN-22' or EXPORT123_ERP_INT.VSL_SAIL >= '01-JAN-22' or EXPORT123_ERP_INT.EX_FTY >= '01-JAN-22')
                )
            ")))->pluck('po_code')->all();

            $taken = array_intersect(collect($merchandise_po)->pluck('po_code')->all(),$comm_po);
            $merchandise_po = collect($merchandise_po)->whereIn('po_code',$taken);

            $erp_po = DB::table('mbmcomm.export_child_po_info as epo')
            ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
            ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select( 'po.po_no','e.ex_factory_date','e.vessel_sail','ba.rdt')
                ->where(function($q){
                    $q->whereNotNull('e.ex_factory_date')
                    // ->orWhereNotNull('e.invoice_date')
                    ->orWhereNotNull('e.vessel_sail')
                    ->orWhereNotNull('ba.rdt');
                })
            ->get();
            // dd($erp_po);
            // dd(collect($merchandise_po)->whereBetween('expected_date',['2023-05-01','2023-05-31'])->count(),collect($erp_po)->whereBetween('expected_dt',['2022-01-01','2023-05-31'])->count());
            $merchandise_po = collect($merchandise_po)->whereNotIn('po_nbr',collect($erp_po)->pluck('po_no')->all());

            //dd(collect($merchandise_po)
            // ->whereBetween('expected_date',['2023-05-01','2023-05-31']));
            // dd(collect($erp_po)->whereBetween('expected_dt',['2023-05-01','2023-05-31'])->sum('inv_qty'),collect($erp_po)->whereBetween('expected_dt',['2023-05-01','2023-05-31'])->sum('value'));
            $mr_order_entries = DB::table('mr_order_entry as o')
            ->leftJoin('mr_order_bom_other_costing as bm','o.order_id','bm.mr_order_entry_order_id')
            ->whereIn('o.order_id',collect($merchandise_po)->pluck('erp_id')->unique()->all())
            ->pluck('bm.agent_fob','o.order_id');

            $opening_dad_balance = 0;
            $bnk_btb_dad = collect(DB::table('mbmcomm.bnk_btb_dad')->select('month','year','btb_liability','dad_balance','expense')->get())->map(function($q){
                $q->year_month = $q->year.'-'.$q->month;
                return $q;
            })->groupBy('year_month')->map(function($q){
                return collect($q)->first();
            });

            $opening_dad_balance = isset($bnk_btb_dad[date('Y-m',strtotime($start))]) ? $bnk_btb_dad[date('Y-m',strtotime($start))]->dad_balance : 0;

            $data = [];

            $total_planed_exp_qty = $total_fob_value = $total_expected_receive_amount = $total_btb_payable_amount = $total_oracle_btb_payable_amount = $total_expense_amount = 0;
            while ($start < $end) {

                $from_date  = $start;
                // $from_date  = date('Y').'-'.date('m',strtotime($start)).'-01';

                if(date('Y-m',strtotime($from_date)) == date('Y-m',strtotime($end)))
                {
                    $to_date = $end;
                }else{
                    $toDate = new DateTime($from_date);
                    $toDate->modify('last day of this month');
                    $to_date = $toDate->format('Y-m-d');
                }

                // $merchandise_po = collect($merchandise_po)->whereNotIn('po_nbr',collect($erp_po)->whereBetween('expected_dt',['2022-01-01',$to_date])->pluck('po_no')->all());
                $comm_po_list = collect($merchandise_po)
                ->whereBetween('expected_date',[$from_date,$to_date])
                ->map(function($q) use ($mr_order_entries){
                    $q->order_fob = $q->erp_id ?  (isset($mr_order_entries[$q->erp_id]) ? $mr_order_entries[$q->erp_id] : 0) : 0;
                    $q->po_value = $q->qty * $q->order_fob;
                    return $q;
                });
                // dd(collect($comm_po_list)->sum('qty'),collect($comm_po_list)->sum('po_value'));
                $planed_exp_qty = $fob_value = 0;
                $planed_exp_qty += count($erp_orders_without_po) > 0 ? collect($erp_orders_without_po)->whereBetween('order_delivery_date',[$from_date,$to_date])->sum('order_qty') : 0;
                $planed_exp_qty += count($erp_orders_with_po) > 0 ? collect($erp_orders_with_po)->whereBetween('po_ex_fty',[$from_date,$to_date])->sum('po_qty') : 0;

                $fob_value += count($erp_orders_without_po) > 0 ? collect($erp_orders_without_po)->whereBetween('order_delivery_date',[$from_date,$to_date])->sum('order_value') : 0;
                $fob_value += count($erp_orders_with_po) > 0 ? collect($erp_orders_with_po)->whereBetween('po_ex_fty',[$from_date,$to_date])->sum('po_value') : 0;

                $expected_receive_amount = 0;

            //     dd(collect($received)->whereBetween('expected_dt',[$from_date,$to_date])->sum('ram'),
            //     collect($transit)->whereBetween('expected_dt',[$from_date,$to_date])->sum('value'),
            //     collect($expected)->whereBetween('expected_dt',[$from_date,$to_date])->sum('value'),
            //     collect($exp_orders)->whereBetween('exp_date',[$from_date,$to_date])->sum('order_value'),
            //     collect($comm_po_list)->sum('po_value')
            // );

                //Bank Advise Received
                $expected_receive_amount += count($received) > 0 ? collect($received)->whereBetween('expected_dt',[$from_date,$to_date])->sum('ram') : 0;
                //Transit
                $expected_receive_amount += count($transit) > 0 ? collect($transit)->whereBetween('expected_dt',[$from_date,$to_date])->sum('value') : 0;
                //Expected
                $expected_receive_amount += count($expected) > 0 ? collect($expected)->whereBetween('expected_dt',[$from_date,$to_date])->sum('value') : 0;

                $expected_receive_amount += count($exp_orders) > 0 ? collect($exp_orders)->whereBetween('exp_date',[$from_date,$to_date])->sum('order_value') : 0;
                $expected_receive_amount += count($comm_po_list) > 0 ? collect($comm_po_list)->sum('po_value') : 0;

                $btb_payable_amount        = isset($bnk_btb_dad[date('Y-m',strtotime($from_date))]) ? $bnk_btb_dad[date('Y-m',strtotime($from_date))]->btb_liability : 0;
                $oracle_btb_payable_amount = count($payable_amount) > 0 ? collect($payable_amount)->whereBetween('due_date',[$from_date,$to_date])->sum('btb_due') : 0;
                $expense_amount            =  isset($bnk_btb_dad[date('Y-m',strtotime($from_date))]) ? $bnk_btb_dad[date('Y-m',strtotime($from_date))]->expense : 0;

                $data[date('M-y',strtotime($start))]['planed_exp_qty'] = number_format($planed_exp_qty,2,'.',',');
                $data[date('M-y',strtotime($start))]['fob_value'] = number_format($fob_value,2,'.',',');
                $data[date('M-y',strtotime($start))]['expected_receive_amount'] = number_format($expected_receive_amount,2,'.',',');
                $data[date('M-y',strtotime($start))]['payable_amount'] = number_format($btb_payable_amount,2,'.',',');
                $data[date('M-y',strtotime($start))]['oracle_payable_amount'] = number_format($oracle_btb_payable_amount,2,'.',',');
                $data[date('M-y',strtotime($start))]['opening_dad_balance'] = number_format($opening_dad_balance,2,'.',',');
                $data[date('M-y',strtotime($start))]['expense_amount']  = number_format($expense_amount,2,'.',',');
                $data[date('M-y',strtotime($start))]['start_date']  = date('d-M-Y',strtotime($from_date));
                $data[date('M-y',strtotime($start))]['end_date']  = date('d-M-Y',strtotime($to_date));
                $data[date('M-y',strtotime($start))]['from_date']  = $input['from_month_year'];

                $total_planed_exp_qty += $planed_exp_qty;
                $total_fob_value += $fob_value;
                $total_expected_receive_amount += $expected_receive_amount;
                $total_btb_payable_amount += $btb_payable_amount;
                $total_oracle_btb_payable_amount += $oracle_btb_payable_amount;
                $total_expense_amount += $expense_amount;

                $current_balance = ($expected_receive_amount + $opening_dad_balance) - ($btb_payable_amount + $expense_amount);
                $data[date('M-y',strtotime($start))]['current_balance']  = number_format($current_balance,2,'.',',');
                $opening_dad_balance = $current_balance;
                $startDate = date("Y-m-d", strtotime("+1 month", strtotime($start)));
                $start_Date = new DateTime($startDate);
                $start_Date->modify('first day of this month');
                $start = $start_Date->format('Y-m-d');

            }

            $report = (object)[];
            $report->data = $data;
            $report->role = auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole(['Commercial Admin']) ? true : false;
            $report->total_planed_exp_qty = number_format($total_planed_exp_qty,2,'.',',');
            $report->total_fob_value = number_format($total_fob_value,2,'.',',');
            $report->total_expected_receive_amount = number_format($total_expected_receive_amount,2,'.',',');
            $report->total_btb_payable_amount = number_format($total_btb_payable_amount,2,'.',',');
            $report->total_oracle_btb_payable_amount = number_format($total_oracle_btb_payable_amount,2,'.',',');
            $report->total_expense_amount = number_format($total_expense_amount,2,'.',',');
            $report->start_month = date('d-M-Y',strtotime($fromSearchDate));
            $report->end_month = date('d-M-Y',strtotime($toSearchDate));
            BudgetForcasting::create([
                'start_date' => $fromSearchDate,
                'end_date' => $toSearchDate,
                'summary' => json_encode($report),
                'created_by' => auth()->user()->id
            ]);
        }

        return $report;

    }

    public function budgeting_and_forcasting_orders_report(Request $request)
    {
        $result['type'] = 'success';
        try {
            $start_date = $request->from_date;
            $from_date = date('Y-m-d',strtotime($request->start_date));
            $to_date = date('Y-m-d',strtotime($request->end_date));
            $buyers = buyer_by_id();
            $from_start_date = '2022-10-01';
            $oracleDB = oracle_db();

            // $bf_data = BudgetForcastingDetail::where([['start_date',$from_date],['end_date',$to_date]])->first();

            $bf_data = null;
            if($bf_data)
            {
                $received = json_decode($bf_data->received);
            }else{
                $received = $oracleDB->table('EXPORT123_ERP_INT')
                ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.ram as value','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
                'EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invno',
                DB::raw("to_char(EXPORT123_ERP_INT.invdt,'yyyy-mm-dd') AS invdt"),
                DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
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
                ->whereRaw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') BETWEEN ? AND ?",[$from_date,$to_date])
                ->get();

                $erp_exports = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->join('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                 ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                 DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                // DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                // 'e.ex_factory_date as exp_fty_date',
                'e.vessel_sail as vsl_sail',
                DB::raw("DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) as exp_vsl_sail_date"),
                'e.bank_sub_date as bsd',
               'ba.rdt','ba.rdt as expected_dt',
               'ba.rim_value as ram','ba.rim_value as value',
               DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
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
                ->whereBetween('ba.rdt',[$from_date,$to_date])
                ->orderBy('e.id','asc')
                ->get();

                // dd($from_date,$to_date,collect($erp_exports)->sum('value'));
                $received = collect($received)->merge($erp_exports);
                // dd(collect($received)->sum('ram'));
            }

            if(auth()->user()->canany(['B&F Report PO Details'])){
                $received_po = $oracleDB->table('EXPORT123_ERP_INT')
                ->leftJoin('EXPORT01B', function($q) {
                    $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                      ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                      ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                })
                ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.ram as value','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
               'EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invno','EXPORT01B.po_code',
                DB::raw("to_char(EXPORT123_ERP_INT.invdt,'yyyy-mm-dd') AS invdt"),
                DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
                DB::raw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') AS expected_dt"),
                DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt"),
                'EXPORT01B.exqty AS qty','EXPORT01B.upx',DB::raw("EXPORT01B.exqty * EXPORT01B.upx AS po_value"),'EXPORT01B.br4','EXPORT01B.febric_code','EXPORT01B.mbm_order',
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
                    ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_date"),
                )
                ->whereNotNull('EXPORT123_ERP_INT.vsl_sail')
                ->whereNotNull('EXPORT123_ERP_INT.rdt')
                // ->whereRaw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') BETWEEN ? AND ?",[$from_date,$to_date])
                ->whereRaw("to_char(EXPORT123_ERP_INT.rdt,'yyyy-mm-dd') <= ?",[$to_date])
                ->get();

                $erp_rcvd_po = DB::table('mbmcomm.export_child_po_info as epo')
                ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
                ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                 ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                 DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                // DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                'e.vessel_sail as vsl_sail',DB::raw("DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) as exp_vsl_sail_date"),
                'e.bank_sub_date as bsd',
               'ba.rdt','ba.rdt as expected_dt',
               'ba.rim_value as ram','ba.rim_value as value','po.po_no','epo.unit_price as upx',
                'epo.inv_qty as qty','epo.value as po_value','o.order_code as mbm_order','po.po_no as br4','po.po_no as febric_code',
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL 10 DAY) END) as exp_fty_date"),
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
               WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
               OR des.cnt_name = 'Taiwan'
               OR des.cnt_name = 'India'
               OR des.cnt_name = 'Philippines'
               OR des.cnt_name = 'Serbia'
               OR des.cnt_name = 'Peru'
               OR des.cnt_name = 'Korea'
               OR des.cnt_name = 'Canada'
               ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
               ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) as expected_date")
                )
                ->whereNotNull('ba.rdt')
                ->whereBetween('ba.rdt',[$from_date,$to_date])
                ->get();

                $received_po = collect($received_po)->merge($erp_rcvd_po);
            }else{
                $received_po = [];
            }

            if($bf_data)
            {

                $transit = json_decode($bf_data->transit);
                if(auth()->user()->canany(['B&F Report PO Details'])){
                    $transit_po = json_decode($bf_data->transit_po);
                }else{
                    $transit_po = [];
                }
            }else{
                $transit = $oracleDB->table('EXPORT123_ERP_INT')
                ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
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
                DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt")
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
                $erp_transit_one_exports = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                 ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                 DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                // 'e.ex_factory_date as exp_fty_date',
                'e.vessel_sail as vsl_sail','e.vessel_sail as exp_vsl_sail_date',
                'e.bank_sub_date as bsd',
               'ba.rdt',

               'ba.rim_value as ram',
               DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
               WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
               OR des.cnt_name = 'Taiwan'
               OR des.cnt_name = 'India'
               OR des.cnt_name = 'Philippines'
               OR des.cnt_name = 'Serbia'
               OR des.cnt_name = 'Peru'
               OR des.cnt_name = 'Korea'
               OR des.cnt_name = 'Canada'
               ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
               ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) as expected_dt"),
               DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
               WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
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
                // ->whereBetween('e.vessel_sail',[$start,$end])
                ->whereRaw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
                ->orderBy('e.id','asc')
                ->get();
                $transit = collect($transit)->merge($erp_transit_one_exports);
                if(auth()->user()->canany(['B&F Report PO Details'])){
                    $transit_po = $oracleDB->table('EXPORT123_ERP_INT')
                    ->leftJoin('EXPORT01B', function($q) {
                        $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                        ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                        ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                    })
                    ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                    ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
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
                    ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                    ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                    ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                    ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                    ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                    ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                    ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                    ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                    ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                    DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                    DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                     ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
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
                    DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
               WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
               OR des.cnt_name = 'Taiwan'
               OR des.cnt_name = 'India'
               OR des.cnt_name = 'Philippines'
               OR des.cnt_name = 'Serbia'
               OR des.cnt_name = 'Peru'
               OR des.cnt_name = 'Korea'
               OR des.cnt_name = 'Canada'
               ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
               ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) as expected_dt"),
               DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
               WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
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
                    ->whereRaw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
                    ->get();

                    $transit_po = collect($transit_po)->merge($erp_transit_po);
                }else{
                    $transit_po = [];
                }
            }


            $transit_one_data = $transit;
            $transit_two_data = collect([]);
            $transit_two_po = collect([]);

            $transit_one_total = collect($transit)->sum('value');
            $transit_two_total = 0;
            if($from_date == $start_date)
            {
                if($bf_data)
                {
                    $transit_two = json_decode($bf_data->transit_two);
                    if(auth()->user()->canany(['B&F Report PO Details'])){
                        $transit_two_po = json_decode($bf_data->transit_two_po);
                    }else{
                        $transit_two_po = [];
                    }
                }else{
                    $transit_two = $oracleDB->table('EXPORT123_ERP_INT')
                    ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                    ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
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
                    DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt")
                    )
                    ->whereNotIn('EXPORT123_ERP_INT.byr',['DBN'])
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
                        ELSE to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",['2022-01-01',date('Y-m-d',strtotime('-1 day', strtotime($start_date)))])
                    ->get();
                    $erp_transit_two_exports = DB::table('mbmcomm.export_master as e')
                        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                        ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                        ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                        ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                        DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                        DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                        ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                        DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                        DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                        'e.ex_factory_date as ex_fty',
                        'e.vessel_sail as vsl_sail','e.vessel_sail as exp_vsl_sail_date',
                        'e.bank_sub_date as bsd',
                    'ba.rdt',
                    'ba.rim_value as ram',
                    DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) as expected_dt"),
                    DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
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
                        // ->whereBetween('e.vessel_sail',[$start,$end])
                        ->whereRaw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                        OR des.cnt_name = 'Taiwan'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Philippines'
                        OR des.cnt_name = 'Serbia'
                        OR des.cnt_name = 'Peru'
                        OR des.cnt_name = 'Korea'
                        OR des.cnt_name = 'Canada'
                        ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                        ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) < ?",[$from_date])
                        ->orderBy('e.id','asc')
                        ->get();
                    $transit_two = collect($transit_two)->merge($erp_transit_two_exports);
                    if(auth()->user()->canany(['B&F Report PO Details'])){
                        $transit_two_po = $oracleDB->table('EXPORT123_ERP_INT')
                        ->leftJoin('EXPORT01B', function($q) {
                            $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                            ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                            ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                        })
                        ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                        ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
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

                        $erp_transit_two_po = DB::table('mbmcomm.export_child_po_info as epo')
                        ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
                        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                        ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                        ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                        ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                        ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                        DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                        DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                        ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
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
                        DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                        OR des.cnt_name = 'Taiwan'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Philippines'
                        OR des.cnt_name = 'Serbia'
                        OR des.cnt_name = 'Peru'
                        OR des.cnt_name = 'Korea'
                        OR des.cnt_name = 'Canada'
                        ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                        ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) as expected_dt"),
                        DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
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
                        ->whereRaw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                        OR des.cnt_name = 'Taiwan'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Philippines'
                        OR des.cnt_name = 'Serbia'
                        OR des.cnt_name = 'Peru'
                        OR des.cnt_name = 'Korea'
                        OR des.cnt_name = 'Canada'
                        ) THEN LAST_DAY(DATE_ADD(e.vessel_sail,INTERVAL 63 DAY))
                        ELSE DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) END) BETWEEN ? AND ?",['2023-01-01',$from_date])
                        ->get();
                        $transit_two_po = collect($transit_two_po)->merge($erp_transit_two_po);
                    }else{
                        $transit_two_po = [];
                    }
                }

                $transit_two_data = $transit_two;
                $transit_two_total = collect($transit_two)->sum('value');
                $transit = collect($transit)->merge($transit_two);
            }
            if($bf_data)
            {
                $expected = json_decode($bf_data->expected);
                if(auth()->user()->canany(['B&F Report PO Details'])){
                    $expected_po = json_decode($bf_data->expected_po);
                }else{
                    $expected_po = [];
                }
            }else{
                $expected = $oracleDB->table('EXPORT123_ERP_INT')
                ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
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
                ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",[$from_date,$to_date])
                ->get();
                $erp_expected_exports = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                 ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                'e.ex_factory_date as ex_fty',
                'e.ex_factory_date as exp_fty_date',
                'e.vessel_sail as vsl_sail',
                DB::raw("DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) as exp_vsl_sail_date"),
                'e.bank_sub_date as bsd',
                'ba.rdt',
                'ba.rim_value as ram',
                DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE(mr_buyer.ageing,buyer.ageing)) DAY) END) as expected_dt")
                    )
                    ->whereNotNull('e.ex_factory_date')
                    ->whereNotNull('e.invoice_date')
                    ->whereNull('e.vessel_sail')
                    ->whereRaw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE(mr_buyer.ageing,buyer.ageing)) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
                    ->orderBy('e.id','asc')
                    ->get();
                // dd(collect($expected)->sum('value'),
                // collect($erp_expected_exports)->sum('value'));

                $expected = collect($expected)->merge($erp_expected_exports);
                if(auth()->user()->canany(['B&F Report PO Details'])){
                    $expected_po = $oracleDB->table('EXPORT123_ERP_INT')
                    ->leftJoin('EXPORT01B', function($q) {
                        $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                        ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                        ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                    })
                    ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                    ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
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
                        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                        ->leftJoin('mr_buyer', 's.mr_buyer_b_id', '=', 'mr_buyer.b_id')
                        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                        ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
                        ->select( 'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt',
                        DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                        DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
                        ELSE COALESCE(mr_buyer.b_shortname,buyer.b_shortname) END) as byr"),
                        DB::raw("CONCAT(CONCAT(f.file_no, '_',REPLACE(e.invoice_no,'-','_')), '_',REPLACE(e.invoice_date,'-','_')) AS fno_invno_invdt"),
                        DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
                        'e.ex_factory_date as ex_fty','e.ex_factory_date as exp_fty_date',
                        'e.vessel_sail as vsl_sail',DB::raw("DATE_ADD(e.vessel_sail, INTERVAL COALESCE(mr_buyer.ageing,buyer.ageing) DAY) as exp_vsl_sail_date"),
                        'e.bank_sub_date as bsd',
                        'ba.rdt',
                        'ba.rim_value as ram','po.po_no','epo.unit_price as upx',
                        'epo.inv_qty as qty','epo.value as po_value','o.order_code as mbm_order','po.po_no as br4','po.po_no as febric_code',
                        DB::raw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                        WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                        OR des.cnt_name = 'Taiwan'
                        OR des.cnt_name = 'India'
                        OR des.cnt_name = 'Philippines'
                        OR des.cnt_name = 'Serbia'
                        OR des.cnt_name = 'Peru'
                        OR des.cnt_name = 'Korea'
                        OR des.cnt_name = 'Canada'
                        ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                        ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE(mr_buyer.ageing,buyer.ageing)) DAY) END) as expected_dt")
                )
                ->whereNotNull('e.ex_factory_date')
                ->whereNotNull('e.invoice_date')
                ->whereNull('e.vessel_sail')
                ->whereRaw("(CASE WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'LEVIS' AND (des.cnt_name = 'Turkey'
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
                    WHEN COALESCE(mr_buyer.b_shortname,buyer.b_shortname) = 'H&M' AND (des.cnt_name = 'Chile'
                    OR des.cnt_name = 'Taiwan'
                    OR des.cnt_name = 'India'
                    OR des.cnt_name = 'Philippines'
                    OR des.cnt_name = 'Serbia'
                    OR des.cnt_name = 'Peru'
                    OR des.cnt_name = 'Korea'
                    OR des.cnt_name = 'Canada'
                    ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                    ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE(mr_buyer.ageing,buyer.ageing)) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
                ->get();

                $expected_po = collect($expected_po)->merge($erp_expected_po);

                }else{
                    $expected_po = [];
                }
            }

            $oracle_po_orders = collect($received)->merge($transit);
            $oracle_po_orders = collect($oracle_po_orders)->merge($expected);

            if($bf_data)
            {
                $merchandise_po = json_decode($bf_data->merchandise_po);
            }else{
                $merchandise_po = $oracleDB->table('order_po_info as po')
                ->select('po.*','o.gdd AS order_delivery_date','o.fno','o.erp_id','b.ageing','o.byr',
                DB::raw("to_char(po.po_gdd,'yyyy-mm-dd') AS po_delivery_date"),
                 DB::raw("(CASE WHEN o.byr = 'LVI' AND (LOWER(po.country) = LOWER('TURKEY')
                OR LOWER(po.country) = LOWER('INDIA')
                OR LOWER(po.country) = LOWER('PAKISTAN')
                OR LOWER(po.country) = LOWER('BRAZIL')
                OR LOWER(po.country) = LOWER('EGYPT')
                OR LOWER(po.country) = LOWER('LEBANON')
                OR LOWER(po.country) = LOWER('MONACO')
                OR LOWER(po.country) = LOWER('CHINA')
                OR LOWER(po.country) = LOWER('ALGERIA')
                OR LOWER(po.country) = LOWER('UAE')
                OR LOWER(po.country) = LOWER('SAUDI ARABIA')
                OR LOWER(po.country) = LOWER('GUAM')
                OR LOWER(po.country) = LOWER('LYBIA')
                OR LOWER(po.country) = LOWER('SINGAPORE')
                OR LOWER(po.country) = LOWER('VIETNAM')
                OR LOWER(po.country) = LOWER('QATAR')
                OR LOWER(po.country) = LOWER('IRAQ')
                ) THEN to_char(po.po_gdd + 90,'yyyy-mm-dd')
                WHEN o.byr = 'HNM' AND (LOWER(po.country) = 'CHILE'
                OR LOWER(po.country) = LOWER('TAIWAN')
                OR LOWER(po.country) = LOWER('INDIA')
                OR LOWER(po.country) = LOWER('PHILIPPINE')
                OR LOWER(po.country) = LOWER('SERBIA')
                OR LOWER(po.country) = LOWER('PERU')
                OR LOWER(po.country) = LOWER('KOREA')
                OR LOWER(po.country) = LOWER('CANADA')
                ) THEN to_char(LAST_DAY(po.po_gdd + 63),'yyyy-mm-dd')
                ELSE to_char(po.po_gdd + 10 + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') END) as expected_date")

                )
                ->leftJoin('mbm_order as o','po.mbm_order','o.mbm_order')
                ->leftJoin('BYER_PAYMENT_PLAN as b','o.byr','b.buyer_name')
                ->whereRaw("(CASE WHEN o.byr = 'LVI' AND (LOWER(po.country) = LOWER('TURKEY')
                OR LOWER(po.country) = LOWER('INDIA')
                OR LOWER(po.country) = LOWER('PAKISTAN')
                OR LOWER(po.country) = LOWER('BRAZIL')
                OR LOWER(po.country) = LOWER('EGYPT')
                OR LOWER(po.country) = LOWER('LEBANON')
                OR LOWER(po.country) = LOWER('MONACO')
                OR LOWER(po.country) = LOWER('CHINA')
                OR LOWER(po.country) = LOWER('ALGERIA')
                OR LOWER(po.country) = LOWER('UAE')
                OR LOWER(po.country) = LOWER('SAUDI ARABIA')
                OR LOWER(po.country) = LOWER('GUAM')
                OR LOWER(po.country) = LOWER('LYBIA')
                OR LOWER(po.country) = LOWER('SINGAPORE')
                OR LOWER(po.country) = LOWER('VIETNAM')
                OR LOWER(po.country) = LOWER('QATAR')
                OR LOWER(po.country) = LOWER('IRAQ')
                ) THEN to_char(po.po_gdd + 90,'yyyy-mm-dd')
                WHEN o.byr = 'HNM' AND (LOWER(po.country) = 'CHILE'
                OR LOWER(po.country) = LOWER('TAIWAN')
                OR LOWER(po.country) = LOWER('INDIA')
                OR LOWER(po.country) = LOWER('PHILIPPINE')
                OR LOWER(po.country) = LOWER('SERBIA')
                OR LOWER(po.country) = LOWER('PERU')
                OR LOWER(po.country) = LOWER('KOREA')
                OR LOWER(po.country) = LOWER('CANADA')
                ) THEN to_char(LAST_DAY(po.po_gdd + 63),'yyyy-mm-dd')
                ELSE to_char(po.po_gdd + 10 + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') END) BETWEEN ? AND ?",[$from_date,$to_date])
                ->where('po.qty','<>',0)
                ->whereNull('po.flx1')
                ->get();
            }

            $comm_po = collect($oracleDB->select(DB::raw("
            SELECT * FROM (
                SELECT A.PO_CODE
                FROM ORDER_PO_INFO A , MBM_ORDER B
                WHERE A.MBM_ORDER = B.MBM_ORDER
                MINUS
            select EXPORT01B.PO_CODE
                from EXPORT01B left join EXPORT123_ERP_INT on EXPORT123_ERP_INT.FNO = EXPORT01B.FNO and EXPORT123_ERP_INT.INVNO = EXPORT01B.INVNO
                and EXPORT123_ERP_INT.INVDT = EXPORT01B.INVDT where (EXPORT123_ERP_INT.RDT >= '01-JAN-22' or EXPORT123_ERP_INT.VSL_SAIL >= '01-JAN-22' or EXPORT123_ERP_INT.EX_FTY >= '01-JAN-22')
                )
            ")))->pluck('po_code')->all();

            $taken = array_intersect(collect($merchandise_po)->pluck('po_code')->all(),$comm_po);
            $merchandise_po = collect($merchandise_po)->whereIn('po_code',$taken);

            $erp_po = DB::table('mbmcomm.export_child_po_info as epo')
            ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
            ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select( 'po.po_no','e.ex_factory_date','e.vessel_sail','ba.rdt')
                ->where(function($q){
                    $q->whereNotNull('e.ex_factory_date')
                    // ->orWhereNotNull('e.invoice_date')
                    ->orWhereNotNull('e.vessel_sail')
                    ->orWhereNotNull('ba.rdt');
                })
            ->get();
                // dd(collect($merchandise_po)->count(),collect($erp_po)->count());
            $merchandise_po = collect($merchandise_po)->whereNotIn('po_nbr',collect($erp_po)->pluck('po_no')->all());
            // dd(collect($merchandise_po)
            // ->whereBetween('expected_date',['2023-05-01','2023-05-31']));
            // dd(collect($erp_po)->sum('inv_qty'),collect($erp_po)->sum('value'));
            $mr_order_entries = collect(DB::table('mr_order_entry as o')
            ->leftJoin('mr_order_bom_other_costing as bm','o.order_id','bm.mr_order_entry_order_id')
            ->whereIn('o.order_id',collect($merchandise_po)->pluck('erp_id')->unique()->all())
            ->select('bm.agent_fob','o.order_id','o.mr_buyer_b_id')->get())->groupBy('order_id')->map(function($q){
                return collect($q)->first();
            });

            $oracle_buyer = [
                'LVI' => 'LEVIS',
                'HNM' => 'H&M',
                'GST' => 'G-STAR',
                'TEN' => 'TOPTEN',
                'SMR' => 'SANMAR'
            ];
            $file_banks = collect($oracleDB->table('v_fno_bnk')->pluck('bnk','fno'))->all();
            $erp_files = collect(DB::select("SELECT f.file_no as fno,
        (SELECT  (CASE WHEN b.short_code = 'DBL' THEN 'DBM' WHEN b.short_code = 'HSBC' THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END)
         FROM cm_sales_contract as sc INNER JOIN bank as b ON sc.lc_open_bank_id = b.id WHERE sc.file_no_id = f.id LIMIT 1) as bnk FROM cm_file as f WHERE type=1"))
         ->whereNotNull('bnk')->pluck('bnk','fno')->all();
            $merch_po = collect($merchandise_po)->map(function($q) use ($mr_order_entries,$buyers,$oracle_buyer,$file_banks,$erp_files){
                $q->erp_po = $q->po_nbr;
                $q->order_fob = $q->erp_id ?  (isset($mr_order_entries[$q->erp_id]) ? $mr_order_entries[$q->erp_id]->agent_fob : 0) : 0;
                $q->po_value = $q->qty * $q->order_fob;
                $q->po_qty = $q->qty;
                $q->exp_date = $q->expected_date;
                $q->bnk = !empty($q->fno) ? (isset($file_banks[$q->fno]) ? $file_banks[$q->fno] : '') : '';
                if(empty($q->bak))
                {
                    $q->bnk = !empty($q->fno) ? (isset($erp_files[$q->fno]) ? $erp_files[$q->fno] : '') : '';
                }
                if($q->erp_id)
                {
                    $buyer_id = isset($mr_order_entries[$q->erp_id]) ? $mr_order_entries[$q->erp_id]->mr_buyer_b_id : "";
                    $q->buyer  = $buyer_id ?  $buyers[$buyer_id]->b_shortname : "";
                }else{
                    $q->buyer  = isset($oracle_buyer[$q->byr]) ? $oracle_buyer[$q->byr] : $q->byr;
                }
                return $q;
            });
            // dd(collect($merch_po)->whereBetween('expected_date',[$from_date,$to_date]),collect($merch_po)->sum('po_qty'),collect($merch_po)->sum('po_value'));
            $mbm_order = $oracleDB->table('mbm_order as o')
            ->select('o.*','b.ageing',DB::raw("to_char(o.gdd + 10 + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as exp_date"))
            ->leftJoin('BYER_PAYMENT_PLAN as b','o.byr','b.buyer_name')
            ->where('o.gdd','>=',$from_start_date)
            // ->where('o.byr','LIKE','%LVI%')
            ->whereNotNull('o.qty')
            ->where('o.qty','<>',0)
            ->whereNotNull('o.erp_id')
            ->get();
            $orders= collect($mbm_order)->groupBy('erp_id')->map(function($q){
                return collect($q)->first();
            });
            $exp_orders = collect(OrderEntry::whereDoesntHave('po_list')->with('bom_costing')
            ->whereIn('order_id',collect($mbm_order)->pluck('erp_id')->all())->get())->map(function($q) use ($orders,$buyers,$file_banks){
                $order_qty = isset($orders[$q->order_id]) ? $orders[$q->order_id]->qty : 0;
                $fno = isset($orders[$q->order_id]) ? $orders[$q->order_id]->fno : '';
                return (object)[
                    'order_code' => $q->order_code,
                    'order_qty' => isset($orders[$q->order_id]) ? $orders[$q->order_id]->qty : 0,
                    'fno' => $fno,
                    'bnk' => $fno ? (isset($file_banks[$fno]) ? $file_banks[$fno] : '') : '',
                    'order_fob' => $q->bom_costing->agent_fob,
                    'order_value' => number_format($order_qty * $q->bom_costing->agent_fob,2,'.',''),
                    'order_delivery_date' => isset($orders[$q->order_id]) ? date('Y-m-d',strtotime($orders[$q->order_id]->gdd)) : '',
                    'exp_date'  => isset($orders[$q->order_id]) ? date('Y-m-d',strtotime($orders[$q->order_id]->exp_date)) : '',
                    'buyer'  => $buyers[$q->mr_buyer_b_id]->b_shortname,
                    'po_list'  => [],
                    'total_po'  => 0,
                    'background' => 'rgba(174, 213, 129, 0.3)',
                    'bg_color' => 'yellowgreen'
                ];
            });

            $total_amount = $total_qty =  $expected_amount = 0;

            //Bank Advise Received
            $expected_amount += count($received) > 0 ? collect($received)->sum('ram') : 0;

             //Not Received
            $expected_amount += count($transit) > 0 ? collect($transit)->sum('value') : 0;

            //Transit
            $expected_amount += count($expected) > 0 ? collect($expected)->sum('value') : 0;




            $order_amount = count($exp_orders) > 0 ? collect($exp_orders)->whereBetween('exp_date',[$from_date,$to_date])->sum('order_value') : 0;
            $order_po_amount = count($merch_po) > 0 ? collect($merch_po)->whereBetween('expected_date',[$from_date,$to_date])->sum('po_value') : 0;
            // dd(collect($received)->sum('ram'),collect($transit)->sum('value'),collect($expected)->sum('value'),
            // collect($exp_orders)->whereBetween('exp_date',[$from_date,$to_date])->sum('order_value'),
            // collect($merch_po)->whereBetween('expected_date',[$from_date,$to_date])->sum('po_value'),
            // collect($merch_po)->whereBetween('expected_date',[$from_date,$to_date])->sum('po_qty'));
            $total_amount = $expected_amount + $order_amount + $order_po_amount;

            //Bank Advise Received
            $total_qty  += count($received) > 0 ? collect($received)->sum('po_qty') : 0;
            //Not Received
            $total_qty  += count($transit) > 0 ? collect($transit)->sum('po_qty') : 0;
            //Transit
            $total_qty  += count($expected) > 0 ? collect($expected)->sum('po_qty') : 0;

            $total_qty  += count($exp_orders) > 0 ? collect($exp_orders)->whereBetween('exp_date',[$from_date,$to_date])->sum('order_qty') : 0;
            $total_qty  += count($merch_po) > 0 ? collect($merch_po)->whereBetween('expected_date',[$from_date,$to_date])->sum('po_qty') : 0;

            $orders = collect([]);
            $bank_advise_stage_orders = collect([]);
            $not_received_stage_orders = collect([]);
            $not_received_stage_one_orders = collect([]);
            $not_received_stage_two_orders = collect([]);
            $transit_stage_orders = collect([]);
            if(count($received) > 0)
            {

                $bank_advise_stage_orders = collect($received)->map(function($q) use ($received_po){
                    $po_list = collect($received_po)->where('fno_invno_invdt',$q->fno_invno_invdt);
                    $q->po_list = $po_list;
                    $q->po_value = $po_list->count() > 0 ? $po_list->sum('po_value') : 0;
                    $q->inv_val_diff =  $q->po_value - $q->ram;
                    return $q;
                })->values();

                // $orders = $orders->merge($bank_advise_stage_orders);
            }
            if(count($transit_one_data) > 0)
            {

                $not_received_stage_one_orders = collect($transit_one_data)->map(function($q) use ($transit_po){
                    $po_list = collect($transit_po)->where('fno_invno_invdt',$q->fno_invno_invdt);
                    $q->po_list = $po_list;
                    $q->po_value = $po_list->count() > 0 ? $po_list->sum('po_value') : 0;
                   $q->inv_val_diff =  $q->po_value - $q->value;
                    return $q;
                })->values();

                $not_received_stage_orders = $not_received_stage_orders->merge($not_received_stage_one_orders);
            }
            if(count($transit_two_data) > 0)
            {
                $not_received_stage_two_orders = collect($transit_two_data)->map(function($q) use ($transit_two_po){
                    $po_list = collect($transit_two_po)->where('fno_invno_invdt',$q->fno_invno_invdt);
                    $q->po_list = $po_list;
                    $q->po_value = $po_list->count() > 0 ? $po_list->sum('po_value') : 0;
                   $q->inv_val_diff =  $q->po_value - $q->value;
                    return $q;
                })->values();

                $not_received_stage_orders = $not_received_stage_orders->merge($not_received_stage_two_orders);
            }
            if(count($expected) > 0)
            {
                $transit_stage_orders =  collect($expected)->map(function($q) use ($expected_po){
                    $po_list = collect($expected_po)->where('fno_invno_invdt',$q->fno_invno_invdt);
                    $q->po_list = $po_list;
                    $q->po_value = $po_list->count() > 0 ? $po_list->sum('po_value') : 0;
                    $q->inv_val_diff =  $q->po_value - $q->value;
                    return $q;
                })->values();

                // $orders = $orders->merge($transit_stage_orders);
            }


            $po_stage_orders = collect([]);
            if(count($merch_po) > 0)
            {
                $po_stage_orders = collect($merch_po)->groupBy('mbm_order')->map(function($q){
                    return (object)[
                        'order_code' => collect($q)->first()->mbm_order,
                        'order_qty' => collect($q)->sum('qty'),
                        'order_fob' => collect($q)->first()->order_fob,
                        'buyer' => collect($q)->first()->buyer,
                        'order_value' => collect($q)->sum('po_value'),
                        'order_delivery_date' => date('Y-m-d',strtotime(collect($q)->first()->order_delivery_date)),
                        'exp_date'  => '',
                        'po_list'  => collect($q)->sortBy('exp_date')->values(),
                        'total_po'  => collect($q)->count(),
                        'background' => 'rgba(206,235,238,0.7)',
                        'bg_color' => 'lightblue'
                    ];
                })->values();

                // $orders = $orders->merge($po_stage_orders);
            }
            $order_stage_orders = collect([]);
            if(count($exp_orders) > 0)
            {
                $order_stage_orders = collect($exp_orders)->whereBetween('exp_date',[$from_date,$to_date])->values();
                // $orders = $orders->merge($order_stage_orders);
            }


            // $result['data'] = $orders;
            $result['total_value'] = number_format($total_amount,2,'.',',');
            $result['total_qty'] = number_format($total_qty,2,'.',',');

            $result['total_expected_value'] =  number_format($expected_amount,2,'.',',');
            $result['total_order_value'] =  number_format($order_amount,2,'.',',');
            $result['total_order_po_value'] =  number_format($order_po_amount,2,'.',',');

            $result['total_expected_value_percentage'] =  $expected_amount > 0 ? number_format(($expected_amount/$total_amount) * 100,2,'.','') : 0;
            $result['total_order_value_percentage'] =  $order_amount > 0 ? number_format(($order_amount/$total_amount) * 100,2,'.','') : 0;
            $result['total_order_po_value_percentage'] =  $order_po_amount > 0 ? number_format(($order_po_amount/$total_amount) * 100,2,'.','') : 0;

            $result['buyer_wise_summary'] = (object)[
                'bank_advise_stage_orders' => collect($bank_advise_stage_orders)->groupBy('byr')->map(function($q) use ($oracle_buyer){
                    return (object)[
                        'buyer' =>  isset($oracle_buyer[collect($q)->first()->byr]) ? $oracle_buyer[collect($q)->first()->byr] : collect($q)->first()->byr,
                        'value' => number_format(collect($q)->sum('ram'),2,'.',''),
                        'po_value' => number_format(collect($q)->sum('po_value'),2,'.',''),
                        'inv_val_diff' => number_format(collect($q)->sum('inv_val_diff'),2,'.',''),
                        'banks' => collect($q)->groupBy('bnk')->map(function($p){
                            return (object)[
                                'bank' => collect($p)->first()->bnk,
                                'value' => collect($p)->sum('ram'),
                                'po_value' => collect($p)->sum('po_value'),
                                'inv_val_diff' => collect($p)->sum('inv_val_diff'),
                                'orders' => $p
                            ];
                        })->values()
                    ];
                })->values()->sortByDesc('value')->all(),
                'not_received_stage_orders' => collect($not_received_stage_orders)->groupBy('byr')->map(function($q) use ($oracle_buyer){
                    return (object)[
                        'buyer' => isset($oracle_buyer[collect($q)->first()->byr]) ? $oracle_buyer[collect($q)->first()->byr] : collect($q)->first()->byr,
                        'value' => number_format(collect($q)->sum('value'),2,'.',''),
                        'po_value' => number_format(collect($q)->sum('po_value'),2,'.',''),
                        'inv_val_diff' => number_format(collect($q)->sum('inv_val_diff'),2,'.',''),
                        'banks' => collect($q)->groupBy('bnk')->map(function($p){
                            return (object)[
                                'bank' => collect($p)->first()->bnk,
                                'value' => collect($p)->sum('value'),
                                'po_value' => collect($p)->sum('po_value'),
                                'inv_val_diff' => collect($p)->sum('inv_val_diff'),
                                'orders' => $p
                            ];
                        })->values()
                    ];
                })->values()->sortByDesc('value')->all(),
                'transit_stage_orders' => collect($expected)->groupBy('byr')->map(function($q) use ($oracle_buyer){
                    return (object)[
                        'buyer' => isset($oracle_buyer[collect($q)->first()->byr]) ? $oracle_buyer[collect($q)->first()->byr] : collect($q)->first()->byr,
                        'value' => number_format(collect($q)->sum('value'),2,'.',''),
                        'po_value' => number_format(collect($q)->sum('po_value'),2,'.',''),
                        'inv_val_diff' => number_format(collect($q)->sum('inv_val_diff'),2,'.',''),
                        'banks' => collect($q)->groupBy('bnk')->map(function($p){
                            return (object)[
                                'bank' => collect($p)->first()->bnk,
                                'value' => collect($p)->sum('value'),
                                'po_value' => collect($p)->sum('po_value'),
                                'inv_val_diff' => collect($p)->sum('inv_val_diff'),
                                'orders' => $p
                            ];
                        })->values()
                    ];
                })->values()->sortByDesc('value')->all(),

                'po_stage_orders' => collect($po_stage_orders)->groupBy('buyer')->map(function($q){
                    return (object)[
                        'buyer' => collect($q)->first()->buyer,
                        'orders' => $q,
                        'value' => number_format(collect($q)->sum('order_value'),2,'.','')
                    ];
                })->values()->sortByDesc('value')->all(),
                'order_stage_orders' => collect($order_stage_orders)->groupBy('buyer')->map(function($q){
                    return (object)[
                        'buyer' => collect($q)->first()->buyer,
                        'orders' => $q,
                        'value' => number_format(collect($q)->sum('order_value'),2,'.','')
                    ];
                })->values()->sortByDesc('value')->all(),
                'bank_advise_stage_orders_total' => number_format(collect($received)->sum('ram'),2,'.',','),
                'not_received_stage_orders_total' => number_format(collect($transit)->sum('value'),2,'.',','),
                'transit_stage_orders_total' => number_format(collect($expected)->sum('value'),2,'.',','),
                'buyer_expected_stage_total' => number_format((collect($received)->sum('ram') + collect($transit)->sum('value')
                + collect($expected)->sum('value')),2,'.',','),

                'not_received_stage_one_total' => number_format($transit_one_total,2,'.',','),
                'not_received_stage_two_total' => number_format($transit_two_total,2,'.',','),
                'not_received_stage_one_total_po_value' => number_format(collect($not_received_stage_one_orders)->sum('po_value'),2,'.',','),
                'not_received_stage_two_total_po_value' => number_format(collect($not_received_stage_two_orders)->sum('po_value'),2,'.',','),
                'not_received_stage_one_total_diff' => number_format(collect($not_received_stage_one_orders)->sum('inv_val_diff'),2,'.',','),
                'not_received_stage_two_total_diff' => number_format(collect($not_received_stage_two_orders)->sum('inv_val_diff'),2,'.',','),
                'not_received_stage_one' => collect($not_received_stage_one_orders)->all(),
                'not_received_stage_two' => collect($not_received_stage_two_orders)->all(),

                'buyer_po_stage_total' => number_format(collect($po_stage_orders)->sum('order_value'),2,'.',','),
                'buyer_order_stage_total' => number_format(collect($order_stage_orders)->sum('order_value'),2,'.',','),
                'total' =>  number_format(
                    (collect($received)->sum('ram') + collect($transit)->sum('value')
                + collect($expected)->sum('value') +
               collect($po_stage_orders)->sum('order_value') + collect($order_stage_orders)->sum('order_value')),2,'.',','),
               'bank_receive_stage_data' => $bank_advise_stage_orders,
               'not_received_stage_data' => $not_received_stage_orders,
               'transit_stage_data' => $expected,
               'po_stage_data' => $po_stage_orders,
               'order_stage_data' => $order_stage_orders,
            ];

        }catch(\Throwable $e)
        {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }


        return response()->json($result);
    }

    public function budgeting_and_forcasting_orders_report_po_search(Request $request)
    {
        $result['type'] = 'success';
        try {
            $po_no = $request->po_no;
            $oracleDB = oracle_db();
            $merchandise_po = collect($oracleDB->table('order_po_info as po')
            ->select('po.*','o.byr','order_color.color_code','order_color.qty as color_qty','o.erp_id','order_color.auto_code',
            DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(po.mbm_order, '_'), po.po_nbr), '_'),po.po_code) AS order_po_code"),
            DB::raw("to_char(po.po_gdd,'yyyy-mm-dd') AS po_delivery_date"),
            DB::raw("to_char(po.po_gdd + 10 + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as expected_date"))
            ->leftJoin('mbm_order as o','po.mbm_order','o.mbm_order')
            ->leftJoin('BYER_PAYMENT_PLAN as b','o.byr','b.buyer_name')
            ->leftJoin('order_color', function($q) {
                    $q->on('order_color.mbm_order', 'po.mbm_order')
                      ->on('order_color.po_code','po.po_code');
            })
            ->where('po.po_nbr','like',"%$po_no%")
            ->get())->groupBy('order_po_code')->map(function($q) use ($oracleDB){
                return collect($q)->groupBy('po_nbr')->map(function($p) use ($oracleDB){

                    $po = collect($p)->first();
                    return (object)[
                       "byr"=> $po->byr,
                       "mbm_order"=> $po->mbm_order,
                       "po_code"=> $po->po_code,
                       "po_nbr"=> $po->po_nbr,
                       "qty"=> $po->qty,
                       "po_delivery_date"=> $po->po_delivery_date,
                       "expected_date"=> $po->expected_date,
                       "colors" => collect($p)->map(function($c) use ($oracleDB){
                            // if($c->erp_id)
                            // {
                                if($c->color_code){
                                    return (object)[
                                        "color_code" => $c->color_code,
                                        "color_qty" => $c->color_qty,
                                    ];
                                }
                            // }else{

                            //     $order_color = "";
                            //     if($c->auto_code && $c->color_code)
                            //     {
                            //         $order_color = $oracleDB->table('color_info')->where([['auto_code',$c->auto_code],['color_code',$c->color_code]])->value('color_name');
                            //     }
                            //     return (object)[
                            //         "color_code" => $order_color,
                            //         "color_qty" => $c->color_qty,
                            //     ];
                            // }

                       })->filter()->values()->all()
                    ];
                })->values()->all();
            })->values()->all();

            $commercial_po = $oracleDB->table('EXPORT01B')
            ->leftJoin('mbm_order as o','EXPORT01B.mbm_order','o.mbm_order')
            ->select('EXPORT01B.fno','EXPORT01B.invno',DB::raw("to_char(EXPORT01B.invdt,'yyyy-mm-dd') AS invdt"),'EXPORT01B.br4','EXPORT01B.clrcd',
            'EXPORT01B.febric_code','EXPORT01B.mbm_order','o.byr','EXPORT01B.exqty','EXPORT01B.upx',DB::raw("(EXPORT01B.exqty * EXPORT01B.upx) AS value"),'EXPORT01B.po_code')
            ->where(function($q) use ($po_no){
                $q->where('br4','like',"%$po_no%")->orWhere('febric_code','like',"%$po_no%");
            })
            ->get();
            $result['merchandise_po'] = $merchandise_po;
            $result['commercial_po']  = $commercial_po;
        }catch(\Throwable $e)
        {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function budget_and_costing_order_report_po_code_update(Request $request)
    {
        $result['type'] = 'success';
        try {
            $commercial_po = $request->commercial_po;
            $counter = 0;
            if(count($commercial_po) > 0)
            {
                foreach ($commercial_po as $key => $value) {
                    $updated = oracle_db()->table('EXPORT01B')->where([
                        'fno'=>$value['fno'],
                        'invno'=>$value['invno'],
                        'invdt'=>$value['invdt'],
                    ])
                    ->when(!empty($value['br4']),function($q) use ($value){
                        $q->where('br4',$value['br4']);
                    })
                    ->when(!empty($value['febric_code']),function($q) use ($value){
                        $q->where('febric_code',$value['febric_code']);
                    })
                    ->update(['po_code' => $value['po_code']]);
                    if($updated)
                    {
                        $counter++;
                    }
                }
            }

            if($counter > 0)
            {
                $result['message'] = "Successfully to updated";
            }else{
                $result['type'] = 'error';
                $result['message'] = "Failed to update";
            }

        }catch(\Throwable $e)
        {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function lcReport($input)
    {
        $data = DB::table('mbmcomm.btb_master as b')
        ->select('b.id', 'b.lc_status','b.file_id', 'b.bank_branch_id', 'b.total_amend_amount', 'b.mr_supplier_id', 'b.lc_period', 'b.lc_date','b.supplier_period', 'f.hr_unit', 'f.file_no', 'icn.company_name as insurance_company','icn.branch_name as insurance_branch_name', 'icn.address as insurance_company_address', 'icn.email as insurance_email', DB::raw("CASE WHEN b.mr_cat_id = '2,3' THEN 'ACCESSORIES'
            WHEN b.mr_cat_id = '1' THEN 'FABRIC' 
            WHEN b.mr_cat_id = '2' THEN 'ACCESSORIES' 
            WHEN b.mr_cat_id = '3' THEN 'ACCESSORIES' 
            WHEN b.mr_cat_id = '4' THEN 'MACHINE'
            WHEN b.mr_cat_id = '5' THEN 'CHEMICAL'
            WHEN b.mr_cat_id = '6' THEN 'STONE ATTACHMENT'
            ELSE 'FABRIC & ACCESSORIES' END AS btb_item"),
             'slt.lc_type_name', 'sfd.name as from_date_name', 'bnk_br.swift_code as sup_swift_code', 'bnk.bank_name as sup_bank_name','bnk_br.address as sup_bnk_br_address',
             'sup.sup_name','b.from_port_id','b.to_port_id')
        ->leftJoin('cm_file as f', 'b.file_id', 'f.id')
        ->leftJoin('mbmcomm.setup_lc_type as slt', 'b.lc_type_id', 'slt.id')
        ->leftJoin('mbmcomm.setup_btb_from_date as sfd', 'b.from_date_id', 'sfd.id')
        ->leftJoin('mbmcomm.setup_insurance_company_name as icn', 'b.insurance_company_id', 'icn.id')
        ->leftJoin('mr_supplier as sup', 'b.mr_supplier_id', 'sup.sup_id')
        ->leftJoin('supplier_bank_accounts as sba', 'b.mr_supplier_id', 'sba.mr_supplier_id')
        ->leftJoin('bank as bnk', 'sba.bank_id', 'bnk.id')
        ->leftJoin('bank_branch as bnk_br', 'sba.bank_branch_id', 'bnk_br.id')
        ->where('b.id', $input['lc_no'])
        ->first();
        $data->lc_date = date('d-m-Y',strtotime($data->lc_date))??null;
        $port_id = [];
        if($data->from_port_id)
        {
            array_push($port_id,$data->from_port_id);
        }
        if($data->to_port_id)
        {
            array_push($port_id,$data->to_port_id);
        }

        $ports = DB::table('mr_port as a')->leftJoin('mr_country as b', 'a.cnt_id', 'b.cnt_id')->select(
            DB::raw("CONCAT(a.port_name,'/',b.cnt_name)  AS port_address"),
            'a.id'
        )->whereIn('id',$port_id)->get()->keyBy('id');

        $data->btb_info = DB::table('mbmcomm.btb_child')
            ->select('id','marine_cover_no', 'marine_cover_date', 'mc_code', 'last_ship_date', 'expiry_date')
            ->where('btb_master_id', $data->id)
            ->orderBy('id', 'asc')
            ->first();

        if(isset($data->btb_info)){
            $insurance = DB::table('mbmcomm.btb_child_insurance')->where([['btb_master_id', $data->id],['btb_child_id',$data->btb_info->id]])->first();
            $marine_cover_date = explode('-', $data->btb_info->marine_cover_date) ?? [];
            $data->btb_info->marine_cover_no = $insurance ? $insurance->mc_code.'-'.$insurance->marine_cover_no : null;
            $data->btb_info->marine_cover_date = $insurance ? date('d/m/Y',strtotime($insurance->marine_cover_date)) : null;
        }

        $diff = abs(strtotime($data->btb_info->expiry_date) - strtotime($data->btb_info->last_ship_date));

        $years = floor($diff / (365*60*60*24));
        $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
        $data->btb_info->dif_exp_to_last = (int)floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
        $data->btb_info->last_ship_date = date('F d, y',strtotime($data->btb_info->last_ship_date))??null;
        $data->btb_info->expiry_date = date('F d, y',strtotime($data->btb_info->expiry_date))??null;

        $sales_contracts_ammends =  collect(DB::table('cm_sales_contract_amend as a')
        ->leftJoin('cm_sales_contract as sc','a.cm_sales_contract_id','sc.id')
        ->where('sc.file_no_id',$data->file_id)
        ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
        ->orderBy('a.amend_no', 'desc')
        ->get())->groupBy('cm_sales_contract_id')->map(function($q){
            return collect($q)->first()->id;
        })->values();

        $sales_contact_info = collect(DB::table('cm_sales_contract_order as a')
        ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
        ->select('a.mr_order_entry_order_id as order_id', 'a.cm_sales_contract_id',
        DB::raw("COALESCE(c.ref_contract_no,c.lc_contract_no) as lc_contract_no"),
        DB::raw("COALESCE(c.apparel_issue_date,c.contract_issue_date) as contract_issue_date"))
        ->whereIn('a.cm_sales_contract_amend_id', $sales_contracts_ammends)
        ->get())->groupBy('order_id')->map(function($q) {
            return $q->first();
        });
        $data->pi_info = DB::table('mbmcomm.btb_child_pi as bp')
        ->select('cmp.pi_no', 'cmp.pi_date', 'cmp.mr_buyer_b_id', 'cmp.hs_code', 'cmp.total_pi_qty')
        ->leftJoin('cm_pi_master as cmp', 'bp.cm_pi_master_id', 'cmp.id')
        ->where('bp.btb_master_id', $data->id)
        ->get();
        $data->hs_code = $data->pi_info->first()->hs_code ?? null;
        $data->gmt_qty = $data->pi_info->first()->total_pi_qty ?? null;
        $all_pi_data = DB::table('cm_pi_details as mpi')
        ->leftJoin('cm_pi_master as pi', 'mpi.pi_id', 'pi.id')
        ->leftJoin('mbmcomm.btb_child_pi as cpi', 'pi.id', 'cpi.cm_pi_master_id')
        ->where('cpi.btb_master_id',$data->id)
        ->select('mpi.order_id', 'pi.contract_id')
        ->distinct()
        ->get();
        $pi_data = $all_pi_data->first()??null;
        $salesContract = $sales_contact_info->where('cm_sales_contract_id', $pi_data->contract_id)->first();
        $data->total_po_qty = DB::table('mr_purchase_order')->whereIn('mr_order_entry_order_id', $all_pi_data->pluck('order_id'))->distinct()->sum('po_qty')??null;
        $data->style = DB::table('mr_order_entry as a')->leftJoin('mr_style as b','a.mr_style_stl_id', 'b.stl_id')->whereIn('a.order_id',$all_pi_data->pluck('order_id'))->select('stl_garment_description')->distinct()->get();
        $data->lc_contract_no = $salesContract->lc_contract_no??null;
        $data->contract_issue_date = date('d-M-y',strtotime($salesContract->contract_issue_date))??null;
        $data->buyer = buyer_by_id()[$data->pi_info->first()->mr_buyer_b_id ?? null]->b_shortname ?? null;
        $data->unit = collect(unit_by_id())->where('hr_unit_id', $data->hr_unit)->first();
        $data->cm_unit = DB::table('mbmcomm.cm_unit_setup')->where('unit_id', $data->hr_unit)->first();
        $data->irc_no = $data->cm_unit->irc_no??null;
        $data->supplier = collect(supplier_by_id())->where('sup_id', $data->mr_supplier_id)->first();
        $data->supplier_address = DB::table('mr_supplier_address')->where('mr_supplier_id', $data->supplier->sup_id ?? null)->first()->address ?? null;
        $data->branch = DB::table('bank_branch')->select('bank_id', 'branch_name', 'address')->where('id', $data->bank_branch_id)->first();
        $data->bank = DB::table('bank')->select('id as bank_id', 'bank_name', 'short_code')->where('id', $data->branch->bank_id)->first();
        $data->amount_word = convert_number_to_words($data->total_amend_amount, 'USD');
        $data->from_address = $ports[$data->from_port_id]->port_address ?? null;
        $data->to_address = $ports[$data->to_port_id]->port_address ?? null;

        return $data;
    }

    public function lcafReport($input)
    {
        $data = DB::table('mbmcomm.btb_master as b')
                ->select('b.id', 'b.total_amend_amount', 'f.hr_unit')
                ->leftJoin('cm_file as f', 'b.file_id', 'f.id')
                ->where('b.id', $input['lc_no'])
                ->first();
        $data->unit = collect(unit_by_id())->where('hr_unit_id', $data->hr_unit)->first();
        $data->amount_word = convert_number_to_words($data->total_amend_amount,'USD');
        $data->basic = DB::table('mbmcomm.cm_unit_setup')->select('irc_no', 'irc_date', 'lrc_renewal')->where('unit_id', $data->hr_unit)->first();
        $piInfo = DB::table('mbmcomm.btb_child_pi as bp')
            ->select('cmp.hs_code')
            ->leftJoin('cm_pi_master as cmp', 'bp.cm_pi_master_id', 'cmp.id')
            ->where('bp.btb_master_id', $data->id)
            ->pluck('hs_code')->toArray();
        $data->hs_code = implode(',', $piInfo);
        return $data;
    }

    public function certificate_of_originCopy($input){
        $id = $input['export_master_id'];

        $data = DB::table('mbmcomm.export_master as a')
            ->leftJoin('cm_sales_contract as b','a.cm_sales_contract_id','=','b.id')
            ->leftJoin('mr_buyer_notify_parties as l','a.notify_party_id','=','l.id')
            ->leftJoin('buyer_addresses as f','a.buyer_address_id','=','f.id')
            ->leftJoin('mr_buyer as g','l.mr_buyer_id','=','g.b_id')
            ->leftJoin('mr_country as h','l.country_id','=','h.cnt_id')
            ->leftJoin('mr_port as j','a.mr_port_id','=','j.id')
            ->leftJoin('country_dc_code as k','a.country_dccode_id','=','k.id')

            ->leftJoin('hr_unit as m','b.hr_unit_id','=','m.hr_unit_id')
            ->select(
                'a.cm_sales_contract_id',
                'a.invoice_no',
                'a.invoice_date',
                'a.exp_no',
                'a.exp_date',
                'a.fcr_no',
                'a.voyage',
                'a.bl_no',
                'a.bl_date',
                'a.ship_mode_id',
                'a.mother_vessel as vessel_name',
                'a.port_of_loading',
                'a.vessel_sail',
                'a.size_group_status',
                'b.lc_contract_no',
                'b.contract_issue_date',
                'g.b_name',
                'g.b_id',
                'h.cnt_name',
                'h.cnt_id',
                'f.road',
                'f.city',
                'f.zip',
                'f.address',
                'j.port_name',
                'k.dc_code',
                'l.address as notify_address',
                'm.hr_unit_name',
                'm.hr_unit_address',
                )
            ->where('a.id', $id)
            ->first();


            $export_po = DB::table('mbmcomm.export_child_po_info as a')
                ->leftJoin('mr_order_entry as b','a.mr_order_entry_order_id','=','b.order_id')
                ->leftJoin('mr_style as c','b.mr_style_stl_id','=','c.stl_id')
                ->leftJoin('mr_purchase_order as d','a.mr_purchase_order_id','=','d.po_id')

                ->select(
                    'a.carton_qty',
                    'a.po_qty',
                    'a.net_net_weight',
                    'a.cbm',
                    'a.value as po_value',
                    'a.garment_description',
                    'c.stl_no',
                    'd.remarks as material',
                    'd.po_no',
                    )
                ->where('a.export_master_id',$id)
                ->get();
                $export_po->map(function($q, $k){
                    $q->po_no=str_replace('-', '/', $q->po_no);
                    return $q;
                });
            $po_no = collect($export_po)->pluck('po_no')->unique();
            $po_no = implode(", ",$po_no->toArray());
            $data->po_no = $po_no;
            $style_no = collect($export_po)->map(function($q){
                return collect (explode('-',$q->stl_no))->first();
            })->all();

            $style_no = implode(", ",$style_no);
            $data->style_no = $style_no;
            $garment_description = collect($export_po)->pluck('garment_description')->unique();
            $garment_description = implode(", ",$garment_description->toArray());
            $data->garment_description = $garment_description;
            $data->po_info = $export_po;
            return $data;
    }

    public function certificate_of_origin($input){
        $id = $input['export_master_id'];

        $data = DB::table('mbmcomm.export_master as a')
            ->leftJoin('cm_sales_contract as b','a.cm_sales_contract_id','=','b.id')
            ->leftJoin('mr_buyer_notify_parties as l','a.notify_party_id','=','l.id')
            ->leftJoin('buyer_addresses as f','a.buyer_address_id','=','f.id')
            ->leftJoin('mr_buyer as g','l.mr_buyer_id','=','g.b_id')
            ->leftJoin('mr_country as h','l.country_id','=','h.cnt_id')
            ->leftJoin('mr_port as j','a.mr_port_id','=','j.id')
            ->leftJoin('country_dc_code as k','a.country_dccode_id','=','k.id')

            ->leftJoin('hr_unit as m','b.hr_unit_id','=','m.hr_unit_id')
            ->select(
                // 'a.cm_sales_contract_id',
                'a.invoice_no',
                'a.invoice_date',
                'a.exp_no',
                'a.exp_date',
                'a.fcr_no',
                'a.voyage',
                'a.bl_no',
                'a.bl_date',
                'a.ship_mode_id',
                'a.mother_vessel as vessel_name','a.feeder_vessel','a.feeder_voyage_no',
                'a.port_of_loading',
                'a.vessel_sail',
                'a.size_group_status',
                'a.elc_no as lc_contract_no',
                'a.elc_date as contract_issue_date',
                'g.b_name',
                'g.b_id',
                'h.cnt_name',
                'h.cnt_id',
                'f.road',
                'f.city',
                'f.zip',
                'f.address',
                'j.port_name',
                'k.dc_code','l.name as notify_party',
                'l.address as notify_address',
                'm.hr_unit_name',
                'm.hr_unit_address',
                )
            ->where('a.id', $id)
            ->first();

            $buyerId = $data->b_id;
        $size_group = [];
        if($data->size_group_status == 1 && $buyerId == 47)
        {
            $export_child_po_size_groups = DB::table('mbmcomm.export_child_po_size_group')->where('export_master_id', $id)->orderBy('id','asc')->get();
            if(!$export_child_po_size_groups->isEmpty())
            {
                $size_group =  collect($export_child_po_size_groups)->groupBy('export_child_po_id')->map(function($q,$key){
                    $size_group = (object)[];
                    $size_group = collect($q)->groupBy('group_name')->map(function($s){
                        $po_id = collect($s)->first()->po_id;
                        $exp_child_po_id = collect($s)->first()->export_child_po_id;
                        $sizes = collect($s)->pluck('mr_product_size_id')->all();

                        $qty = DB::table('mbm_production.pr_po_packing')->where(['po_id'=>$po_id,'export_child_po_info_id'=>$exp_child_po_id])->whereIn('mr_product_size_id',$sizes)->sum('packing_qty');

                        if($qty <= 0)
                        {
                            $qty = DB::table('mr_po_size_qty')->where(['po_id'=>$po_id])->whereIn('mr_product_size_id',$sizes)->sum('qty');
                        }
                        return $qty;
                    })->all();
                    return $size_group;
                })->all();
            }

        }


                $export_po = DB::table('mbmcomm.export_child_po_info as a')
            ->leftJoin('mr_order_entry as b','a.mr_order_entry_order_id','=','b.order_id')
            ->leftJoin('mr_style as c','b.mr_style_stl_id','=','c.stl_id')
            ->leftJoin('mr_purchase_order as d','a.mr_purchase_order_id','=','d.po_id')
            ->select(
                'a.id',
                'a.mr_purchase_order_id as po_id',
                'a.gross_weight',
                'a.carton_qty',
                'a.inv_qty as po_qty',
                'a.hs_code_id',
                'a.cat_no',
                'a.net_net_weight',
                'a.cbm',
                'a.garment_description',
                'a.value as po_value','a.actual_value',
                'a.unit_price',
                'a.net_weight',
                'c.stl_no',
                'd.remarks as material',
                'd.po_no',
                )
            ->where('a.export_master_id',$id)
            ->get();

            $po_no = collect($export_po)->pluck('po_no')->unique();
            $po_no = implode(", ",$po_no->toArray());
            $data->po_no = $po_no;
            $style_no = collect($export_po)->map(function($q){
                return collect (explode('-',$q->stl_no))->first();
            })->all();

            $style_no = implode(", ",$style_no);
            $data->style_no = $style_no;
            $garment_description = collect($export_po)->pluck('garment_description')->unique();
            $garment_description = implode(", ",$garment_description->toArray());
            $data->garment_description = $garment_description;
            $data->po_info = $export_po;

            $export_po = collect($export_po)->map(function($q, $k)use($buyerId, $size_group, $data){

                if($buyerId == 47){
                    $q->po_no = str_replace('-', '/', $q->po_no);
                    if($data->size_group_status == 1)
                    {
                        $q->size_group = isset($size_group[$q->id]) ? $size_group[$q->id] : [];
                        $q->size_total_qty = count($q->size_group) > 0 ? collect($q->size_group)->values()->sum() : 0;
                        $q->inv_value = number_format($q->size_total_qty * $q->unit_price,2,'.','');
                        if(count($q->size_group) > 0)
                        {
                            $groupKey = array_keys($q->size_group);
                            $q->size_group = collect($groupKey)->map(function($c,$k)use($q){
                                $size = (object)[];
                                $size->group_name = $c;
                                $size->size = $q->size_group[$c]??0;
                                $size->size_value = number_format($size->size * $q->unit_price,2,'.','');
                                return $size;
                            })->values()->all();
                        }

                    }
                }elseif ($buyerId == 68) {
                    $q->po_value = $q->actual_value > 0 ? number_format($q->actual_value,2,'.','') : number_format($q->po_value,2,'.','');
                }

                return $q;
            });


            return $data;
    }

    public function getGspReport($input){

        $id = $input['export_master_id'];
        $unit = unit_by_id();
        $country = country_by_id();
        $data = DB::table('mbmcomm.export_master as a')
            ->leftJoin('cm_file as b','a.file_id','=','b.id')
            ->leftJoin('mr_buyer_notify_parties as n','a.notify_party_id','=','n.id')
            ->leftJoin('country_dc_code as dc', 'a.country_dccode_id', '=', 'dc.id')
            ->select(
                // 'a.cm_sales_contract_id',
                'a.invoice_no',
                'a.invoice_date',
                'a.exp_no',
                'a.exp_date',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.bl_no',
                'a.bl_date',
                'a.ship_mode_id',
                'a.mother_vessel as vessel_name',
                'a.port_of_loading',
                'a.vessel_sail',
                'a.country_id',
                'a.shipping_bill_no',
                'a.shipping_bill_date',
                'a.warehouse_address_id',
                'a.size_group_status',
                'a.elc_no as lc_contract_no',
                'a.elc_date as contract_issue_date',
                'b.hr_unit as hr_unit_id',
                'a.buyer_id as mr_buyer_b_id',
                'n.address',
                'dc.dc_code'
            )
            ->where('a.id', $id)
            ->first();
        // $data->country_id = 384;//384;//99;
        $warehouseName = DB::table('mbmcomm.cm_warehouse_address')->where('id', $data->warehouse_address_id)->pluck('warehouse_address')->first()??'';

        $data->ship_name = DB::table('mbmcomm.setup_shipping_mode')->where('id', $data->ship_mode_id)->pluck('shipping_mode_name')->first()??'';
        $data->unit_name = $unit[$data->hr_unit_id]['hr_unit_name']??'';
        $data->unit_address = $unit[$data->hr_unit_id]['hr_unit_address']??'';
        $data->country_name = strtolower($country[$data->country_id]->cnt_name)??'';
        $data->current_date = date('d-m-Y');
        $data->warehouse_name = $warehouseName != null?$warehouseName:$data->country_name;
        // dd($data);
        $data->setup = DB::table('mbmcomm.cm_unit_setup')->where('unit_id', $data->hr_unit_id)->first();
        $buyerId = $data->mr_buyer_b_id;
        $size_group = [];
        if($data->size_group_status == 1 && $data->mr_buyer_b_id == 47)
        {
            $export_child_po_size_groups = DB::table('mbmcomm.export_child_po_size_group')->where('export_master_id', $id)->orderBy('id','asc')->get();
            if(!$export_child_po_size_groups->isEmpty())
            {
                $size_group =  collect($export_child_po_size_groups)->groupBy('export_child_po_id')->map(function($q,$key){
                    $size_group = (object)[];
                    $size_group = collect($q)->groupBy('group_name')->map(function($s){
                        $po_id = collect($s)->first()->po_id;
                        $exp_child_po_id = collect($s)->first()->export_child_po_id;
                        $sizes = collect($s)->pluck('mr_product_size_id')->all();

                        $qty = DB::table('mbm_production.pr_po_packing')->where(['po_id'=>$po_id,'export_child_po_info_id'=>$exp_child_po_id])->whereIn('mr_product_size_id',$sizes)->sum('packing_qty');

                        if($qty <= 0)
                        {
                            $qty = DB::table('mr_po_size_qty')->where(['po_id'=>$po_id])->whereIn('mr_product_size_id',$sizes)->sum('qty');
                        }
                        return $qty;
                    })->all();
                    return $size_group;
                })->all();
            }

        }

        $export_po = DB::table('mbmcomm.export_child_po_info as a')
            ->leftJoin('mr_order_entry as b','a.mr_order_entry_order_id','=','b.order_id')
            ->leftJoin('mr_style as c','b.mr_style_stl_id','=','c.stl_id')
            ->leftJoin('mr_purchase_order as d','a.mr_purchase_order_id','=','d.po_id')
            ->leftJoin('mr_material_color as m', 'd.clr_id', '=', 'm.clr_id')
            ->select(
                'a.id',
                'a.mr_purchase_order_id as po_id',
                'a.gross_weight',
                'a.carton_qty',
                'a.inv_qty',
                'a.hs_code_id',
                'a.cat_no',
                'a.net_net_weight',
                'a.cbm',
                'a.garment_description',
                'a.value as po_value',
                'a.net_weight',
                'c.stl_no as material',
                'd.po_no', DB::raw("(CASE WHEN d.po_type= 'regular' THEN m.clr_name ELSE d.remarks END) as pc9")
                )
            ->where('a.export_master_id',$id)
            ->get();

        $exportContainer = DB::table('mbmcomm.export_child_container')
            ->where('export_master_id', $id)
            ->pluck('container_no')
            ->toArray();
        $data->container_no = implode(', ', $exportContainer);

        $getHsCode = DB::table('mbmcomm.garment_hs_code')
            ->select('id', 'hs_code')
            ->orderBy('id', 'asc')
            ->get();

        $export_po = collect($export_po)->map(function($q, $k)use($buyerId, $size_group, $data){
            $q->hs_code = "";
            if ($q->hs_code_id) {
                $hs_codes = collect(DB::table('mbmcomm.garment_hs_code')->whereIn('id', explode(',', $q->hs_code_id))->get())->pluck('hs_code')->all();
                $q->hs_code = rtrim(implode(', ', $hs_codes), ',');
            }
            if($buyerId == 47){
                $q->po_no = str_replace('-', '/', $q->po_no);
                if($data->size_group_status == 1)
                {
                    $q->size_group = isset($size_group[$q->id]) ? $size_group[$q->id] : [];
                    $q->size_total_qty = count($q->size_group) > 0 ? collect($q->size_group)->values()->sum() : 0;
                    $q->size_total_word = convert_number_to_words($q->size_total_qty,'USD');
                    if(count($q->size_group) > 0)
                    {
                        $catNo = array_values(explode(',', $q->cat_no));
                        $hsCod = array_values(explode(',', $q->hs_code));
                        $groupKey = array_keys($q->size_group);
                        $q->size_group = collect($groupKey)->map(function($c,$k)use($catNo, $q, $hsCod){
                            $size = (object)[];
                            $size->group_name = $c;
                            $size->size = $q->size_group[$c]??0;
                            $size->cat_no = $catNo[$k]??$catNo[0];
                            $size->hs_code = $hsCod[$k]??$hsCod[0];
                            return $size;
                        })->values()->all();
                    }

                }
            }
            $styleDeshEx = explode('-', $q->material);
            $q->style_short = $styleDeshEx[0];
            $sl = (int)$k+1;
            $q->sl_word = convert_number_to_words($sl,'USD');
            $q->qty_word = convert_number_to_words($q->inv_qty,'USD');
            $q->value_word = convert_number_to_words($q->po_value,'USD');
            return $q;
        });
        $data->po_no = implode(',', array_column($export_po->toArray(), 'po_no'));
        $data->stl_short_no = implode(',', array_unique(array_column($export_po->toArray(), 'style_short')));
        $data->pc9 = implode(',', array_unique(array_column($export_po->toArray(), 'pc9')));
        $data->mul_hs_code = implode('<br>', array_unique(array_column($export_po->toArray(), 'hs_code')));
        $data->mul_cat_code = implode(',', array_unique(array_column($export_po->toArray(), 'cat_no')));
        $data->mul_des = implode('<br>', array_unique(array_column($export_po->toArray(), 'garment_description')));
        $data->t_cat_qty = $export_po->sum('carton_qty')??0;
        $data->t_qty = $export_po->sum('inv_qty')??0;
        $data->t_qty_word = convert_number_to_words($data->t_qty,'USD');
        $data->t_value = $export_po->sum('po_value')??0;
        $data->t_value_word = convert_number_to_words($data->t_value,'USD');
        $data->net_weight = $export_po->sum('net_weight')??0;
        $data->po_info = $export_po;
        return $data;
    }

    public function getB255EReport($input){

        $id = $input['export_master_id'];
        $unit = unit_by_id();
        $country = country_by_id();
        $data = DB::table('mbmcomm.export_master as a')
        ->leftJoin('cm_file as f', 'a.file_id', '=', 'f.id')
        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('currencies as cu', 'b.currency_id', 'cu.id')
        ->leftJoin('mr_buyer_notify_parties as n', 'a.notify_party_id', '=', 'n.id')
        ->leftJoin('country_dc_code as dc', 'a.country_dccode_id', '=', 'dc.id')
        ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
        ->select(
            'a.id as export_master_id',
            // 'a.cm_sales_contract_id',
            'a.invoice_no',
            'a.invoice_date',
            'a.exp_no',
            'a.exp_date',
            'a.garment_description',
            'a.fcr_no',
            'a.voyage',
            'a.bl_no',
            'a.bl_date',
            'a.ship_mode_id',
            'a.mother_vessel as vessel_name',
            'a.port_of_loading',
            'a.vessel_sail',
            'a.country_id',
            'a.shipping_bill_no',
            'a.shipping_bill_date',
            'a.warehouse_address_id',
            'a.feeder_vessel',
            'a.feeder_voyage_no',
            'a.elc_no as lc_contract_no',
            'a.elc_date as contract_issue_date',
            'f.hr_unit as hr_unit_id',
            'a.buyer_id as mr_buyer_b_id',
            'n.address',
            'dc.dc_code',
            'j.port_name as discharge_port',
            DB::raw("COALESCE(cu.currency_English_name,'US DOLLAR') as currency_English_name"),
            DB::raw("COALESCE(cu.currency_symbol,'$') as currency_symbol"),
        )
            ->where('a.id', $id)
            ->first();

        $data->invoice_date = isset($data->invoice_date) ? date('d-M-Y', strtotime($data->invoice_date)) : null;
        $data->contract_issue_date = isset($data->contract_issue_date) ? date('d-M-Y', strtotime($data->contract_issue_date)) : null;
        $data->bl_date = isset($data->bl_date) ? date('d-M-Y', strtotime($data->bl_date)) : null;
        $data->vessel_sail = isset($data->vessel_sail) ? date('d-M-Y', strtotime($data->vessel_sail)) : null;
        //$data->country_id = 384;//99;
        $warehouseName = DB::table('mbmcomm.cm_warehouse_address')->where('id', $data->warehouse_address_id)->pluck('warehouse_address')->first() ?? '';

        $data->ship_name = DB::table('mbmcomm.setup_shipping_mode')->where('id', $data->ship_mode_id)->pluck('shipping_mode_name')->first() ?? '';
        $data->unit_name = $unit[$data->hr_unit_id]['hr_unit_name'] ?? '';
        $data->unit_address = $unit[$data->hr_unit_id]['hr_unit_address'] ?? '';
        $data->country_name = strtolower($country[$data->country_id]->cnt_name) ?? '';
        $data->current_date = date('d-M-Y');
        $data->warehouse_name = $warehouseName != null ? $warehouseName : $data->country_name;
        // dd($data);
        $buyerId = $data->mr_buyer_b_id;
        $export_po = DB::table('mbmcomm.export_child_po_info as a')
        ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
        ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
        ->leftJoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
        ->leftJoin('mr_material_color as m', 'd.clr_id', '=', 'm.clr_id')
        ->select(
            'a.gross_weight',
            'a.carton_qty',
            'a.inv_qty',
            'a.hs_code_id',
            'a.cat_no',
            'a.net_net_weight',
            'a.cbm',
            'a.garment_description',
            'a.fabric_description',
            'a.value as po_value',
            'a.net_weight',
            'a.clr_code',
            'a.unit_price',
            'c.stl_no as material',
            'd.po_no',
            'm.clr_name as pc9',
        )
            ->where('a.export_master_id', $id)
            ->get();

        $exportContainer = DB::table('mbmcomm.export_child_container')
        ->where('export_master_id', $id)
            ->pluck('container_no')
            ->toArray();
        $data->container_no = implode(', ', $exportContainer);

        $getHsCode = DB::table('mbmcomm.garment_hs_code')
        ->select('id', 'hs_code')
        ->orderBy('id', 'asc')
            ->get();
        $export_po = collect($export_po)->map(function ($q, $k) use ($buyerId, $getHsCode) {
            if ($buyerId == 47) {
                $q->po_no = str_replace('-', '/', $q->po_no);
            }
            $q->hs_code = "";
            if ($q->hs_code_id) {
                $hs_codes = collect($getHsCode->whereIn('id', explode(',', $q->hs_code_id)))->pluck('hs_code')->all();
                $q->hs_code = rtrim(implode(', ', $hs_codes), ',');
            }
            $sl = (int)$k + 1;
            $q->sl_word = convert_number_to_words($sl, 'USD');
            $q->qty_word = convert_number_to_words($q->inv_qty, 'USD');
            $q->value_word = convert_number_to_words($q->po_value, 'USD');
            return $q;
        });
        $data->po_no = implode(',', array_column($export_po->toArray(), 'po_no'));
        $data->total_net_weight = round($export_po->sum('net_weight'), 2) ?? 0;
        $data->total_gross_weight = round($export_po->sum('gross_weight'), 2) ?? 0;
        $data->total_po_value = round($export_po->sum('po_value'), 2) ?? 0;
        $data->po_info = $export_po;
        $data->total_inv_qty = $export_po->sum('inv_qty') ?? null;
        $data->total_carton_qty = $export_po->sum('carton_qty') ?? null;
        $data->garment_descriptions = $export_po->where('garment_description', '!=', null)->pluck('garment_description')->unique() ?? null;
        $data->fabric_descriptions = $export_po->where('fabric_description', '!=', null)->pluck('fabric_description')->unique() ?? null;
        $data->po_nos = $export_po->where('po_no', '!=', null)->pluck('po_no')->unique() ?? null;
        $data->clr_names = $export_po->where('clr_code', '!=', null)->pluck('clr_code')->unique() ?? null;
        return $data;
    }
    public function canadaCustomsInvoiceExcel($export_master_id)
    {
        $input['export_master_id'] = $export_master_id;
        $data = $this->getCanadaCustomsInvoiceReport($input);
        $filename = 'Canada_Customs_'.$data->invoice_no.'.xlsx';
        return Excel::download(new CanadaCustomsInvoice($data), $filename);

    }
    public function getCanadaCustomsInvoiceReport($input)
    {

        $id = $input['export_master_id'];
        $unit = unit_by_id();
        $country = country_by_id();
        $data = DB::table('mbmcomm.export_master as a')
        ->leftJoin('cm_file as f', 'a.file_id', '=', 'f.id')
        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('currencies as cu', 'b.currency_id', 'cu.id')
        ->leftJoin('mr_buyer_notify_parties as n', 'a.notify_party_id', '=', 'n.id')
        ->leftJoin('country_dc_code as dc', 'a.country_dccode_id', '=', 'dc.id')
        ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
        ->select(
            'a.id as export_master_id',
            // 'a.cm_sales_contract_id',
            'a.invoice_no',
            'a.invoice_date',
            'a.exp_no',
            'a.exp_date',
            'a.garment_description',
            'a.fcr_no',
            'a.voyage',
            'a.bl_no',
            'a.bl_date',
            'a.ship_mode_id',
            'a.mother_vessel as vessel_name',
            'a.port_of_loading',
            'a.vessel_sail',
            'a.country_id',
            'a.shipping_bill_no',
            'a.shipping_bill_date',
            'a.warehouse_address_id',
            'a.feeder_vessel',
            'a.feeder_voyage_no',
            'a.elc_no as lc_contract_no',
            'a.elc_date as contract_issue_date',
            'f.hr_unit as hr_unit_id',
            'a.buyer_id as mr_buyer_b_id',
            'n.address',
            'dc.dc_code',
            'j.port_name as discharge_port','a.lsa_status',
            DB::raw("COALESCE(cu.currency_English_name,'US DOLLAR') as currency_English_name"),
            DB::raw("COALESCE(cu.currency_symbol,'$') as currency_symbol"),
        )
            ->where('a.id', $id)
            ->first();
        $data->invoice_date = isset($data->invoice_date) ? date('d-M-Y', strtotime($data->invoice_date)) : null;
        $data->contract_issue_date = isset($data->contract_issue_date) ? date('d-M-Y', strtotime($data->contract_issue_date)) : null;
        $data->bl_date = isset($data->bl_date) ? date('d-M-Y', strtotime($data->bl_date)) : null;
        $data->vessel_sail = isset($data->vessel_sail) ? date('d-M-Y', strtotime($data->vessel_sail)) : null;
        //$data->country_id = 384;//99;
        $warehouseName = DB::table('mbmcomm.cm_warehouse_address')->where('id', $data->warehouse_address_id)->pluck('warehouse_address')->first() ?? '';

        $data->ship_name = DB::table('mbmcomm.setup_shipping_mode')->where('id', $data->ship_mode_id)->pluck('shipping_mode_name')->first() ?? '';
        $data->unit_name = $unit[$data->hr_unit_id]['hr_unit_name'] ?? '';
        $data->unit_address = $unit[$data->hr_unit_id]['hr_unit_address'] ?? '';
        $data->country_name = strtolower($country[$data->country_id]->cnt_name) ?? '';
        $data->current_date = date('d-M-Y');
        $data->warehouse_name = $warehouseName != null ? $warehouseName : $data->country_name;
        // dd($data);
        $buyerId = $data->mr_buyer_b_id;
        $export_po = DB::table('mbmcomm.export_child_po_info as a')
        ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
        ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
        ->leftJoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
        ->leftJoin('mr_material_color as m', 'd.clr_id', '=', 'm.clr_id')
        ->select(
            'a.gross_weight',
            'a.carton_qty',
            'a.inv_qty',
            'a.hs_code_id',
            'a.cat_no',
            'a.net_net_weight',
            'a.cbm',
            'a.garment_description',
            'a.fabric_description',
            'a.value as po_value',
            'a.net_weight',
            'a.clr_code',
            'a.unit_price',DB::raw("COALESCE(a.actual_unit_price,d.selling_fob) as actual_unit_price"),
            'c.stl_no as material',
            'd.po_no',
            'm.clr_name as pc9',
        )
            ->where('a.export_master_id', $id)
            ->get();

        $exportContainer = DB::table('mbmcomm.export_child_container')
        ->where('export_master_id', $id)
            ->pluck('container_no')
            ->toArray();
        $data->container_no = implode(', ', $exportContainer);

        $getHsCode = DB::table('mbmcomm.garment_hs_code')
        ->select('id', 'hs_code')
        ->orderBy('id', 'asc')
            ->get();
        $export_po = collect($export_po)->map(function ($q, $k) use ($buyerId, $getHsCode) {
            if ($buyerId == 47) {
                $q->po_no = str_replace('-', '/', $q->po_no);
            }
            $q->hs_code = "";
            if ($q->hs_code_id) {
                $hs_codes = collect($getHsCode->whereIn('id', explode(',', $q->hs_code_id)))->pluck('hs_code')->all();
                $q->hs_code = rtrim(implode(', ', $hs_codes), ',');
            }
            $sl = (int)$k + 1;
            $q->sl_word = convert_number_to_words($sl, 'USD');
            $q->qty_word = convert_number_to_words($q->inv_qty, 'USD');
            $q->value_word = convert_number_to_words($q->po_value, 'USD');
            return $q;
        });
        $data->po_no = implode(',', array_column($export_po->toArray(), 'po_no'));
        $data->total_net_weight = round($export_po->sum('net_weight'), 2) ?? 0;
        $data->total_gross_weight = round($export_po->sum('gross_weight'), 2) ?? 0;
        $data->total_po_value = round($export_po->sum('po_value'), 2) ?? 0;
        $data->po_info = $export_po;
        $data->total_inv_qty = $export_po->sum('inv_qty') ?? null;
        $data->total_carton_qty = $export_po->sum('carton_qty') ?? null;
        $data->garment_descriptions = $export_po->where('garment_description', '!=', null)->pluck('garment_description')->unique() ?? null;
        $data->fabric_descriptions = $export_po->where('fabric_description', '!=', null)->pluck('fabric_description')->unique() ?? null;
        $data->po_nos = $export_po->where('po_no', '!=', null)->pluck('po_no')->unique() ?? null;
        $data->clr_names = $export_po->where('clr_code', '!=', null)->pluck('clr_code')->unique() ?? null;
        return $data;
    }
    public function getchiles_certificate_of_originReport($input){
        $id = $input['export_master_id'];
        $unit = unit_by_id();
        $country = country_by_id();
        $data = DB::table('mbmcomm.export_master as a')
            ->leftJoin('cm_file as b','a.file_id','=','b.id')
            ->leftJoin('mr_buyer_notify_parties as n','a.notify_party_id','=','n.id')
            ->leftJoin('country_dc_code as dc', 'a.country_dccode_id', '=', 'dc.id')
            ->select(
                // 'a.cm_sales_contract_id',
                'a.invoice_no',
                'a.invoice_date',
                'a.exp_no',
                'a.exp_date',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.bl_no',
                'a.bl_date',
                'a.ship_mode_id',
                'a.mother_vessel as vessel_name',
                'a.port_of_loading',
                'a.vessel_sail',
                'a.country_id',
                'a.shipping_bill_no',
                'a.shipping_bill_date',
                'a.elc_no as lc_contract_no',
                'a.elc_date as contract_issue_date',
                'a.feeder_vessel',
                'a.feeder_voyage_no',
                'b.hr_unit as hr_unit_id',
                'n.address',
                'dc.dc_code'
            )
            ->where('a.id', $id)
            ->first();
        $data->ship_name = DB::table('mbmcomm.setup_shipping_mode')->where('id', $data->ship_mode_id)->pluck('shipping_mode_name')->first()??'';
        $data->unit_name = $unit[$data->hr_unit_id]['hr_unit_name']??'';
        $data->unit_address = $unit[$data->hr_unit_id]['hr_unit_address']??'';
        $data->country_name = $country[$data->country_id]->cnt_name??'';
        $data->current_date = date('d-m-Y');
        // dd($data);
        $unitId = $data->hr_unit_id;
        $export_po = DB::table('mbmcomm.export_child_po_info as a')
            ->leftJoin('mr_order_entry as b','a.mr_order_entry_order_id','=','b.order_id')
            ->leftJoin('mr_style as c','b.mr_style_stl_id','=','c.stl_id')
            ->leftJoin('mr_purchase_order as d','a.mr_purchase_order_id','=','d.po_id')
            ->leftJoin('mr_material_color as e','d.clr_id','=','e.clr_id')

            ->select(
                'a.gross_weight',
                'a.carton_qty',
                'a.inv_qty',
                'a.hs_code_id',
                'a.cat_no',
                'a.net_net_weight',
                'a.cbm',
                'a.garment_description',
                'a.value as po_value',
                'c.stl_no as material',
                'd.po_no',
                'e.clr_name'
                )
            ->where('a.export_master_id',$id)
            ->get();

        $getHsCode = DB::table('mbmcomm.garment_hs_code')
            ->select('id', 'hs_code')
            ->orderBy('id', 'asc')
            ->get();
        $export_po = collect($export_po)->map(function($q, $k)use($unitId){
            if($unitId == 47){
                $q->po_no = str_replace('-', '/', $q->po_no);
            }
            $q->hs_code = "";
            if ($q->hs_code_id) {
                $hs_codes = collect(DB::table('mbmcomm.garment_hs_code')->whereIn('id', explode(',', $q->hs_code_id))->get())->pluck('hs_code')->all();
                $q->hs_code = rtrim(implode(', ', $hs_codes), ',');
            }
            $sl = (int)$k+1;
            $q->sl_word = convert_number_to_words($sl,'USD');
            $q->qty_word = convert_number_to_words($q->inv_qty,'USD');
            return $q;
        });
        $data->po_no = implode(',', array_column($export_po->toArray(), 'po_no'));
        $data->po_info = $export_po;
        $data->total_gross_weight = $export_po->sum('gross_weight')??null;
        $data->total_inv_qty = $export_po->sum('inv_qty')??null;
        $data->total_carton_qty = $export_po->sum('carton_qty')??null;
        $data->garment_descriptions = $export_po->where('garment_description', '!=', null)->pluck('garment_description')->unique()??null;
        $data->po_nos = $export_po->where('po_no', '!=', null)->pluck('po_no')->unique()??null;
        $data->clr_names = $export_po->where('clr_name', '!=', null)->pluck('clr_name')->unique()??null;
        $hs_codes=[];
        foreach($export_po as $exp_po){
            $hs_c = explode(',',$exp_po->hs_code);
            foreach($hs_c as $hs_code){
                $hs_codes[] = $hs_code;
            }
        }
        $data->hs_codes = array_unique($hs_codes)??null;
        return $data;
    }

    public function manufacturers_decleration($input)
    {
        $id = $input['export_master_id'];
        $data = DB::table('mbmcomm.export_master as a')
            ->leftJoin('cm_file as f','a.file_id','=','f.id')
            ->leftJoin('cm_sales_contract as b','a.cm_sales_contract_id','=','b.id')
            ->leftJoin('mr_buyer as g', 'a.buyer_id', '=', 'g.b_id')
            ->leftJoin('hr_unit as c', 'f.hr_unit', '=', 'c.hr_unit_id')
            ->select(
                'a.cm_sales_contract_id',
                'a.invoice_no',
                DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no',
                'a.exp_date',
                'a.port_of_loading',
                'a.country_id',
                'a.total_invoice_qty',
                'a.elc_no as lc_contract_no',
                'a.elc_date as contract_issue_date',
                'c.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'a.buyer_id as mr_buyer_b_id',
                'g.b_name',
            )
            ->where('a.id', $id)
            ->first();
        $export_po = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
            ->leftJoin('mr_material_color as m','d.clr_id','=','m.clr_id')
            ->select(
                'a.id', 'a.mr_purchase_order_id as po_id', 'd.po_no', 'b.order_code', 'c.stl_no',
                'a.inv_qty', 'a.unit_price', 'a.cbm', 'a.gross_weight', 'a.net_weight','a.net_net_weight',
                'a.carton_qty', 'a.value', 'd.carton_size', 'a.hs_code_id','a.fabric_description','a.garment_description','m.clr_name as pc9'
            )
            ->where('a.export_master_id', $id)
            ->get();
        $po_garment_description = collect($export_po)
            ->pluck('garment_description')
            ->unique()
            ->filter()
            ->all();
        $po_fabric_description = collect($export_po)
            ->pluck('fabric_description')
            ->unique()
            ->filter()
            ->all();
        $data->po_garment_description = $po_garment_description;
        $data->po_fabric_description = $po_fabric_description;
        $data->total_ctn_qty = collect($export_po)->sum('carton_qty');
        $data->current_date = date('d-m-Y');
        $data->export_po = $export_po;
        return $data;
    }

    public function ldc($input)
    {
        $id = $input['export_master_id'];
        $data = DB::table('mbmcomm.export_master as a')
        ->leftJoin('cm_file as f','a.file_id','=','f.id')
        ->leftJoin('cm_sales_contract as b','a.cm_sales_contract_id','=','b.id')
        ->leftJoin('mr_buyer as g', 'a.buyer_id', '=', 'g.b_id')
        ->leftJoin('hr_unit as c', 'f.hr_unit', '=', 'c.hr_unit_id')
            ->select(
                'a.cm_sales_contract_id',
                'a.invoice_no',
                DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no',
                'a.exp_date',
                'a.port_of_loading',
                'a.country_id',
                'a.total_invoice_qty',
                'a.elc_no as lc_contract_no',
                'a.elc_date as contract_issue_date',
                'c.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'a.buyer_id as mr_buyer_b_id',
                'g.b_name',
            )
            ->where('a.id', $id)
            ->first();
        $export_po = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
            ->leftJoin('mr_material_color as m','d.clr_id','=','m.clr_id')
            ->select(
                'a.id', 'a.mr_purchase_order_id as po_id', 'd.po_no', 'b.order_code', 'c.stl_no',
                'a.inv_qty', 'a.unit_price', 'a.cbm', 'a.gross_weight', 'a.net_weight','a.net_net_weight',
                'a.carton_qty', 'a.value', 'd.carton_size', 'a.hs_code_id','a.fabric_description','a.garment_description','m.clr_name as pc9'
            )
            ->where('a.export_master_id', $id)
            ->get();
        $po_garment_description = collect($export_po)
            ->pluck('garment_description')
            ->unique()
            ->filter()
            ->all();
        $po_fabric_description = collect($export_po)
            ->pluck('fabric_description')
            ->unique()
            ->filter()
            ->all();
        $data->po_garment_description = $po_garment_description;
        $data->po_fabric_description = $po_fabric_description;
        $data->total_ctn_qty = collect($export_po)->sum('carton_qty');
        $data->current_date = date('d-m-Y');
        $data->export_po = $export_po;
        return $data;
    }

    public function dad_transaction_report($input)
    {
        // dd($input);
        $from_date = $to_date = '';
        if(isset($input['from_date']) && !empty($input['from_date']))
        {
            $from_date = $input['from_date'];
        }
        if(isset($input['to_date']) && !empty($input['to_date']))
        {
            $to_date = $input['to_date'];
        }
        $dad_data = DB::table('mbmcomm.cm_dad as d')
        ->select('d.id','f.file_no','b.bank_name',DB::raw("DATE_FORMAT(d.transaction_date,'%d-%b-%Y') as transaction_date"),'particular','amount')
        ->leftJoin('cm_file as f','d.file_id','=','f.id')
        ->leftJoin('bank as b','d.bank_id','=','b.id')
        ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
            $q->where('f.hr_unit',$input['unit']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->where('d.bank_id',$input['bank']);
        })
        ->when(!empty($from_date) && !empty($to_date),function($q) use ($from_date,$to_date){
            $q->whereBetween('d.transaction_date',[$from_date,$to_date]);
        })
        ->orderBy('d.transaction_date','asc')
        ->orderBy('d.id','asc')
        ->get();

        $dad_previous_balance = DB::table('mbmcomm.cm_dad as d')
        ->select('f.file_no','b.bank_name','transaction_date','particular','amount')
        ->leftJoin('cm_file as f','d.file_id','=','f.id')
        ->leftJoin('bank as b','d.bank_id','=','b.id')
        ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
            $q->where('f.hr_unit',$input['unit']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->where('d.bank_id',$input['bank']);
        })
        ->when(!empty($from_date),function($q) use ($from_date){
            $q->where('d.transaction_date','<',$from_date);
        })
        ->sum('amount');


        $data['unit'] = isset($input['unit']) && !empty($input['unit']) ? DB::table('hr_unit')->where('hr_unit_id',$input['unit'])->value('hr_unit_name') : '';
        $data['bank'] = isset($input['bank']) && !empty($input['bank']) ? DB::table('bank')->where('id',$input['bank'])->value('bank_name') : '';
        $transactions = collect($dad_data)->groupBy('transaction_date');
        $previous_balance = !empty($from_date) ? number_format($dad_previous_balance,2,'.','') : 0;
        $data['previous_balance'] = !empty($from_date) ? number_format($dad_previous_balance,2,'.','') : 0;
        $data['current_balance'] = $data['previous_balance'];
        $data['total_deposit'] = 0;
        $data['total_withdrawl'] = 0;
        $data['transactions'] = [];
        foreach ($transactions as $key => $value) {
            $data['transactions'][$key]['items'] = $value;
            $previous_balance = $previous_balance + collect($value)->sum('amount');
            $data['transactions'][$key]['balance'] = $previous_balance;
            $data['total_deposit'] += collect($value)->where('amount','>',0)->sum('amount');
            $data['total_withdrawl'] -= collect($value)->where('amount','<',0)->sum('amount');
            $data['current_balance'] = $previous_balance;
        }
        if($from_date && $to_date)
        {
            $data['date'] = date('d-M-Y',strtotime($from_date)).' To '.date('d-M-Y',strtotime($to_date));
        }else{
            $data['date'] = '';
        }
        $data['run_time'] = date('l, F d-Y').' at '.date('h:i A');
        return $data;
    }

    public function fcy_transaction_report($input)
    {
        // dd($input);
        $from_date = $to_date = '';
        if(isset($input['from_date']) && !empty($input['from_date']))
        {
            $from_date = $input['from_date'];
        }
        if(isset($input['to_date']) && !empty($input['to_date']))
        {
            $to_date = $input['to_date'];
        }
        $dad_data = DB::table('mbmcomm.cm_dad as d')
        ->select('d.id','f.file_no','b.bank_name',DB::raw("DATE_FORMAT(d.transaction_date,'%d-%b-%Y') as transaction_date"),'d.particular',DB::raw("REPLACE(d.amount,'-','') as amount"))
        ->leftJoin('cm_file as f','d.file_id','=','f.id')
        ->leftJoin('bank as b','d.bank_id','=','b.id')
        ->where('d.particular','like','%FCY%')
        ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
            $q->where('f.hr_unit',$input['unit']);
        })
        ->when(isset($input['bank']) && !empty($input['bank']),function($q) use ($input){
            $q->where('d.bank_id',$input['bank']);
        })
        ->when(!empty($from_date) && !empty($to_date),function($q) use ($from_date,$to_date){
            $q->whereBetween('d.transaction_date',[$from_date,$to_date]);
        })
        ->orderBy('d.transaction_date','asc')
        ->orderBy('d.id','asc')
        ->get();


        $data['unit'] = isset($input['unit']) && !empty($input['unit']) ? DB::table('hr_unit')->where('hr_unit_id',$input['unit'])->value('hr_unit_name') : '';
        $data['bank'] = isset($input['bank']) && !empty($input['bank']) ? DB::table('bank')->where('id',$input['bank'])->value('bank_name') : '';
        $transactions = collect($dad_data)->groupBy('transaction_date');
        $data['total_amount'] = 0;
        $data['transactions'] = [];
        foreach ($transactions as $key => $value) {
            $data['transactions'][$key]['items'] = $value;
            $data['transactions'][$key]['balance'] = collect($value)->sum('amount');
            $data['total_amount'] += collect($value)->sum('amount');
        }
        if($from_date && $to_date)
        {
            $data['date'] = date('d-M-Y',strtotime($from_date)).' To '.date('d-M-Y',strtotime($to_date));
        }else{
            $data['date'] = '';
        }
        $data['run_time'] = date('l, F d Y').' at '.date('h:i A');
        return $data;
    }

    public function getBtbCertificateReport($input)
    {
        $data['sales_contract'] = DB::table('cm_sales_contract as a')
        ->leftJoin('currencies as b', 'a.currency_id', 'b.id')
            ->leftJoin('bank_branch as c', 'a.lc_bank_branch_id', '=', 'c.id')
            ->leftJoin('bank as d', 'a.lc_open_bank_id', '=', 'd.id')
            ->leftJoin('mr_buyer as e', 'a.mr_buyer_b_id', '=', 'e.b_id')
            ->where('a.file_no_id', $input['file_no'])
            ->select('a.*', 'b.currency_name', 'b.currency_symbol', 'c.address as bank_address', 'd.bank_name', 'd.short_code', 'e.b_shortname')
            ->get();
        $sales_contract_amend = DB::table('cm_sales_contract_amend')->whereIn('cm_sales_contract_id', $data['sales_contract']->pluck('id'))->where('lock_status', 1)->get();
        $sales_contract_amend = $sales_contract_amend->groupBy('cm_sales_contract_id');

        $data['sales_contract'] = collect($data['sales_contract'])->map(function ($q) use ($sales_contract_amend) {
            $q->contract_value = isset($sales_contract_amend[$q->id]) 
                                    ? ($sales_contract_amend[$q->id]->last()->lsa_value > 0 
                                        ? $sales_contract_amend[$q->id]->last()->lsa_value 
                                        : $sales_contract_amend[$q->id]->last()->contract_value) 
                                    : null;

            return $q;
        });

        $data['file'] = DB::table('cm_file')->where('id', $input['file_no'])->first();
        $data['unit'] = unit_by_id()[$data['sales_contract']->first()->hr_unit_id ?? null] ?? null;

        $btb = DB::table('mbmcomm.btb_master as a')
        ->leftJoin('mr_supplier as b', 'a.mr_supplier_id', '=', 'b.sup_id')
        ->leftJoin('currencies as c', 'a.lc_currency', '=', 'c.id')
            ->select('a.*', 'b.sup_name', DB::raw("CASE WHEN a.mr_cat_id = '2,3' THEN 'ACCESSORIES'
        WHEN a.mr_cat_id = '1' THEN 'FABRIC'
        WHEN a.mr_cat_id = '2' THEN 'ACCESSORIES'
        WHEN a.mr_cat_id = '3' THEN 'ACCESSORIES'
        WHEN a.mr_cat_id = '4' THEN 'MACHINE'
        WHEN a.mr_cat_id = '5' THEN 'CHEMICAL'
        ELSE 'FABRIC & ACCESSORIES' END AS btb_item_name"), 'c.currency_name as lc_currency', 'c.currency_symbol')
            ->whereIn('a.id', $input['btb_id'])
            ->get();
        $btb_child = DB::table('mbmcomm.btb_child')->whereIn('btb_master_id', $btb->pluck('id'))->get();
        collect($btb)->map(function ($q) use ($btb_child) {
            $ammend = $btb_child->where('btb_master_id', $q->id);
            $ammend_last = $ammend->last();
            $q->previous_value = 'NA';
            if ($ammend_last && $ammend->count() != 1) {
                if ($ammend_last->amend_reason == 'Decrease') {
                    $q->previous_value = (((float)$q->total_amend_amount) ?? 0) + (((float)$ammend_last->amount) ?? 0);
                    $q->previous_value = number_format($q->previous_value, 2, '.', '');
                } else {
                    $q->previous_value = (((float)$q->total_amend_amount) ?? 0) - (((float)$ammend_last->amount) ?? 0);
                    $q->previous_value = number_format($q->previous_value, 2, '.', '');
                }
            }
            return $q;
        });
        $data['btb'] = $btb;

        return $data;
    }

    private function _getMainUDForwardingReport($input)
    {
        $data['sales_contract'] = DB::table('cm_sales_contract as a')
            ->leftJoin('currencies as b', 'a.currency_id', '=', 'b.id')
            ->leftJoin('bank_branch as c', 'a.lc_bank_branch_id', '=', 'c.id')
            ->leftJoin('bank as d', 'a.lc_open_bank_id', '=', 'd.id')
            ->leftJoin('mr_buyer as e', 'a.mr_buyer_b_id', '=', 'e.b_id')
            ->leftJoin(DB::raw('(SELECT file_id,
                                SUM(total_invoice_qty) AS total_invoice_sum,
                                GROUP_CONCAT(DISTINCT item ORDER BY item ASC SEPARATOR ", ") AS unique_items
                                FROM mbmcomm.export_master
                                GROUP BY file_id) AS em'),
                        'a.file_no_id', '=', 'em.file_id')
            ->where('a.file_no_id', $input['file_no'])
            ->select(
                'a.*',
                'b.currency_name',
                'b.currency_symbol',
                'c.address as bank_address',
                'd.bank_name',
                'd.short_code',
                'e.b_shortname',
                'e.b_country',
                'em.total_invoice_sum',
                'em.unique_items'
            )
            ->get();

        // dd($data['sales_contract']);
        $sales_contract_amend = DB::table('cm_sales_contract_amend')->whereIn('cm_sales_contract_id', $data['sales_contract']->pluck('id'))->where('lock_status', 1)->get();
        $sales_contract_amend = $sales_contract_amend->groupBy('cm_sales_contract_id');

        $data['sales_contract'] = collect($data['sales_contract'])->map(function ($q) use ($sales_contract_amend) {
            $q->contract_value = isset($sales_contract_amend[$q->id]) 
                                    ? ($sales_contract_amend[$q->id]->last()->lsa_value > 0 
                                        ? $sales_contract_amend[$q->id]->last()->lsa_value 
                                        : $sales_contract_amend[$q->id]->last()->contract_value) 
                                    : null;

            return $q;
        });

        $data['file'] = DB::table('cm_file')->where('id', $input['file_no'])->first();
        $data['unit'] = unit_by_id()[$data['sales_contract']->first()->hr_unit_id ?? null] ?? null;

        $btb = DB::table('mbmcomm.btb_master as a')
        ->leftJoin('mr_supplier as b', 'a.mr_supplier_id', '=', 'b.sup_id')
        ->leftJoin('currencies as c', 'a.lc_currency', '=', 'c.id')
            ->select('a.*', 'b.sup_name', DB::raw("CASE WHEN a.mr_cat_id = '2,3' THEN 'ACCESSORIES'
        WHEN a.mr_cat_id = '1' THEN 'FABRIC'
        WHEN a.mr_cat_id = '2' THEN 'ACCESSORIES'
        WHEN a.mr_cat_id = '3' THEN 'ACCESSORIES'
        WHEN a.mr_cat_id = '4' THEN 'MACHINE'
        WHEN a.mr_cat_id = '5' THEN 'CHEMICAL'
        ELSE 'FABRIC & ACCESSORIES' END AS btb_item_name"), 'c.currency_name as lc_currency', 'c.currency_symbol')
            ->whereIn('a.id', $input['btb_id'])
            ->get();
        $btb_child = DB::table('mbmcomm.btb_child')->whereIn('btb_master_id', $btb->pluck('id'))->get();
        collect($btb)->map(function ($q) use ($btb_child) {
            $ammend = $btb_child->where('btb_master_id', $q->id);
            $ammend_last = $ammend->last();
            $q->previous_value = 'NA';
            if ($ammend_last && $ammend->count() != 1) {
                if ($ammend_last->amend_reason == 'Decrease') {
                    $q->previous_value = (((float)$q->total_amend_amount) ?? 0) + (((float)$ammend_last->amount) ?? 0);
                    $q->previous_value = number_format($q->previous_value, 2, '.', '');
                } else {
                    $q->previous_value = (((float)$q->total_amend_amount) ?? 0) - (((float)$ammend_last->amount) ?? 0);
                    $q->previous_value = number_format($q->previous_value, 2, '.', '');
                }
            }
            return $q;
        });
        $data['btb'] = $btb;

        return $data;
    }

    private function _getUdAmendmentCertificate($input)
    {
        if ($input['ud_report_type'] == 'custom_amend') {

            // $btbIds = $input['btb_id'];

            // $btbs = DB::table('mbmcomm.btb_master as a')
            //     ->leftJoin('mr_supplier as b', 'a.mr_supplier_id', '=', 'b.sup_id')
            //     ->leftJoin('currencies as c', 'a.lc_currency', '=', 'c.id')
            //         ->select('a.*', 'b.sup_name', DB::raw("CASE WHEN a.mr_cat_id = '2,3' THEN 'ACCESSORIES'
            //     WHEN a.mr_cat_id = '1' THEN 'FABRIC'
            //     WHEN a.mr_cat_id = '2' THEN 'ACCESSORIES'
            //     WHEN a.mr_cat_id = '3' THEN 'ACCESSORIES'
            //     WHEN a.mr_cat_id = '4' THEN 'MACHINE'
            //     WHEN a.mr_cat_id = '5' THEN 'CHEMICAL'
            //     ELSE 'FABRIC & ACCESSORIES' END AS btb_item_name"), 'c.currency_name as lc_currency', 'c.currency_symbol')
            //         ->whereIn('a.id', $btbIds)
            //         ->get();
            // $btb_child = DB::table('mbmcomm.btb_child')->whereIn('btb_master_id', $btbs->pluck('id'))->get();
            // collect($btbs)->map(function ($q) use ($btb_child) {
            //     $ammend = $btb_child->where('btb_master_id', $q->id);
            //     $ammend_last = $ammend->last();
            //     $q->previous_value = 'NA';
            //     if ($ammend_last && $ammend->count() != 1) {
            //         if ($ammend_last->amend_reason == 'Decrease') {
            //             $q->previous_value = (((float)$q->total_amend_amount) ?? 0) + (((float)$ammend_last->amount) ?? 0);
            //             $q->previous_value = number_format($q->previous_value, 2, '.', '');
            //         } else {
            //             $q->previous_value = (((float)$q->total_amend_amount) ?? 0) - (((float)$ammend_last->amount) ?? 0);
            //             $q->previous_value = number_format($q->previous_value, 2, '.', '');
            //         }
            //     }
            //     return $q;
            // });

            // $btbs = collect($input['btb'])->map(function ($btb) {
            //     return json_decode($btb, true);
            // });

            // $btbInfoInString = '';
            // $currencySymbol = ($btbs[0]['lc_currency'] == 'USD' ? 'US$' : $btbs[0]['lc_currency']);
            // $btbs->map(function ($btb) use (&$btbInfoInString) {
            //     $btbInfoInString .= 'L/C#' . $btb['lc_number'] . ' Dt.' . $btb['lc_date'] . ' value ' . ($btb['lc_currency'] == 'USD' ? 'US$' : $btb['lc_currency']) . number_format($btb['total_amend_amount'], 2, '.', ',') . ' covering ' . ((int)$btb['mr_cat_id'] == 1 ? 'Fabric' : 'Accessories') . ' favouring ' . $btb['sup_name'] . ', ';

            //     return $btb;
            // });

            // $btbIds = null_clean_array($btbs->pluck('id')->unique()->toArray());

            $btbIds = $input['btb_id'];

            $btbs = DB::table('mbmcomm.btb_master as a')
                ->leftJoin('mr_supplier as b', 'a.mr_supplier_id', '=', 'b.sup_id')
                ->leftJoin('currencies as c', 'a.lc_currency', '=', 'c.id')
                ->select(
                    'a.*',
                    'b.sup_name',
                    DB::raw("
                        CASE
                            WHEN FIND_IN_SET('2', a.mr_cat_id) OR FIND_IN_SET('3', a.mr_cat_id) THEN 'ACCESSORIES'
                            WHEN a.mr_cat_id = '1' THEN 'FABRIC'
                            WHEN a.mr_cat_id = '4' THEN 'MACHINE'
                            WHEN a.mr_cat_id = '5' THEN 'CHEMICAL'
                            ELSE 'FABRIC & ACCESSORIES'
                        END AS btb_item_name
                    "),
                    'c.currency_name as lc_currency',
                    'c.currency_symbol'
                )
                ->whereIn('a.id', $btbIds)
                ->get();

            $btb_child = DB::table('mbmcomm.btb_child')
                ->whereIn('btb_master_id', $btbs->pluck('id'))
                ->get()
                ->groupBy('btb_master_id');

            $btbs->each(function ($btb) use ($btb_child) {
                $ammend = $btb_child->get($btb->id, collect());
                $ammend_last = $ammend->last();

                $btb->previous_value = 'NA';

                if ($ammend_last && $ammend->count() > 1) {
                    $adjustment = (float) optional($ammend_last)->amount ?? 0;
                    $total = (float) optional($btb)->total_amend_amount ?? 0;

                    $btb->previous_value = number_format(
                        $ammend_last->amend_reason === 'Decrease' ? ($total + $adjustment) : ($total - $adjustment),
                        2, '.', ''
                    );
                }
            });

            $currencySymbol = $btbs->isNotEmpty() ? ($btbs[0]->lc_currency == 'USD' ? 'US$' : $btbs[0]->lc_currency) : '';

            $btbInfoInString = $btbs->map(function ($btb) {
                return "BBK NO. #{$btb->bbk_reference_no} Dt.{$btb->lc_date} value " .
                    ($btb->lc_currency == 'USD' ? 'US$' : $btb->lc_currency) .
                    number_format($btb->total_amend_amount, 2, '.', ',') .
                    " covering " . ((int) $btb->mr_cat_id === 1 ? 'Fabric' : 'Accessories') .
                    " favouring {$btb->sup_name}";
            })->implode(', ');



            $salesContract = DB::table("mbmcomm.btb_child_pi as bcp")
                ->select(
                    DB::raw("CASE WHEN csc.ref_contract_no IS NOT NULL THEN csc.ref_contract_no ELSE csc.lc_contract_no END as lc_contract_no"),
                    // 'csc.lc_contract_no',
                    // DB::raw('DATE_FORMAT(csc.contract_issue_date,"%d-%m-%Y") as contract_date'),
                    // DB::raw('DATE_FORMAT(csc.contract_issue_date,"%y") as contract_yr'),
                    DB::raw("
                        DATE_FORMAT(
                            CASE 
                                WHEN csc.apparel_issue_date IS NOT NULL THEN csc.apparel_issue_date 
                                ELSE csc.contract_issue_date 
                            END,
                            '%d-%m-%Y'
                        ) AS contract_date
                    "),
                    DB::raw("
                        DATE_FORMAT(
                            CASE 
                                WHEN csc.apparel_issue_date IS NOT NULL THEN csc.apparel_issue_date 
                                ELSE csc.contract_issue_date 
                            END,
                            '%y'
                        ) AS contract_yr
                    "),
                    DB::raw("CASE WHEN sca.lsa_value > 0 THEN sca.lsa_value ELSE sca.contract_value END as contract_value"),
                    // 'sca.contract_value',
                    'b.b_name',
                    'b.b_shortname',
                    DB::raw("CASE WHEN b.b_country IS NULL THEN c.cnt_name ELSE b.b_country END as b_country"),
                    'f.file_no',
                    'bn.short_code',
                    DB::raw("CASE WHEN f.hr_unit = 1 THEN 'MBM' WHEN f.hr_unit = 2 THEN 'CEIL' WHEN f.hr_unit = 3 THEN 'AQL' END as unit")
                    )
                ->distinct()
                ->leftJoin('cm_pi_master as cpm', 'bcp.cm_pi_master_id', 'cpm.id')
                ->leftJoin('cm_sales_contract as csc', 'csc.id', 'cpm.contract_id')
                ->leftJoin('bank as bn', 'bn.id', 'csc.lc_open_bank_id')
                ->leftJoin('cm_file as f', 'f.id', 'csc.file_no_id')
                ->leftJoin('mr_buyer as b', 'csc.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_country as c', 'c.cnt_id', 'b.cnt_id')
                ->leftJoin('cm_sales_contract_amend as sca', function ($join) {
                    $join->on('csc.id', '=', 'sca.cm_sales_contract_id')
                        ->where('sca.lock_status', 1);
                })
                ->whereIn('sca.amend_no', function($query) {
                    $query->select(DB::raw('MAX(amend_no)'))
                        ->from('cm_sales_contract_amend')
                        ->whereColumn('cm_sales_contract_id', 'csc.id')
                        ->where('lock_status', 1)
                        ->groupBy('cm_sales_contract_id');
                })
                ->whereIn('bcp.btb_master_id', $btbIds)
                ->orderBy('sca.amend_no', 'desc')
                ->orderBy('csc.contract_issue_date','asc')
                ->get()->map(function ($contract) {
                    $contract->string = 'Contract no. ' . $contract->lc_contract_no . ' dated:' . $contract->contract_date;

                    return $contract;
                });



            // dd($btbIds);

            return [
                'btbs' => $btbs,
                'file' => [
                    'unit' => [
                        'hr_unit_short_name' => $salesContract[0]->unit,
                    ]
                ],
                'btb_info_in_string' => rtrim($btbInfoInString, ', '),
                'currency_symbol' => $currencySymbol,
                'sales_contracts' => $salesContract,
                'total_sales_contract_value' => $salesContract->sum('contract_value'),
                'sales_contracts_in_string' => implode(', ', $salesContract->pluck('string')->toArray())
            ];

            // dd($btbs, $salesContract);

            // $scIds = $salesContract->toArray();

            // $file_previous_all_sales_contracts = collect(DB::table('cm_sales_contract as sc')
            //     ->leftJoin('mr_buyer as b', 'sc.mr_buyer_b_id', 'b.b_id')
            //     ->leftJoin('cm_sales_contract_amend as sca', function ($join) {
            //         $join->on('sc.id', '=', 'sca.cm_sales_contract_id')
            //             ->where('sca.lock_status', 1);
            //     })
            //     ->select(
            //         'sc.id',
            //         'sc.lc_contract_no',
            //         DB::raw('DATE_FORMAT(sc.contract_issue_date,"%d-%b-%Y") as contract_date'),
            //         DB::raw('DATE_FORMAT(sc.lsd,"%d-%b-%Y") as lsd'),
            //         DB::raw('DATE_FORMAT(sc.close_date,"%d-%b-%Y") as expiry_date'),
            //         'b.b_name',
            //         'b.b_shortname',
            //         'sc.mr_buyer_b_id',
            //         'sc.lc_contract_type',
            //         'sca.amend_no',
            //         DB::raw("
            //             CASE
            //                 WHEN sca.lsa_value IS NOT NULL AND sca.lsa_value != 0 THEN sca.lsa_value
            //                 ELSE sca.contract_value
            //             END as contract_value
            //         ")
            //     )
            //     ->where([['sc.file_no_id', $sales_contract->file_no_id]])
            //     ->whereIn('sc.id', $scIds)
            //     ->whereIn('sca.amend_no', function($query) {
            //         $query->select(DB::raw('MAX(amend_no)'))
            //             ->from('cm_sales_contract_amend')
            //             ->whereColumn('cm_sales_contract_id', 'sc.id')
            //             ->where('lock_status', 1)
            //             ->groupBy('cm_sales_contract_id');
            //     })
            //     ->orderBy('sca.amend_no', 'desc')
            //     ->orderBy('sc.contract_issue_date','asc')
            //     ->get();
        }
        if ($input['ud_report_type'] == 'erp_amend') {
            $udMaster = UdMaster::find($input['ud_id']);

            // $udMaster->load('file.unit', 'file.bank', 'btbMasters', 'salesContracts.latest_amend', 'buyer.country', 'amends.amendPi', 'amend_pi');
            $udMaster->load([
                'file.unit',
                'file.bank',
                'btbMasters' => function ($query) use ($input) {
                    $query->whereIn('mbmcomm.btb_master.id', function ($subQuery) use ($input) {
                        $subQuery->select('mbmcomm.ud_amend_pi.btb_master_id')
                            ->from('mbmcomm.ud_amend_pi')
                            ->where('mbmcomm.ud_amend_pi.ud_master_id', $input['ud_id'])
                            ->where('mbmcomm.ud_amend_pi.ud_amend_id', $input['ud_amendment_id']);
                    });
                },
                'salesContracts.latest_lock_amend' => function ($query) use ($input) {
                    $query->whereIn('cm_sales_contract_amend.cm_sales_contract_id', function ($subQuery) use ($input) {
                        $subQuery->select('mbmcomm.ud_amend_pi.sales_contract_id')
                            ->from('mbmcomm.ud_amend_pi')
                            ->where('mbmcomm.ud_amend_pi.ud_master_id', $input['ud_id'])
                            ->where('mbmcomm.ud_amend_pi.ud_amend_id', $input['ud_amendment_id']);
                    });
                },
                'buyer.country',
                'amends' => function ($query) use ($input) {
                    $query->where('mbmcomm.ud_amend.id', $input['ud_amendment_id']);
                },
                'amends.amendPi' => function ($query) use ($input) {
                    $query->where('mbmcomm.ud_amend_pi.ud_master_id', $input['ud_id'])
                        ->where('mbmcomm.ud_amend_pi.ud_amend_id', $input['ud_amendment_id']);
                },
                'amend_pi' => function ($query) use ($input) {
                    $query->where('mbmcomm.ud_amend_pi.ud_master_id', $input['ud_id'])
                        ->where('mbmcomm.ud_amend_pi.ud_amend_id', $input['ud_amendment_id']);
                }
            ]);

            $udMaster->salesContracts->map(function($salesContract) {
                $lastAmend = $salesContract->latest_lock_amend;
                // dd(!is_null($lastAmend->lsa_value) && (float)$lastAmend->lsa_value > 0, $lastAmend->lsa_value, $lastAmend->contract_value);

                if (!is_null($lastAmend->lsa_value) && (float)$lastAmend->lsa_value > 0) {
                    $salesContract->latest_lock_amend->actual_contract_value = $salesContract->latest_lock_amend->contract_value;
                    $salesContract->latest_lock_amend->contract_value = $lastAmend->lsa_value;
                }

                if ($salesContract->mr_buyer_b_id == MrBuyer::JCP) {
                    $salesContract->latest_lock_amend->contract_value *= 0.06;
                }

                return $salesContract;
            });


            $udMaster->buyer_shortname = $udMaster->buyer ? $udMaster->buyer->b_shortname : null;

            $udMaster->currency = '';
            $firstBtb = $udMaster->btbMasters->first();
            if ($firstBtb && $firstBtb->currency()) {
                $udMaster->currency = $firstBtb->currency->currency_name == 'USD' ? 'US' : '';
                $udMaster->currency .= $firstBtb->currency->currency_symbol;
            }

            $udMaster->sales_contract_value = $udMaster->salesContracts->sum(function ($item) {
                return $item->latest_lock_amend->contract_value;
            });

            $udMaster->btb_info_in_string = $udMaster->btbMasters
                ->map(function ($btb) use ($udMaster) {
                    
                    // dd($btb->lc_number, $btb->lc_date, $btb->total_amend_amount);
                    $string = "BBK NO. #" . $btb->bbk_reference_no . " Dt." . $btb->lc_date . " value " . $udMaster->currency. number_format($btb->total_amend_amount, 2, '.', ',') . " covering ";
                    $string .= $btb->mr_cat_id == 1 ? 'Fabric' : 'Accessories' . ' favouring ';
                    $string .= ' favouring ' .  $btb->supplier->sup_name;

                    return htmlspecialchars(str_replace(' favouring  favouring ', ' favouring ', $string));
                })
                ->implode(', ');;

            $udMaster->lc_info_in_string = $udMaster->salesContracts
                ->map(function ($contract) {
                    return "$contract->lc_contract_no dated: $contract->lc_date";
                })
                ->implode(', ');

            return $udMaster;
        }

    }

    public function getShippingGuaranteeSubmissionReport($input)
    {
        $btb_ids=[];
        foreach($input['btb'] as $btb){
            $btb_ids[]=json_decode($btb)->id;
        }
        $data['import_master']=DB::table('mbmcomm.import_master as a')
        ->leftJoin('mbmcomm.btb_master as b', 'a.btb_master_id', 'b.id')
        ->leftJoin('currencies as c', 'a.pkg_currency_id', 'c.id')
        ->leftJoin('mr_supplier as d','b.mr_supplier_id','d.sup_id')
        ->whereIn('a.btb_master_id', $btb_ids)
        ->select('a.*', 'b.lc_number', 'b.bank_branch_id', 'b.bank_id', 'c.currency_name','c.currency_symbol', 'd.sup_name')
        ->get();

        $data['file']= DB::table('cm_file')->where('id',$input['file_no'])->first();
        $data['bank'] = DB::table('bank')->where('id',$data['import_master']->first()->bank_id)->first();
        $data['bank_branch'] = DB::table('bank_branch')->where('id',$data['import_master']->first()->bank_branch_id)->first();
        $data['total_import_data']=$data['import_master']->count();
        $data['total_import_data_in_word']=convert_number_to_words($data['total_import_data'] , 'USD');


        $data['unit']=unit_by_id()[$data['file']->hr_unit??null]??null;

        return $data;
    }

    public function supplier_list($type,Request $request)
    {
        if($type == 'oracle')
        {
            $suppliers = oracle_db()->table("comp_lb")->select('id','name','cod')->where(function($q) use ($request){
                $q->where('name','LIKE',"%{$request->search_text}%")
                ->orWhere('cod','LIKE',"%{$request->search_text}%");
            })->distinct()->orderBy('cod','asc')->get();
        }
        return response()->json($suppliers);
    }

    public function file_list($type,Request $request)
    {
        if($type == 'ioracle')
        {
            $files = oracle_db()->table("IMPORT")->select('fno')->where('fno','LIKE',"%{$request->search_text}%")->distinct('fno')->orderby('fno','asc')->get();
        }elseif ($type == 'eoracle') {
            $files = oracle_db()->table("EXPORT")->select('fno')->where('fno','LIKE',"%{$request->search_text}%")->distinct('fno')->orderby('fno','asc')->get();
        }else{
            $files = DB::table('cm_file')->select('id','file_no')->where('file_no','LIKE',"%{$request->search_text}%")->get();
        }
        return response()->json($files);
    }

    public function btb_list($file_id, Request $request)
    {
        $btb = DB::table('mbmcomm.btb_master as a')
        ->leftJoin('mr_supplier as b', 'a.mr_supplier_id', '=', 'b.sup_id')
        ->leftJoin('currencies as c', 'a.lc_currency', '=', 'c.id')
        ->select('a.*', 'b.sup_name', DB::raw("CASE WHEN a.mr_cat_id = '2,3' THEN 'ACCESSORIES'
        WHEN a.mr_cat_id = '1' THEN 'FABRIC'
        WHEN a.mr_cat_id = '2' THEN 'ACCESSORIES'
        WHEN a.mr_cat_id = '3' THEN 'ACCESSORIES'
        WHEN a.mr_cat_id = '4' THEN 'MACHINE'
        WHEN a.mr_cat_id = '5' THEN 'CHEMICAL'
        ELSE 'FABRIC & ACCESSORIES' END AS btb_item_name"), 'c.currency_name as lc_currency', 'c.currency_symbol')
        ->where('a.file_id', $file_id)
        ->get();
        $bank = DB::table('cm_sales_contract as s')->select('b.short_code as bank_short_code')->leftJoin('bank as b', 's.lc_open_bank_id', 'b.id')->where('s.file_no_id', $file_id)->first();
        $btb_child = DB::table('mbmcomm.btb_child')->whereIn('btb_master_id', $btb->pluck('id'))->get();
        collect($btb)->map(function ($q) use ($btb_child, $bank) {
            $ammend = $btb_child->where('btb_master_id', $q->id);
            $ammend_last = $ammend->last();
            $q->previous_value = 'NA';
            if ($ammend_last && $ammend->count() != 1) {
                if ($ammend_last->amend_reason == 'Decrease') {
                    $q->previous_value = (((float)$q->total_amend_amount) ?? 0) + (((float)$ammend_last->amount) ?? 0);
                    $q->previous_value = number_format($q->previous_value, 2, '.', '');
                } else {
                    $q->previous_value = (((float)$q->total_amend_amount) ?? 0) - (((float)$ammend_last->amount) ?? 0);
                    $q->previous_value = number_format($q->previous_value, 2, '.', '');
                }
            }
            $q->bank_short_code = $bank->bank_short_code ?? null;
            return $q;
        });

        return response()->json($btb);
    }

    public function proceeds_realization_certificate($input)
    {
        $data = DB::table('mbmcomm.export_master as a')
        ->leftJoin('mbmcomm.cm_bank_advice_child as cbc', 'a.id', '=', 'cbc.export_master_id')
        ->leftJoin('mbmcomm.cm_bank_advice_master as cbm', 'cbc.cm_bank_advice_master_id', '=', 'cbm.id')
        ->select(
            'a.elc_no',
            'a.exp_no',
            'a.exp_date',
            'a.invoice_no',
            'a.invoice_date',
            DB::raw("REPLACE(FORMAT(a.total_invoice_value,2),',','') as invoice_value"),
            'cbc.rim_value',
            'cbc.rdt',
            'cbm.bank_bill_no',
        )
        ->where('a.file_id', $input['file_id'])
        ->get();

        return $data;


    }

    public function elc_list(String $search_text)
    {
        $data = DB::table('mbmcomm.elc')->select('id','elc_no')->where('elc_no','LIKE',"%{$search_text}%")->get();
        return response()->json($data);
    }

    public function getOraFile($value='')
    {
        try {
            $oracleDB = oracle_db();
            return $oracleDB->table('ELC')->select('fno')->whereNull('closedt')->distinct()->get();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getOraBanks($value='')
    {
        try {
            $oracleDB = oracle_db();
            return $oracleDB->table('DAD')->select('bnk')->whereNotNull('bnk')->distinct('bnk')->get();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function import_export_performance_report($input)
    {
        $file_id = $input['file_no'];

        $files = DB::table('cm_file as f')
        ->join('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->select('f.id','f.file_no','u.hr_unit_name','u.hr_unit_address')
        ->whereIn('f.id',$file_id)
        ->orderBy('f.file_no','asc')
        ->get()
        ->keyBy('id');

        //File Sales Contract List
        $sales_contracts = collect(DB::table('cm_sales_contract as s')
        ->select("s.lc_contract_no as elc_no","s.mr_buyer_b_id as buyer_id",
        DB::raw("(SELECT CASE
                WHEN sa.lsa_value IS NOT NULL AND sa.lsa_value != 0 THEN sa.lsa_value
                ELSE sa.contract_value
            END FROM cm_sales_contract_amend as sa WHERE
         sa.cm_sales_contract_id = s.id AND sa.lock_status = 1 ORDER BY sa.id DESC LIMIT 1) as sc_value"),

         DB::raw("DATE_FORMAT(s.contract_issue_date,'%d-%b-%y') as elc_dt"),'s.file_no_id'
         )
        ->whereIn('s.file_no_id',$file_id)
        ->orderBy('s.id','asc')
        ->get())->map(function($q){
            $q->sc_value = $q->buyer_id == 44 ? number_format(($q->sc_value - ($q->sc_value * 0.06)),2,'.',',') : $q->sc_value;
            return $q;
        })->where('sc_value','>',0)->values()->groupBy('file_no_id');

        //Start :: BTB Part
        $btb = DB::table('mbmcomm.btb_master')
        ->selectRaw("id,file_id,lc_number as btb_no,DATE_FORMAT(lc_date,'%d-%b-%y') as btb_date,total_amend_amount as btb_value,lc_currency")
        ->whereIn('file_id',$file_id)
        ->orderBy('id','asc')
        ->get();

        $consignments = collect(DB::table('mbmcomm.import_master as im')
        ->leftJoin('mbmcomm.bill_of_entries as be','im.id','be.import_master_id')
        ->leftJoin('uom as u','im.fab_uom_id','u.id')
        ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
        ->leftJoin('cm_file as f','btb.file_id','f.id')
        ->selectRaw("btb.file_id,f.file_no as fno,im.btb_master_id,im.id,im.transp_doc_no1 as imp_no,DATE_FORMAT(im.transp_doc_date,'%d-%b-%y') as imp_date,im.pkg_value as imp_value,
        im.fab_qty as imp_qty,
        CASE WHEN u.measurement_name = 'Yard' THEN 'YDS' WHEN u.measurement_name = 'Meter' THEN 'MTR' WHEN u.measurement_name ='Piece' THEN 'YDS' ELSE 'YDS' END as imp_unit,
        im.passbook_page_no,im.passbook_volume_no as passbook_vol_no,be.entry_no,DATE_FORMAT(be.entry_date,'%d-%b-%y') as entry_date
        ")
        ->whereIn('im.btb_master_id',collect($btb)->pluck('id')->all())
        ->where('im.fab_qty','>',0)
        ->orderBy('im.id')
        ->get())->map(function($q){
            $q->imp_qty = $q->imp_unit == 'MTR' ? number_format($q->imp_qty * 1.093613,2,'.','') : $q->imp_qty;
            $q->imp_unit = $q->imp_unit == 'MTR' ? 'YDS' : $q->imp_unit;
            return $q;
        })->groupBy('file_id');

        $btb_data = collect($btb)->groupBy('file_id');


        //Start :: UD Part
        $ud = DB::table('mbmcomm.ud_amend as ua')
        ->join('mbmcomm.ud_master as um','ua.ud_master_id','um.id')
        ->whereIn('um.file_id',$file_id)
        ->selectRaw("um.id,REPLACE(um.ud_no,'BGMEA/DHK/UD/', '') as ud_no,DATE_FORMAT(um.ud_date,'%d-%b-%y') as ud_date,ua.amend_no,
        DATE_FORMAT(ua.amend_date,'%d/%m/%y') as amend_date,um.file_id")
        ->orderBy('ua.id','asc')
        ->get()->groupBy('id')->map(function($q){
            $ud = (Object)[];
            $ud_data = $q->first();
            $ud->file_id = $ud_data->file_id;
            $ud->ud_no = $ud_data->ud_no;
            $ud->ud_date = $ud_data->ud_date;
            $ud->amends = $q;
            return $ud;
        })->groupBy('file_id');

        $file_import_garments_qty = DB::table('mbmcomm.ud_amend_pi as uap')
        ->join('mbmcomm.ud_master as um','uap.ud_master_id','um.id')
        ->whereIn('um.file_id',$file_id)
        ->where('uap.mr_cat_item_mcat_id',1)
        ->selectRaw("um.file_id,SUM(uap.garments_qty) as garments_qty")
        ->groupBy('um.file_id')
        ->get()->keyBy('file_id');
        //Start :: Export Part
        $invoices = DB::table('mbmcomm.export_master as e')
            ->join('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select('e.id','e.exp_no','e.file_id',
           'e.total_invoice_qty as qty',DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
            DB::raw("DATE_FORMAT(e.exp_date,'%d-%b-%y') as exp_date"),'e.bl_no',
            DB::raw("DATE_FORMAT(e.bl_date,'%d-%b-%y') as bl_date"),
            DB::raw("DATE_FORMAT(e.bank_sub_date,'%d-%b-%y') as bank_sub_date"),
            DB::raw("DATE_FORMAT(e.vessel_berth,'%d-%b-%y') as vessel_berth"),'e.shipping_bill_no as ship_bill_no',
            DB::raw("DATE_FORMAT(e.shipping_bill_date,'%d-%b-%y') as ship_bill_dt"),'e.bank_bill_no',
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rim_value,0),2),',','')) as ram"),
            DB::raw("DATE_FORMAT(ba.rdt,'%d-%b-%y') as rdt"),'e.passbook_vol_no','e.passbook_page_no'
            )
            ->whereIn('e.lc_type',[1,2])
            ->whereIn('e.file_id',$file_id)
            ->whereNotNull('ba.rdt')
            ->orderBy('e.id','asc')
            ->get();

        $order_consumptoin = DB::table('mbmcomm.export_child_po_info as ep')
        ->join('mbmcomm.export_master as e','ep.export_master_id','e.id')
        ->join('mr_purchase_order as p','ep.mr_purchase_order_id','p.po_id')
        ->join('mr_order_entry as o','p.mr_order_entry_order_id','o.order_id')
        ->whereIn('e.lc_type',[1,2])
        ->whereIn('e.file_id',$file_id)
        ->selectRaw("e.file_id,ep.inv_qty,o.order_id")
        ->get();
        $orderIds = collect($order_consumptoin)->pluck('order_id')->unique()->all();

        $invoices = $invoices->groupBy('file_id');

        $order_fabric_consumption = DB::table('mr_order_entry as o')
            ->join('mr_order_bom_costing_booking as bom', function($join) {
                $join->on('o.order_id', '=', 'bom.order_id')
                    ->on('bom.consumption', '=', DB::raw('(
                        SELECT MAX(bom_inner.consumption)
                        FROM mr_order_bom_costing_booking as bom_inner
                        WHERE bom_inner.order_id = o.order_id
                    )'));
            })
            ->leftJoin('mr_article as a', 'bom.mr_article_id', '=', 'a.id')
            ->where('bom.mr_material_category_mcat_id', 1)
            ->whereIn('o.order_id',$orderIds)
            ->select('o.order_id','bom.consumption','a.construction','bom.mr_article_id')
            ->get()->keyBy('order_id');

        $file_export_garments_qty = $order_consumptoin->map(function($q) use ($order_fabric_consumption){
            $q->gmt_qty = $q->inv_qty * ($order_fabric_consumption[$q->order_id]->consumption??0);
            $q->construction = $order_fabric_consumption[$q->order_id]->construction ?? null;
            return $q;
        })->groupBy('file_id')->map(function($f){
            return (Object)['gmt_qty'=>number_format($f->sum('gmt_qty'),2,'.',''),'construction' => collect($f)->whereNotNull('construction')->sortByDesc(function ($item) {
                return strlen($item->construction);
            })->first()->construction ?? null];
        });

        $currencies =  DB::table('currencies')->select('id','currency_name','currency_symbol')->get()->keyBy('id');
        $file_data = [];
        $key = 0;
        foreach ($files as $file) {
            $file_data[$key]['fno'] = $file->file_no;
            $file_data[$key]['unit'] =  $file->hr_unit_name;
            $file_data[$key]['unit_address'] =  $file->hr_unit_address;
            $file_data[$key]['currencies'] = $currencies;

            $file_data[$key]['sc'] = $sales_contracts[$file->id] ?? [];
            $file_data[$key]['btb'] = $btb_data[$file->id] ?? [];
            $file_data[$key]['consignments'] = $consignments[$file->id] ?? [];
            $file_data[$key]['ud_list'] = $ud[$file->id] ?? [];
            $file_data[$key]['ud_no'] = count($file_data[$key]['ud_list']) > 0 ? collect($file_data[$key]['ud_list'])->first()->ud_no : null;
            $file_data[$key]['invoices'] = $invoices[$file->id] ?? [];
            $file_data[$key]['construction'] = $file_export_garments_qty[$file->id]->construction ?? null;

            $file_data[$key]['total_btb_value'] = collect($file_data[$key]['btb'])->sum('btb_value') ?? 0;
            $file_data[$key]['total_imp_value'] = collect($file_data[$key]['consignments'])->sum('imp_value') ?? 0;
            $file_data[$key]['total_imp_qty'] = collect($file_data[$key]['consignments'])->sum('imp_qty') ?? 0;
            $file_data[$key]['total_exp_qty'] = collect($file_data[$key]['invoices'])->sum('qty') ?? 0;
            $file_data[$key]['total_exp_value'] = collect($file_data[$key]['invoices'])->sum('value') ?? 0;
            $file_data[$key]['total_exp_rim'] = collect($file_data[$key]['invoices'])->sum('ram') ?? 0;

            $file_data[$key]['total_imp_gmt_qty'] = $file_import_garments_qty[$file->id]->garments_qty ?? 0;
            $file_data[$key]['total_imp_fab_qty'] = collect($file_data[$key]['consignments'])->sum('imp_qty') ?? 0;
            $file_data[$key]['total_exp_fab_qty'] = $file_export_garments_qty[$file->id]->gmt_qty ?? 0;
            $file_data[$key]['total_exp_qty'] = isset($invoices[$file->id]) ? collect($invoices[$file->id])->sum('qty') : 0;
            $file_data[$key]['total_remaining_fab_qty'] = $file_data[$key]['total_imp_fab_qty'] - $file_data[$key]['total_exp_fab_qty'];
            $file_data[$key]['rows'] = count($file_data[$key]['invoices']);
            $key++;
        }
        $file_data = collect($file_data)->sortBy('ud_no')->values();
        // dd($file_data);
        return $file_data;
    }

    public function ud_accessories_import_summary_report($input)
    {
        $file_id = isset($input['file_no']) && count($input['file_no']) > 0 ? $input['file_no'] : [];

        $ud_items = DB::table('mbmcomm.ud_amend_pi as c')
        ->join('mbmcomm.ud_master as um','c.ud_master_id','um.id')
        ->join('cm_file as f','um.file_id','f.id')
        ->join('mbmcomm.btb_master as bm','c.btb_master_id','bm.id')
        ->join('mr_cat_item as mci','c.mr_cat_item_id','mci.id')
        ->leftJoin('uom as u','c.imp_uom_id','u.id')
        ->when(count($file_id) > 0,fn($q) => $q->whereIn('um.file_id',$file_id))
        ->where('c.mr_cat_item_mcat_id','<>',1)
        ->selectRaw("c.ud_master_id,um.file_id,f.file_no,um.ud_no,um.ud_date,c.btb_master_id,bm.lc_number,bm.lc_date,bm.total_amend_amount as lc_value,bm.mr_supplier_id,c.mr_cat_item_id,
        mci.item_name,c.imp_uom_id,u.measurement_name as uom,SUM(c.imp_qty) as goods_qty,bm.lc_status")
        ->groupBy('um.file_id','c.ud_master_id','c.btb_master_id','c.mr_cat_item_id','c.imp_uom_id')
        ->get();

        $supplier_ids = $ud_items->pluck('mr_supplier_id')->unique()->filter()->toArray();

        $this->suppliers = DB::table('mr_supplier as s')
        ->leftJoin(DB::raw("
            (
                SELECT *,
                    ROW_NUMBER() OVER (PARTITION BY mr_supplier_id ORDER BY id DESC) as rn
                FROM mr_supplier_address
            ) as sd
        "), function ($join) {
            $join->on('s.sup_id', '=', 'sd.mr_supplier_id')
                ->where('sd.rn', 1);
        })
        ->whereIn('sup_id',$supplier_ids)
        ->selectRaw('s.sup_id,s.sup_name,sd.address')
        ->get()
        ->keyBy('sup_id');

        // $local_import = $ud_items->where('lc_status','Local')->groupBy('file_id')->map(function($f) use ($suppliers){
        //     $file_info = $f->first();
        //     $file_data = (Object)[];
        //     $file_data->file_no = $file_info->file_no;
        //     $file_data->ud_list = $f->groupBy('ud_master_id')->map(function($u) use ($suppliers){
        //         $ud_info = $u->first();
        //         $ud_data = (Object)[];
        //         $ud_data->ud_no = $ud_info->ud_no;
        //         $ud_data->ud_date = $ud_info->ud_date;
        //         $ud_data->lc_list = $u->groupBy('btb_master_id')->map(function($b) use ($suppliers){
        //             $btb_info = $b->first();
        //             $btb_data = (Object)[];
        //             $btb_data->lc_number = $btb_info->lc_number;
        //             $btb_data->lc_date = $btb_info->lc_date;
        //             $btb_data->lc_value = $btb_info->lc_value;
        //             $btb_data->supplier_name = $suppliers[$btb_info->mr_supplier_id]->sup_name ?? null;
        //             $btb_data->supplier_address = $suppliers[$btb_info->mr_supplier_id]->address ?? null;
        //             $btb_data->items = $b->map(function($i){
        //                 return [
        //                     'item_name' => $i->item_name,
        //                     'goods_qty' => $i->goods_qty,
        //                     'uom' => $i->uom,
        //                 ];
        //             })->values();
        //             $btb_data->rows = count($btb_data->items);
        //             return $btb_data;
        //         })->values();
        //         $ud_data->rows = collect($ud_data->lc_list)->sum('rows');
        //         return $ud_data;
        //     })->values();
        //     $file_data->rows = collect($file_data->ud_list)->sum('rows');
        //     return $file_data;
        // });
        // $foreign_import = $ud_items->where('lc_status','Foreign')->groupBy('file_id')->map(function($f) use ($suppliers){
        //     $file_info = $f->first();
        //     $file_data = (Object)[];
        //     $file_data->file_no = $file_info->file_no;
        //     $file_data->ud_list = $f->groupBy('ud_master_id')->map(function($u) use ($suppliers){
        //         $ud_info = $u->first();
        //         $ud_data = (Object)[];
        //         $ud_data->ud_no = $ud_info->ud_no;
        //         $ud_data->ud_date = $ud_info->ud_date;
        //         $ud_data->lc_list = $u->groupBy('btb_master_id')->map(function($b) use ($suppliers){
        //             $btb_info = $b->first();
        //             $btb_data = (Object)[];
        //             $btb_data->lc_number = $btb_info->lc_number;
        //             $btb_data->lc_date = $btb_info->lc_date;
        //             $btb_data->lc_value = $btb_info->lc_value;
        //             $btb_data->supplier_name = $suppliers[$btb_info->mr_supplier_id]->sup_name ?? null;
        //             $btb_data->supplier_address = $suppliers[$btb_info->mr_supplier_id]->address ?? null;
        //             $btb_data->items = $b->map(function($i){
        //                 return [
        //                     'item_name' => $i->item_name,
        //                     'goods_qty' => $i->goods_qty,
        //                     'uom' => $i->uom,
        //                 ];
        //             })->values();
        //             $btb_data->rows = count($btb_data->items);
        //             return $btb_data;
        //         })->values();
        //         $ud_data->rows = collect($ud_data->lc_list)->sum('rows');
        //         return $ud_data;
        //     })->values();
        //     $file_data->rows = collect($file_data->ud_list)->sum('rows');
        //     return $file_data;
        // });
        
        $groupedByStatus = $ud_items->groupBy('lc_status');

        $local_import = $this->makeImportData($groupedByStatus->get('Local', collect()));
        $foreign_import = $this->makeImportData($groupedByStatus->get('Foreign', collect()));

        $total_foreign_lc_value = round(
            $ud_items->where('lc_status', 'Foreign')
                ->groupBy('btb_master_id')
                ->map(fn($q) => (float) $q->first()->lc_value)
                ->sum()
            
        );

        $total_local_lc_value = round(
            $ud_items->where('lc_status', 'Local')
                ->groupBy('btb_master_id')
                ->map(fn($q) => (float) $q->first()->lc_value)
                ->sum()
            
        );

        $foreign_item = $ud_items->where('lc_status', 'Foreign')
            ->groupBy('mr_cat_item_id')
            ->map(function ($q) {
                return [
                    'item_name' => $q->first()->item_name,
                    'qty'       => round($q->sum('goods_qty')),
                ];
            })
            ->values();

        $local_item = $ud_items->where('lc_status', 'Local')
            ->groupBy('mr_cat_item_id')
            ->map(function ($q) {
                return [
                    'item_name' => $q->first()->item_name,
                    'qty'       => round($q->sum('goods_qty')),
                ];
            })
            ->values();

        $max_rows = max(1, $foreign_item->count(), $local_item->count());

        return compact('local_import','foreign_import','total_foreign_lc_value','total_local_lc_value','foreign_item','local_item','max_rows');
    }

    private function makeImportData($items)
    {
         return $items
                ->groupBy('file_id')
                ->map(function ($fileRows) {
                    $fileInfo = $fileRows->first();

                    $udList = $fileRows
                        ->groupBy('ud_master_id')
                        ->map(function ($udRows) {
                            $udInfo = $udRows->first();

                            $lcList = $udRows
                                ->groupBy('btb_master_id')
                                ->map(function ($lcRows) {
                                    $lcInfo = $lcRows->first();
                                    $supplier = $this->suppliers[$lcInfo->mr_supplier_id] ?? null;

                                    $items = $lcRows->map(function ($row) {
                                        return [
                                            'item_name' => $row->item_name,
                                            'goods_qty' => round($row->goods_qty),
                                            'uom'       => $row->uom,
                                        ];
                                    })->values();

                                    return (object) [
                                        'lc_number'        => $lcInfo->lc_number,
                                        'lc_date'          => $lcInfo->lc_date,
                                        'lc_value'         => (float) $lcInfo->lc_value,
                                        'supplier_name'    => $supplier ? $supplier->sup_name : null,
                                        'supplier_address' => $supplier ? $supplier->address : null,
                                        'items'            => $items,
                                        'rows'             => $items->count(),
                                    ];
                                })
                                ->sortBy('lc_date')
                                ->values();

                            return (object) [
                                'ud_no'   => $udInfo->ud_no,
                                'ud_date' => $udInfo->ud_date,
                                'lc_list' => $lcList,
                                'rows'    => $lcList->sum('rows'),
                            ];
                        })
                        ->sortBy('ud_no')
                        ->values();

                    return (object) [
                        'file_no' => $fileInfo->file_no,
                        'ud_list' => $udList,
                        'rows'    => $udList->sum('rows'),
                    ];
                })
                ->sortBy('file_no')
                ->values();
    }

    public function export_apparel_payment_monitoring($input)
    {
        $code = isset($input['reference_code']) ? $input['reference_code'] : null;
        $from_date = isset($input['from_date']) ? $input['from_date'] : null;
        $to_date = isset($input['to_date']) ? $input['to_date'] : null;

        $data = DB::table('mbmcomm.export_master as e')
        ->join('mbmcomm.apparel_invoice_tracking as a', 'e.ait_id','a.id')
        // ->join('mr_buyer as b', 'e.buyer_id','b.b_id')
        ->join('cm_sales_contract as s', 'e.cm_sales_contract_id','s.id')
        // ->join('bank as bn', 's.lc_open_bank_id', 'bn.id')
        ->join('cm_file as f', 'e.file_id','f.id')
        ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
        ->selectRaw("a.id,a.code,a.total_value,a.payment_due_date,f.hr_unit as unit_id,s.lc_open_bank_id as bank_id,e.invoice_no,e.elc_no,
        e.elc_date,e.invoice_date,e.total_invoice_value,des.cnt_name")
        ->when(!empty($code),function($q) use ($code){
            $q->where('a.code','LIKE',"%{$code}%");
        })
        ->when(!empty($from_date) && !empty($to_date),function($q) use ($from_date,$to_date){
            $q->whereBetween('a.payment_due_date',[$from_date,$to_date]);
        })
        ->get()->groupBy('id')->map(function($q){
            $apparel = collect($q)->first();
            $apparel_data = (Object)[];
            $apparel_data->code = $apparel->code;
            $apparel_data->total_value = $apparel->total_value;
            $apparel_data->payment_due_date = date('d-m-Y',strtotime($apparel->payment_due_date));
            $apparel_data->units = collect($q)->groupBy('unit_id')->map(function($u,$ukey){
                $unit = (Object)[];
                $unit->unit_id = $ukey;
                $unit->banks = collect($u)->groupBy('bank_id')->map(function($b,$bkey){
                    $bank = (Object)[];
                    $bank->bank_id = $bkey;
                    $bank->invoices = collect($b)->values();
                    $bank->total_value = collect($b)->sum('total_invoice_value');
                    return $bank;
                })->values();
                $unit->total_value = collect($unit->banks)->sum('total_value');
                return $unit;
            })->values();
            $apparel_data->grand_total = collect($apparel_data->units)->sum('total_value');
            return $apparel_data;
        })->values();

        return $data;
    }


}
