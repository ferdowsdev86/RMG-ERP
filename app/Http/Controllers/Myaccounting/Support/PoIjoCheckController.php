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

            if(!empty($request->grn_date_from) && !empty($request->grn_date_to) && !empty($request->bill_date_from) && !empty($request->bill_date_to)){
                $getPoIds = collect($grnPoIds)->intersect(collect($billPoIds));
            }elseif(!empty($request->grn_date_from) && !empty($request->grn_date_to)){
                $getPoIds = $grnPoIds;
            }elseif(!empty($request->bill_date_from) && !empty($request->bill_date_to)){
                $getPoIds = $billPoIds;
            }
            $getPoQuery = DB::table('pms.purchase_orders as po')
                ->select('po.id as po_id', 'po.reference_no as po_no', DB::raw('DATE(po_date) as po_date'), 'po.gross_price as po_price', );
            if(isset($request->unit_ids) && count($request->unit_ids) > 0){
                $getPoQuery->whereIn('po.hr_unit_id', $request->unit_ids);
            }

            if(count($getPoIds) > 0){
                $getPoQuery->whereIn('po.id', $getPoIds);
            }

            if(!empty($request->po_date_from) && !empty($request->po_date_to)){
                $getPoQuery->whereDate('po.po_date', '>=', $request->po_date_from)
                    ->whereDate('po.po_date', '<=', $request->po_date_to);
            }
            $getPo = $getPoQuery->get();
            $getPoIds = collect($getPo)->pluck('po_id')->unique();

            // get GRN
            if(count($getPoIds) > 0){
                $getGRN = DB::table('pms.goods_received_notes as grn')
                    ->select('grn.purchase_order_id as po_id', 
                        DB::raw('GROUP_CONCAT(grn.reference_no) as grn_no'), 
                        DB::raw('SUM(grn.gross_price) as grn_price'), 
                        DB::raw('GROUP_CONCAT(DATE(grn.grn_date)) as grn_date'), 
                        DB::raw('GROUP_CONCAT(grn.grn_status) as grn_status'), 
                        DB::raw('GROUP_CONCAT(e.code) as journal_code'), 
                        DB::raw('SUM(e.debit) as journal_amount')
                    )
                    ->leftJoin('pms.entries AS e', function($join){
                        $join->on('e.subject_id', '=', 'grn.id');
                        $join->where('e.subject_type', '=', 'pms_grn');
                    })
                    ->whereIn('grn.purchase_order_id', $getPoIds)
                    ->groupBy('grn.purchase_order_id')
                    ->get()
                    ->keyBy('po_id');

                $getBill = DB::table('pms.billing_master as bm')
                    ->select('id as bill_id', 'po_id', 'bill_no', 'bill_amount', 'bill_date', 'finance_status')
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
                        DB::raw('GROUP_CONCAT(e.code) as journal_code'), 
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
                $getBill = [];   
            }
            collect($getPo)->map(function($q)use($getGRN, $getBill){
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
                        $q->grn_status = 'Wrong';
                    }
                }
                $q->grn_status_filter = $q->grn_status == ''?'(Blank)':$q->grn_status;
                $q->grn_date = $getGRN[$q->po_id]->grn_date??null;
                $q->grn_no = $getGRN[$q->po_id]->grn_no??null;
                $q->grn_price = round($getGRN[$q->po_id]->grn_price??0, 2);
                $q->grn_journal_amount = isset($getGRN[$q->po_id]->journal_amount) && (int)$getGRN[$q->po_id]->journal_amount > 0?$getGRN[$q->po_id]->journal_amount:0;
                $q->grn_journal_code = $getGRN[$q->po_id]->journal_code??null;
                if($q->grn_journal_code == null || $q->grn_journal_code == ''){
                    $q->grn_journal_filter = ['(Blank)'];
                }else{
                    $q->grn_journal_filter = array_unique(explode(',', $q->grn_journal_code));
                }

                $q->grn_journal_status = (int)$q->grn_price > 0 && round($q->grn_price) == round($q->grn_journal_amount)?'Ok':'Not Ok';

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
                $q->bill_journal_amount = isset($getBill[$q->po_id]->journal_amount) && (int)$getBill[$q->po_id]->journal_amount > 0?$getBill[$q->po_id]->journal_amount:0;
                $q->bill_journal_code = $getBill[$q->po_id]->journal_code??null;
                if($q->bill_journal_code == null || $q->bill_journal_code == ''){
                    $q->bill_journal_filter = ['(Blank)'];
                }else{
                    $q->bill_journal_filter = array_unique(explode(',', $q->bill_journal_code));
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
            if(isset($filter['grn_status']) && $filter['grn_status'] != null && count($filter['grn_status']) > 0){
                $getPo = collect($getPo)->whereIn('grn_status_filter', $filter['grn_status']);
            }
            if(isset($filter['grn_journal_status']) && $filter['grn_journal_status'] != null && count($filter['grn_journal_status']) > 0){
                $getPo = collect($getPo)->whereIn('grn_journal_status', $filter['grn_journal_status']);
            }
            if(isset($filter['bill_journal_status']) && $filter['bill_journal_status'] != null && count($filter['bill_journal_status']) > 0){
                $getPo = collect($getPo)->whereIn('bill_journal_status', $filter['bill_journal_status']);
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
        $result['poNoList'] = collect($getPo)->pluck('po_no')->unique()->values()->toArray();
        $result['grnStatusList'] = collect($getPo)->pluck('grn_status_filter')->unique()->values()->toArray();
        $result['grnJournalStatusList'] = collect($getPo)->pluck('grn_journal_status')->unique()->values()->toArray();
        $grnJournalData = $getPo->pluck('grn_journal_filter');
        $result['grnJournalList'] = $grnJournalData->flatten()->unique()->values()->toArray();

        $result['billStatusList'] = collect($getPo)->pluck('bill_status_filter')->unique()->values()->toArray();
        $billJournalData = $getPo->pluck('bill_journal_filter');
        $result['billJournalList'] = $billJournalData->flatten()->unique()->values()->toArray();
        $billPaymentStatus = $getPo->pluck('bill_payment_filter');
        $result['billPaymentStatusList'] = $billPaymentStatus->flatten()->unique()->values()->toArray();
        $result['billJournalStatusList'] = collect($getPo)->pluck('bill_journal_status')->unique()->values()->toArray();
        return $result;
    }
}
