<?php

namespace App\Http\Controllers\Myaccounting\Support;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class PoIjoCheckController extends Controller
{
    public function index()
    {
        $data['units'] = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5])->values();
        return view('accounting.backend.pages.supports.po_ijo', compact('data'));
    }

    public function reports(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $getPoIds = [];
            // check grn date
            if(!empty($request->grn_date_from) && !empty($request->grn_date_to)){
                $grnPoIds = DB::table('pms.goods_received_notes')
                    ->whereDate('grn_date', '>=', $request->grn_date_from)
                    ->whereDate('grn_date', '<=', $request->grn_date_to)
                    ->pluck('purchase_order_id')->unique();
            }
            // check bill date
            if(!empty($request->bill_date_from) && !empty($request->bill_date_to)){
                $billPoIds = DB::table('pms.billing_master')
                    ->whereDate('bill_date', '>=', $request->bill_date_from)
                    ->whereDate('bill_date', '<=', $request->bill_date_to)
                    ->pluck('po_id')->unique();
            }
            $dateFlag = 0;
            if(!empty($request->grn_date_from) && !empty($request->grn_date_to) && !empty($request->bill_date_from) && !empty($request->bill_date_to)){
                $getPoIds = collect($grnPoIds)->intersect(collect($billPoIds));
                $dateFlag = 1;
            }elseif(!empty($request->grn_date_from) && !empty($request->grn_date_to)){
                $getPoIds = $grnPoIds;
                $dateFlag = 1;
            }elseif(!empty($request->bill_date_from) && !empty($request->bill_date_to)){
                $getPoIds = $billPoIds;
                $dateFlag = 1;
            }

            if(($dateFlag == 1 && count($getPoIds) > 0) || $dateFlag == 0){
                $getPoQuery = DB::table('pms.purchase_orders as po')
                    ->select('po.id as po_id', 'po.reference_no as po_no', DB::raw('DATE(po_date) as po_date'), 'po.gross_price as po_price', 'po.type', 'q.supplier_id')
                    ->leftJoin('pms.quotations as q', 'po.quotation_id', 'q.id');
                if(isset($request->unit_ids) && count($request->unit_ids) > 0){
                    $getPoQuery->whereIn('po.hr_unit_id', $request->unit_ids);
                }

                if(isset($request->bill_category) && $request->bill_category != null){
                    if($request->bill_category == 'Project'){
                        $getPoQuery->whereNotNull('po.project_id')
                            ->where('po.project_id', '>', 0);
                    }else{
                        $getPoQuery->where('po.reference_no', 'LIKE', $request->bill_category.'%');
                    }
                }

                if(count($getPoIds) > 0){
                    $getPoQuery->whereIn('po.id', $getPoIds);
                }

                if(!empty($request->po_ids)){
                    $getPoQuery->whereIn('po.id', $request->po_ids);
                }
                if(!empty($request->sup_ids)){
                    $getPoQuery->whereIn('q.supplier_id', $request->sup_ids);
                }
                if(!empty($request->po_date_from) && !empty($request->po_date_to)){
                    $getPoQuery->whereDate('po.po_date', '>=', $request->po_date_from)
                        ->whereDate('po.po_date', '<=', $request->po_date_to);
                }
                $getPo = $getPoQuery->get();
                $getPoIds = collect($getPo)->pluck('po_id')->unique();

                // get GRN
                if(count($getPoIds) > 0){
                    
                    // Fetch GRN data
                    $getGRN = $this->getGrnData('pms_grn', $getPoIds);

                    // Fetch Expense data
                    $getExpense = $this->getGrnData('pms_grn_expense', $getPoIds, 'inner');

                    $getBill = DB::table('pms.billing_master as bm')
                        ->select('bm.po_id', 
                            DB::raw('GROUP_CONCAT(CASE 
                                WHEN bm.payment_status = 2 THEN "Paid" 
                                WHEN bm.payment_status = 1 THEN "Partial" 
                                ELSE "No" 
                            END) as payment_status'),
                            DB::raw('GROUP_CONCAT(bm.bill_no) as bill_no'), 
                            DB::raw('SUM(bm.bill_amount) as bill_amount'), 
                            DB::raw('GROUP_CONCAT(bill_date) as bill_date'), 
                            DB::raw('GROUP_CONCAT(bm.finance_status) as finance_status'), 
                            DB::raw('GROUP_CONCAT(bm.status) as status'), 
                            DB::raw('GROUP_CONCAT(e.code) as journal_code'),
                            DB::raw('GROUP_CONCAT(CONCAT_WS("¿", e.code, e.id)) as journal_code_id'),
                            DB::raw('SUM(e.debit) as journal_amount')
                        )
                        ->leftJoin('pms.entries AS e', function($join){
                            $join->on('e.subject_id', '=', 'bm.id');
                            $join->where('e.subject_type', '=', 'po-bill');
                        })
                        ->whereIn('bm.po_id', $getPoIds)
                        ->groupBy('bm.po_id')
                        ->get()
                        ->keyBy('po_id');
                }else{
                    $getGRN = [];   
                    $getExpense = [];   
                    $getBill = [];   
                }

                // get supplier
                $getSupIds = collect($getPo)->pluck('supplier_id')->unique()->values();
                $getSupplier = DB::table('mr_supplier')
                    ->whereIn('sup_id', $getSupIds)
                    ->where('status', 1)
                    ->pluck('sup_name as name', 'sup_id as id');
                
                collect($getPo)->map(function($q)use($getGRN, $getBill, $getExpense, $getSupplier){
                    // supplier 
                    $q->sup_name = $getSupplier[$q->supplier_id]??null;
                    if($q->sup_name != null){
                        $q->sup_name_filter = ($q->sup_name == ''||$q->sup_name == null)?'(Blank)':$q->sup_name;
                    }
                    // grn
                    $q->grn_status = '';
                    $po_price = round($q->po_price);
                    if(isset($getGRN[$q->po_id])){
                        $grn_price = round($getGRN[$q->po_id]->grn_price);
                        if($po_price == $grn_price){
                            $q->grn_status = 'Full';
                        }elseif($po_price > $grn_price){
                            $q->grn_status = 'Partial';
                        }else{
                            $q->grn_status = 'Amount Mismatch';
                        }
                    }
                    if($q->type == '2'){
                        $q->po_type = 'Service PO';
                    }else{
                        $q->po_type = 'Regual PO';
                    }
                    $q->grn_status_filter = $q->grn_status == ''?'(Blank)':$q->grn_status;
                    $q->grn_date = $getGRN[$q->po_id]->grn_date??null;
                    if($q->grn_date != null && $q->grn_date != ''){
                        $q->grn_date_data = (explode(',', $q->grn_date));
                    }else{
                        $q->grn_date_data = [];
                    }
                    $q->grn_no = $getGRN[$q->po_id]->grn_no??null;
                    if($q->grn_no != null && $q->grn_no != ''){
                        $q->grn_data = (explode(',', $q->grn_no));
                    }else{
                        $q->grn_data = [];
                    }
                    $q->grn_price = round($getGRN[$q->po_id]->grn_price??0, 2);
                    $q->grn_journal_amount = isset($getGRN[$q->po_id]->journal_amount) && (int)$getGRN[$q->po_id]->journal_amount > 0?$getGRN[$q->po_id]->journal_amount:0;
                    
                    $q->grn_journal_code = $getGRN[$q->po_id]->journal_code??null;
                    $q->grn_journal_data = [];
                    if($q->grn_journal_code == null || $q->grn_journal_code == ''){
                        $q->grn_journal_filter = ['(Blank)'];
                        // $q->grn_journal_data = [];
                    }else{
                        $q->grn_journal_filter = array_unique(explode(',', $q->grn_journal_code));
                        // $q->grn_journal_data = $q->grn_journal_filter;
                        $q->grn_journal_code_id = array_filter(explode(',', $getGRN[$q->po_id]->journal_code_id));
                        foreach ($q->grn_journal_code_id as $key => $journal) {
                            $journalExplode = explode('¿', $journal);
                            if(isset($journalExplode[1])){
                                $q->grn_journal_data[$journalExplode[1]] = $journalExplode[0];
                            }
                        }
                    }

                    $q->grn_journal_status = (int)$q->grn_price > 0 && round($q->grn_price) == round($q->grn_journal_amount)?'Ok':'Not Ok';

                    // expense
                    $q->expense_status = '';
                    $q->expense_journal_amount = isset($getExpense[$q->po_id]->journal_amount) && (int)$getExpense[$q->po_id]->journal_amount > 0?$getExpense[$q->po_id]->journal_amount:0;
                    if($q->type == '1'){
                        if(round($q->grn_journal_amount) != round($q->expense_journal_amount)){
                            $q->expense_status = 'Journal Amount Mismatch';
                        }
                    }
                    if(isset($getExpense[$q->po_id])){
                        if($q->type == '2'){
                            $q->expense_status = 'Wrong Journal';
                        }
                    }elseif(round($q->grn_journal_amount) > 0){
                        $q->expense_status = 'Journal Missing';
                    }

                    $q->expense_journal_code = $getExpense[$q->po_id]->journal_code??null;
                    $q->expense_journal_data = [];
                    if($q->expense_journal_code == null || $q->expense_journal_code == ''){
                        $q->expense_journal_filter = ['(Blank)'];
                        // $q->expense_journal_data = [];
                    }else{
                        $q->expense_journal_filter = array_unique(explode(',', $q->expense_journal_code));
                        // $q->expense_journal_data = $q->expense_journal_filter;
                        $q->expense_journal_code_id = array_filter(explode(',', $getExpense[$q->po_id]->journal_code_id));
                        foreach ($q->expense_journal_code_id as $key => $journal) {
                            $journalExplode = explode('¿', $journal);
                            if(isset($journalExplode[1])){
                                $q->expense_journal_data[$journalExplode[1]] = $journalExplode[0];
                            }
                        }
                    }
                    $q->expense_status_filter = $q->expense_status == ''?'(Blank)':$q->expense_status;
                    
                    // bill
                    $q->bill_status = '';
                    if(isset($getBill[$q->po_id])){
                        $bill_amount = round($getBill[$q->po_id]->bill_amount);
                        if($po_price == $bill_amount){
                            $q->bill_status = 'Full';
                        }elseif($po_price > $bill_amount){
                            $q->bill_status = 'Partial';
                        }else{
                            $q->bill_status = 'Wrong';
                        }
                    }
                    $q->bill_status_filter = $q->bill_status == ''?'(Blank)':$q->bill_status;
                    $q->bill_no = $getBill[$q->po_id]->bill_no??null;
                    $q->bill_date = $getBill[$q->po_id]->bill_date??null;
                    $q->bill_amount = round($getBill[$q->po_id]->bill_amount??0, 2);
                    // dd($getBill[$q->po_id]);
                    // $q->audit_status = $getBill[$q->po_id]->bill_status??0;
                    $q->bill_journal_amount = isset($getBill[$q->po_id]->journal_amount) && (int)$getBill[$q->po_id]->journal_amount > 0?$getBill[$q->po_id]->journal_amount:0;
                    $q->bill_journal_code = $getBill[$q->po_id]->journal_code??null;
                    $q->bill_journal_data = [];
                    if($q->bill_journal_code == null || $q->bill_journal_code == ''){
                        $q->bill_journal_filter = ['(Blank)'];
                        // $q->bill_journal_data = [];
                    }else{
                        $q->bill_journal_filter = array_unique(explode(',', $q->bill_journal_code));
                        // $q->bill_journal_data = $q->bill_journal_filter;
                        $q->bill_journal_code_id = array_filter(explode(',', $getBill[$q->po_id]->journal_code_id));
                        foreach ($q->bill_journal_code_id as $key => $journal) {
                            $journalExplode = explode('¿', $journal);
                            if(isset($journalExplode[1])){
                                $q->bill_journal_data[$journalExplode[1]] = $journalExplode[0];
                            }
                        }
                    }
                    $q->bill_payment_status = $getBill[$q->po_id]->payment_status??null;
                    if($q->bill_payment_status == null || $q->bill_payment_status == ''){
                        $q->bill_payment_filter = ['(Blank)'];
                    }else{
                        $q->bill_payment_filter = array_unique(explode(',', $q->bill_payment_status));
                    }
                    $q->bill_journal_status = (int)$q->bill_amount > 0 && round($q->bill_amount) == round($q->bill_journal_amount)?'Ok':'Not Ok';
                    $q->po_price = round($q->po_price, 2);
                    return $q;
                });
                
                $result = $this->getPoResultData($getPo);
                $result['poList'] = $getPo->values();
            }else{
                $getPo = [];
                $result['po_summary'] = [
                    'total_po' => 0,
                    'total_po_amount' => 0
                ];
                $result['poList'] = collect([]);
            }

            $data['type'] = 'success';
            $data['values'] = $result;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function filterPoIjos(Request $request)
    {
        $data['type'] = 'error';
        try {
            // dd($request->all());
            $filter = $request->search;
            $getPo = collect($request->po_list);
            if(isset($filter['po_no']) && $filter['po_no'] != null && count($filter['po_no']) > 0){
                $getPo = collect($getPo)->whereIn('po_no', $filter['po_no']);
            }
            if(isset($filter['sup_name']) && $filter['sup_name'] != null && count($filter['sup_name']) > 0){
                $getPo = collect($getPo)->whereIn('sup_name_filter', $filter['sup_name']);
            }
            if(isset($filter['grn_status']) && $filter['grn_status'] != null && count($filter['grn_status']) > 0){
                $getPo = collect($getPo)->whereIn('grn_status_filter', $filter['grn_status']);
            }
            if(isset($filter['grn_journal_status']) && $filter['grn_journal_status'] != null && count($filter['grn_journal_status']) > 0){
                $getPo = collect($getPo)->whereIn('grn_journal_status', $filter['grn_journal_status']);
            }
            if(isset($filter['bill_journal_status']) && $filter['bill_journal_status'] != null && count($filter['bill_journal_status']) > 0){
                $getPo = collect($getPo)->whereIn('bill_journal_status', $filter['bill_journal_status']);
            }

            if(isset($filter['expense_status']) && $filter['expense_status'] != null && count($filter['expense_status']) > 0){
                $getPo = collect($getPo)->whereIn('expense_status_filter', $filter['expense_status']);
            }

            if(isset($filter['po_type']) && $filter['po_type'] != null && count($filter['po_type']) > 0){
                $getPo = collect($getPo)->whereIn('po_type', $filter['po_type']);
            }
            if(isset($filter['expense_journal_code']) && $filter['expense_journal_code'] != null && count($filter['expense_journal_code']) > 0){
                $getPo = $getPo->filter(function ($roll) use($filter){
                    return array_intersect($roll['expense_journal_filter'], $filter['expense_journal_code']);
                });
            }
            if(isset($filter['grn_journal_code']) && $filter['grn_journal_code'] != null && count($filter['grn_journal_code']) > 0){
                $getPo = $getPo->filter(function ($roll) use($filter){
                    return array_intersect($roll['grn_journal_filter'], $filter['grn_journal_code']);
                });
            }

            if(isset($filter['bill_payment_status']) && $filter['bill_payment_status'] != null && count($filter['bill_payment_status']) > 0){
                $getPo = $getPo->filter(function ($roll) use($filter){
                    return array_intersect($roll['bill_payment_filter'], $filter['bill_payment_status']);
                });
            }

            if(isset($filter['bill_journal_code']) && $filter['bill_journal_code'] != null && count($filter['bill_journal_code']) > 0){
                $getPo = $getPo->filter(function ($roll) use($filter){
                    return array_intersect($roll['bill_journal_filter'], $filter['bill_journal_code']);
                });
            }

            $result = $this->getPoResultData($getPo);
            $result['poList'] = $getPo->values();
            
            $data['type'] = 'success';
            $data['values'] = $result;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getPoResultData($getPo)
    {
        $result['po_summary'] = [
            'total_po' => collect($getPo)->count(),
            'total_po_amount' => round(collect($getPo)->sum('po_price'))??0
        ];
        $result['supplierList'] = collect($getPo)->pluck('sup_name_filter')->unique()->values()->toArray();
        $result['poNoList'] = collect($getPo)->pluck('po_no')->unique()->values()->toArray();
        $result['poTypeList'] = collect($getPo)->pluck('po_type')->unique()->values()->toArray();
        $result['grnStatusList'] = collect($getPo)->pluck('grn_status_filter')->unique()->values()->toArray();
        $result['grnJournalStatusList'] = collect($getPo)->pluck('grn_journal_status')->unique()->values()->toArray();
        $grnJournalData = $getPo->pluck('grn_journal_filter');
        $result['grnJournalList'] = $grnJournalData->flatten()->unique()->values()->toArray();

        $result['expenseStatusList'] = collect($getPo)->pluck('expense_status_filter')->unique()->values()->toArray();
        $expenseJournalData = $getPo->pluck('expense_journal_filter');
        $result['expenseJournalList'] = $expenseJournalData->flatten()->unique()->values()->toArray();

        $result['billStatusList'] = collect($getPo)->pluck('bill_status_filter')->unique()->values()->toArray();
        $billJournalData = $getPo->pluck('bill_journal_filter');
        $result['billJournalList'] = $billJournalData->flatten()->unique()->values()->toArray();
        $billPaymentStatus = $getPo->pluck('bill_payment_filter');
        $result['billPaymentStatusList'] = $billPaymentStatus->flatten()->unique()->values()->toArray();
        $result['billJournalStatusList'] = collect($getPo)->pluck('bill_journal_status')->unique()->values()->toArray();
        return $result;
    }

    // Function to build the query with dynamic subject_type
    public function getGrnData($subjectType, $getPoIds, $joinType=null) {
        $selectColumns = [
            'grn.purchase_order_id as po_id',
            DB::raw('GROUP_CONCAT(grn.reference_no) as grn_no'),
            DB::raw('SUM(grn.gross_price) as grn_price'),
            DB::raw('GROUP_CONCAT(DATE(grn.grn_date)) as grn_date'),
            DB::raw('GROUP_CONCAT(grn.grn_status) as grn_status'),
            DB::raw('GROUP_CONCAT(e.code) as journal_code'),
            DB::raw('GROUP_CONCAT(CONCAT_WS("¿", e.code, e.id)) as journal_code_id'),
            DB::raw('SUM(e.debit) as journal_amount')
        ];
        $query = DB::table('pms.goods_received_notes as grn')
            ->select($selectColumns);
        if($joinType == 'inner'){
            $query->join('pms.entries as e', function ($join) use ($subjectType) {
                $join->on('e.subject_id', '=', 'grn.id')
                     ->where('e.subject_type', '=', $subjectType);
            });
        }else{
            $query->leftJoin('pms.entries as e', function ($join) use ($subjectType) {
                $join->on('e.subject_id', '=', 'grn.id')
                     ->where('e.subject_type', '=', $subjectType);
            });
        }
            
        $getData = $query->whereIn('grn.purchase_order_id', $getPoIds)
            ->groupBy('grn.purchase_order_id')
            ->get()
            ->keyBy('po_id');
        return $getData;
    }
}
