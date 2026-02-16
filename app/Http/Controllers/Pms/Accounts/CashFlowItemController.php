<?php

namespace App\Http\Controllers\Pms\Accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsModels\Accounts\CashFlowItem;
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