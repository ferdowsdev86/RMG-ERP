<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;
use \App\Models\PmsModels\Accounts\FiscalYearClosingLedger;
use Rap2hpoutre\FastExcel\FastExcel;
use App, DB;
use App\Models\BillTracking\BillReceive;
use App\Models\Hr\Unit;
use App\User;
use App\Models\PmsModels\Accounts\CostCentre;
use Illuminate\Support\Facades\Auth;
use App\Models\PmsModels\CoaOb;

class LedgerStatementController extends Controller{
    public function __construct(){
        ini_set('zlib.output_compression', 1);
        ini_set('pcre.backtrack_limit', 10000000);
    }

    public function search(Request $request){
        return getAllGroupAndLedgers2($request->term);
    }

    public function dailyTransactionDetails($date){
        $unit  = request()->has('unit') ? request()->unit : '';
        $opt  = request()->has('opt') ? request()->opt : '';

        // $entry_items = EntryItem::with(['entry', 'chartOfAccount'])->whereIn('unit_id', $unit)
        // ->where('amount', '>', 0)
        // ->when($opt, function($q) use($opt){
        //     if($opt == 'Cash in Hand'){
        //         $q->whereIn('chart_of_account_id', [647,913,914,915,916,919,920,921,1011,1012,1016]);
        //     }

        //     if($opt == 'Cash at Bank'){
        //         $q->whereHas('chartOfAccount', function($p){
        //             $p->whereIn('account_group_id', [156, 157]);
        //         });
        //     }

        //     if($opt == 'Advance to Employee'){
        //         $q->whereIn('chart_of_account_id', [229]);
        //     }
        // })
        // ->when($date, function($q) use ($date){
        //     $q->whereHas('entry', function($p) use ($date){
        //         $p->where('date', $date);
        //     });
        // });

        // if($unit){
        //     $entry_items = $entry_items->whereIn('unit_id', $unit);
        // }
        // $getQuery = $entry_items->get();

        // $debitCredit = collect($getQuery)->groupBy('debit_credit', true)->map(function($d){
        //     return $d->sum('amount')??0;
        // });
        
        // $data['dr'] = number_format($debitCredit['D'], 2)??0;
        // $data['cr'] = number_format($debitCredit['C'], 2)??0;
        // $data['qry'] = $getQuery;
        // $data['date'] = $date;
        // return $data;

        $qry = Entry::with([
            'unit',
            'items',
            'items.costCentre',
            'items.chartOfAccount'
        ])
        ->select(
            'date',
            'code',
            'debit',
            'credit',
            'notes',
            'id',
            'unit_id'
        )
        ->when($opt, function($q) use($opt){
            if($opt == 'Cash in Hand'){
                $q->whereHas('items', function($q){
                    $q->whereIn('chart_of_account_id', [647,913,914,915,916,919,920,921,1011,1012,1016]);
                });
            }

            if($opt == 'Cash at Bank'){
                $q->whereHas('items', function($qr){
                    $qr->whereHas('chartOfAccount', function($p){
                        $p->whereIn('account_group_id', [156, 157]);
                    });
                });
            }

            if($opt == 'Advance to Employee'){
                $q->whereHas('items', function($qr){
                    $qr->whereIn('chart_of_account_id', [229]);
                });
            }
        });

        if($unit){
            $qry = $qry->whereIn('unit_id', $unit);
        }
        
        $qry = $qry->whereDate('date', $date)->get();
        $total = collect($qry);
        $data['dr'] = number_format($total->sum('debit'));
        $data['cr'] = number_format($total->sum('credit'));
        $data['qry'] = $qry;
        $data['date'] = $date;
        return $data;
    }

    public function dailyTransactionSummary(){
        $fdt   = request()->has('fdt') ? request()->fdt : '';
        $tdt   = request()->has('tdt') ? request()->tdt : '';
        $unit  = request()->has('unit') ? request()->unit : '';
        $opt  = request()->has('opt') ? request()->opt : '';
        
        if($fdt && $tdt){
            $entry_items = EntryItem::with(['entry', 'chartOfAccount'])
            ->where('amount', '>', 0)
            ->when($opt, function($q) use($opt){
                if($opt == 'Cash in Hand'){
                    $q->whereIn('chart_of_account_id', [647,913,914,915,916,919,920,921,1011,1012,1016,1115]);
                }

                if($opt == 'Cash at Bank'){
                    $q->whereHas('chartOfAccount', function($p){
                        $p->whereIn('account_group_id', [156, 157]);
                    });
                }

                if($opt == 'Advance to Employee'){
                    $q->whereIn('chart_of_account_id', [229]);
                }
            })
            ->when($fdt, function($q) use ($fdt, $tdt){
                $q->whereHas('entry', function($p) use ($fdt, $tdt){
                    $p->whereBetween('date', [$fdt, $tdt]);
                });
            });

            if(in_array('-1', $unit)){
                $all_units = Unit::where('hr_unit_id', '<>', 5)->pluck('hr_unit_id')->toArray();
                $entry_items = $entry_items->whereIn('unit_id', $all_units);
            } else if(in_array('-2', $unit)){
                $all_units = Unit::where('hr_unit_id', '<>', 5)->whereIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
                $entry_items = $entry_items->whereIn('unit_id', $all_units);
            } else if(in_array('-3', $unit)){
                $all_units = Unit::where('hr_unit_id', '<>', 5)->whereNotIn('hr_unit_id', [2, 8, 17])->pluck('hr_unit_id')->toArray();
                $entry_items = $entry_items->whereIn('unit_id', $all_units);
            } elseif(!empty($unit)) {
                $entry_items = $entry_items->whereIn('unit_id', $unit);
            }

            $qry = $entry_items->get()->groupBy(function($item) {
                return $item->entry->date;
            });
            $qryDate = collect($qry)->map(function($q, $k){
                $debitCredit = collect($q)->groupBy('debit_credit', true)->map(function($d){
                    return $d->sum('amount')??0;
                });
                return [
                    'id' => '',
                    'date' => $k,
                    'dr' => $debitCredit['D'] ?? 0,
                    'cr' => $debitCredit['C'] ?? 0,
                ];
            });
            
            $data['dr'] = number_format($qryDate->sum("dr"), 2)??0;
            $data['cr'] = number_format($qryDate->sum("cr"), 2)??0;
            $data['qry'] = $qryDate;

            return $data;
        }
        
        $units1 = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_short_name', 'asc')->get(['hr_unit_id', 'hr_unit_short_name']);
        $units2 = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_short_name', 'asc')->whereIn('hr_unit_id', [2, 8, 17])->get(['hr_unit_id', 'hr_unit_short_name']);
        $units3 = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_short_name', 'asc')->whereNotIn('hr_unit_id', [2, 8, 17])->get(['hr_unit_id', 'hr_unit_short_name']);
        $get_units = [];
        $get_units[] = [
            'hr_unit_id' => -1,
            'hr_unit_short_name' => 'All'
        ];
        $group_unit_1 = '';
        foreach($units2 as $units22){
            $group_unit_1 .= $units22->hr_unit_short_name.', ';
        }
        $get_units[] = [
            'hr_unit_id' => -2,
            'hr_unit_short_name' => rtrim($group_unit_1, ', ')
        ];
        $group_unit_2 = '';
        foreach($units3 as $units33){
            $group_unit_2 .= $units33->hr_unit_short_name.', ';
        }
        $get_units[] = [
            'hr_unit_id' => -3,
            'hr_unit_short_name' => rtrim($group_unit_2, ', ')
        ];
        foreach($units1 as $unit){
            $get_units[] = [
                'hr_unit_id' => $unit->hr_unit_id,
                'hr_unit_short_name' => $unit->hr_unit_short_name
            ];
        }
        
        $dt['data'] = [
            'units' => $get_units, //Unit::where('hr_unit_id', '<>', 5)->get(),
            'options' => ['Cash in Hand','Cash at Bank','Advance to Employee']
        ];
        return view('accounting.backend.pages.reports.daily-trasaction-summary', $dt);
    }

    public function get_cost_centers(Request $e){
        $unit_ids = $e->unit_ids;
        $qry = DB::table('pms.cost_centres')->whereIn("hr_unit_id", $unit_ids)->orderBy('name', 'asc')->where('name', '!=', 'COMMON')->pluck('name')->toArray();
        $result = array_values(array_unique($qry));
        return $result;
    }

    public function employeeWiseGeneralLedger(){
        $title = 'LEDGER STATEMENT - EMPLOYEE';
        //$coas = ChartOfAccount::groupBy('')
        $from = request()->has('from') ? request()->from : date('Y-m-01');
        $to = request()->has('to') ? request()->to : date('Y-m-t');
        $employee_id = request()->has('employee_id') ? request()->employee_id : '';
        $get_unit_ids = request()->has('get_unit_ids') ? request()->get_unit_ids : '';
        $report_type = request()->has('report_type') ? request()->report_type : '';
        $empl_info = $employee_id ? User::find($employee_id) : '';
        $units = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_short_name', 'asc');
        $unit_ids = [];
        $g_entries = [];
        $pdf_link = "";
        $pdf_units = "";
        $employees = Entry::join('users as u', 'u.id', 'entries.prepared_by')->select('u.name', 'u.id', 'u.associate_id')->groupBy('entries.prepared_by')->orderBy('name', 'asc')->get();

        //dd($get_unit_ids);
        if($get_unit_ids){
            if($get_unit_ids == ['all']){
                $unit_ids = $units->pluck('hr_unit_id');
            } else {
                $unit_ids = $get_unit_ids;
            }

            if($report_type == 'pdf'){
                $unit_ids = explode(",", $get_unit_ids);
                // dd($unit_ids);
            }

            //dd($unit_ids);
            for($i = 0; $i < count($unit_ids); $i++){
                $pdf_units .= $unit_ids[$i].',';
                $single_unit_id = $unit_ids[$i];
                $unit_ob = unit_opening_balance($single_unit_id, '', date('Y-m-d', strtotime($from.' -1 days')), '')['opening_balance'];
                $entries = Entry::with([
                    'unit',
                    'entryType',
                    'items.costCentre',
                    'exchangeRate.currency',
                    //'items.costCentre.unit',
                    'items.chartOfAccount.accountGroup.accountClass'
                ])
                ->whereBetween('date', [$from, $to])
                ->whereHas('items', function($query) use($single_unit_id){
                    $query->where('amount', '>', 0)->where('unit_id', $single_unit_id);
                });

                if($employee_id){
                    $entries = $entries->where('prepared_by', $employee_id);
                }

                $entries = $entries->orderBy('date','asc')->get();
                $g_entries[] = (object) [
                    'unit' => Unit::find($unit_ids[$i]),
                    'op_balance' => $unit_ob,
                    'entries' => $entries,
                    'entry_count' => count($entries),
                    'units' => $unit_ids
                ];
            }
            
            //return $g_entries;
            $pdf_link = url('accounting/employee-ledger-statement?report_type=pdf&employee_id='.$employee_id.'&units='. rtrim($pdf_units, ',') .'&from='.$from.'&to='.$to);
            //return $pdf_link;
        }
        
        try {
            $data = [
                'error'         => false,
                'msg'           => 'Success',
                'title'         => $title,
                'from'          => $from,
                'to'            => $to,
                'pdf_link'      => $pdf_link,
                'g_entries'     => $g_entries,                
                'employees'     => $employees,
                'empl_info'     => $empl_info,
                'units'         => $units->get()
            ];

            if(request()->has('report_type')){
                if(request()->report_type == 'pdf'){
                    return viewMPDF('accounting.backend.pages.reports.employee-wise-ledger-statement.pdf', $data, $title, $title, 'a4', 'P');
                }

                if(request()->report_type == 'report'){
                    return view('accounting.backend.pages.reports.employee-wise-ledger-statement.report', $data);
                }
            }
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->report_type == 'report'){
                return $th->getMessage();
            }

            $data['error'] = true;
            $data['msg'] = $th->getMessage();

            return $th->getMessage(); //$this->backWithError($th->getMessage());
        }

        return view('accounting.backend.pages.reports.employee-wise-ledger-statement.index', $data);
    }

    public function cashPointEmployeeLedger(){
        $title = 'CASH POINT LEDGER';
        $cashiers = User::role('Cashier')->get();
        $from = request()->has('from') ? request()->from : date('Y-m-01');
        $to = request()->has('to') ? request()->to : date('Y-m-t');
        $fdt = request()->has('fdt') ? request()->fdt : date('Y-m-t');
        $tdt = request()->has('tdt') ? request()->tdt : date('Y-m-t');
        $employee_id = request()->has('employee_id') ? request()->employee_id : '';
        $coa_id = request()->has('coa_id') ? request()->coa_id : '';
        $coa_ids = request()->has('coa_ids') ? request()->coa_ids : '';
        $cpuws = request()->has('cash_point_unit_wise_summary') ? request()->cash_point_unit_wise_summary : '';
        $report_type = request()->has('report_type') ? request()->report_type : '';
        $empl_info = $employee_id ? User::find($employee_id) : '';
        $all_units = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_short_name', 'asc');
        $entries = [];
        $g_entries = [];
        $coass = $pdf_link = "";
        $getCashPoints = [];

        if($cpuws){
            $cunitscoas = [];
            foreach(get_cash_ledgers() as $unit){
                $cps = $unit->coas;
                foreach($cps as $coa){
                    $cunitscoas[] = [
                        'coa_id'    => $coa->id,
                        'unit_id'   => $coa->unit_id,
                        'name'      => $coa->name
                    ];
                }
            }

            $unit_arr['data'] = [];
            $fromDate = date('Y-m-d', strtotime($from.' +1 days'));
            foreach($cunitscoas as $ftc){
                $unit_wise_op_balance = unit_opening_balance($ftc['unit_id'], '', $fromDate, $ftc['coa_id'], 1)['opening_balance'];

                // $tr_period = DB::table('pms.entries as e')
                // ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                // ->select(
                //     DB::raw("sum(case when ei.debit_credit = 'D' then amount else 0 end) as dr"),
                //     DB::raw("sum(case when ei.debit_credit = 'C' then amount else 0 end) as cr")
                // )
                // ->where('ei.amount', '>', 0)
                // ->whereDate('e.date', '<', $fdt)
                // ->where('ei.unit_id', $ftc['unit_id'])
                // ->where('ei.chart_of_account_id', $ftc['coa_id']);
                $cl_bal = $unit_wise_op_balance;
                $unit_arr['data'][] = (object) [
                    'ledger' => $ftc['name'],
                    'amount' => $cl_bal,
                ];
            }

            $unit_arr['total'] = collect($unit_arr['data'])->sum('amount');

            return view('accounting.backend.pages.reports.ledgerStatements.cash-point-unit-wise-summary', $unit_arr);
        }

        if($report_type == 'emp_summary'){
            $acps = [];
            foreach(get_cash_ledgers() as $unit){
                $cps = $unit->coas;
                foreach($cps as $coa){
                    $acps[] = $coa->id;
                }
            }

            // dd($acps);

            $data['date'] = 'From '. date('M d, Y', strtotime($fdt)).' to '.date('M d, Y', strtotime($tdt));
            $data['from'] = $fdt;
            $data['to'] = $tdt;
            //return $data;
            $data['qry'] = DB::table('pms.entries as e')
            ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
            ->join('pms.chart_of_accounts as coa', 'coa.id', 'ei.chart_of_account_id')
            ->join('users as u', 'u.id', 'e.prepared_by')
            ->select(
                'u.name as coa',
                DB::raw("sum(case when ei.debit_credit = 'D' then amount else 0 end) as dr"),
                DB::raw("sum(case when ei.debit_credit = 'C' then amount else 0 end) as cr")
            )
            ->where('ei.amount', '>', 0)
            ->whereBetween('e.date', [$fdt, $tdt])
            ->whereIn('ei.chart_of_account_id', $acps)
            ->groupBy('e.created_by')
            ->get();

            if(request()->has('pdf')){
                return viewMPDF('accounting.backend.pages.reports.ledgerStatements.unit-summary-pdf', $data, $data['date'], $data['date'], 'a4', 'P');
            }

            return view('accounting.backend.pages.reports.ledgerStatements.unit-summary', $data);
        }

        if($coa_id || $coa_ids){
            $get_all_units = $coa_id;
            if($coa_id == ['all']){
                $css = [];
                foreach(get_cash_ledgers() as $unit){
                    $coas = $unit->coas;
                    foreach($coas as $coa){
                        $css[] = $coa->id;
                        $getCashPoints[] = $coa->id;
                    }
                }

                $coa_id = $css;
                $get_all_units = $all_units->pluck("hr_unit_id");
            } else if($coa_id == [-2]){                
                $coa_id = DB::table('pms.chart_of_accounts')
                ->whereIn('account_group_id', [221,222])
                ->whereIn('unit_id', [2, 8, 17])
                ->pluck('id')->toArray();
                $getCashPoints = $coa_id;
            } else if($coa_id == [-3]){
                // dd($coa_id);
                $coa_id = DB::table('pms.chart_of_accounts')
                ->whereIn('account_group_id', [221,222])
                ->whereNotIn('unit_id', [2, 8, 17])
                ->pluck('id')->toArray();
                $getCashPoints = $coa_id;
            } else {
                $getCashPoints = $coa_id;
            }
            
            if($report_type == 'pdf'){
                $coa_id = $get_all_units = explode(",", $coa_ids);
            }

            $cost_centres = [];
            //dd($coa_id);
            //dd($getCashPoints);
            for($ci = 0; $ci < count($coa_id); $ci++){                
                $coass .= $coa_id[$ci].',';
                $ci_coaid = $coa_id[$ci];
                $cash_ledger_name = ChartOfAccount::find($coa_id[$ci]); //Unit::find($coa_id[$ci]);
                $fromDate = date('Y-m-d', strtotime($from));
                $unit_wise_op_balance = unit_opening_balance($cash_ledger_name->unit_id, '', $fromDate, $ci_coaid, 1)['opening_balance'];
                $entries = Entry::with([
                    'entryType',
                    'items.chartOfAccount.accountGroup.accountClass',
                    'items.costCentre.unit',
                    'exchangeRate.currency'
                ])
                ->whereBetween('date', [$from, $to])
                ->whereHas('items', function($query) use($coa_id, $cost_centres, $get_all_units){
                    // dd($coa_id);
                    $query->where('amount', '>', 0)
                    ->whereIn('chart_of_account_id', $coa_id);
                    //->whereIn('unit_id', $get_all_units);
                    if($cost_centres){
                        $query->whereIn('cost_centre_id', $cost_centres)
                        ->orWhereIn('sub_cost_center_id', $cost_centres);
                    }
                });

                if($employee_id){
                    // dd($employee_id);
                    $entries = $entries->where('created_by', $employee_id);
                } else {
                    $cashier = auth()->user()->hasRole('Cashier');
                    $central_cashier = auth()->user()->hasRole('Central Cashier');
                    if($cashier && !$central_cashier){
                        $entries = $entries->where('created_by', Auth::id());
                    }
                }

                $entries = $entries->orderBy('date','asc')->get();
                // dd($entries);
                //return $entries;
                $g_entries[] = (object) [
                    'cash_ledger' => $cash_ledger_name->name,
                    'op_balance' => $unit_wise_op_balance,
                    'entries' => $entries,
                    'entry_count' => count($entries),
                    'ci_coaid' => $ci_coaid
                ];
            }
            
            if($coass){
                $coass = rtrim($coass,',');
            }
            
            $pdf_link = url('accounting/cash-point-employee-ledger?report_type=pdf&employee_id='.$employee_id.'&coa_ids='.$coass.'&from='.$from.'&to='.$to);
        }

        //return $getCashPoints;
        try {
            $cpls = [];
            $cpls[] = [
                'unit' => 'All',
                'coa_id' => 'all'
            ];
            $cpl_2 = DB::table('hr_unit as h')
            ->join('pms.chart_of_accounts as coa', 'coa.unit_id', 'h.hr_unit_id')
            ->select(
                "h.hr_unit_short_name as unit"
            )
            ->whereIn('coa.account_group_id', [221,222])
            ->whereIn('h.hr_unit_id', [2, 8, 17])
            ->orderBy('h.hr_unit_short_name', 'asc')
            ->pluck('unit')->implode(', ');
            $cpls[] = [
                'unit' => $cpl_2,
                'coa_id' => -2
            ];

            $cpl_3 = DB::table('hr_unit as h')
            ->join('pms.chart_of_accounts as coa', 'coa.unit_id', 'h.hr_unit_id')
            ->select(
                "h.hr_unit_short_name as unit"
            )
            ->whereIn('coa.account_group_id', [221,222])
            ->whereNotIn('h.hr_unit_id', [2, 8, 17])
            ->orderBy('h.hr_unit_short_name', 'asc')
            ->pluck('unit')->implode(', ');
            $cpls[] = [
                'unit' => $cpl_3,
                'coa_id' => -3
            ];

            $cpl_1 = DB::table('hr_unit as h')
            ->join('pms.chart_of_accounts as coa', 'coa.unit_id', 'h.hr_unit_id')
            ->select(
                'h.hr_unit_short_name as unit',
                'coa.id as coa_id'
            )
            ->whereIn('account_group_id', [221,222])
            ->orderBy('h.hr_unit_short_name', 'asc')
            ->get();
            foreach($cpl_1 as $cpl_f1){
                $cpls[] = [
                    'unit' => $cpl_f1->unit,
                    'coa_id' => (int) $cpl_f1->coa_id
                ];
            }
            
            $data = [
                'title' => $title,
                'chart_of_account_id' => $coa_id,
                'from' => $from,
                'to' => $to,
                'pdf_link' => $pdf_link,
                'g_entries' => $g_entries,
                'units' => $cpls, //get_cash_ledgers(),
                'error'  => false,
                'msg'    => 'Success',
                'cashiers' => $cashiers,
                'empl_info' => $empl_info,
                'all_units' => $all_units->get(),
                'getCashPoints' => $getCashPoints
            ];

            if(request()->has('report_type')){
                if(request()->report_type == 'pdf'){
                    $data['getCashPoints'] = $coa_id;
                    // return $data['getCashPoints'];
                    return viewMPDF('accounting.backend.pages.reports.ledgerStatements.cashPointPdf', $data, $title, $title, 'a4', 'P');
                }

                if(request()->report_type == 'report'){
                    // dd($data);
                    return view('accounting.backend.pages.reports.ledgerStatements.cashPointLedger', $data);
                }
            }
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->report_type == 'report'){
                return $th->getMessage();
            }

            $data['error'] = true;
            $data['msg'] = $th->getMessage();

            return $th->getMessage(); //$this->backWithError($th->getMessage());
        }

        return view('accounting.backend.pages.reports.ledgerStatements.cashPointLedgerIndex', $data);
    }

    public function index()
    {
        $title = 'Ledger Statement - Report';

        $chart_of_account_id = request()->has('chart_of_account_id') ? request()->get('chart_of_account_id') : 0;
        $supplier_id = request()->has('supplier_id') ? request()->get('supplier_id') : 0;
        $supplier_name = request()->has('supplier_name') ? request()->get('supplier_name') : 0;
        $hr_unit_id = request()->has('hr_unit_id') ? request()->get('hr_unit_id') : 0;
        $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
        $report_type = request()->has('report_type') ? request()->report_type : '';
        $cost_center = request()->cost_centre ? request()->cost_centre : 0;
        $sub_cost_center_id = request()->sub_cost_center_id ? request()->sub_cost_center_id : 0;
        $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
        $to = request()->has('to') ? request()->get('to') : date('Y-m-t');
        $account = ChartOfAccount::find($chart_of_account_id);
        $exchangeRates = $entryItems = $unit_ids = '';
        $opBalances = 0;
        $grand_closing_balance = 0;
        $entries = [];
        if(request()->has('chart_of_account_id')){
            $cost_centres = [];

            if(count($hr_unit_id) > 0){
                for($i = 0; $i < count($hr_unit_id); $i++){
                    $unit_ids .= $hr_unit_id[$i].',';
                    if($cost_center){
                        $cost_centres[] = DB::table('pms.cost_centres')->where('hr_unit_id', $hr_unit_id[$i])->where('name', $cost_center)->first()->id;
                    }
                }
            }

            $hr_unit_id = $hr_unit_id == ['all'] ? Unit::where('hr_unit_id', '<>', 5)->pluck('hr_unit_id') : $hr_unit_id;
            $opBalances = DB::table('hr_unit as u')
            ->join('pms.entries as e','e.unit_id', 'u.hr_unit_id')
            ->join('pms.entry_items as ei','ei.entry_id', 'e.id')
            ->select('u.hr_unit_short_name as unit', 'u.hr_unit_name as unit_full_name', 'u.hr_unit_id as unit_id')
            ->selectRaw('SUM(CASE WHEN ei.debit_credit = "D" THEN ei.amount ELSE -ei.amount END) as opening_balance')
            ->where('e.date', '<=', $from)
            ->where('e.date', '>=', '2024-11-01')
            ->whereIn('e.unit_id', $hr_unit_id)
            ->groupBy('e.unit_id')
            ->get();
            $opBalanceUnitIds = collect($opBalances)->pluck('unit_id', 'unit_id')->unique();
            // dd($opBalanceUnitIds);
            $unitList = DB::table('hr_unit')->whereIn('hr_unit_id', $hr_unit_id)->pluck('hr_unit_short_name', 'hr_unit_id')??[];
            foreach ($hr_unit_id as $u) {
                if(!isset($opBalanceUnitIds[$u])){
                    $opBalances[] = (object)[
                        'unit' => $unitList[$u]??null,
                        'unit_id' => $u,
                        'unit_full_name' => $unitList[$u] ?? null,
                        'opening_balance' => 0
                    ];
                }
            }
            
            //dd($opBalances);
            if($from <= '2024-11-01'){
                $from = '2024-11-01';
            }

            $entries1 = Entry::with([
                'entryType',
                'items.chartOfAccount.accountGroup.accountClass',
                'items.costCentre',
                'items.costCentre.unit',
                'supplierLedgers',
                // 'billReceive'
            ])
            ->whereBetween('date', [$from, $to])
            ->whereHas('items', function($query) use($chart_of_account_id, $cost_centres, $supplier_id){
                $query->where('amount', '>', 0)
                ->where('chart_of_account_id', $chart_of_account_id);
                if($cost_centres){
                    $query->whereIn('cost_centre_id', $cost_centres)
                    ->orWhereIn('sub_cost_center_id', $cost_centres);
                }
            })
            ->when($supplier_id, function ($q) use ($supplier_id, $supplier_name) {
                $q->where(function ($p) use ($supplier_name) {
                    $p->where('json_details', 'like', '%' . $supplier_name . '%')
                    ->orWhere('notes', 'like', '%' . $supplier_name . '%')
                    ->orWhereHas('items', function ($query) use ($supplier_name) {
                        $query->where('narration', 'like', '%' . $supplier_name . '%');
                    });
                });
            })
            ->whereIn('unit_id', $hr_unit_id)
            ->orderBy('date','asc')
            ->get();
            // return $entries1;

            $entries = [];
            foreach($opBalances as $k => $opBalance){
                $unit_entries = [];
                $unit_closing_balance = 0;
                $sl = 0;
                $total_debit = $total_credit = 0;
                $op_bal = unit_opening_balance($opBalance->unit_id, '', date('Y-m-d', strtotime($from)), $chart_of_account_id, 1)['opening_balance'];
                foreach($entries1 as $kk => $entry){
                    //if($entry->items[0]->costCentre->hr_unit_id == $opBalance->unit_id) {
                    if($entry->unit_id == $opBalance->unit_id) {
                        $debit = $credit = 0;
                        $cost_center = $cost_center_code = "";
                        if($entry->items->where('chart_of_account_id', $chart_of_account_id)->count() > 0){
                            $coa_collects = collect($entry->items);
                            foreach($coa_collects->where('chart_of_account_id', $chart_of_account_id) as $key => $item){
                                $cost_center = $item->costCentre->name;
                                $cost_center_code = $item->costCentre->code;
                                $debit += ($item->debit_credit == "D" ? $item->amount : 0);
                                $credit += ($item->debit_credit == "C" ? $item->amount : 0);
                            }
                        }

                        if($sl == 0){
                            //$unit_closing_balance = $opBalance->opening_balance + $debit - $credit;
                            $unit_closing_balance = $op_bal + $debit - $credit;
                        } else {
                            $unit_closing_balance = $unit_closing_balance + $debit - $credit;
                        }

                        $total_debit += $debit;
                        $total_credit += $credit;

                        $entry_notes = $entry->notes;
                        if($entry->purchaseOrder){
                            $entry_notes .= ucwords(str_replace('-', ' ', $entry->purchaseOrder->type));
                        } else if($entry->items->first() && $entry->items->first()->narration){
                            $entry_notes .= $entry->items->first()->narration;
                        }

                        $supplier_hit = 1;
                        $ep = [
                            //service bill (subject type)
                            'Bill Payable', 
                            'Bill Settlement', 
                            'Bill Vat & Tax', 
                            'courier-bill-payment', 
                            'service-bill-supplier-payment', 

                            //po bill (subject type)
                            'po-bill', 
                            'supplier-payment', 
                            'supplier_payment_loan_creation', 
                            'tt_rtgs_payment', 
                            'supplier-advance-adjustment', 
                            'bill_vat_tax'
                        ];

                        if(in_array($entry->subject_type, $ep)){
                            if(isset($entry->supplierLedgers) && count($entry->supplierLedgers) == 0){
                                $supplier_hit = 0;
                            }
                        }
                        
                        $unit_entries[] = (object) [
                            'id' => $entry->id,
                            'date' => $entry->date,
                            'number' => $entry->number,
                            'code' => $entry->code,
                            'notes' => $entry_notes,
                            'entry_type' => $entry->entryType->name,
                            'cost_center' => $cost_center,
                            'cost_center_code' => $cost_center_code,
                            'supplier_info' => getEntryVendor($entry),
                            'supplier_hit' => $supplier_hit,
                            'debit' => $debit,
                            'credit' => $credit,
                            'unit_closing_balance' => $unit_closing_balance,
                            'debit_items' => $entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.code')->implode(', ').']',
                            'credit_items' => $entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.code')->implode(', ').']'
                        ];

                        $sl++;
                    }
                }

                $grand_closing_balance += $unit_closing_balance;
                //return $unit_entries;
                $sl = 0;                
                $entries[] = (object) [
                    'unit' => $opBalance->unit,
                    'unit_id' => $opBalance->unit_id,
                    'op_balance' => $opBalance->opening_balance,
                    'unit_full_name' => $opBalance->unit_full_name,
                    'op_bal' => $op_bal,
                    'entries' => $unit_entries,
                    'total_debit' => $total_debit,
                    'total_credit' => $total_credit,
                ];
            }
            
            if($account->type == 'D' && $grand_closing_balance > 0){
                $grand_closing_balance += $account->opening_balance;
            } else if($account->type == 'D' && $grand_closing_balance < 0){
                $grand_closing_balance += $account->opening_balance;
            } else if($account->type == 'C' && $grand_closing_balance > 0){
                $grand_closing_balance -= $account->opening_balance;
            } else if($account->type == 'C' && $grand_closing_balance < 0){
                $grand_closing_balance -= $account->opening_balance;
            }
        }

        $coa_ob = collect(CoaOb::where('coa_id', $chart_of_account_id)->get());
        $dr_coa_ob = $coa_ob->where('balance_type', 'D')->sum('amount');
        $cr_coa_ob = $coa_ob->where('balance_type', 'C')->sum('amount');
        $coa_opb = $dr_coa_ob - $cr_coa_ob;

        try {
            // dd($entries);
            $data = [
                'title' => $title,
                'chart_of_account_id' => $chart_of_account_id,
                'from' => $from,
                'to' => $to,
                'accountDefaultSettings' => accountDefaultSettings(),
                'account' => $account,
                'coa_ob' => 0,//$coa_opb,
                'currency' => Currency::find($currency_id),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'entries' => $entries,
                'exchangeRates' => $exchangeRates,
                'unit_ids' => $hr_unit_id,
                'currency_id' => $currency_id,
                'cost_center_id' => $cost_center,
                'openingBalances' => $opBalances,
                'grand_closing_balance' => $grand_closing_balance,
                'units' => Unit::select('hr_unit_name', 'hr_unit_short_name', 'hr_unit_id')->where('hr_unit_id','<>',5)->orderBy('hr_unit_short_name', 'asc')->get(),
                'pdf_link' => url('accounting/ledger-statement?report_type=pdf&cost_centre='.$cost_center.'&sub_cost_center_id='.$sub_cost_center_id.'&currency_id='.$currency_id.'&chart_of_account_id='.$chart_of_account_id.'&from='.$from.'&to='.$to.'&hr_unit_id='. rtrim($unit_ids, ','))
            ];

            //return $data;

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.ledgerStatements.pdf', $data, $title, $title, 'a4', 'P');
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.ledgerStatements.report1', $data);
            }

            return view('accounting.backend.pages.reports.ledgerStatements.index', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }
}
