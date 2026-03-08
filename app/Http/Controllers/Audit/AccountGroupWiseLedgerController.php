<?php
namespace App\Http\Controllers\Audit;

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\AuditEntry;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\CmBankAdviceChild;
use App\Models\PmsModels\Accounts\AuditEntryItem;
use App\Models\PmsModels\Accounts\AccountGroup;
use App\Models\PmsModels\Accounts\CostCentre;

class AccountGroupWiseLedgerController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 10000);
    }
    public function index(){
        $data['combined_cost_centers'] = DB::table('pms.cost_centres')->whereIn('id', AuditEntry::$md_sir_cost_centre)
        ->orderBy('name', 'asc')->get(['id', 'name','account_group_id'])->toArray();
        array_unshift($data['combined_cost_centers'], (object) ["id" => -1, "name" => "ALL UNIT COMMON", "account_group_id" => ""]);
        return view('audit.report.ledger-report', $data);
        return view('accounting.backend.pages.reports.ledgerStatements.group-ledger', $data);
    }



    public function report_data(Request $request)
    {
        $data = [];
        $common_cost_center_ids = CostCentre::where('is_common',1)->pluck('id')->toArray();
        list(
            $unit_id, $cost_center_id, $sub_cost_center_id,
            $account_group_id, $coa_id, $from_date, $to_date,
            $relatedGroupIds
        ) = [
            $request->unit_id, $request->cost_center_id, $request->sub_cost_center_id,
            $request->account_group_id, $request->coa_id, $request->from_date,
            $request->to_date, []
        ];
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
            ->orderBy('coa.code')
            ->orderBy('coa.account_group_id')
            ->get();
        $ledgerIds = $ledger_heads->pluck('id')->all();
        $opening_balance = DB::table('pms.audit_entry_items as ei')
            ->selectRaw('ei.chart_of_account_id, e.unit_id as hr_unit_id,
                COALESCE(SUM(IF(ei.debit_credit = "D", ei.amount, -ei.amount)), 0) as opening_balance')
            ->leftJoin('pms.audit_entries as e', 'ei.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->where('e.date', '>', '2024-10-31')
            ->where('e.date', '<', $from_date)
            ->when(!empty($ledgerIds), fn($q) => $q->whereIn('ei.chart_of_account_id', $ledgerIds))
            ->when(!empty($unit_id) && $unit_id != -1, fn($q) => $q->whereIn('e.unit_id', $unit_id))
            ->when(!empty($cost_center_id) && $cost_center_id != -1, fn($q) => $q->where(fn($subQ) =>
                $subQ->where('ei.cost_centre_id', $cost_center_id)
                    ->orWhere('ei.sub_cost_center_id', $cost_center_id)
            ))
            // ->when(!empty($cost_center_id) && $cost_center_id == -1, fn($q) => $q->where(fn($subQ) =>
            //     $subQ->whereIn('ei.cost_centre_id', $common_cost_center_ids)
            //         ->orWhereIn('ei.sub_cost_center_id',$common_cost_center_ids)
            // ))
            ->when($sub_cost_center_id, fn($q) => $q->where('ei.sub_cost_center_id', $sub_cost_center_id));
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

        $openingBalances = DB::table('pms.audit_coa_opening_balances as cob')
            ->leftJoin('pms.chart_of_accounts as coa', 'cob.coa_id', 'coa.id')
            ->select(
                'coa.id', 'coa.name', 'coa.code', 'cob.coa_id',
                DB::raw("sum(case when cob.balance_type = 'D' then cob.amount else -cob.amount end) as op_bal")
            )
            ->when($unit_id, function ($q) use ($unit_id) {
                $q->whereIn('cob.unit_id', $unit_id);
            })
            ->where('cob.amount', '>', 0)
            ->groupBy('cob.coa_id')
            ->get()
            ->keyBy('id');

        $entry_items_with_related = DB::table('pms.audit_entry_items as ei')
            ->selectRaw("ei.chart_of_account_id,e.unit_id as hr_unit_id,ei.amount,
                ei.debit_credit,e.code,e.date,ei.narration,e.entry_type_id,
                cc.id as cost_center_id,ei.sub_cost_center_id,ei.entry_id,
                GROUP_CONCAT(CONCAT(
                        CASE WHEN ei_related.debit_credit = 'D' THEN 'Debit: ' ELSE 'Credit: ' END,
                        coa.name, ' [', coa.code, ']'
                    ) SEPARATOR ', ') AS entry_coa
            ")
            ->leftJoin('pms.audit_entries as e', 'ei.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->leftJoin('pms.audit_entry_items as ei_related', 'ei.entry_id', '=', 'ei_related.entry_id')
            ->leftJoin('pms.chart_of_accounts as coa', 'ei_related.chart_of_account_id', '=', 'coa.id')
            ->where('e.date', '>', '2024-10-31')
            ->whereBetween('e.date', [$from_date, $to_date])
            ->when(!empty($ledgerIds), fn($q) => $q->whereIn('ei.chart_of_account_id', $ledgerIds))
            ->when(!empty($unit_id) && $unit_id != -1, fn($q) => $q->whereIn('e.unit_id', $unit_id))
            ->when(!empty($cost_center_id) && $cost_center_id != -1, fn($q) => $q->where(function ($subQ) use ($cost_center_id) {
                $subQ->where('ei.cost_centre_id', $cost_center_id)
                    ->orWhere('ei.sub_cost_center_id', $cost_center_id);
            }))
            ->when(!empty($cost_center_id) && $cost_center_id == -1, fn($q) => $q->where(function ($subQ) use ($common_cost_center_ids) {
                $subQ->whereIn('ei.cost_centre_id', $common_cost_center_ids)
                    ->orWhereIn('ei.sub_cost_center_id', $common_cost_center_ids);
            }))

            ->when($sub_cost_center_id, fn($q) => $q->where('ei.sub_cost_center_id', $sub_cost_center_id))
            ->groupBy([
                'ei.chart_of_account_id',
                'e.unit_id',
                'ei.amount',
                'ei.debit_credit',
                'e.code',
                'e.date',
                'ei.narration',
                'e.entry_type_id',
                'cc.id',
                'ei.sub_cost_center_id',
                'ei.entry_id'
            ])
            ->orderBy('e.date', 'asc')
            ->get();

            if (!empty($unit_id) && $unit_id != -1) {
                $entry_items = $entry_items_with_related->groupBy('hr_unit_id')
                    ->map(fn($items) => $items->groupBy('chart_of_account_id'))->all();
            } else {
                $entry_items = $entry_items_with_related->groupBy('chart_of_account_id')->all();
            }
        $ledger_report_data = [];
        if (!empty($unit_id) && $unit_id != -1) {
            $unit = Unit::whereIn('hr_unit_id', $unit_id)->pluck('hr_unit_name');
            $data['unit_name'] = $unit[0];
            $data['units'] = $unit;
        }
        // dd($ledger_heads, $unit_id, $entry_items);
        $total_opening = $total_debit = $total_credit = 0;
        foreach ($ledger_heads as $ledger) {
            for($in = 0; $in < count($unit_id); $in++){
                $ledger_id = $ledger->id;                             
                $entries = !empty($unit_id) && $unit_id != -1 ? ($entry_items[$unit_id[$in]][$ledger_id] ?? []) : $entry_items[$ledger_id] ?? [];
                // dd($entries);   
                $opening = !empty($unit_id) && $unit_id != -1 ? ($opening_balance[$unit_id[$in]][$ledger_id]->opening_balance ?? 0) : $opening_balance[$ledger_id]->opening_balance ?? 0;
                // dd($ledger_id);
                if(isset($openingBalances[$ledger_id])){
                    $opening += $openingBalances[$ledger_id]->op_bal;
                }
                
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
                $ledger_report_data[$unit_id[$in]][$ledger_id] = [
                    'id' => $ledger_id,
                    'ledger_name' => "{$ledger->name} [{$ledger->code}]",
                    'ledger_group_name' => "{$ledger->group_name} [{$ledger->group_code}]",
                    'opening' => $opening,
                    'debit' => $debit,
                    'credit' => $credit,
                    'closing' => $closing,
                    'entries' => $entries
                ];
                // dd($ledger_report_data[$ledger_id]);
                $total_opening += $opening;
                $total_debit += $debit;
                $total_credit += $credit;    
            }
        }
        // dd($ledger_report_data);
        if ($account_group_id) {
            $data['account_group_opening'] = $total_opening;
            $data['account_group_debit'] = $total_debit;
            $data['account_group_credit'] = $total_credit;
            $data['account_group_closing'] = $total_opening + $total_debit - $total_credit;
        }
        $data['ledgers']                = array_values($ledger_report_data);
        // dd($data['ledgers']);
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
        $units = DB::table('hr_unit')->where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_short_name','asc')->get()->toArray();
        array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All Unit", "hr_unit_short_name" => "All Units"]);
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
        $account_groups = DB::table('pms.account_groups')->selectRaw("id,code,CONCAT(CONCAT(name,' [',code),']') as name,parent_id")->orderBy('code','asc')->get()->keyBy('id');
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
                    'code' => $item->code,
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
