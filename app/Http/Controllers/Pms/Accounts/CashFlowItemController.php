<?php

namespace App\Http\Controllers\Pms\Accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsModels\Accounts\CashFlowItem;
use App\Models\PmsModels\Accounts\CashFlowItemCoa;
use App\Models\PmsModels\Accounts\CashFlowItemProjection;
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
            'coa_ids' => $coa_ids,
            'projection_1' => date('F', strtotime('+1 month')),
            'projection_2' => date('F', strtotime('+2 month')),
            'projection_3' => date('F', strtotime('+3 month')),
        ];
        return view('accounting.backend.pages.cash-flow-items', $data);
    }

    public function cash_flow_working_report(){
        $data['data'] = [
            'projection_1' => date('F', strtotime('+1 month')),
            'projection_2' => date('F', strtotime('+2 month')),
            'projection_3' => date('F', strtotime('+3 month')),
        ];
        return view('accounting.backend.pages.cash-flow-working-report', $data);
    }

    public function cash_flow_working_report_data(Request $e){
        $from = $e->from ? $e->from : date('Y-m-01');
        $to = $e->to ? $e->to : date('Y-m-d');
        $qry = DB::table('pms.cash_flow_working_report_items as cfwri')
        ->select(
            'cfwri.id',
            'cfwri.coa_ids', 
            'cfwri.item_head', 
            'cfwri.status', 
            'cfwri.section',
            'cfwri.sort',
            'cfwri.projection_1',
            'cfwri.projection_2',
            'cfwri.projection_3',
        )
        ->where('cfwri.is_deleted', 0)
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
                    'section' => $item_ftc->section,
                    'item_head' => $item_ftc->item_head,
                    'coa_code' => $coa_codes,
                    'status' => $item_ftc->status,
                    'sort' => $item_ftc->sort,
                    'projection_1' => $item_ftc->projection_1,
                    'projection_2' => $item_ftc->projection_2,
                    'projection_3' => $item_ftc->projection_3,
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
            'cfwri.coa_ids',
            'cfwri.projection_1',
            'cfwri.projection_2',
            'cfwri.projection_3',
        )
        ->where('cfwri.is_deleted', 0)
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
                $coa_ids = CashFlowItemCoa::where("cfwri_id", $item_ftc->id)->get();
                $projections = CashFlowItemProjection::where("cfwri_id", $item_ftc->id)->get();
                $item[] = [
                    'id' => $item_ftc->id,
                    'section' => $item_ftc->section,
                    'item_head' => $item_ftc->item_head,
                    'coa_code' => $coa_codes,
                    'status' => $item_ftc->status,
                    'projection_1' => $item_ftc->projection_1,
                    'projection_2' => $item_ftc->projection_2,
                    'projection_3' => $item_ftc->projection_3,
                    'coa_id' => $coa_ids,
                    'projections' => $projections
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
        // dd(count($e->coa_id));
        try{
            $coa_ids = collect($e->coa_id)->pluck('coa_id');
            // dd($coa_ids);
            $qry = $e->id ? CashFlowItem::find($e->id) : new CashFlowItem;
            $qry->section = $e->section;
            $qry->item_head = $e->item_head;
            $qry->coa_ids = $coa_ids;
            $qry->projection_1 = $e->projection_1;
            $qry->projection_2 = $e->projection_2;
            $qry->projection_3 = $e->projection_3;            
            if($qry->save()){
                if(count($e->coa_id)){
                    $ex_ids = CashFlowItemCoa::where('cfwri_id', $qry->id)->pluck('id');
                    foreach($e->coa_id as $coa_id){
                        $cqry = new CashFlowItemCoa;
                        $cqry->cfwri_id = $qry->id;
                        $cqry->coa_id = $coa_id['coa_id'];
                        $cqry->dr_cr = $coa_id['dr_cr'];
                        if(!$cqry->save()){
                            DB::rollback();
                            $data['message'] = 'Unable to save data';
                            return $data;
                        }
                    }

                    CashFlowItemCoa::whereIn('id', $ex_ids)->delete();
                }

                if(count($e->projections)){
                    $ex_ids = CashFlowItemProjection::where('cfwri_id', $qry->id)->pluck('id');
                    foreach($e->projections as $projection){
                        $cqry = new CashFlowItemProjection;
                        $cqry->cfwri_id = $qry->id;
                        $cqry->month = $projection['month'];
                        $cqry->amount = $projection['amount'];
                        if(!$cqry->save()){
                            DB::rollback();
                            $data['message'] = 'Unable to save data';
                            return $data;
                        }
                    }

                    CashFlowItemProjection::whereIn('id', $ex_ids)->delete();
                }
                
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

    public function item_trash($id){
        $data['status'] = 'error';
        DB::beginTransaction();
        try{
            $qry = CashFlowItem::find($id);
            $action_log = $qry->action_log ? json_decode($qry->action_log) : [];
            $action_log[] = [
                'action' => 'Deleted',
                'time' => now(),
                'user' => '['.auth()->user()->employee->associate_id.'] '.auth()->user()->name
            ];
            $qry->is_deleted = 1;
            $qry->action_log = json_encode($action_log);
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