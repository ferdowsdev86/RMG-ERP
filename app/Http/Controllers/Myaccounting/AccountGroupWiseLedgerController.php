<?php
namespace App\Http\Controllers\Myaccounting;

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\CmBankAdviceChild;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\AccountGroup;

class AccountGroupWiseLedgerController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 10000);
    }
    public function index()
    {
        if(auth()->user()->canany(['Ledger Report']))
        {
            return view('accounting.backend.pages.reports.ledgerStatements.group-ledger');
        }else{
            return $this->backWithError('Unauthorized access blocked');
        }
    }



    public function report_data(Request $request)
    {
        $data = [];
        list(
            $unit_id, $cost_center_id, $sub_cost_center_id,
            $account_group_id, $coa_id, $from_date, $to_date,
            $relatedGroupIds
        ) = [
            $request->unit_id, $request->cost_center_id, $request->sub_cost_center_id,
            $request->account_group_id, $request->coa_id, $request->from_date,
            $request->to_date, []
        ];

        // Initialize data with default values
        $data = array_fill_keys([
            'account_group_name', 'account_group_opening',
            'account_group_debit', 'account_group_credit',
            'account_group_closing'
        ], 0);
        $data['account_group_name'] = '';

        if ($account_group_id) {
            $relatedGroupIds = DB::table('pms.chart_of_accounts')
                ->where('account_group_id', $account_group_id)
                ->exists() ? [$account_group_id] : $this->getRelatedGroups($account_group_id, DB::table('pms.account_groups')->get());

            $ag_group = AccountGroup::findOrFail($account_group_id);
            $data['account_group_name'] = "{$ag_group->name} [{$ag_group->code}]";
        }

        // Fetch ledger heads
        $ledger_heads = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.account_groups as accg', 'accg.id', 'coa.account_group_id')
            ->select(
                'coa.id', 'coa.name', 'coa.code',
                'coa.account_group_id', 'accg.name as group_name',
                'accg.code as group_code', 'coa.unit_id'
            )
            ->whereNotNull('coa.code')
            ->when($coa_id, fn($q) => $q->where('coa.id', $coa_id))
            ->when(!empty($relatedGroupIds), fn($q) => $q->whereIn('coa.account_group_id', $relatedGroupIds))
            ->when(!empty($unit_id) && $unit_id != -1, function ($q) use ($unit_id) {
                $q->where(function ($subQ) use ($unit_id) {
                    $subQ->whereNull('coa.unit_id')->orWhere('coa.unit_id', $unit_id);
                });
            })
            ->orderBy('coa.code')
            ->orderBy('coa.account_group_id')
            ->get();

        $ledgerIds = $ledger_heads->pluck('id')->all();

        // Fetch opening balances
        $opening_balance = DB::table('pms.entry_items as ei')
            ->selectRaw('ei.chart_of_account_id, cc.hr_unit_id,
                COALESCE(SUM(IF(ei.debit_credit = "D", ei.amount, -ei.amount)), 0) as opening_balance')
            ->leftJoin('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->where('e.date', '<', $from_date)
            ->when(!empty($ledgerIds), fn($q) => $q->whereIn('ei.chart_of_account_id', $ledgerIds))
            ->when(!empty($unit_id) && $unit_id != -1, fn($q) => $q->where('cc.hr_unit_id', $unit_id))
            ->when($cost_center_id, fn($q) => $q->where(fn($subQ) =>
                $subQ->where('ei.cost_centre_id', $cost_center_id)
                    ->orWhere('ei.sub_cost_center_id', $cost_center_id)
            ))
            ->when($sub_cost_center_id, fn($q) => $q->where('ei.sub_cost_center_id', $sub_cost_center_id));
            ;
        if(!empty($unit_id) && $unit_id != -1)
        {
            $opening_balance =  $opening_balance->groupBy('ei.chart_of_account_id', 'cc.hr_unit_id')
            ->get()
            ->groupBy('hr_unit_id')
            ->map(fn($items) => $items->keyBy('chart_of_account_id'))
            ->all();
        }else{
            $opening_balance =  $opening_balance->groupBy('ei.chart_of_account_id')
            ->get()
            ->keyBy('chart_of_account_id');
        }


        // Fetch entries and entry items
        $entry_items = DB::table('pms.entry_items as ei')
            ->selectRaw('ei.chart_of_account_id, cc.hr_unit_id, ei.amount, ei.debit_credit, e.code,
                e.date, ei.narration, e.entry_type_id, cc.id as cost_center_id, ei.sub_cost_center_id, ei.entry_id')
            ->leftJoin('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->whereBetween('e.date', [$from_date, $to_date])
            ->when(!empty($ledgerIds), fn($q) => $q->whereIn('ei.chart_of_account_id', $ledgerIds))
            ->when(!empty($unit_id) && $unit_id != -1, fn($q) => $q->where('cc.hr_unit_id', $unit_id))
            ->when($cost_center_id, fn($q) => $q->where(fn($subQ) =>
                $subQ->where('ei.cost_centre_id', $cost_center_id)
                    ->orWhere('ei.sub_cost_center_id', $cost_center_id)
            ))
            ->when($sub_cost_center_id, fn($q) => $q->where('ei.sub_cost_center_id', $sub_cost_center_id))
            ->orderBy('e.date')
            ->get();
        if(!empty($unit_id) && $unit_id != -1)
        {
            $entry_items = $entry_items->groupBy('hr_unit_id')
            ->map(fn($items) => $items->groupBy('chart_of_account_id'))->all();
        }else{
            $entry_items = $entry_items->groupBy('chart_of_account_id')->all();
        }

        $related_entries = DB::table('pms.entry_items as ei_main')
            ->join('pms.entry_items as ei_related', 'ei_main.entry_id', '=', 'ei_related.entry_id')
            ->join('pms.chart_of_accounts as coa', 'ei_related.chart_of_account_id', '=', 'coa.id')
            ->join('pms.entries as e', 'ei_related.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei_related.cost_centre_id', '=', 'cc.id')
            ->selectRaw("
                ei_related.entry_id,
                GROUP_CONCAT(
                    CONCAT(
                        CASE WHEN ei_related.debit_credit = 'D' THEN 'Debit: ' ELSE 'Credit: ' END,
                        coa.name, ' [', coa.code, ']'
                    ) SEPARATOR ', '
                ) AS entry_coa
            ")
            ->whereBetween('e.date', [$from_date, $to_date])
            ->when(!empty($ledgerIds), fn($query) => $query->whereIn('ei_main.chart_of_account_id', $ledgerIds))
            ->when(!empty($unit_id) && $unit_id != -1, fn($query) => $query->where('cc.hr_unit_id', $unit_id))
            ->when(!empty($cost_center_id), fn($query) => $query->where(function ($q) use ($cost_center_id) {
                $q->where('ei_main.cost_centre_id', $cost_center_id)
                  ->orWhere('ei_main.sub_cost_center_id', $cost_center_id);
            }))
            ->when(!empty($sub_cost_center_id), fn($query) => $query->where('ei_main.sub_cost_center_id', $sub_cost_center_id))
            ->groupBy('ei_related.entry_id')
            ->orderBy('ei_related.entry_id', 'asc')
            ->get()
            ->keyBy('entry_id');


        // Prepare ledger report data

        $ledger_report_data = [];

        if (!empty($unit_id) && $unit_id != -1) {
            $unit = Unit::findOrFail($unit_id);
            $data['unit_name'] = $unit->hr_unit_name;

            $total_opening = $total_debit = $total_credit = 0;

            foreach ($ledger_heads as $ledger) {
                $ledger_id = $ledger->id;
                $entries = $entry_items[$unit_id][$ledger_id] ?? [];

                $opening = $opening_balance[$unit_id][$ledger_id]->opening_balance ?? 0;
                $debit = 0;
                $credit = 0;

                foreach ($entries as $entry) {
                    if ($entry->debit_credit === 'D') {
                        $debit += $entry->amount;
                    } elseif ($entry->debit_credit === 'C') {
                        $credit += $entry->amount;
                    }
                }

                $closing = $opening + $debit - $credit;

                $ledger_report_data[$ledger_id] = [
                    'id' => $ledger_id,
                    'ledger_name' => "{$ledger->name} [{$ledger->code}]",
                    'ledger_group_name' => "{$ledger->group_name} [{$ledger->group_code}]",
                    'opening' => $opening,
                    'debit' => $debit,
                    'credit' => $credit,
                    'closing' => $closing,
                    'entries' => $entries, // Add only when needed
                ];

                // Accumulate totals
                $total_opening += $opening;
                $total_debit += $debit;
                $total_credit += $credit;
            }

            if ($account_group_id) {
                $data['account_group_opening'] = $total_opening;
                $data['account_group_debit'] = $total_debit;
                $data['account_group_credit'] = $total_credit;
                $data['account_group_closing'] = $total_opening + $total_debit - $total_credit;
            }
        } else {
            $total_opening = $total_debit = $total_credit = 0;

            foreach ($ledger_heads as $ledger) {
                $ledger_id = $ledger->id;
                $entries = $entry_items[$ledger_id] ?? [];

                $opening = $opening_balance[$ledger_id]->opening_balance ?? 0;
                $debit = 0;
                $credit = 0;

                foreach ($entries as $entry) {
                    if ($entry->debit_credit === 'D') {
                        $debit += $entry->amount;
                    } elseif ($entry->debit_credit === 'C') {
                        $credit += $entry->amount;
                    }
                }

                $closing = $opening + $debit - $credit;

                $ledger_report_data[$ledger_id] = [
                    'id' => $ledger_id,
                    'ledger_name' => "{$ledger->name} [{$ledger->code}]",
                    'ledger_group_name' => "{$ledger->group_name} [{$ledger->group_code}]",
                    'opening' => $opening,
                    'debit' => $debit,
                    'credit' => $credit,
                    'closing' => $closing,
                    'entries' => $entries, // Add only when needed
                ];

                // Accumulate totals
                $total_opening += $opening;
                $total_debit += $debit;
                $total_credit += $credit;
            }

            if ($account_group_id) {
                $data['account_group_opening'] = $total_opening;
                $data['account_group_debit'] = $total_debit;
                $data['account_group_credit'] = $total_credit;
                $data['account_group_closing'] = $total_opening + $total_debit - $total_credit;
            }
        }

        $data['ledgers']                = array_values($ledger_report_data);
        $data['related_entries']        = $related_entries;
        $data['cost_center_id_wise']    = DB::table('pms.cost_centres')->pluck('name','id')->toArray();
        $data['start_date']             = $from_date;
        $data['end_date']               = $to_date;
        $data['generated_at']           = date('d F, Y h:i: A');
        $data['generated_by']           = auth()->user()->name;
        $data['unit_id'] = $unit_id;
        return response()->json($data);
    }

    public function unit_list()
    {
        $units = DB::table('hr_unit')->where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_name')->orderBy('hr_unit_id','asc')->get()->toArray();
        array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All Unit"]);
        return response()->json($units);
    }

    public function cost_center_list(int $unit_id)
    {
        $data['cost_centers'] = unitWiseCostCenters($unit_id,'yes');
        $data['sub_cost_centers'] = unitWiseCostCenters($unit_id,'no');

        return response()->json($data);
    }

    public function account_group_list()
    {
        $account_groups = DB::table('pms.account_groups')->selectRaw("id,CONCAT(CONCAT(name,' [',code),']') as name,parent_id")->orderBy('code','asc')->get()->keyBy('id');
        $accountGropList = $this->generateAccountGroupOptions($account_groups,0);
        return response()->json($accountGropList);
    }

    private function generateAccountGroupOptions($groups, $parent_id = 0, $level = 0)
    {
        $data = [];
        foreach ($groups as $item) {
            if ($item->parent_id == $parent_id) {
                $data[] = [
                    'id' => $item->id,
                    'selectable' => true,
                    'value' => str_repeat(' - ', $level) . $item->name,
                    'parent_id' => $item->parent_id
                ];
                $data = array_merge($data, $this->generateAccountGroupOptions($groups, $item->id, $level + 1));
            }
        }
        return $data;
    }

    public function account_group_wise_coa_list(int $id)
    {
        $allGroups = DB::table('pms.account_groups')->get();
        $relatedGroupIds = $this->getRelatedGroups($id, $allGroups);
        $getAllGroupAndLedgers = getAllGroupAndLedgers(null,$relatedGroupIds);
        $chart_of_accounts = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        return response()->json($chart_of_accounts);
    }

    public function coa_list()
    {
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $chart_of_accounts = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        return response()->json($chart_of_accounts);
    }

    private function getRelatedGroups($id, $allGroups)
    {
        $allGroups = $allGroups->toArray();
        $relatedIds = [];
        function findParents($id, &$relatedIds, $allGroups)
        {
            foreach ($allGroups as $group) {
                if ($group->id == $id && $group->parent_id) {
                    $relatedIds[] = $group->parent_id;
                    findParents($group->parent_id, $relatedIds, $allGroups);
                }
            }
        }

        function findChildren($id, &$relatedIds, $allGroups)
        {
            foreach ($allGroups as $group) {
                if ($group->parent_id == $id) {
                    $relatedIds[] = $group->id;
                    findChildren($group->id, $relatedIds, $allGroups);
                }
            }
        }

        $relatedIds[] = $id;
        findParents($id, $relatedIds, $allGroups);
        findChildren($id, $relatedIds, $allGroups);
        return array_unique($relatedIds);
    }
}
