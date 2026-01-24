<?php
namespace App\Http\Controllers\Myaccounting;

use DB;
use App\Http\Controllers\Controller;

class GrnController extends Controller{
    public function unbilled(){
        $fdt = $data['fdt'] = @$_GET['fdt'];
        $tdt = $data['tdt'] = @$_GET['tdt'];
        $sup = $data['sup'] = @$_GET['sup'];
        $sts = $data['sts'] = @$_GET['sts'];
        $bsts = $data['bsts'] = @$_GET['bsts'];
        //$data['title'] = $sts == 'unb' ? 'Unbilled' : 'Unaudited';
        if($sts == 0){
            $data['title'] = 'Pending';
        } else if($sts == 1){
            $data['title'] = 'Sent to Pending';
        } else if($sts == 2){
            $data['title'] = 'Audited';
        } else if($sts == 3){
            $data['title'] = 'Rejected by Audit';
        }
        
        if($sts == 'unb') {
            $qry = DB::table('pms.goods_received_notes as grn')
            ->join('pms.purchase_orders as po', 'po.id', 'grn.purchase_order_id')
            ->join('pms.quotations as qt', 'qt.id', 'po.quotation_id')
            ->join('mr_supplier as sup', 'sup.sup_id', 'qt.supplier_id')
            ->select(
                'grn.grn_reference_no as grn_no',
                'grn.grn_date',
                'grn.gross_price as grn_value',
                'po.reference_no as po_no',
                'sup.sup_name as supplier',
                'sup.sup_id as sup_id'
            )
            ->where('qt.type', 'manual')
            ->where('grn.grn_status', 1)
            ->where('grn.bill_status', 0);
        } else {            
            $qry = DB::table('pms.goods_received_notes as grn')
            ->join('pms.billing_child as bc', 'bc.grn_id', 'grn.id')
            ->join('pms.billing_master as bm', 'bm.id', 'bc.bm_id')
            ->join('pms.purchase_orders as po', 'po.id', 'grn.purchase_order_id')
            ->join('mr_supplier as sup', 'sup.sup_id', 'bm.supplier_id')
            ->join('pms.quotations as qt', 'qt.id', 'po.quotation_id')
            ->select(
                'grn.id as grn_id',
                'grn.grn_reference_no as grn_no',
                'grn.grn_date',
                'grn.gross_price as grn_value',
                'grn.bill_status',
                'po.reference_no as po_no',
                'sup.sup_name as supplier',
                'sup.sup_id as sup_id',
                'bm.id as bill_id',
                'bm.bill_no',
                //'bm.bill_amount',
                'bm.bill_date',
                'bm.status as bm_status'
            )
            ->where('qt.type', 'manual')
            ->where('grn.grn_status', 1);
            if($bsts == 0 || $bsts > 0){
                $qry = $qry->where('bm.status', $bsts ? $bsts : '0');
            }

            $qry = $qry->groupBy('grn.id');

            // if($sts == 0 || $sts > 0){
            //     $qry = $qry->where('grn.bill_status', 0);
            // }
        }

        if($fdt && $tdt){
            $qry = $qry->whereBetween('grn.grn_date', [$fdt.' 00:00:00', $tdt.' 23:59:59']);
        } else if($fdt){
            $qry = $qry->whereDate('grn.grn_date', $fdt);
        }

        if($sup){
            $qry = $qry->where('sup.sup_id', $sup);
        }

        $data['data'] = $qry->get();

        $data['suppliers'] = DB::table('mr_supplier as sup')
        ->join('pms.quotations as qt', 'qt.supplier_id', 'sup.sup_id')
        ->select('sup.*')
        ->where('sup.status', 1)
        ->groupBy('qt.supplier_id')
        ->orderBy('sup.sup_name', 'asc')
        ->get();

        return view('report.unbilled-grn', $data);
    }
}