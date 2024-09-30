<?php
namespace App\Http\Controllers;

use DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller{

    //journal monitoring report
    public function journal_monitoring(){
        return view('report.journal-monitoring-report');
    }

    //tax and vat monitoring
    public function ait_monitoring($from = null, $to = null){
        $data['data'] = [];
        if($from & $to){
            $qry = DB::table('pms.billing_master as bm')
            ->join('pms.purchase_orders as po', 'bm.po_id', 'po.id')
            ->join('pms.suppliers as sp', 'sp.id', 'bm.supplier_id')
            ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'po.hr_unit_id')
            ->select(
                'po.id',
                'po.reference_no',
                'bm.status as audit_status',
                'bm.id as billing_master_id',
                'bm.payment_status',
                'bm.finance_status',
                'bm.bill_no',
                'bm.vat_amount',
                'bm.tax_amount',
                'bm.bill_date',
                'unit.hr_unit_short_name as unit',
                'sp.name as supplier'
            )
            ->where(function($q){
                $q->where('bm.vat_amount', '>', 0)
                ->orWhere('bm.tax_amount', '>', 0);
            })            
            ->whereBetween('bm.bill_date', [$from, $to])
            ->orderBy('bm.bill_date', 'asc')
            ->paginate(200);
            
            foreach($qry as $ftc){
                //payable
                $jcheck = DB::table('pms.entries as e')
                        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                        ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                        ->select(
                            'e.code',
                            'e.id',
                            'et.name'
                        )
                        ->where('e.subject_id', $ftc->billing_master_id)
                        //->where('e.subject_type', 'Bill Vat & Tax'); 
                        ->where('e.subject_type', 'supplier-payment'); 
                
                $data['data'][] = [
                    "id" => $ftc->id,
                    "unit" => $ftc->unit,
                    "bill_no" => $ftc->bill_no,
                    "vat_amount" => $ftc->vat_amount,
                    "tax_amount" => $ftc->tax_amount,
                    "bill_date" => $ftc->bill_date,
                    "reference_no" => $ftc->reference_no,
                    "audit_status" => $ftc->audit_status,
                    "payment_status" => $ftc->payment_status,
                    "finance_status" => $ftc->finance_status,
                    "supplier" => $ftc->supplier,

                    "p_journal_code" => $jcheck && $jcheck->exists() ? $jcheck->first()->code : '',
                    "p_entry_id" => $jcheck && $jcheck->exists() ? $jcheck->first()->id : '',
                    "p_entry_type" => $jcheck && $jcheck->exists() ? $jcheck->first()->name : '',
                ];
            }

            return $data;
        }
        return view('report.ait-monitoring', $data);
    }

    //PO Payment Monitoring (Local PO)
    public function po_payment_monitoring($from = null, $to = null){
        $data['data'] = [];
        //ST - Bill Provision, Bill Payable, Bill Settlement, po-bill, bill_iou_adjustment, bill_cash_adjustment, bill_adjustment, Bill Vat & Tax
        if($from & $to){
            $qry = DB::table('pms.billing_master as bm')
            ->join('pms.purchase_orders as po', 'bm.po_id', 'po.id')
            ->join('pms.suppliers as sp', 'sp.id', 'bm.supplier_id')
            ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'po.hr_unit_id')
            ->select(
                'po.id',
                'po.reference_no',
                'bm.status as audit_status',
                'bm.id as billing_master_id',
                'bm.payment_status',
                'bm.finance_status',
                'bm.bill_no',
                'bm.bill_date',
                'unit.hr_unit_short_name as unit',
                'sp.name as supplier'
            )
            ->whereBetween('bm.bill_date', [$from, $to])
            ->orderBy('bm.bill_date', 'asc')
            ->paginate(50);
            
            foreach($qry as $ftc){
                //payable
                $jcheck = DB::table('pms.entries as e')
                        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                        ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                        ->select(
                            'e.code',
                            'e.id',
                            'et.name'
                        )
                        ->where('e.subject_id', $ftc->billing_master_id)
                        ->where('e.subject_type', 'po-bill'); 

                //paid bill
                $bill_adjust = DB::table('pms.bill_adjustment')
                    ->whereJsonContains('bills', ['bill_id' => $ftc->billing_master_id])
                    ->get();
                $bill_id = count($bill_adjust) > 0 ? $bill_adjust->first()->id : '';
                $j_check = '';
                if($bill_id){
                    $j_check = DB::table('pms.entries as e')
                        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                        ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                        ->select(
                            'e.code',
                            'e.id',
                            'et.name'
                        )
                        ->where('e.subject_id', $bill_id)
                        ->where('e.subject_type', 'supplier-payment');    
                }
                
                $data['data'][] = [
                    "id" => $ftc->id,
                    "unit" => $ftc->unit,
                    "bill_id" => $bill_id,
                    "bill_no" => $ftc->bill_no,
                    "bill_date" => $ftc->bill_date,
                    "reference_no" => $ftc->reference_no,
                    "audit_status" => $ftc->audit_status,
                    "payment_status" => $ftc->payment_status,
                    "finance_status" => $ftc->finance_status,
                    "supplier" => $ftc->supplier,
                    "journal_code" => $j_check && $j_check->exists() ? $j_check->first()->code : '',
                    "entry_id" => $j_check && $j_check->exists() ? $j_check->first()->id : '',
                    "entry_type" => $j_check && $j_check->exists() ? $j_check->first()->name : '',

                    "p_journal_code" => $jcheck && $jcheck->exists() ? $jcheck->first()->code : '',
                    "p_entry_id" => $jcheck && $jcheck->exists() ? $jcheck->first()->id : '',
                    "p_entry_type" => $jcheck && $jcheck->exists() ? $jcheck->first()->name : '',
                ];
            }

            return $data;


            // foreach($qry as $ftc){
            //     $master_bills = DB::table('pms.billing_master')->wherePoId($ftc->po_id)->pluck("id");

            //     $j_check = DB::table('pms.entries as e')
            //         ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
            //         ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
            //         ->select(
            //             'e.code',
            //             'e.id',
            //             'et.name'
            //         )
            //         ->where('e.subject_id', $ftc->id)
            //         ->where('e.subject_type', 'pms_grn');
                
            //     //get bill number
            //     $bill_check = DB::table('pms.bill_adjustment')->where('bills', 'like', '%'.$ftc->billing_master_id.'%');
            //     $bill_id = $bill_check->exists() ? $bill_check->first()->id : '';

            //     $p_check = "";
            //     if($bill_id){
            //         $p_check = DB::table('pms.entries as e')
            //             ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
            //             ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
            //             ->select(
            //                 'e.code',
            //                 'e.id',
            //                 'et.name'
            //             )
            //             ->where('e.subject_id', $bill_id)
            //             ->where('e.subject_type', 'supplier-payment');    
            //     }                

            //     $data['data'][] = [
            //         "master_bills" => $master_bills,
            //         "payment_status" => $ftc->payment_status,
            //         "grn_date" => $ftc->grn_date,
            //         "audit_status" => $ftc->audit_status,
            //         "po_reference_no" => $ftc->reference_no,
            //         "grn_reference_no" => $ftc->grn_reference_no,
            //         "journal_code" => $j_check->exists() ? $j_check->first()->code : '',
            //         "entry_id" => $j_check->exists() ? $j_check->first()->id : '',
            //         "entry_type" => $j_check->exists() ? $j_check->first()->name : '',

            //         "pj_journal_code" => $p_check && $p_check->exists() ? $p_check->first()->code : '',
            //         "pj_entry_id" => $p_check && $p_check->exists() ? $p_check->first()->id : '',
            //         "pj_entry_type" => $p_check && $p_check->exists() ? $p_check->first()->name : '',
            //     ];
            // }
            // return $data;
        }
        return view('report.po-payment-monitoring', $data);
    }

    //GRN Monitoring
    public function grn_monitoring(Request $e){
        $data['data'] = [];
        $qry = DB::table('pms.goods_received_notes as grn')
        ->join('pms.purchase_orders as po', 'grn.purchase_order_id', 'po.id')
        ->select(
            'po.reference_no as po_no',
            'grn.id',
            'grn.grn_reference_no as grn_no',
            'grn.grn_date'
        );

        if($e->po_no){
            $qry = $qry->where('po.reference_no', 'like', '%'. $e->po_no .'%');
        }

        if($e->grn_no){
            $qry = $qry->where('grn.grn_reference_no', 'like', '%'. $e->grn_no .'%');
        }

        if($e->from & $e->to){
            $qry = $qry->whereBetween('grn.grn_date', [$e->from.' 00:00:01', $e->to.' 23:59:59']);
        }
        
        $qry = $qry->orderBy('grn.grn_date', 'desc')->paginate(10);

        foreach($qry as $ftc){
            $jcheck = DB::table('pms.entries as e')
                ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                ->select('e.code', 'e.id', 'et.name')
                ->where('e.subject_id', $ftc->id)
                ->where('e.subject_type', 'pms_grn');

            $data['data'][] = [
                "grn_date" => $ftc->grn_date,
                "po_no" => $ftc->po_no,
                "grn_no" => $ftc->grn_no,
                "jr_id" => $jcheck->exists() ? $jcheck->first()->id : '',
                "j_code" => $jcheck->exists() ? $jcheck->first()->code : '',                
                "j_type" => $jcheck->exists() ? $jcheck->first()->name : ''
            ];
        }

        $data['links'] = $qry->links();
        return view('report.grn-monitoring', $data);
    }

    //Import Payment Monitoring
    public function import_payment_monitoring(Request $e){// $from = null, $to = null){
        $data['data'] = [];
        $data['fdt'] = $from = $e->from_date;
        $data['tdt'] = $to = $e->to_date;
        $data['lc_number'] = $lc_number = $e->lc_number;
        if(($from & $to) || $lc_number){
            $qry = DB::table('mbmcomm.cm_bank_acceptance_imp as cbai')
            ->join('mbmcomm.import_master as im', 'cbai.id', 'im.cm_bank_acpt_id')
            ->join('mbmcomm.btb_master as bm', 'bm.id', 'im.btb_master_id')
            ->join('bank', 'bank.id', 'bm.bank_id')
            ->join('cm_file as file', 'bm.file_id', 'file.id')
            ->join('mr_supplier as supplier', 'supplier.sup_id', 'bm.mr_supplier_id')
            ->select(
                'cbai.id',
                'cbai.value',
                'cbai.acceptance_date',
                'cbai.dad_date',
                'cbai.bank_bill_no',
                'bank.short_code as bank_code',
                'file.file_no',
                'supplier.sup_name',
                'bm.lc_number',
            );

            if($lc_number){
                $qry = $qry->where('bm.lc_number', $lc_number);
            } else if($from && $to){
                $qry = $qry->whereBetween('cbai.acceptance_date', [$from, $to]);
            }
            
            $qry = $qry->orderBy('cbai.acceptance_date', 'asc')
            ->paginate(50);

            foreach($qry as $ftc){
                $j_check = $pj_check = $lc_comm = "";
                if($ftc->acceptance_date){
                    $j_check = DB::table('pms.entries as e')
                        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                        ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                        ->select(
                            'e.code',
                            'e.id',
                            'et.name'
                        )
                        ->where('e.subject_id', $ftc->id)
                        ->where('e.subject_type', 'git_bank_acceptane_imp');

                    //sight lc
                    $lc_comm = DB::table('pms.entries as e')
                    ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                    ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                    ->select(
                        'e.code',
                        'e.id',
                        'et.name'
                    )
                    ->where('e.subject_id', $ftc->id)
                    ->where('e.subject_type', 'lc_commission');
                } 
                
                if($ftc->dad_date){
                    $pj_check = DB::table('pms.entries as e')
                        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                        ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                        ->select(
                            'e.code',
                            'e.id',
                            'et.name'
                        )
                        ->where('e.subject_id', $ftc->id)
                        ->where('e.subject_type', 'loan_settlement');    
                }

                $data['data'][] = [
                    "id" => $ftc->id,
                    "bank_code" => $ftc->bank_code,
                    "lc_number" => $ftc->lc_number,
                    "supplier" => $ftc->sup_name,
                    "file_no" => $ftc->file_no,
                    "value" => $ftc->value,
                    "acceptance_date" => $ftc->acceptance_date,
                    "dad_date" => $ftc->dad_date,
                    "bank_bill_no" => $ftc->bank_bill_no,
                    "journal_code" => $j_check && $j_check->exists() ? $j_check->first()->code : '',
                    "entry_id" => $j_check && $j_check->exists() ? $j_check->first()->id : '',
                    "entry_type" => $j_check && $j_check->exists() ? $j_check->first()->name : '',
                    "p_journal_code" => $pj_check && $pj_check->exists() ? $pj_check->first()->code : '',
                    "p_entry_id" => $pj_check && $pj_check->exists() ? $pj_check->first()->id : '',
                    "p_entry_type" => $pj_check && $pj_check->exists() ? $pj_check->first()->name : '',

                    //lc commission for sight lc
                    "slc_journal_code" => $lc_comm && $lc_comm->exists() ? $lc_comm->first()->code : '',
                    "slc_entry_id" => $lc_comm && $lc_comm->exists() ? $lc_comm->first()->id : '',
                    "slc_entry_type" => $lc_comm && $lc_comm->exists() ? $lc_comm->first()->name : ''
                ];
            }

            return $data;
        }
        return view('report.import-payment-monitoring', $data);
    }

    //Export Discount Monitoring
    public function export_discount_monitoring($from = null, $to = null){
        $data['fdt'] = $from;
        $data['tdt'] = $to;
        $data['data'] = [];
        if($from & $to){
            $qry = DB::table('mbmcomm.cm_export_discounting_master as a')
            ->join('cm_file as b', 'a.file_id', 'b.id')
            ->leftJoin('bank as c', 'a.bank_id', 'c.id')
            ->select(
                'a.*',
                'b.file_no',
                'c.bank_name'
            )
            ->whereBetween('a.discount_date', [$from, $to])
            ->orderBy('a.id', 'DESC')->get(); 

            $unit = unit_by_id();
            $buyer = buyer_by_id();
            collect($qry)->map(function ($q) use ($unit, $buyer) {
                $q->hr_unit_short_name = $unit[$q->unit_id]['hr_unit_short_name'] ?? null;
                $q->b_shortname = $buyer[$q->buyer_id]->b_shortname ?? null;
                $q->create_date = date('d-m-Y h:i:s A',strtotime($q->created_at));

                return $q;
            });

            $data['data'] = [];
            foreach($qry as $ftc){
                $j_check = DB::table('pms.entries as e')
                    ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                    ->select('e.code', 'e.id', 'et.name')
                    ->where('e.subject_id', $ftc->id)
                    ->where('e.subject_type', 'mbmcomm.cm_export_discounting_master');

                $data['data'][] = [
                    "id" => $ftc->id,
                    "unit_id" => $ftc->unit_id,
                    "buyer_id" => $ftc->buyer_id,
                    "file_id" => $ftc->file_id,
                    "bank_id" => $ftc->bank_id,
                    "branch_id" => $ftc->branch_id,
                    "total_value" => $ftc->total_value,
                    "ref_no" => $ftc->ref_no,
                    "discount_date" => $ftc->discount_date,
                    "total_discount_value" => $ftc->total_discount_value,
                    "created_by" => $ftc->created_by,
                    "updated_by" => $ftc->updated_by,
                    "created_at" => $ftc->created_at,
                    "updated_at" => $ftc->updated_at,
                    "file_no" => $ftc->file_no,
                    "bank_name" => $ftc->bank_name,
                    "hr_unit_short_name" => $ftc->hr_unit_short_name,
                    "b_shortname" => $ftc->b_shortname,
                    "create_date" => $ftc->create_date,
                    "journal_code" => $j_check->exists() ? $j_check->first()->code : '',
                    "entry_id" => $j_check->exists() ? $j_check->first()->id : '',
                    "entry_type" => $j_check->exists() ? $j_check->first()->name : ''
                ];
            }

            return $data;
        }
        return view('report.export-discount-monitoring', $data);
    }

    //Export Payment Receive Monitoring
    public function export_payment_receive_monitoring($from = null, $to = null){
        $data['data'] = [];
        $data['fdt'] = $from;
        $data['tdt'] = $to;
        if($from & $to){
            $qry = DB::table('mbmcomm.cm_bank_advice_master as cbam')
            ->leftJoin('mbmcomm.cm_bank_advice_child as cbac', 'cbac.cm_bank_advice_master_id', 'cbam.id')
            ->leftJoin('mbmcomm.export_master as em', 'em.id', 'cbac.export_master_id')
            ->leftJoin('mr_buyer as b', 'b.b_id', 'em.buyer_id')
            ->leftJoin('cm_file as file', 'file.id', 'em.file_id')
            ->leftJoin('bank as bank', 'bank.id', 'cbac.bank_id')
            ->select(
                'cbac.id',
                'b.b_name as buyer',
                'b.epp_status',
                'file.file_no',
                'bank.bank_name',
                'em.invoice_no',
                'em.total_invoice_value',
                'cbac.rim_value',
                'cbac.fc_amount',
                'cbac.cd_amount',
                'cbac.fcy_amount',
                'cbac.tax_at_source',
                'cbac.rmg_fund',
                'cbac.fcc_charge',
                'cbac.dad_amount',
                'cbac.rate',
                'cbac.rdt'
            )
            //->where()
            ->whereBetween('cbac.rdt', [$from, $to])
            ->orderBy('cbac.rdt', 'asc')
            ->paginate(50);
            
            foreach($qry as $ftc){
                $j_check = DB::table('pms.entries as e')
                        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                        ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                        ->select(
                            'e.code',
                            'e.id',
                            'et.name'
                        )
                        ->where('ei.source', $ftc->id)
                        ->where('ei.type', 'mbmcomm.cm_bank_advice_child')
                        ->where('e.subject_type', 'mbmcomm.cm_bank_advice_master');

                $data['data'][] = [
                    'buyer' => $ftc->buyer,
                    'epp_status' => $ftc->epp_status,
                    'file_no' => $ftc->file_no,
                    'bank_name' => $ftc->bank_name,
                    'invoice_no' => $ftc->invoice_no,
                    'total_invoice_value' => $ftc->total_invoice_value,
                    'rim_value' => $ftc->rim_value,
                    'epp_charge' => $ftc->epp_status ? number_format($ftc->total_invoice_value - $ftc->rim_value, 2, '.', ''): 0,                    
                    'fc_amount' => $ftc->fc_amount,
                    'cd_amount' => $ftc->cd_amount,
                    'fcy_amount' => $ftc->fcy_amount,
                    'tax_at_source' => $ftc->tax_at_source,
                    'rmg_fund' => $ftc->rmg_fund,
                    'fcc_charge' => $ftc->fcc_charge,
                    'dad_amount' => $ftc->dad_amount,
                    'rate' => $ftc->rate,
                    'rdt' => $ftc->rdt,
                    'journal_code' => $j_check->exists() ? $j_check->first()->code : '',
                    'entry_id' => $j_check->exists() ? $j_check->first()->id : '',
                    'entry_type' => $j_check->exists() ? $j_check->first()->name : '',
                ];
            }

            return $data;
        }
        return view('report.export-payment-receive', $data);
    }

    //Export Receivable Monitoring
    public function export_receivable_monitoring($from = null, $to = null){
        $data['data'] = [];
        $data['fdt'] = $from;
        $data['tdt'] = $to;
        if($from & $to){
            $qry = DB::table('mbmcomm.export_master as em')
            ->leftJoin('mr_buyer as b', 'b.b_id', 'em.buyer_id')
            ->leftJoin('cm_file as file', 'file.id', 'em.file_id')
            ->leftJoin('bank as bank', 'bank.id', 'file.bank_id')
            ->select(
                'b.b_name as buyer',
                'file.file_no',
                'bank.bank_name',
                'em.invoice_no',
                'em.id'
            )

            // ->where(function($q){
            //     $q->where('e.source_point', 'GITE to COGS')
            //     ->orWhere('e.source_point', 'TRE to RE');
            // })

            ->whereBetween('em.bl_date', [$from, $to])
            ->paginate(50);

            foreach($qry as $ftc){                
                $j_check = DB::table('pms.entries as e')
                ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                ->select(
                    'e.code',
                    'e.id',
                    'et.name'
                )
                ->where('e.subject_id', $ftc->id)
                ->where('e.subject_type', 'mbmcomm.export_master');

                $data['data'][] = [
                    'buyer' => $ftc->buyer,
                    'file_no' => $ftc->file_no,
                    'bank_name' => $ftc->bank_name,
                    'invoice_no' => $ftc->invoice_no,
                    "journal_code" => $j_check && $j_check->exists() ? $j_check->first()->code : '',
                    "entry_id" => $j_check && $j_check->exists() ? $j_check->first()->id : '',
                    "entry_type" => $j_check && $j_check->exists() ? $j_check->first()->name : '',
                ];
            }

            return $data;
        }
        return view('report.export-receivable-monitoring', $data);
    }

    //BTB Amendment Monitoring Report
    public function amendment_monitoring(Request $e){ //$from = null, $to = null, $lc_number = null){
        $data['data'] = [];
        $data['fdt'] = $from = $e->from_date;
        $data['tdt'] = $to = $e->to_date;
        $data['lc_number'] = $lc_number = $e->lc_number;
        if(($from & $to) || $lc_number){
            $qry = DB::table('mbmcomm.btb_child as bc')
            ->leftJoin('mbmcomm.btb_master as bm', 'bm.id', 'bc.btb_master_id')
            ->leftJoin('mbmcomm.btb_child_insurance as bci', 'bc.id', 'bci.btb_child_id')
            ->leftJoin('mbmcomm.setup_lc_type as lct', 'lct.id', 'bm.lc_type_id')
            ->leftJoin('mbmcomm.setup_insurance_company_name as insComp', 'insComp.id', 'bm.insurance_company_id')
            ->leftJoin('bank as bank', 'bank.id', 'bm.bank_id')
            ->leftJoin('cm_file as file', 'file.id', 'bm.file_id')
            ->leftJoin('mr_supplier as supplier', 'supplier.sup_id', 'bm.mr_supplier_id')
            ->leftJoin('currencies as currency', 'currency.id', 'bm.lc_currency')
            ->select(
                'bc.id as btb_child_id',
                'bc.amend_date',
                'bc.amend_no',

                'bm.lc_number',
                'bm.lc_status',
                'bm.total_ic as ins_charge',
                'bm.total_amend_amount as amend_amount',
                'bm.id as master_id',
                'bc.lc_charge as lc_charge',

                'bank.bank_name',
                'bank.short_code as bank_short_code',
                'file.file_no',
                'lct.lc_type_name as lc_type',
                'insComp.company_name as insurance_company',
                'supplier.sup_name as supplier',
                'currency.currency_symbol',
                
                'bci.id as bci_id',
                'bci.marine_cover_no',
                DB::raw('SUM(bci.insurance_charge) As insurance_charge')
            );

            if($lc_number){
                $qry = $qry->where('bm.lc_number', $lc_number);
            } else if($from && $to){
                $qry = $qry->whereBetween('amend_date', [$from, $to]);
            }
            
            $qry = $qry->orderBy('amend_date', 'asc')
            ->groupBy('bc.id')
            ->paginate(50);

            foreach($qry as $ftc){
                $lc_crg_jc = DB::table('pms.entry_items as ei')
                    ->join('pms.entries as e', 'e.id', 'ei.entry_id')
                    ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                    ->select('e.code', 'e.id', 'et.name')
                    ->where('ei.source', $ftc->btb_child_id)
                    ->where('ei.type', 'git_lc_charge');

                $ins_crg_jc = DB::table('pms.entry_items as ei')
                    ->join('pms.entries as e', 'e.id', 'ei.entry_id')
                    ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                    ->select('e.id', 'e.code', 'et.name')
                    ->where('ei.source', $ftc->bci_id)
                    ->where('ei.type', 'git_lc_insurance');

                $data['data'][] = [
                    'bci_id' => 'bci: '. $ftc->bci_id.' - bc: '. $ftc->btb_child_id,
                    'marine_cover_no' => $ftc->marine_cover_no,
                    'insurance_charge' => $ftc->insurance_charge,
                    'lc_charge' => $ftc->lc_charge,
                    'amend_date' => $ftc->amend_date,
                    'amend_no' => $ftc->amend_no,
                    'lc_number' => $ftc->lc_number,
                    'lc_status' => $ftc->lc_status,
                    'ins_charge' => $ftc->ins_charge,
                    'amend_amount' => $ftc->amend_amount,
                    'bank_name' => $ftc->bank_name,
                    'bank_short_code' => $ftc->bank_short_code,
                    'file_no' => $ftc->file_no,
                    'lc_type' => $ftc->lc_type,
                    'insurance_company' => $ftc->insurance_company,
                    'supplier' => $ftc->supplier,
                    'currency_symbol' => $ftc->currency_symbol,
                    'lc_crg_id' => $lc_crg_jc->exists() ? $lc_crg_jc->first()->id : '',
                    'lc_crg_jc' => $lc_crg_jc->exists() ? $lc_crg_jc->first()->code : '',
                    'lc_crg_et' => $lc_crg_jc->exists() ? $lc_crg_jc->first()->name : '',
                    'ins_crg_id' => $ins_crg_jc->exists() ? $ins_crg_jc->first()->id : '',
                    'ins_crg_jc' => $ins_crg_jc->exists() ? $ins_crg_jc->first()->code : '',
                    'ins_crg_et' => $ins_crg_jc->exists() ? $ins_crg_jc->first()->name : ''
                ];
            }

            return $data;
        }

        return view('report.amendment-monitoring', $data);
    }

    //BTB Consignment Monrining Report
    public function consignment_monitoring(Request $e){ //$from = null, $to = null){
        $data['data'] = "";
        $data['types'] = DB::table('mbmcomm.import_bill_category_types')
            ->selectRaw("id,type_name,imp_bill_cat_id")
            ->where([['provision_status',1],['imp_exp',1], ['type_name', '!=', 'TRANSPORT']])
            ->get();
        $data['fdt'] = $from = $e->from_date;
        $data['tdt'] = $to = $e->to_date;
        $data['lc_number'] = $lc_number = $e->lc_number;
        if(($from & $to) || $lc_number){
            $qry = DB::table('mbmcomm.import_master as im')
            ->join('mbmcomm.btb_master as bm', 'bm.id', 'im.btb_master_id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'ssm.id', 'im.ship_mode_id')
            ->leftJoin('mbmcomm.cm_epz as epz', 'epz.id', 'im.epz_id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as sscn', 'sscn.id', 'im.ship_company_id')
            ->leftJoin('cm_file as file', 'file.id', 'bm.file_id')
            ->leftJoin('mr_supplier as supplier', 'supplier.sup_id', 'bm.mr_supplier_id')
            ->leftJoin('currencies as currencies', 'currencies.id', 'bm.lc_currency')
            ->select(
                'im.id',
                'im.transp_doc_no1 as consignment_no',
                'im.transp_doc_date as consignment_date',
                'im.container_unstaff_date',
                'im.delivery as delivered_date',
                'im.provision_data',
                'bm.lc_number',
                'bm.lc_status',
                'file.file_no',
                'supplier.sup_name as supplier',
                'supplier.sup_code as supplier_code',
                'ssm.shipping_mode_name as shipping_mode',
                'epz.name as epz_name',
                'sscn.ship_company_name as shipping_company',
                'sscn.short_name as shipping_company_short_name',
                'currencies.currency_name as currency',
                'currencies.currency_symbol as symbol'
            );

            if($lc_number){
                $qry = $qry->where('bm.lc_number', $lc_number);
            } else if($from && $to){
                $qry = $qry->whereBetween('im.transp_doc_date', [$from, $to]);
            }
            
            //->whereNotNull('im.delivery')
            //->whereNotNull('im.container_unstaff_date')
            $qry = $qry->orderBy("im.transp_doc_date", "asc")
            ->paginate(150);
            
            $data['data'] = [];
            foreach($qry as $ftc){                
                $provision_data = [];
                if($ftc->provision_data){
                    $provisions = json_decode($ftc->provision_data);
                    foreach($provisions as $provision){
                        $subject_type = 'git_'.str_replace(' ','_',str_replace('&','n',strtolower($provision->name)));
                        $journal_check = DB::table('pms.entries as e')
                        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
                        ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
                        ->select('e.id', 'e.code', 'et.name')
                        ->where('e.subject_id', $ftc->id)
                        ->where('e.subject_type', $subject_type);
                        $provision_data[] = [
                            "ibct_id"   => $provision->ibct_id,
                            "name"      => $provision->name,
                            "coa_id"    => $provision->coa_id,
                            "amount"    => $provision->amount,
                            "entry_type"    => $journal_check->exists() ? $journal_check->first()->name : '',
                            "entry_id"    => $journal_check->exists() ? $journal_check->first()->id : '',
                            "journal_code" => $journal_check->exists() ? $journal_check->first()->code : ''
                        ];
                    }    
                }                

                $data['data'][] = [
                    'id' => $ftc->id,
                    'consignment_no' => $ftc->consignment_no,
                    'consignment_date' => $ftc->consignment_date,
                    'container_unstaff_date' => $ftc->container_unstaff_date,
                    'delivered_date' => $ftc->delivered_date,
                    'provision_data' => json_encode($provision_data),
                    'lc_number' => $ftc->lc_number,
                    'lc_status' => $ftc->lc_status,
                    'file_no' => $ftc->file_no,
                    'supplier' => $ftc->supplier,
                    'supplier_code' => $ftc->supplier_code,
                    'shipping_mode' => $ftc->shipping_mode,
                    'epz_name' => $ftc->epz_name,
                    'shipping_company' => $ftc->shipping_company,
                    'shipping_company_short_name' => $ftc->shipping_company_short_name,
                    'currency' => $ftc->currency,
                    'symbol' => $ftc->symbol
                ];
            }

            return $data;
        }
        
        return view('report.consignment-monitoring', $data);
    }
}