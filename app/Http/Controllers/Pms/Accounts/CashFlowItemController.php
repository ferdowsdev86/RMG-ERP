<?php

namespace App\Http\Controllers\Pms\Accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsModels\Accounts\CashFlowItem;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\EntryItem;
use DB, Auth, App, DataTables;

class CashFlowItemController extends Controller{
    public function index(){
        $coa_ids = DB::table('pms.chart_of_accounts')
        ->select(
            'id',
            DB::raw("CONCAT(code, ' - ', name) as name")
        )
        ->orderBy('code', 'asc')
        ->get();
        $data['data'] = [
            'coa_ids' => $coa_ids
        ];
        return view('accounting.backend.pages.cash-flow-items', $data);
    }

    public function cash_flow_working_report(){
        return view('accounting.backend.pages.cash-flow-working-report');
    }

    public function cash_flow_working_report_data(Request $e){
        $from = $e->from ? $e->from : date('Y-m-01');
        $to = $e->to ? $e->to : date('Y-m-d');
        $qry = DB::table('pms.cash_flow_working_report_items as cfwri')
        ->select(
            'cfwri.id',
            'cfwri.coa_id', 
            'cfwri.coa_ids', 
            'cfwri.item_head', 
            'cfwri.status', 
            'cfwri.section',
            'cfwri.sort',
        )
        ->orderBy('cfwri.sort', 'asc')
        ->get()
        ->groupBy('section')
        ->map(function ($items, $section) {
            return [
                'section' => $section,
                'sort' => $items[0]->sort,
                'items' => $items
            ];
        });

        $arr = [];
        $cash_bank_coa_ids = ChartOfAccount::whereIn('account_group_id', [156,157,221,222])->pluck('id');
        foreach($qry as $ftc){
            $item = [];
            $tamount = 0;
            foreach($ftc['items'] as $item_ftc){
                $entry_ids = EntryItem::where('chart_of_account_id', json_decode($item_ftc->coa_ids))->pluck('entry_id');
                $coa_codes = ChartOfAccount::whereIn("id", json_decode($item_ftc->coa_ids))->pluck("code")->implode(", ");
                $amount = DB::table('pms.entry_items as ei')
                    ->join('pms.entries as e', 'e.id', 'ei.entry_id')
                    ->when($from && $to, fn($q) =>
                        $q->whereBetween('e.date', [$from, $to])
                    )
                    ->where('e.date', '>', '2024-10-31')
                    ->when(!empty($entry_ids), fn($q) =>
                        $q->whereIn('ei.entry_id', $entry_ids)
                    )
                    ->whereIn('ei.chart_of_account_id', $cash_bank_coa_ids)
                    ->where('ei.debit_credit', $ftc['sort'] == 0 ? 'C' : 'D')
                    ->sum('ei.amount');
                $tamount += $amount;
                $item[] = [
                    'id' => $item_ftc->id,
                    'coa_id' => $item_ftc->coa_id,
                    'section' => $item_ftc->section,
                    'item_head' => $item_ftc->item_head,
                    'coa_code' => $coa_codes,
                    'status' => $item_ftc->status,
                    'sort' => $item_ftc->sort,
                    'amount' => $amount,
                ];
            }
            $arr[] = [
                'section' => $ftc['section'],
                'sort' => $ftc['sort'],
                'amount' => $tamount,
                'items' => $item
            ];
        }
        return $arr;
    }

    public function data(){
        $qry = DB::table('pms.cash_flow_working_report_items as cfwri')
        ->select(
            'cfwri.id', 
            'cfwri.item_head', 
            'cfwri.status', 
            'cfwri.section',
            'cfwri.coa_id',
            'cfwri.coa_ids'
        )
        ->get()
        ->groupBy('section')
        ->map(function ($items, $section) {
            return [
                'section' => $section,
                'items' => $items
            ];
        });

        $arr = [];
        foreach($qry as $ftc){
            $item = [];
            foreach($ftc['items'] as $item_ftc){
                $coa_codes = ChartOfAccount::whereIn("id", json_decode($item_ftc->coa_ids))->pluck("code")->implode(", ");
                $item[] = [
                    'id' => $item_ftc->id,
                    'coa_id' => $item_ftc->coa_id,
                    'section' => $item_ftc->section,
                    'item_head' => $item_ftc->item_head,
                    'coa_code' => $coa_codes,
                    'status' => $item_ftc->status,
                ];
            }
            $arr[] = [
                'section' => $ftc['section'],
                'items' => $item
            ];
        }
        return $arr;
    }

    public function store(Request $e){
        $data['status'] = 'error';
        DB::beginTransaction();
        // dd((int) $e->coa_id[0]);
        try{
            $qry = $e->id ? CashFlowItem::find($e->id) : new CashFlowItem;
            $qry->section = $e->section;
            $qry->coa_id = (int) $e->coa_id[0];
            $qry->coa_ids = json_encode($e->coa_id);
            $qry->item_head = $e->item_head;
            if($qry->save()){
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data Successfully Saved';
            } else {
                DB::rollback();
                $data['message'] = 'Unable to save data';
            }
        } catch (\Throwable $th){
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        
        return $data;
    }
}