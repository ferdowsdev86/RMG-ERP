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

use App, DB;
use App\Models\Hr\Unit;
use App\User;
use App\Models\PmsModels\Accounts\CostCentre;
use Illuminate\Support\Facades\Auth;

class LedgerStatementController extends Controller
{
    public function search(Request $request){
        return getAllGroupAndLedgers2($request->term);
    }

    public function get_cost_centers(Request $e){
        $unit_ids = $e->unit_ids;
        $qry = DB::table('pms.cost_centres')->whereIn("hr_unit_id", $unit_ids)->orderBy('name', 'asc')->where('name', '!=', 'COMMON')->pluck('name')->toArray();
        $result = array_values(array_unique($qry));
        return $result;
    }

    public function cashPointEmployeeLedger(){
        $title = 'Report - Cash Point Employee Ledger';

        $cashiers = User::role('Cashier')->get();

        $from = request()->has('from') ? request()->from : date('Y-m-01');
        $to = request()->has('to') ? request()->to : date('Y-m-t');
        $hr_unit_id = request()->has('hr_unit_id') ? request()->hr_unit_id : 0;
        $employee_id = request()->has('employee_id') ? request()->employee_id : '';
        $coa_id = request()->has('coa_id') ? request()->coa_id : '';
        $coa_ids = request()->has('coa_ids') ? request()->coa_ids : '';
        $report_type = request()->has('report_type') ? request()->report_type : '';
        $cost_center = request()->cost_centre ? request()->cost_centre : 0;
        $sub_cost_center_id = request()->sub_cost_center_id ? request()->sub_cost_center_id : 0;
        $currency_id = request()->has('currency_id') ? request()->currency_id : 0;
        $account = ChartOfAccount::find($coa_id); 
        $exchangeRates = $entryItems = $unit_ids = '';

        $data['data']   = '';
        $entries = [];
        $g_entries = [];
        $coass = "";
        if($coa_id || $coa_ids){

            if($coa_id == ['all']){
                $css = [];
                foreach(get_cash_ledgers() as $unit){
                    $coas = $unit->coas;
                    foreach($coas as $coa){
                        $css[] = $coa->id;
                    }
                }
                
                $coa_id = $css;
            }

            if($report_type == 'pdf'){
                $coa_id = explode(",", $coa_ids);                
            }

            $cost_centres = [];
            
            for($ci = 0; $ci < count($coa_id); $ci++){
                $coass .= $coa_id[$ci].',';
                $ci_coaid = $coa_id[$ci];
                $cash_ledger_name = ChartOfAccount::find($coa_id[$ci]);

                $entries = Entry::with([
                    'entryType',
                    'items.chartOfAccount.accountGroup.accountClass',
                    'items.costCentre.unit',
                    'exchangeRate.currency'
                ])
                ->whereBetween('date', [$from, $to])
                ->whereHas('items', function($query) use($ci_coaid, $cost_centres){
                    $query->where('chart_of_account_id', $ci_coaid);    
                    if($cost_centres){
                        $query->whereIn('cost_centre_id', $cost_centres)
                        ->orWhereIn('sub_cost_center_id', $cost_centres);
                    }
    
                    return $query;
    
                });

                if(auth()->user()->hasRole('Cashier')){
                    $entries = $entries->where('created_by', Auth::id());
                } else if($employee_id){
                    $entries = $entries->where('created_by', $employee_id);
                }

                $entries = $entries->orderBy('date','asc')->get();

                $unit_wise_op_balance = unit_opening_balance($cash_ledger_name->unit_id, '', date('Y-m-d', strtotime($from.' -1 days')), $ci_coaid)['opening_balance'];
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

            //return $g_entries;
            if($report_type == 'pdf'){
                $hr_unit_id = explode(",", $hr_unit_id);
            }

            $hr_unit_id = [];
            for($ci = 0; $ci < count($coa_id); $ci++){
                $get_unit_id = ChartOfAccount::find($coa_id[$ci]);
                $hr_unit_id[] = $get_unit_id->unit_id;
            }
            
            if(count($hr_unit_id) > 0){
                for($i = 0; $i < count($hr_unit_id); $i++){
                    $unit_ids .= $hr_unit_id[$i].',';
                    if($cost_center){
                        $cost_centres[] = DB::table('pms.cost_centres')->where('hr_unit_id', $hr_unit_id[$i])->where('name', $cost_center)->first()->id;
                    }
                }
            }

            //$hr_unit_id = $hr_unit_id == ['all'] ? Unit::pluck('hr_unit_id') : $hr_unit_id;
            
            $entryItems = EntryItem::with([
                'entry.exchangeRate',
                'costCentre.unit'
            ])
            ->whereIn('chart_of_account_id', $coa_id)
            ->whereHas('entry', function($query) use($from, $to){
                return $query->whereBetween('date', [$from, $to]);
            });

            // ->whereHas('coa_id', function($query) use($coa_id){
            //     return $query->whereIn('chart_of_account_id', $coa_id);
            // });
            // ->whereHas('costCentre', function($query) use($hr_unit_id){
            //     return $query->whereIn('hr_unit_id', $hr_unit_id);
            // });

            $entryItems = $entryItems->get();

            $exchangeRates = ExchangeRate::where('currency_id', '!=', $currency_id)
            ->whereHas('entries.items', function($query) use($entryItems){
                return $query->whereIn('id', $entryItems->pluck('id')->toArray());
            })
            ->get();

            $entries = Entry::with([
                'entryType',
                'items.chartOfAccount.accountGroup.accountClass',
                'items.costCentre.unit',
                'exchangeRate.currency'
            ])
            ->whereBetween('date', [$from, $to])
            ->whereHas('items', function($query) use($coa_id, $cost_centres){
                $query->where('chart_of_account_id', $coa_id);

                if($cost_centres){
                    $query->whereIn('cost_centre_id', $cost_centres)
                    ->orWhereIn('sub_cost_center_id', $cost_centres);
                }

                return $query;

            });

            $entries = $entries->orderBy('date','asc')->get();
            
        }

        try {

            $get_units = [];
            $hr_units = [];
            foreach(get_cash_ledgers() as $unit){
                $coas = $unit->coas;
                foreach($coas as $coa){
                    $hr_units = [$coa->unit_id];
                    $get_units[] = (object) [
                        'hr_unit_name' => $coa->name,
                        'hr_unit_id' => $coa->unit_id
                    ];
                }                
            }
            
            $data = [
                'title' => $title,
                'chart_of_account_id' => $coa_id,
                'from' => $from,
                'to' => $to,
                'accountDefaultSettings' => accountDefaultSettings(),
                'account' => $account,
                'currency' => Currency::find($currency_id),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'entries' => $entries,
                'g_entries' => $g_entries,
                'exchangeRates' => $exchangeRates,
                'entryItems' => $entryItems,
                'unit_ids' => $hr_unit_id,
                'currency_id' => $currency_id,
                'cost_center_id' => $cost_center,
                'get_units' => $get_units,
                'hr_units' => $hr_units,
                'units' => get_cash_ledgers(), //Unit::select('hr_unit_name', 'hr_unit_id')->where('hr_unit_id','<>',5)->get(),
                'pdf_link' => url('accounting/cash-point-employee-ledger?report_type=pdf&cost_centre='.$cost_center.'&sub_cost_center_id='.$sub_cost_center_id.'&currency_id='.$currency_id.'&coa_ids='.$coass.'&from='.$from.'&to='.$to.'&hr_unit_id='),
                'error'  => false,
                'msg'    => 'Success',
                'cashiers' => $cashiers
            ];

            if(request()->has('report_type')){
                if(request()->report_type == 'pdf'){
                    return viewMPDF('accounting.backend.pages.reports.ledgerStatements.cashPointPdf', $data, $title, $title, 'a4', 'L');
                }
                
                if(request()->report_type == 'report'){
                    return view('accounting.backend.pages.reports.ledgerStatements.cashPointLedger', $data);
                }
            }
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->report_type == 'report'){
                return $th->getMessage();
            }

            $data['error'] = true;
            $data['msg'] = $th->getMessage();

            //return $this->backWithError($th->getMessage());
        }

        return view('accounting.backend.pages.reports.ledgerStatements.cashPointLedgerIndex', $data);
    }

    public function index()
    {
        $title = 'Report - Ledger Statement';

        $chart_of_account_id = request()->has('chart_of_account_id') ? request()->get('chart_of_account_id') : 0;
        $hr_unit_id = request()->has('hr_unit_id') ? request()->get('hr_unit_id') : 0;
        $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
        $report_type = request()->has('report_type') ? request()->get('report_type') : '';
        $cost_center = request()->cost_centre ? request()->cost_centre : 0;
        $sub_cost_center_id = request()->sub_cost_center_id ? request()->sub_cost_center_id : 0;
        $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
        $to = request()->has('to') ? request()->get('to') : date('Y-m-t');
        $account = ChartOfAccount::find($chart_of_account_id); 
        $exchangeRates = $entryItems = $unit_ids = '';

        $entries = [];
        $opening_balance = 0;
        if(request()->has('chart_of_account_id')){
            $cost_centres = [];
            if($report_type == 'pdf'){
                $hr_unit_id = explode(",", $hr_unit_id);
            }
            
            if(count($hr_unit_id) > 0){
                for($i = 0; $i < count($hr_unit_id); $i++){
                    $unit_ids .= $hr_unit_id[$i].',';
                    if($cost_center){
                        $cost_centres[] = DB::table('pms.cost_centres')->where('hr_unit_id', $hr_unit_id[$i])->where('name', $cost_center)->first()->id;
                    }
                }
            }

            $hr_unit_id = $hr_unit_id == ['all'] ? Unit::pluck('hr_unit_id') : $hr_unit_id;

            $fiscalYear = FiscalYear::where('start', '<=', $from)->where('end', '>=', $to)->orderBy('id', 'desc')->first();            
            $all = getAllGroupAndLedgers();
            //return auth()->user()->costCentre->company_id;
            //$activeFiscalYear = getActiveFiscalYear(auth()->user()->costCentre->company_id);            

            // $entryItems = EntryItem::with([
            //     'entry.exchangeRate'
            // ])
            // ->whereHas('entry', function($query) use($fiscalYear){
            //     return $query->where('date', '>=', $fiscalYear->start);
            // })
            // ->whereHas('entry', function($query) use($from){
            //     return $query->where('date', '<=', $from);
            // })
            // ->whereHas('entry', function($query) use($activeFiscalYear){
            //     return $query->where('fiscal_year_id', $activeFiscalYear->id);
            // })
            // ->get();

            $entryItems = EntryItem::with([
                'entry.exchangeRate',
                'costCentre.unit'
            ])
            ->whereHas('entry', function($query) use($from, $to){
                return $query->whereBetween('date', [$from, $to]);
            })
            ->whereHas('costCentre', function($query) use($hr_unit_id){
                return $query->whereIn('hr_unit_id', $hr_unit_id);
            });

            $entryItems = $entryItems->get();

            //return $entryItems;

            // $carryForwarded = FiscalYearClosingLedger::with([
            //     'fiscalYearClosing.exchangeRate',
            //     'chartOfAccount'
            // ])
            // ->whereHas('FiscalYearClosing', function($query) use($activeFiscalYear){
            //     return $query->where('to_fiscal_year_id', $activeFiscalYear->id);
            // })->get();

            $exchangeRates = ExchangeRate::where('currency_id', '!=', $currency_id)
            ->whereHas('entries.items', function($query) use($entryItems){
                return $query->whereIn('id', $entryItems->pluck('id')->toArray());
            })
            ->get();

            //$opening_balance = ledgerClosingBalance($account->accountGroup, $account, $fiscalYear->start, date('Y-m-d', strtotime($from.' -1 days')), $currency_id, $exchangeRates, $entryItems, $all, auth()->user()->costCentre->company_id, $activeFiscalYear->id);
            //$opening_balance = unit_opening_balance($account->accountGroup, $account, $from, date('Y-m-d', strtotime($from.' -1 days')), $currency_id, $exchangeRates, $entryItems, $all, 3, '');
            //return $opening_balance;

            $entries = Entry::with([
                'entryType',
                'items.chartOfAccount.accountGroup.accountClass',
                'items.costCentre.unit',
                'exchangeRate.currency'
            ])
            ->whereBetween('date', [$from, $to])
            ->whereHas('items', function($query) use($chart_of_account_id, $cost_centres){
                $query->where('chart_of_account_id', $chart_of_account_id);

                if($cost_centres){
                    $query->whereIn('cost_centre_id', $cost_centres)
                    ->orWhereIn('sub_cost_center_id', $cost_centres);
                }

                return $query;

            })
            ->whereHas('items.costCentre.unit', function($query) use($hr_unit_id){
                return $query->whereIn('hr_unit_id', $hr_unit_id);
            });
            // ->when($hr_unit_id > 0, function($q) use ($hr_unit_id){
            //     $q->whereHas('items.costCentre.unit', function($query) use($hr_unit_id){
            //         return $query->where('hr_unit_id', $hr_unit_id);
            //     });
            // })

            $entries = $entries->orderBy('date','asc')->get();

            // $entries1 = [];
            // foreach($entries as $entry){
            //     $entries1[] = $entry->items[0]->costCentre->hr_unit_id;
            // }

            // sort($entries1);

            // $p = '';
            // for($i = 0; $i < count($hr_unit_id); $i++){
            //     foreach($entries as $entry){                
            //         if($entry->items[0]->costCentre->hr_unit_id == $hr_unit_id[$i]){
            //             $p .= $entry->items[0]->costCentre->unit->hr_unit_short_name."\n";
            //         }
            //     }
            // }

            // return $p;
        }

        try {
            $data = [
                'title' => $title,
                'chart_of_account_id' => $chart_of_account_id,
                'from' => $from,
                'to' => $to,
                'accountDefaultSettings' => accountDefaultSettings(),
                'account' => $account,
                //'opening_balance' => $opening_balance,
                'currency' => Currency::find($currency_id),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'entries' => $entries,
                //'entries1' => $entries1,
                'exchangeRates' => $exchangeRates,
                'entryItems' => $entryItems,
                'unit_ids' => $hr_unit_id,
                'currency_id' => $currency_id,
                'cost_center_id' => $cost_center,
                'units' => Unit::select('hr_unit_name', 'hr_unit_id')->where('hr_unit_id','<>',5)->get(),
                'pdf_link' => url('accounting/ledger-statement?report_type=pdf&cost_centre='.$cost_center.'&sub_cost_center_id='.$sub_cost_center_id.'&currency_id='.$currency_id.'&chart_of_account_id='.$chart_of_account_id.'&from='.$from.'&to='.$to.'&hr_unit_id='. rtrim($unit_ids, ','))
            ];

            //return $data;

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.ledgerStatements.pdf', $data, $title, $title, 'a4', 'L');
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.ledgerStatements.report', $data);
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
