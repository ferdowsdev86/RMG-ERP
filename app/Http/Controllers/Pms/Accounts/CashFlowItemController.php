<?php

namespace App\Http\Controllers\Pms\Accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsModels\Accounts\CashFlowItem;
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
        ->join('pms.chart_of_accounts as coa', 'coa.id', 'cfwri.coa_id')
        ->select(
            'cfwri.id', 
            'cfwri.coa_id', 
            'cfwri.item_head', 
            'cfwri.status', 
            'cfwri.section',
            'cfwri.sort',
            'coa.code as coa_code'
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
        foreach($qry as $ftc){
            $item = [];
            $tamount = 0;
            foreach($ftc['items'] as $item_ftc){
                $entry_ids = EntryItem::where('chart_of_account_id', $item_ftc->coa_id)->pluck('entry_id');
                $bank_ids = [231,317,472,506,507,508,509,551,552,553,555,556,557,561,563,565,566,567,568,571,574,575,579,582,583,591,595,599,601,602,606,608,609,616,619,623,628,631,633,638,640,641,644,650,651,717,788,824,825,954,975,980,988,995,1025,1026,1034,1051,1067,1155,1161,1167,1168,1169];
                $cash_ids = [243,299,326,425,430,647,913,914,915,916,919,920,921,936,937,1011,1012,1016,1115,1164,1176];

                $amount = DB::table('pms.entry_items as ei')
                    ->join('pms.entries as e', 'e.id', 'ei.entry_id')
                    ->when($from && $to, function($q) use ($from, $to){
                        $q->whereBetween('e.date', [$from, $to])
                        ->where('e.date', '>', '2024-10-31');
                    })
                    ->whereIn('ei.entry_id', $entry_ids)
                    ->whereIn('ei.chart_of_account_id', $bank_ids)
                    ->where('ei.debit_credit', ($ftc['sort'] == 0 ? 'C' : 'D'))
                    ->sum('ei.amount');
                $tamount += $amount;
                $item[] = [
                    'id' => $item_ftc->id,
                    'coa_id' => $item_ftc->coa_id,
                    'section' => $item_ftc->section,
                    'item_head' => $item_ftc->item_head,
                    'coa_code' => $item_ftc->coa_code,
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
        ->join('pms.chart_of_accounts as coa', 'coa.id', 'cfwri.coa_id')
        ->select(
            'cfwri.id', 
            'cfwri.coa_id', 
            'cfwri.item_head', 
            'cfwri.status', 
            'cfwri.section',
            'coa.code as coa_code'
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
                $item[] = [
                    'id' => $item_ftc->id,
                    'coa_id' => $item_ftc->coa_id,
                    'section' => $item_ftc->section,
                    'item_head' => $item_ftc->item_head,
                    'coa_code' => $item_ftc->coa_code,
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
        try{
            $qry = $e->id ? CashFlowItem::find($e->id) : new CashFlowItem;
            $qry->section = $e->section;
            $qry->coa_id = $e->coa_id;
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