<?php
namespace App\Services\Finance;

use App\Models\BillTracking\BillReceive;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Suppliers;
use App\Models\Merch\Supplier;
use App\Models\PmsModels\BillingMaster;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\PmsModels\SupplierPayment;
use App\Models\Merch\SubContractInvoice;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\BillAdjustment;
use App\Models\PmsModels\Accounts\ChequeBookPage;
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\Hr\Unit;

class SupplierPaymentService
{
    public function index()
    {
        $suppliers = Supplier::select("sup_id as id", "sup_name as name")
            ->where('status', 1)
            ->orderBy('sup_name', 'asc')
            ->get();
        $data['suppliers'] = $suppliers;
        $data['bill_types'] = ['PO Advance','PO Bill','Sub Contract'];
        $data['cheque_types'] = ['A/C Payee','Cash'];
        $data['payments_types'] = ['Cash','Cheque','Cash & Cheque','TT-RTGS','TT-RTGS-CASH'];
        $data['adv_payments_types'] = ['Advance Adjustment'];
        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->get();
        $data['cash_ledgers'] = get_cash_ledgers();
        $data['bank_accounts'] = collect(BankAccount::with([
            'currency','unit','chequeBooks.pages'
        ])
        ->whereHas('chequeBooks.pages')
        ->orderBy('id','desc')
        ->get())->map(function($q){
            return (Object)[
                'id' => $q->id,
                'name' => $q->bank_name.' ('.$q->number.') ['.$q->unit->hr_unit_short_name.']'
            ];
        })->values();
        return $data;
    }

    public function billingList($request)
    {
        // dd($request->all());
        // dd($request->adv_adj);
        //dd(count($request->unit_id));
        if ($request->bill_type == 'PO Advance') {
            $bill_type = 'po-advance';
        }elseif ($request->bill_type == 'PO Bill') {
            $bill_type = 'po';
        }elseif ($request->bill_type == 'Sub Contract') {
            $bill_type = 'sub-contract';
        }

        $data = [];
        if($bill_type == 'po-advance' || $bill_type == 'po'){

            $payment_list = SupplierPayment::with(['relSupplier','relPurchaseOrder.unit','bill'])
            ->where([['payment_status','<>',2],['supplier_id',$request->supplier_id]])
            ->where('bill_type', $bill_type);

            if(count($request->invoice_no) > 0){
                $payment_list = $payment_list->whereHas('bill', function ($q) use ($request) {
                    $q->whereIn('bill_no', $request['invoice_no']);
                });
            }

            if(count($request->unit_id) > 0){
                $payment_list = $payment_list->whereHas('relPurchaseOrder.unit', function ($q) use ($request) {
                    $q->whereIn('hr_unit_id', $request['unit_id']);
                });
            }

            $payment_list = $payment_list->orderBy('id','asc')->get();
            //return $payment_list;
        } 
        else if($bill_type = 'sub-contract'){
            $payment_list = BillReceive::with(['subContractInv'])
                ->where('bill_receive_type', 173)
                ->where('status', 16)
                ->where('supplier_id', $request->supplier_id);

            if(count($request->invoice_no) > 0){
                $payment_list = $payment_list->whereIn('invoice_no', $request->invoice_no);
            }

            if(count($request->unit_id) > 0){
                $payment_list = $payment_list->whereIn('unit_id', $request->unit_id);
            }

            $payment_list = $payment_list->get();

            if(!$payment_list->isEmpty()){
                foreach ($payment_list as $key => $item) {
                    $order_codes = "";
                    // if(count($item->subContractInv) > 0){
                    //     foreach($item->subContractInv as $orderCode){
                    //         $order_codes .= $orderCode->sc_order->order->order_code.', ';
                    //     }
                    // }

                    $bill = (Object)[];
                    $bill->id =  $item->id;
                    $bill->unit =  $item->unit->hr_unit_name;
                    $bill->unit_id =  $item->unit->hr_unit_id;
                    $bill->bill_type = 'Sub Contract';
                    $bill->cost_center_id =  $item->costcenter->id;
                    $bill->invoice_no = $bill->bill_no = $item->invoice_no;
                    $bill->po_no = "";
                    $bill->amount = $item->amount;
                    $bill->vat_amount = $item->vat_amount;
                    $bill->tax_amount = $item->tax_amount;
                    $bill->tax_pct = null;
                    $bill->po_amount =  $item->amount;
                    $bill->payable_amount = $item->amount;
                    $bill->bill_amount = $item->amount;
                    $bill->status = $item->status;
                    $bill->bill_date =  $item->bill_of_date;
                    $bill->order_codes = rtrim($order_codes, ', ');
                    $bill->sub_contract_code = @$item->subContractInv[0]->sc_order->sub_contract->contract_no;
                    $bill->checked = false;
                    $bill->sub_total_amount = $item->amount;
                    $bill->paid_amount = 0;
                    $bill->compliance_status = $item->compliance_status;
                    $bill->vat_compliance = $item->vat_compliance;
                    $bill->adjustment = $item->amount - $item->advance_adjustment;
                    $data[] = $bill;
                }
            }

            return $data;
        }
        // dd($payment_list);
        if(!$payment_list->isEmpty()){
            $po_advance = [];
            if($bill_type == 'po' || $bill_type == 'po-advance'){
                $po_advance = collect(SupplierPayment::where('supplier_id',$request->supplier_id)
                ->where('bill_type','po-advance')
                ->whereIn('payment_status',[1,2])
                ->whereIn('purchase_order_id',collect($payment_list)->pluck('purchase_order_id')->unique()->filter()->all())
                ->get())->groupBy('purchase_order_id')->map(function($q){
                    //return ['paid_amount' => collect($q)->sum('paid_amount'),'balance' => collect($q)->sum('paid_amount')];
                    $adv_vat = collect($q)->sum('vat_amount');
                    $adv_tax = collect($q)->sum('tax_amount');
                    $total_ait_provision = collect($q)->sum('total_ait_provision');
                    $last_tax_amount = collect($q)->sum('last_tax_amount');
                    $total_adv_amount = collect($q)->sum('total_amount');

                    $paid_amount = collect($q)->sum('paid_amount');// + collect($q)->sum('vat_amount') + ($total_ait_provision > 0 ? $total_ait_provision : $adv_tax);
                    $balance_amount = collect($q)->sum('paid_amount') + collect($q)->sum('vat_amount') + ($total_ait_provision > 0 ? $total_ait_provision : $adv_tax);
                    return [
                        'paid_amount' => $paid_amount,
                        'balance' => $balance_amount,
                        'adv_vat' => $adv_vat,
                        'adv_tax' => $adv_tax, //$total_ait_provision > 0 ? $total_ait_provision : $adv_tax,
                        'total_ait_provision' => $total_ait_provision,
                        'last_tax_amount' => $last_tax_amount,
                        'total_adv_amount' => $total_adv_amount
                    ];
                })->all();
                // dd($po_advance);
            }

            // dd($payment_list);
            
            foreach ($payment_list as $item) {
                $vat_compliance = $item->relPurchaseOrder->vat_compliance;
                $compliance_status = $item->relPurchaseOrder->compliance_status;
                $adv_vat_amount = isset($po_advance[$item->purchase_order_id]) ? $po_advance[$item->purchase_order_id]['adv_vat'] : 0;
                $adv_tax_amount = isset($po_advance[$item->purchase_order_id]) ? $po_advance[$item->purchase_order_id]['adv_tax'] : 0;
                $total_ait_provision_adv = isset($po_advance[$item->purchase_order_id]) ? $po_advance[$item->purchase_order_id]['total_ait_provision'] : 0;
                $vat_amount = $tax_amount = $tax_pct = 0;
                if($item->bill_type == 'po-advance'){
                    $vat_amount = $item->vat_amount;
                    $tax_amount = $adv_vat_amount;//$item->total_ait_provision > 0 ? $item->tax_amount - $item->total_ait_provision : $item->tax_amount;
                } else {
                    $vat_amount = $item->vat_amount ? $item->vat_amount - $adv_vat_amount : 0;
                    $tax_amount = $item->tax_amount ? $item->tax_amount - $adv_tax_amount : 0;
                }
                
                $po_inf = $item->relPurchaseOrder;
                $purchase_price = $po_inf->total_price;
                $tax_p = $po_inf->tax_percentage;
                $vat_p = $po_inf->vat_percentage;
                if($request->adv_adj){
                    $tax_a = $total_ait_provision_adv > 0 ? $total_ait_provision_adv : $po_inf->tax;
                } else {
                    $tax_a = $po_inf->tax - $total_ait_provision_adv;
                }
                
                $vat_a = $po_inf->vat;
                if($tax_p > 0){
                    $tax_pct = $tax_p;
                }
                if($item->total_ait_provision == 0 && $tax_a > 0){
                    $tax_amount = $tax_a;
                    if($item->sub_total_amount > 0 && $purchase_price != $item->sub_total_amount){
                        $tax_amount = ($tax_a / $purchase_price) * $item->sub_total_amount;
                    }
                }

                if($vat_a > 0){
                    if($vat_p > 0){
                        $vatp = $vat_p + 100;
                        $am = $item->sub_total_amount / $vatp;
                        $am = $am * 100;
                        $vat_amount = $am * $vat_p / 100;
                    } else {
                        $vat_amount = $item->sub_total_amount * ($po_inf->vat / $purchase_price);
                    }
                } else {
                    $vat_amount = 0;
                }

                if($po_inf->tax > 0){
                    if($po_inf->tax_percentage > 0){
                        if($vat_p > 0){
                            $vatp = $vat_p + 100;
                            $am = $item->sub_total_amount / $vatp;
                            $am = $am * 100;
                            $tax_amount = $am * $po_inf->tax_percentage / 100;
                        } else {
                            $tax_amount = $item->sub_total_amount * $po_inf->tax_percentage / 100;
                        }
                    } else {
                        $tax_amount = $item->sub_total_amount * ($po_inf->tax / $purchase_price);
                    }
                } else {
                    $tax_amount = 0;
                }
                
                if($compliance_status == 1){
                    if($vat_compliance == 1){
                        $vat_amount = $vat_amount;
                    } else if($vat_compliance == 0){
                        $vat_amount = 0;
                    }
                }

                $bill = (Object)[];
                $bill->id =  $item->id;
                $bill->unit =  $item->relPurchaseOrder->unit->hr_unit_name;
                $bill->unit_id =  $item->relPurchaseOrder->unit->hr_unit_id;
                $bill->po_id =  $item->purchase_order_id;
                $bill->cost_center_id =  $item->relPurchaseOrder->cost_centre_id;
                $bill->po_no =  $item->relPurchaseOrder->reference_no;
                $bill->bill_type =  $item->bill_type == 'po-advance' ? 'PO Advance' : 'PO Bill';
                $bill->bill_id =  $item->bill_type == 'po-advance' ? null : (isset($item->bill) ? $item->bm_id : null);
                $bill->bill_no =  $item->bill_type == 'po-advance' ? $item->relPurchaseOrder->reference_no : (isset($item->bill) ? $item->bill->bill_no : null);
                $bill->bill_date =  $item->bill_type == 'po-advance' ? date('d-M-Y',strtotime($item->pay_date)) : (isset($item->bill) ? date('d-M-Y',strtotime($item->bill->bill_date)) : null);
                $bill->po_amount =  number_format($item->relPurchaseOrder->gross_price, 2, '.', '');
                $bill->sub_total_amount = $item->sub_total_amount;
                $bill->vat = number_format($vat_amount, 2, '.', '') ?? 0;                
                $bill->tax_pct = $tax_pct;
                $bill->tax = number_format($tax_amount, 2, '.', '') ?? 0;// + $item->total_ait_provision
                $bill->tax_amount = number_format($tax_amount, 2, '.', '');
                $bill->vat_amount = number_format($vat_amount, 2, '.', '');
                $bill->last_tax_amount = number_format($item->last_tax_amount, 2, '.', '');
                $bill->tax_paid = $item->tax_paid ?? 0;
                $bill->vat_paid = $item->vat_paid ?? 0;
                $bill->bill_amount = $item->total_amount;
                $bill->paid_amount = $item->paid_amount ?? 0;
                $bill->transport_cost = isset($item->bill) ? $item->bill->transport_cost : 0;

                $bill->payment_status = $item->payment_status;
                if($item->bill_type == 'po-advance'){
                    $bill->amount = number_format($item->sub_total_amount, 2, '.', '');
                    $advance_amount = 0;
                    if(isset($po_advance[$item->purchase_order_id])){
                        $advance_amount = $po_advance[$item->purchase_order_id]['paid_amount']+$po_advance[$item->purchase_order_id]['adv_vat']+$po_advance[$item->purchase_order_id]['adv_tax'];
                        $total_adv_amount = $po_advance[$item->purchase_order_id]['total_adv_amount'];
                        $advance_amount = $total_adv_amount > $advance_amount ? $total_adv_amount : $advance_amount;
                    }
                    
                    $bill->advance_amount = $advance_amount;
                    $bill->due_amount = $item->total_amount - ($item->paid_amount > 0 ? $item->paid_amount - $vat_amount - $tax_amount : 0);
                    $bill->due_amount = $bill->due_amount > 0 ? number_format($bill->due_amount, 2, '.', '') : 0;
                    $due_amount = $bill->due_amount;
                    if($vat_a > 0){
                        if($vat_p > 0){
                            $vatp = $vat_p + 100;
                            $am = $due_amount / $vatp;
                            $am = $am * 100;
                            $vat_amount = $am * $vat_p / 100;
                        } else {
                            $vat_amount = $due_amount * ($po_inf->vat / $purchase_price);
                        }
                    } else {
                        $vat_amount = 0;
                    }

                    if($po_inf->tax > 0){
                        if($po_inf->tax_percentage > 0){
                            if($vat_p > 0){
                                $vatp = $vat_p + 100;
                                $am = $due_amount / $vatp;
                                $am = $am * 100;
                                $tax_amount = $am * $po_inf->tax_percentage / 100;
                            } else {
                                $tax_amount = $due_amount * $po_inf->tax_percentage / 100;
                            }
                        } else {
                            $tax_amount = $due_amount * ($po_inf->tax / $purchase_price);
                        }
                    } else {
                        $tax_amount = 0;
                    } 

                    if($compliance_status == 1){
                        if($vat_compliance == 1){
                            $vat_amount = $vat_amount;
                        } else if($vat_compliance == 0){
                            $vat_amount = 0;
                        }
                    }

                    $bill->tax_amount = $bill->due_amount > 0 ? number_format($tax_amount, 2, '.', '') : 0;
                    $bill->vat_amount = $bill->due_amount > 0 ? number_format($vat_amount, 2, '.', '') : 0;
                    $bill->tax_pct = $bill->due_amount > 0 ? $tax_pct : 0;
                    $bill->payable_amount = number_format(($due_amount - $vat_amount - $tax_amount), 2, '.', '');
                    // dd(3);
                }else{
                    $bill_tax = $bill_vat = 0;
                    if(isset($po_advance[$item->purchase_order_id])){
                        $bill->amount = number_format(($item->sub_total_amount - ($bill->paid_amount+$po_advance[$item->purchase_order_id]['balance'] + $bill->tax_amount)), 2, '.', '');
                        
                        $advance_amount = $po_advance[$item->purchase_order_id]['paid_amount']+$po_advance[$item->purchase_order_id]['adv_vat']+$po_advance[$item->purchase_order_id]['adv_tax'];
                        $total_adv_amount = $po_advance[$item->purchase_order_id]['total_adv_amount'];
                        $advance_amount = $total_adv_amount > $advance_amount ? $total_adv_amount : $advance_amount;

                        $bill->advance_amount =  number_format($advance_amount, 2, '.', '');
                        $due_amount = $item->bill_amount - $bill->transport_cost - $item->paid_amount;
                        if($item->advance_adjustment > 0 && !$request->adv_adj){
                            $due_amount = $item->bill_amount - $bill->transport_cost - $item->advance_adjustment - $item->paid_amount;
                        } else if($advance_amount > 0 && !$request->adv_adj){
                            $due_amount = $item->bill_amount - $bill->transport_cost - $advance_amount - $item->paid_amount;
                        }
                        
                        if($vat_a > 0){
                            if($vat_p > 0){
                                $vatp = $vat_p + 100;
                                $am = $due_amount / $vatp;
                                $am = $am * 100;
                                $vat_amount = $am * $vat_p / 100;
                            } else {
                                $vat_amount = $due_amount * ($po_inf->vat / $purchase_price);
                            }
                        } else {
                            $vat_amount = 0;
                        }

                        if($po_inf->tax > 0){
                            if($po_inf->tax_percentage > 0){
                                if($vat_p > 0){
                                    $vatp = $vat_p + 100;
                                    $am = $due_amount / $vatp;
                                    $am = $am * 100;
                                    $tax_amount = $am * $po_inf->tax_percentage / 100;
                                } else {
                                    $tax_amount = $due_amount * $po_inf->tax_percentage / 100;
                                }
                            } else {
                                $tax_amount = $due_amount * ($po_inf->tax / $purchase_price);
                            }
                        } else {
                            $tax_amount = 0;
                        } 

                        if($compliance_status == 1){
                            if($vat_compliance == 1){
                                $vat_amount = $vat_amount;
                            } else if($vat_compliance == 0){
                                $vat_amount = 0;
                            }
                        }

                        $bill->tax_amount = number_format($tax_amount, 2, '.', '');
                        $bill->vat_amount = number_format($vat_amount, 2, '.', '');
                        $bill->due_amount = $due_amount; //number_format(($item->total_amount - ($item->paid_amount + $po_advance[$item->purchase_order_id]['balance'])), 2, '.', '');
                        $bill->payable_amount = number_format(($item->bill_amount - $item->tax_amount - $item->vat_amount - $bill->paid_amount), 2, '.', '');
                        $po_advance[$item->purchase_order_id]['balance'] = 0;
                    }else{
                        $bill->amount = number_format(($item->sub_total_amount - ($bill->paid_amount + $bill->tax_amount)), 2, '.', '');
                        $bill->advance_amount = 0;
                        $bill->due_amount = number_format($item->bill_amount - $bill->transport_cost - $item->paid_amount, 2, '.', '');
                        $bill->payable_amount = number_format(($bill->sub_total_amount - ($tax_amount+$bill->paid_amount)), 2, '.', '');

                        $due_amount = $bill->due_amount;
                        if($vat_a > 0){
                            if($vat_p > 0){
                                $vatp = $vat_p + 100;
                                $am = $due_amount / $vatp;
                                $am = $am * 100;
                                $vat_amount = $am * $vat_p / 100;
                            } else {
                                $vat_amount = $due_amount * ($po_inf->vat / $purchase_price);
                            }
                        } else {
                            $vat_amount = 0;
                        }

                        if($po_inf->tax > 0){
                            if($po_inf->tax_percentage > 0){
                                if($vat_p > 0){
                                    $vatp = $vat_p + 100;
                                    $am = $due_amount / $vatp;
                                    $am = $am * 100;
                                    $tax_amount = $am * $po_inf->tax_percentage / 100;
                                } else {
                                    $tax_amount = $due_amount * $po_inf->tax_percentage / 100;
                                }
                            } else {
                                $tax_amount = $due_amount * ($po_inf->tax / $purchase_price);
                            }
                        } else {
                            $tax_amount = 0;
                        } 

                        if($compliance_status == 1){
                            if($vat_compliance == 1){
                                $vat_amount = $vat_amount;
                            } else if($vat_compliance == 0){
                                $vat_amount = 0;
                            }
                        }

                        $bill->tax_amount = number_format($tax_amount, 2, '.', '');
                        $bill->vat_amount = number_format($vat_amount, 2, '.', '');
                    }

                    if($vat_a > 0){
                        if($vat_p > 0){
                            $vatp = $vat_p + 100;
                            $am = ($item->bill_amount - $bill->transport_cost) / $vatp;
                            $am = $am * 100;
                            $bill_vat = $am * $vat_p / 100;
                        } else {
                            $bill_vat = ($item->bill_amount - $bill->transport_cost) * ($po_inf->vat / $purchase_price);
                        }
                    } else {
                        $bill_vat = 0;
                    }

                    if($po_inf->tax > 0){
                        if($po_inf->tax_percentage > 0){
                            if($vat_p > 0){
                                $vatp = $vat_p + 100;
                                $am = ($item->bill_amount - $bill->transport_cost) / $vatp;
                                $am = $am * 100;
                                $bill_tax = $am * $po_inf->tax_percentage / 100;
                            } else {
                                $bill_tax = ($item->bill_amount - $bill->transport_cost) * $po_inf->tax_percentage / 100;
                            }
                        } else {
                            $bill_tax = ($item->bill_amount - $bill->transport_cost) * ($po_inf->tax / $purchase_price);
                        }
                    } else {
                        $bill_tax = 0;
                    } 

                    $bill->tax = number_format($bill_tax, 2, '.', '');
                    $bill->vat = number_format($bill_vat, 2, '.', '');
                }

                $bill->advance_adjustment = $item->advance_adjustment;
                $bill->payable_amount = $bill->payable_amount > 0 ? $bill->payable_amount : 0;
                $bill->checked = false;
                $bill->adjustment = 0;
                $bill->compliance_status = $compliance_status;
                $bill->vat_compliance = $vat_compliance;
                if($bill_type == 'po' && $request->adv_adj){
                    if($bill->advance_amount > 0){
                        $bill->payable_amount = $po_advance[$item->purchase_order_id]['paid_amount'] - $item->advance_adjustment;// - $total_ait_provision_adv;
                        $bill->payable_amount = $bill->payable_amount >= 1 ? number_format($bill->payable_amount, 2, '.', '') : 0;
                        $data[] = $bill;
                    } 
                } else {
                    if($bill_type == 'po'){
                        $bill->due_amount = $bill->due_amount + $bill->transport_cost;
                        $bill->payable_amount = $bill->due_amount - $bill->tax_amount - $bill->vat_amount;
                        $bill->payable_amount = $bill->payable_amount >= 1 ? number_format($bill->payable_amount, 2, '.', '') : 0;
                    }
                    
                    $data[] = $bill;
                }
            }
        }
        return $data;
    }

    public function store($request){
        // dd($request->all());
        $request['supplier_id']     = $request->supplier_id['id'];
        if(in_array($request->payment_type, ['Cheque', 'Cash & Cheque','TT-RTGS','TT-RTGS-CASH'])){
            $request['bank_account_id'] = $request->bank_account_id['id'];
        }
        
        $po_ids = collect($request->bills)->pluck('po_id')->unique();
        $unit_ids = collect($request->bills)->pluck('unit_id')->unique();
        $existing_cheque = $request->existing_cheque;
        // dd($po_ids);
        $cq_project = DB::table('pms.purchase_orders')->whereIn('id', $po_ids)->where('project_id', '>', 0)->get();
        // dd($cq_project->count());

        $data['status'] = 'error';
        $journal_ids = [];
        DB::beginTransaction();
        try {
            $combine_ceil_ids = [2,8,17];//CEIL, CEIL-W1, CEIL-W2
            //dd(collect($request->bills)->pluck('unit')->unique());
            $rate = getExchangeRates(1, date('Y-m-d'), date('H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            // if(collect($request->bills)->pluck('unit')->unique()->count() > 1)
            // {
            //     $data['message'] = 'Bill Unit can\'t be different!';
            // }else{
                $cash_ledgers = get_cash_ledgers();
                $cash_ledger = $request->cash_ledger;
                if($cash_ledger == ''){
                    foreach($cash_ledgers as $cash_ledger_ftc){
                        $coas = $cash_ledger_ftc->coas;
                        foreach($coas as $coa_ftc){
                            if(auth()->user()->employee->as_unit_id == $coa_ftc->unit_id){
                                $cash_ledger = $coa_ftc->id;
                            }
                        }
                    }
                }

                // $bill_type= collect($request->bills)->pluck('bill_type')->unique()->filter()->values()[0]['bill_type'];
                $bill_type = $request->bill_type;
                $accountDefaultSettings = accountDefaultSettings();
                $cost_center_id = collect($request->bills)->first()['cost_center_id'];

                if($request->payment_type == 'Cash'){
                    $credit_account = $cash_ledger; //$accountDefaultSettings['cash_in_hand_account'];
                }elseif(in_array($request->payment_type, ['Cheque', 'TT-RTGS'])){
                    $bankAccount = BankAccount::find($request->bank_account_id);
                    $credit_account = $bankAccount->chart_of_account_id ? $bankAccount->chart_of_account_id : $accountDefaultSettings['bank_account'];
                }elseif (in_array($request->payment_type, ['Cash & Cheque', 'TT-RTGS-CASH'])) {
                    $cash_account = $cash_ledger; //$accountDefaultSettings['cash_in_hand_account'];
                    $bankAccount = BankAccount::find($request->bank_account_id);
                    $bank_account = $bankAccount->chart_of_account_id ? $bankAccount->chart_of_account_id : $accountDefaultSettings['bank_account'];
                }

                // dd(@$bankAccount, @$credit_account, @$bank_account);

                $adv_adj_acc = "";
                $tp_acc_id = 181;
                if($bill_type == 'PO Advance' || $bill_type == 'PO Bill'){
                    $bill_no = implode(', ',collect($request->bills)->pluck('bill_no')->unique()->filter()->all());
                    $po_no = implode(', ',collect($request->bills)->pluck('po_no')->unique()->filter()->all());
                    $supplier = Supplier::find($request->supplier_id);
                    $supplier_name = $supplier->sup_name;
                    $key_txt = 'PO NO.';
                    $adv_adj_acc = $supplier->advance_account_id;
                    if($adv_adj_acc == ''){
                        $adv_adj_acc = $accountDefaultSettings['supplier_advance_account'];
                    } 

                    if($cq_project->count() > 0){
                        $adv_adj_acc = (isset($supplier->advance_account_id_project) && $supplier->advance_account_id_project > 0 ? $supplier->advance_account_id_project : $accountDefaultSettings['supplier_advance_account_project']);
                        $tp_acc_id = 182;
                        if($adv_adj_acc == ''){
                            $adv_adj_acc = $accountDefaultSettings['supplier_advance_account_project'];
                        } 
                    }
                } else {
                    $po_no = implode(', ',collect($request->bills)->pluck('invoice_no')->unique()->filter()->all());
                    $bill_no = 'Sub Contract Bill Paid :: [Bill NO:: '.$po_no.']';
                    $supplier = Supplier::find($request->supplier_id);
                    $supplier_name = $supplier->sup_name;
                    $key_txt = 'Invoice NO.';
                }

                if($request->payment_type == 'Advance Adjustment'){
                    //adjust sub contract bill
                    if($bill_type == 'Sub Contract'){
                        $adj_amount = collect($request->bills)->sum('payable_amount');
                        $json_data = (object)[
                            'source_point' => 'Sub Contract ADV ADJ',
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'SUPPLIER','value'=> $supplier_name],
                                ['key'=> 'BILL TYPE','value'=> $bill_type],
                                ['key'=> 'BILL NO.','value'=> $bill_no],
                                ['key'=> $key_txt,'value'=> $po_no],
                                ['key'=> 'AMOUNT','value'=> 'BDT '.$request->sub_total_amount],
                                ['key'=> 'DATE','value'=> date('d-M-Y h:i:s A')],
                            ],
                            'subject_id' => null,
                            'subject_type' => 'sub-contract-advance-adjustment'
                        ];

                        $items[] = [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => 181,
                            'debit' => $adj_amount,
                            'credit' => 0,
                            'narration' => 'SUPPLIER ADV ADJ :: '. $supplier_name,
                            'type' => 'advance-adjustment',
                            'source' => null,
                            'supplier_id' => $request->supplier_id,
                            'supplier_type' => 1
                        ];

                        $items[] = [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => 933,
                            'debit' => 0,
                            'credit' => $adj_amount,
                            'narration' => 'SUPPLIER ADV ADJ :: '. $supplier_name,
                            'type' => 'advance-adjustment',
                            'source' => null,
                            'supplier_id' => $request->supplier_id,
                            'supplier_type' => 1
                        ];
                        // dd($items);

                        foreach ($request->bills as $key => $bill){
                            $bru = BillReceive::find($bill['id']);
                            $bru->advance_adjustment = $bru->advance_adjustment + $bill['payable_amount'];
                            $bru->update();
                        }

                        $journal = saveLedgerEntries(5, date('Y-m-d',strtotime($request->date_time)), 1, '', $request->notes, $items,  $exchangeRateId, 0, 0, 0, getCostCentreCompany($cost_center_id), $json_data);
                        // dd($journal);

                        if($journal['success'] == true){
                            $data['entry'][] = $journal['entry']->id;
                            $data['status'] = 'success';
                            $data['message'] = 'Data has been saved successfully';
                            $journal_ids[] = [
                                'entry_id' => $journal['entry']->id,
                                'code' => $journal['entry']->code
                            ];

                            $eitems = EntryItem::whereEntryId($journal['entry']->id)->get();
                            // dd($items);
                            foreach($eitems as $item){
                                $supplier_ledger = SupplierLedgers::create([
                                    'supplier_id' => $request->supplier_id,
                                    'supplier_payment_id' => 0,
                                    'date' => date('Y-m-d',strtotime($request->date_time)),
                                    'exchange_rate_id' => $exchangeRateId,
                                    'opening_balance' => 0,
                                    'debit' => $item->debit_credit == 'D' ? $item->amount : 0,
                                    'credit' => $item->debit_credit == 'C' ? $item->amount : 0,
                                    'closing_balance' => 0,
                                    'payment_type' => strtolower(str_replace(' & ','-',$request->payment_type)),
                                    'payment_details' => 'Advance Adjustment',
                                    'notes' => $request->notes,
                                    'bank_account_id' => $request->bank_account_id ?? 0,
                                    'supplier_type' => 1,
                                    'entry_id' => $journal['entry']->id,
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'coa_id' => $item->debit_credit == 'D' ? $item->chart_of_account_id : ($item->debit_credit == 'C' ? $item->chart_of_account_id : NULL)
                                ]); 
                                
                                if(!$supplier_ledger){
                                    DB::rollback();
                                    $data['message'] = 'Failed to create supplier ledger';
                                    return $data;
                                }
                            }

                            DB::commit();
                        } else {
                            DB::rollback();
                            $data['message'] = 'Failed to create journal. L-463';                        
                        }
                        
                        return $data;
                    }

                    //trade payable local Dr
                    //advance to supplier local/project Cr
                    $json_data = (object)[
                        'source_point' => 'SUPPLIER ADV ADJ',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'SUPPLIER','value'=> $supplier_name],
                            ['key'=> 'BILL TYPE','value'=> $bill_type],
                            ['key'=> 'BILL NO.','value'=> $bill_no],
                            ['key'=> $key_txt,'value'=> $po_no],
                            ['key'=> 'AMOUNT','value'=> 'BDT '.($request->sub_total_amount + $request->tax_amount)],
                            ['key'=> 'Vat','value'=> 'BDT '.$request->vat_amount],
                            ['key'=> 'Tax','value'=> 'BDT '.$request->tax_amount],
                            ['key'=> 'Total','value'=> 'BDT '.$request->total_amount],
                            ['key'=> 'DATE','value'=> date('d-M-Y h:i:s A')],
                        ],
                        'subject_id' => null,
                        'subject_type' => 'supplier-advance-adjustment'
                    ];

                    $items[] = [
                        'cost_centre_id' => $cost_center_id,
                        'chart_of_account_id' => $tp_acc_id,
                        'debit' => $request->total_amount,
                        'credit' => 0,
                        'narration' => 'SUPPLIER ADV ADJ :: '. $supplier_name,
                        'type' => 'advance-adjustment',
                        'source' => null,
                        'supplier_id' => $request->supplier_id,
                        'supplier_type' => 1
                    ];

                    $items[] = [
                        'cost_centre_id' => $cost_center_id,
                        'chart_of_account_id' => $adv_adj_acc,
                        'debit' => 0,
                        'credit' => $request->total_amount,
                        'narration' => 'SUPPLIER ADV ADJ :: '. $supplier_name,
                        'type' => 'advance-adjustment',
                        'source' => null,
                        'supplier_id' => $request->supplier_id,
                        'supplier_type' => 1
                    ];

                    $bill_list = [];
                    foreach ($request->bills as $bill){
                        $sp_bill = SupplierPayment::find($bill['id']);
                        $paid_amount = ($sp_bill->paid_amount ?? 0) +  $bill['payable_amount'];
                        $adj = $bill['tax_amount'] + $bill['vat_amount'] + $bill['payable_amount'];                        
                        $sp_bill->advance_adjustment = $sp_bill->advance_adjustment + $adj;
                        $sp_bill->payment_status = $sp_bill->advance_adjustment > $sp_bill->paid_amount ? '2' : '1';
                        $sp_bill->update();
                        
                        if(!empty($bill['bill_id'])){
                            $bm_dt = BillingMaster::find($bill['bill_id']);
                            if($bm_dt){
                                $history = json_decode($bm_dt->history);
                                if($bill['tax_amount'] > 0){
                                    $bm_dt->tax_paid = $bm_dt->tax_paid + $bill['tax_amount'];
                                }
                                if($bill['vat_amount'] > 0){
                                    $bm_dt->vat_paid = $bm_dt->vat_paid + $bill['vat_amount'];
                                }
                                if($bill['tax_pct'] > 0){
                                    $bm_dt->tax_pct = $bill['tax_pct'];
                                }

                                $bm_dt->paid_amount = ($bm_dt->paid_amount ?? 0) + $bill['payable_amount'];
                                $bm_dt->payment_status = ($bm_dt->paid_amount + ($bm_dt->tax_amount ?? 0) + ($billing_master->vat_amount ?? 0)) >= $bm_dt->sub_total_amount ? '2' : '1';

                                $bm_dt->settled_by = auth()->user()->id;
                                $history[] = (Object)[
                                    'status' => 1,
                                    'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                                    'remarks' => $request->notes ?? '',
                                    'message' => 'Bill '.($bm_dt->payment_status == '2' ? 'fully' : 'partially').' adjusted',
                                    'date' => date('d-M-Y h:i:s A',strtotime($request->date_time)),
                                ];
                                $bm_dt->history = json_encode($history);
                                if($bm_dt->payment_status == '2'){
                                    $bm_dt->paid_amount = $bm_dt->sub_total_amount;
                                }
                                $bm_dt->update();
                            }
                        }
                    }

                    $jType = 4;
                    if($request->payment_type == 'Advance Adjustment'){
                        $jType = 5;
                    }
    
                    $journal = saveLedgerEntries($jType, date('Y-m-d',strtotime($request->date_time)), 1, '', $request->notes, $items,  $exchangeRateId, 0, 0, 0, getCostCentreCompany($cost_center_id), $json_data);
                    if($journal['success'] == true){
                        $data['entry'][] = $journal['entry']->id;
                        $data['status'] = 'success';
                        $data['message'] = 'Data has been saved successfully';
                        $journal_ids[] = [
                            'entry_id' => $journal['entry']->id,
                            'code' => $journal['entry']->code
                        ];

                        $items = EntryItem::whereEntryId($journal['entry']->id)->get();
                        // dd($items);
                        foreach($items as $item){
                            $supplier_ledger = SupplierLedgers::create([
                                'supplier_id' => $request->supplier_id,
                                'supplier_payment_id' => 0,
                                'date' => date('Y-m-d',strtotime($request->date_time)),
                                'exchange_rate_id' => $exchangeRateId,
                                'opening_balance' => 0,
                                'debit' => $item->debit_credit == 'D' ? $item->amount : 0,
                                'credit' => $item->debit_credit == 'C' ? $item->amount : 0,
                                'closing_balance' => 0,
                                'payment_type' => strtolower(str_replace(' & ','-',$request->payment_type)),
                                'payment_details' => 'Advance Adjustment',
                                'notes' => $request->notes,
                                'bank_account_id' => $request->bank_account_id ?? 0,
                                'supplier_type' => 1,
                                'entry_id' => $journal['entry']->id,
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s'),
                                'coa_id' => $item->debit_credit == 'D' ? $item->chart_of_account_id : ($item->debit_credit == 'C' ? $item->chart_of_account_id : NULL)
                            ]); 
                            
                            if(!$supplier_ledger){
                                DB::rollback();
                                $data['message'] = 'Failed to create supplier ledger';
                                return $data;
                            }
                        }

                        DB::commit();
                    } else {
                        DB::rollback();
                        $data['message'] = 'Failed to create journal. L-681';                        
                    }
                    
                    return $data;
                }

                $json_data = (object)[
                    'source_point' => 'SUPPLIER PAYMENT',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'SUPPLIER','value'=> $supplier_name],
                        ['key'=> 'BILL TYPE','value'=> $bill_type],
                        ['key'=> 'BILL NO.','value'=> $bill_no],
                        ['key'=> $key_txt,'value'=> $po_no],
                        ['key'=> 'AMOUNT','value'=> 'BDT '.$request->sub_total_amount],
                        ['key'=> 'DATE','value'=> date('d-M-Y h:i:s A')],
                    ],
                    'subject_id' => null,
                    'subject_type' => 'supplier-payment'
                ];
                
                if($bill_type == 'PO Advance'){
                    $debit_account = (isset($supplier->advance_account_id) && $supplier->advance_account_id > 0 ? $supplier->advance_account_id : $accountDefaultSettings['supplier_advance_account']);

                    if($cq_project->count() > 0){
                        $debit_account = (isset($supplier->advance_account_id_project) && $supplier->advance_account_id_project > 0 ? $supplier->advance_account_id_project : $accountDefaultSettings['supplier_advance_account_project']);
                    }

                    $items[] = [
                        'cost_centre_id' => $cost_center_id,
                        'chart_of_account_id' => $debit_account,
                        'debit' => $request->sub_total_amount,
                        'credit' => 0,
                        'narration' => 'Supplier Payment :: '. $supplier_name,
                        'type' => 'advance-payment',
                        'source' => null
                    ];
                    // dd($items);
                    $this->ait_provision_journal($request->bills, 'advance', $request->supplier_id, $exchangeRateId);
                } 

                if($bill_type == 'PO Bill'){
                    $debit_account = (isset($supplier->payable_account_id) && $supplier->payable_account_id > 0 ? $supplier->payable_account_id : $accountDefaultSettings['supplier_payable_account']);

                    if($cq_project->count() > 0){
                        $debit_account = (isset($supplier->payable_account_id_project) && $supplier->payable_account_id_project > 0 ? $supplier->payable_account_id_project : $accountDefaultSettings['tpp_acc_id']);
                    }

                    $items[] = [
                        'cost_centre_id' => $cost_center_id,
                        'chart_of_account_id' => $debit_account,
                        'debit' => $request->sub_total_amount,
                        'credit' => 0,
                        'narration' => 'Supplier Payment :: '. $supplier_name,
                        'type' => 'supplier-payment',
                        'source' => null
                    ];
                    // $this->ait_provision_journal($request->bills, 'po-bill', $request->supplier_id, $exchangeRateId);
                    //unhide this function if you want to adjust the ait on payment stage, this has been hide as currently provision is making based on bill rather to po amount, if provision make as per po amount then you need this function to adjust at payment stage
                }

                $adjusted_amount = 0;
                if($bill_type == 'Sub Contract'){

                    $debit_account = 933; //(isset($supplier->payable_account_id) && $supplier->payable_account_id > 0 ? $supplier->payable_account_id : $accountDefaultSettings['supplier_payable_account']);
                    $adjustment = SubContractInvoice::selectRaw('sum(value - received_value) as amount')
                    ->where('supplier_id', $request->supplier_id)->whereNotNull('reversed_journal_id');
                    if($adjustment->exists()){
                        $adjusted_amount = $adjustment->first()->amount;
                        $items[] = [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => $debit_account,
                            'debit' => $request->sub_total_amount + $adjusted_amount,
                            'credit' => 0,
                            'narration' => 'Supplier Payment :: '. $supplier_name,
                            'type' => 'supplier-payment',
                            'source' => null
                        ];
                        $items[] = [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => $debit_account,
                            'debit' => 0,
                            'credit' => $adjusted_amount,
                            'narration' => 'Supplier Payment :: '. $supplier_name,
                            'type' => 'supplier-payment',
                            'source' => null
                        ];
                    } else {
                        $items[] = [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => $debit_account,
                            'debit' => $request->sub_total_amount,
                            'credit' => 0,
                            'narration' => 'Supplier Payment :: '. $supplier_name,
                            'type' => 'supplier-payment',
                            'source' => null
                        ];
                    }
                }

                if(in_array($request->payment_type, ['Cash & Cheque', 'TT-RTGS-CASH'])){
                    if($request->cash_amount > 0 && $request->cheque_amount > 0){
                        $items[] = [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => $cash_account,
                            'debit' => 0,
                            'credit' => $request->cash_amount,
                            'narration' => 'Supplier Payment :: '. $supplier_name,
                            'type' => 'supplier-payment',
                            'source' => null
                        ];
                        $items[] = [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => $bank_account,
                            'debit' => 0,
                            'credit' => $request->cheque_amount,
                            'narration' => 'Supplier Payment :: '. $supplier_name,
                            'type' => 'supplier-payment',
                            'source' => null
                        ];
                    }else{
                        DB::rollback();
                        return response()->json([
                            'success' => false,
                            'message' => 'Cash and cheque amount must be greater than 0'
                        ]);
                    }
                }else{
                    $items[] = [
                        'cost_centre_id' => $cost_center_id,
                        'chart_of_account_id' => $credit_account,
                        'debit' => 0,
                        'credit' => $request->sub_total_amount,
                        'narration' => 'Supplier Payment ('. $supplier_name .') :: '. $request->payment_type .' Credit',
                        'type' => 'supplier-payment',
                        'source' => null
                    ];
                }
                
                $json_data->details[] = ['key'=> 'PAID AMOUNT','value'=> ($request->sub_total_amount + $request->vat_amount + $request->tax_amount)];
                $json_data->details[] = ['key'=> 'DATE','value'=> date('d-M-Y',strtotime($request->date_time))];
                //dd(collect($items)->sum('debit') .' - '. collect($items)->sum('credit'));
                if(collect($items)->sum('debit') == collect($items)->sum('credit')){
                    $journal = saveLedgerEntries(4, date('Y-m-d',strtotime($request->date_time)), 1, '', 'Supplier Payment :: '.$request->notes, $items,  $exchangeRateId, 0, 0, 0, getCostCentreCompany($cost_center_id),$json_data);
                    // dd($journal['entry']->id);
                    // dd($journal);
                    if($journal['success'] == true){
                        $journal_ids[] = [
                            'entry_id' => $journal['entry']->id,
                            'code' => $journal['entry']->code
                        ];

                        $data['entry'][] = $journal['entry']->id;
                        $sl_vat_tax_create = [];
                        
                        if($request->vat_amount > 0 || $request->tax_amount > 0){
                            $vat_tax_json_data = (object)[
                                'source_point' => 'BILL VAT & TAX',
                                'show_json_data' => 1,
                                'details' => [
                                    ['key'=> 'SUPPLIER','value'=> $supplier_name],
                                    ['key'=> 'BILL TYPE','value'=> $bill_type],
                                    ['key'=> 'BILL NO.','value'=> implode(', ',collect($request->bills)->filter(function ($bill) {
                                        return $bill['vat_amount'] > 0 || $bill['tax_amount'] > 0;
                                    })->pluck($bill_type == 'Sub Contract' ? '-' : 'bill_no')->unique()->filter()->all())],
                                    ['key'=> ($bill_type == 'Sub Contract' ? 'Invoice No' : 'PO NO.'), 'value'=> implode(', ',collect($request->bills)->filter(function ($bill) {
                                        return $bill['vat_amount'] > 0 || $bill['tax_amount'] > 0;
                                    })->pluck($bill_type == 'Sub Contract' ? 'invoice_no' : 'po_no')->unique()->filter()->all())],
                                ],
                                'subject_id' => null,
                                'subject_type' => 'bill_vat_tax'
                            ];

                            $vat_tax_data = [];
                            $vat_tax_data[] = [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' => $debit_account,
                                'debit' => $request->vat_amount + $request->tax_amount,
                                'credit' => 0,
                                'narration' => 'Supplier Payment (Tax) :: '. $supplier_name,
                                'type' => 'supplier-payment',
                                'source' => null
                            ];
                            if($request->vat_amount > 0){
                                $vat_tax_data[] = [
                                    'cost_centre_id' => $cost_center_id,
                                    'chart_of_account_id' => $accountDefaultSettings['vat_payable'],
                                    'debit' => 0,
                                    'credit' => $request->vat_amount,
                                    'narration' => 'Supplier Payment (VAT) :: '. $supplier_name,
                                    'type' => 'supplier-payment',
                                    'source' => null
                                ];
                                $vat_tax_json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($request->vat_amount,2,'.',',')];
                            }

                            if($request->tax_amount > 0){
                                $vat_tax_data[] = [
                                    'cost_centre_id' =>  $cost_center_id,
                                    'chart_of_account_id' => $accountDefaultSettings['tax_payable'],
                                    'debit' => 0,
                                    'credit' => $request->tax_amount,
                                    'narration' => 'Supplier Payment (Tax) :: '. $supplier_name,
                                    'type' => 'supplier-payment',
                                    'source' => null
                                ];
                                $vat_tax_json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($request->tax_amount,2,'.',',')];
                            }
                            // dd($vat_tax_data);
                            $vat_journal = saveLedgerEntries(5, date('Y-m-d',strtotime($request->date_time)), 1, '', 'Bill Vat & Tax', $vat_tax_data,  $exchangeRateId, 0, 0, 0, getCostCentreCompany($cost_center_id),$vat_tax_json_data);
                            if($vat_journal['success'] == true){
                                $data['entry'][] = $vat_journal['entry']->id;
                                $journal_ids[] = [
                                    'entry_id' => $vat_journal['entry']->id,
                                    'code' => $vat_journal['entry']->code
                                ];

                                //add to supplier ledger
                                $sl_vat_tax_create = [];
                                if($request->vat_amount > 0 || $request->tax_amount > 0){
                                    $sl_vat_tax_create[] = [
                                        'supplier_id' => $request->supplier_id,
                                        'supplier_payment_id' => 0,
                                        'date' => date('Y-m-d',strtotime($request->date_time)),
                                        'exchange_rate_id' => $exchangeRateId,
                                        'opening_balance' => 0,
                                        'debit' => $vat_journal['entry']->debit,
                                        'credit' => 0,
                                        'closing_balance' => 0,
                                        'payment_type' => strtolower(str_replace(' & ','-',$request->payment_type)),
                                        'payment_details' => 'Supplier Payment',
                                        'notes' => $request->notes,
                                        'bank_account_id' => $request->bank_account_id ?? 0,
                                        'supplier_type' => 1,
                                        'entry_id' => $vat_journal['entry']->id,
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s'),
                                        'coa_id' => $tp_acc_id
                                    ];
                                }

                                if($request->vat_amount > 0){
                                    $sl_vat_tax_create[] = [
                                        'supplier_id' => $request->supplier_id,
                                        'supplier_payment_id' => 0,
                                        'date' => date('Y-m-d',strtotime($request->date_time)),
                                        'exchange_rate_id' => $exchangeRateId,
                                        'opening_balance' => 0,
                                        'debit' => 0,
                                        'credit' => $request->vat_amount,
                                        'closing_balance' => 0,
                                        'payment_type' => strtolower(str_replace(' & ','-',$request->payment_type)),
                                        'payment_details' => 'VAT Payable',
                                        'notes' => $request->notes,
                                        'bank_account_id' => 0,
                                        'supplier_type' => 1,
                                        'entry_id' => $vat_journal['entry']->id,
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s'),
                                        'coa_id' => 586
                                    ];
                                }

                                if($request->tax_amount > 0){
                                    $sl_vat_tax_create[] = [
                                        'supplier_id' => $request->supplier_id,
                                        'supplier_payment_id' => 0,
                                        'date' => date('Y-m-d',strtotime($request->date_time)),
                                        'exchange_rate_id' => $exchangeRateId,
                                        'opening_balance' => 0,
                                        'debit' => 0,
                                        'credit' => $request->tax_amount,
                                        'closing_balance' => 0,
                                        'payment_type' => strtolower(str_replace(' & ','-',$request->payment_type)),
                                        'payment_details' => 'Tax Payable',
                                        'notes' => $request->notes,
                                        'bank_account_id' => 0,
                                        'supplier_type' => 1,
                                        'entry_id' => $vat_journal['entry']->id,
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s'),
                                        'coa_id' => 585
                                    ];
                                }

                                $sl_lgr_create = SupplierLedgers::insert($sl_vat_tax_create);
                                if(!$sl_lgr_create){
                                    DB::rollback();
                                    $data['message'] = 'Failed to create supplier ledger for VAT/TAX';
                                    return $data;
                                }
                            }

                        }

                        if(in_array($request->payment_type,['Cheque','Cash & Cheque'])){
                            $bill_amount30 = $request->payment_type == 'Cheque' ? $request->sub_total_amount : $request->cheque_amount;
                            $tax_amount30 = $request->tax_amount;
                            $vat_amount30 = $request->vat_amount;
                            $notes = $request->notes;
                            if($existing_cheque){
                                $ex_cr_cq = ChequeRegister::where('cheque_number', $existing_cheque);
                                if(!$ex_cr_cq->exists()){
                                    DB::rollback();
                                    $data['status'] = 'error';
                                    $data['message'] = 'Existing Cheque Not Found';
                                    return $data;
                                }

                                $ex_cr_data = $ex_cr_cq->first();
                                if($ex_cr_data->subject_id != $request->supplier_id){
                                    DB::rollback();
                                    $data['status'] = 'error';
                                    $data['message'] = 'Bill supplier and cheque supplier not same';
                                    return $data;
                                }

                                if($ex_cr_data->json_journal){
                                    $json_journal_decodes = json_decode($ex_cr_data->json_journal);
                                    foreach($json_journal_decodes as $json_journal_decode){
                                        $journal_ids[] = [
                                            "entry_id" => $json_journal_decode->entry_id,
                                            "code" => $json_journal_decode->code
                                        ];
                                    }
                                }

                                $bill_amount30 += $ex_cr_data->amount;
                                $tax_amount30 += $ex_cr_data->tax;
                                $vat_amount30 += $ex_cr_data->vat;
                                $notes .= $ex_cr_data->narration;
                            }

                            $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                            ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                            ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                            ->where('cb.bank_account_id',$request->bank_account_id)
                            ->where('cbp.is_damaged','<>',1);

                            if($existing_cheque){
                                $cheque_book_page = $cheque_book_page->where('cbp.page_number', $existing_cheque);
                            } else {
                                $cheque_book_page = $cheque_book_page->whereNull('cr.id');
                            }

                            $cheque_book_page = $cheque_book_page->select('cbp.*')
                            ->orderBy('cbp.id','asc')
                            ->first();

                            if($cheque_book_page){
                                $cr_data = [
                                    'cheque_number' => $cheque_book_page->page_number
                                ];

                                if($existing_cheque){
                                    $update_data = [
                                        'amount' => $bill_amount30,
                                        'narration' => $notes,
                                        'tax' => $tax_amount30,
                                        'vat' => $vat_amount30,
                                        'json_journal' => json_encode($journal_ids)
                                    ];
                                } else {
                                    $update_data = [
                                        'bank_account_id' => $request->bank_account_id,
                                        'entry_id' =>  $journal['entry']->id,
                                        'supplier_ledger_id' => null,
                                        'cheque_number' => $cheque_book_page->page_number,
                                        'cheque_date' => $request->date_time ? date('Y-m-d',strtotime($request->date_time)) : date('Y-m-d'),
                                        'source' => 'payment',
                                        'type' => $request->cheque_type == 'Cash' ? 'cash' : 'cheque',
                                        'debit_credit' => 'C',
                                        'amount' => $request->payment_type == 'Cheque' ? $request->sub_total_amount : $request->cheque_amount,
                                        'narration' => $request->notes,
                                        'cheque_book_page_id' => $cheque_book_page->id,
                                        'subject_type' => 'App\Models\Merch\Supplier',
                                        'subject_id' => $request->supplier_id,
                                        'vat'=> $request->vat_amount,
                                        'tax'=> $request->tax_amount,
                                        'beneficiary'=> $request->beneficiary ? $request->beneficiary : ($request->cheque_type == 'Cash' ? 'CASH' : $supplier_name),
                                        'json_journal' => json_encode($journal_ids)
                                    ];
                                }

                                $cheque_register = ChequeRegister::updateOrCreate($cr_data, $update_data);
                                if($cheque_register){
                                    $cbp = ChequeBookPage::find($cheque_book_page->id);
                                    $cbp->json_journal = json_encode($journal_ids);
                                    $cbp->save();
                                    
                                    @EntryItem::where('chart_of_account_id', $bankAccount->chart_of_account_id)->whereEntryId($journal['entry']->id)->update([
                                        'narration' => 'Supplier Payment ('. $supplier_name .') :: Cheque Number - '. $cbp->page_number
                                    ]);
                                }else{
                                    DB::rollback();
                                    $data['status'] = 'error';
                                    $data['message'] = 'Cheque book register failed';
                                    return $data;
                                }
                            }else{
                                DB::rollBack();
                                $data['message'] = 'No cheque book page available for this bank. Please add a new cheque book.';
                                return $data;
                            }
                        }
                        // $supplier_ledgers = [];
                        $bill_list = [];
                        foreach ($request->bills as $bill) {
                            if($bill_type == 'PO Advance' || $bill_type == 'PO Bill'){
                                $supplier_bill = SupplierPayment::find($bill['id']);
                                if($bill['vat_amount'] > 0){
                                    $supplier_bill->vat_paid = $supplier_bill->vat_paid + $bill['vat_amount'];
                                }

                                if($bill['tax_amount'] > 0){
                                    $supplier_bill->tax_paid = $supplier_bill->tax_paid + $bill['tax_amount'];
                                    $supplier_bill->last_tax_amount = $bill['tax_amount'];
                                    $supplier_bill->total_ait_provision = $supplier_bill->total_ait_provision + $bill['tax_amount'];
                                }

                                if($bill['tax_pct'] > 0){
                                    $supplier_bill->tax_pct = $bill['tax_pct'];
                                }

                                $paid_amount = ($supplier_bill->paid_amount ?? 0) +  $bill['payable_amount'];
                                $supplier_bill->paid_amount = $paid_amount;
                                $supplier_bill->payment_status = ($supplier_bill->paid_amount + ($supplier_bill->tax_paid ?? 0) + ($supplier_bill->vat_paid ?? 0)) >= $supplier_bill->sub_total_amount ? '2' : '1';
                                $supplier_bill->update();

                                // dd($supplier_bill);
                                if(!empty($bill['bill_id'])){
                                    $billing_master = BillingMaster::find($bill['bill_id']);
                                    if($billing_master){
                                        $history = json_decode($billing_master->history);
                                        if($bill['tax_amount'] > 0){
                                            $billing_master->tax_paid = $billing_master->tax_paid + $bill['tax_amount'];
                                        }
                                        if($bill['vat_amount'] > 0){
                                            $billing_master->vat_paid = $billing_master->vat_paid + $bill['vat_amount'];
                                        }
                                        if($bill['tax_pct'] > 0){
                                            $billing_master->tax_pct = $bill['tax_pct'];
                                        }
                                        $billing_master->paid_amount = ($billing_master->paid_amount ?? 0) + $bill['payable_amount'];
                                        $billing_master->payment_status = ($billing_master->paid_amount + ($billing_master->tax_paid ?? 0) + ($billing_master->vat_paid ?? 0)) >= $billing_master->sub_total_amount ? '2' : '1';

                                        $billing_master->settled_by = auth()->user()->id;
                                        $history[] = (Object)[
                                            'status' => 1,
                                            'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                                            'remarks' => $request->notes ?? '',
                                            'message' => 'Bill '.($billing_master->payment_status == 2 ? 'fully' : 'partially').' adjusted',
                                            'date' => date('d-M-Y h:i:s A',strtotime($request->date_time)),
                                        ];
                                        $billing_master->history = json_encode($history);
                                        if($billing_master->payment_status == '2'){
                                            $billing_master->paid_amount = $billing_master->sub_total_amount;
                                        }
                                        $billing_master->update();
                                    }
                                    $bill_list[] = [
                                        'bill_id' => $bill['bill_id'],
                                        'bill_no' => $bill['bill_no'],
                                        'amount' => $bill['bill_amount'],
                                    ];
                                }
                            }

                            if($bill_type == 'Sub Contract'){
                                $qry = BillReceive::find($bill['id']);
                                $qry->status = 16;
                                $qry->tax_amount = $bill['tax_amount'];
                                $qry->vat_amount = $bill['vat_amount'];
                                $qry->tax_pct = $bill['tax_pct'];
                                $qry->payable_amount = $bill['payable_amount'];
                                $qry->total_paid = $bill['payable_amount'];
                                $qry->save();

                                SubContractInvoice::where('invoice_no', $bill['invoice_no'])->update([
                                    'status' => 'paid',
                                    'bill_receive_id' => $bill['id'],
                                    'payment_journal_id' => $journal['entry']->id
                                ]);
                            }
                        }
                        // dd($journal_ids);
                        if(count($journal_ids) > 0){
                            $coa_id = '';
                            $j_amount = 0;

                            // dd($journal_ids);
                            foreach($journal_ids as $journal_id){
                                $entry_id = $journal_id['entry_id'];
                                if($entry_id){
                                    $items = EntryItem::whereEntryId($entry_id)->where('debit_credit', 'D');
                                    $items = $items->first();
                                    $coa_id = $items ? $items->chart_of_account_id : '';
                                    $j_amount = $items ? $items->amount : 0;
                                }
                                // dd($bill_type);
                                if($bill_type == 'PO Bill' || $bill_type == 'PO Advance'){
                                    //dd($request->bank_account_id);
                                    $slCheck = SupplierLedgers::where('supplier_id', $request->supplier_id)->where('debit', $j_amount)->where('entry_id', $entry_id)->where('coa_id', $coa_id)->exists();
                                    if(!$slCheck){
                                        $supplier_ledger = SupplierLedgers::create([
                                            'supplier_id' => $request->supplier_id,
                                            'supplier_payment_id' => 0,
                                            'date' => date('Y-m-d',strtotime($request->date_time)),
                                            'exchange_rate_id' => $exchangeRateId,
                                            'opening_balance' => 0,
                                            'debit' => $j_amount,
                                            'credit' => 0,
                                            'closing_balance' => 0,
                                            'payment_type' => strtolower(str_replace(' & ','-',$request->payment_type)),
                                            'payment_details' => 'Supplier Payment',
                                            'notes' => $request->notes,
                                            'bank_account_id' => $request->bank_account_id ?? 0,
                                            'supplier_type' => 1,
                                            'entry_id' => $entry_id,
                                            'created_by' => auth()->user()->id,
                                            'created_at' => date('Y-m-d H:i:s'),
                                            'coa_id' => $coa_id
                                        ]);
                                        
                                        if(!$supplier_ledger){
                                            DB::rollback();
                                            $data['message'] = 'Failed to create supplier ledger';
                                            return $data;
                                        }
                                    }
                                }

                                if($bill_type == 'Sub Contract'){
                                    $supplier_ledger = SupplierLedgers::updateOrCreate([
                                        'supplier_id' => $request->supplier_id,
                                        'supplier_payment_id' => 0,
                                        'debit' => $j_amount,
                                        'entry_id' => $entry_id,
                                    ],[
                                        'supplier_id' => $request->supplier_id,
                                        'supplier_payment_id' => 0,
                                        'date' => date('Y-m-d',strtotime($request->date_time)),
                                        'exchange_rate_id' => $exchangeRateId,
                                        'opening_balance' => 0,
                                        'debit' => $j_amount,
                                        'credit' => $adjusted_amount,
                                        'closing_balance' => 0,
                                        'payment_type' => strtolower(str_replace(' & ','-',$request->payment_type)),
                                        'payment_details' => 'Supplier Payment',
                                        'notes' => $request->notes,
                                        'bank_account_id' => $request->bank_account_id ?? 0,
                                        'supplier_type' => 1,
                                        'entry_id' => $entry_id,
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s'),
                                        'coa_id' => $coa_id
                                    ]);
        
                                    $adjustment = SubContractInvoice::where('supplier_id', $request->supplier_id)->whereFullPayment(0)->whereNotNull('reversed_journal_id');
                                    foreach($adjustment->get() as $adjustment_ftc){
                                        $qry = SubContractInvoice::find($adjustment_ftc->id);
                                        $qry->received_value = $qry->value;
                                        $qry->full_payment = 1;
                                        $qry->update();
                                    }
        
                                    if(!$supplier_ledger){
                                        DB::rollback();
                                        $data['message'] = 'Failed to create supplier ledger';
                                        return $data;
                                    }
                                }
                            }
                        }                        

                        if($bill_type == 'PO Bill'){
                            $billingAdjustment = BillAdjustment::create([
                                'code' => date('ymdHis').rand(11,99),
                                'type' => $request->payment_type == 'Cash' ? 3 :( $request->payment_type == 'Cheque' ? 4 : 5),
                                "sub_total_amount" => $request->sub_total_amount,
                                "total_vat_amount" => $request->vat_amount,
                                "total_tax_amount" => $request->tax_amount,
                                "total_bill_amount" => $request->total_amount,
                                "total_iou_amount" => 0,
                                "total_receivable_amount" => 0,
                                "total_payable_amount" => 0,
                                "bills" => json_encode($bill_list),
                                "iou" => json_encode([]),
                                "created_by" => auth()->user()->id,
                            ]);
                            Entry::whereIn('id',$data['entry'])->update(['subject_id' => $billingAdjustment->id]);
                        }

                        DB::commit();
                        $data['status'] = 'success';
                        $data['message'] = 'Data has been saved successfully';
                    }else{
                        DB::rollback();
                        $data['message'] = 'Failed to create journal. L-1214';
                        return $data;
                    }
                }else{
                    DB::rollback();
                    $data['message'] = 'Failed to create bill journal beacuse debit and credit balance mismatch!';
                    return $data;
                }
            //}
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return $data;
    }

    public function ait_provision_journal($bills, $type, $supplier_id, $exchangeRateId){
        // dd($bills);
        $supplier = DB::table('mr_supplier')->where('sup_id', $supplier_id)->first();
        foreach($bills as $rbill){
            $bpobill = DB::table('pms.purchase_orders')->where('id', $rbill['po_id'])->first();
            $ait_provision_payable_acc_id = 181;//trade payable local
            if($type == 'advance'){
                $ait_provision_payable_acc_id = 225;//trade payable local - advance
            }
            if($bpobill->project_id > 0){
                $ait_provision_payable_acc_id = 182;//trade payable project
                if($type == 'advance'){
                    $ait_provision_payable_acc_id = 226;//trade payable project - advance
                }
            }
            
            if($bpobill){
                $ait_entry_data = [];
                $ait_json_data = [];
                if($type == 'advance'){
                    $remarks = 'AIT Provision';
                    $ait_amount = 0;
                    if($rbill['vat_amount'] > 0){
                        $ait_amount += $rbill['vat_amount'];
                        $ait_entry_data[] = [
                            'cost_centre_id' => $bpobill->cost_centre_id,
                            'chart_of_account_id' => accountDefaultSettings()['vat_payable'],
                            'debit' => 0,
                            'credit' => $rbill['vat_amount'],
                            'narration' => 'AIT Provision',
                            'type' => 'po-bill-ait-provision',
                            'source' => $rbill['id']
                        ];
                    }
                    if($rbill['tax_amount'] > 0){
                        $ait_amount += $rbill['tax_amount'];
                        $ait_entry_data[] = [
                            'cost_centre_id' => $bpobill->cost_centre_id,
                            'chart_of_account_id' => accountDefaultSettings()['tax_payable'],
                            'debit' => 0,
                            'credit' => $rbill['tax_amount'],
                            'narration' => 'AIT Provision',
                            'type' => 'po-bill-ait-provision',
                            'source' => $rbill['id']
                        ];
                    }
                    
                    $ait_json_data = (object)[
                        'source_point' => 'SUPPLIER BILL',
                        'show_json_data' => 1,
                        'compliance' => $bpobill->compliance_status,
                        'details' => [
                            ['key'=> 'BILL NO.','value'=> $rbill['bill_no']],
                            ['key'=> 'PO REFERENCE NO','value'=> $bpobill->reference_no],
                            ['key'=> 'SUPPLIER','value'=> ($supplier ? $supplier->sup_name : null)],
                            ['key'=> 'AMOUNT','value'=> 'BDT '.number_format($rbill['sub_total_amount'],2,'.',',')],
                            ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($rbill['vat_amount'],2,'.',',')],
                            ['key'=> 'Tax AMOUNT','value'=> 'BDT '.number_format($rbill['tax_amount'],2,'.',',')],
                            ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($rbill['bill_amount'],2,'.',',')],
                            ['key'=> 'DATE','value'=> date('d-M-y',strtotime($rbill['bill_date']))],
                        ],
                        'subject_id' => $rbill['id'],
                        'subject_type' => 'po-bill-ait-provision',
                    ];
                    
                    $ait_entry_data[] = [
                        'cost_centre_id' => $bpobill->cost_centre_id,
                        'chart_of_account_id' => $ait_provision_payable_acc_id,
                        'debit' => $ait_amount,
                        'credit' => 0,
                        'narration' => 'AIT Provision',
                        'type' => 'po-bill-ait-provision',
                        'source' => $rbill['id']
                    ];
                } else {
                    $remarks = 'AIT Provision Adjustment';
                    $rest_amount = $rest_amount_vat = $rest_amount_tax = 0;
                    if($bpobill->vat > 0){
                        if($bpobill->vat > $rbill['vat_amount']){
                            $rest_vat = $bpobill->vat - $rbill['vat_amount'];
                            $rest_amount += $rest_vat;
                            $rest_amount_vat += $rest_vat;
                            $ait_entry_data[] = [
                                'cost_centre_id' => $rbill['cost_center_id'],
                                'chart_of_account_id' => accountDefaultSettings()['vat_payable'],
                                'debit' => $rest_vat,
                                'credit' => 0,
                                'narration' => 'AIT Provision Adjustment',
                                'type' => 'po-bill-ait-provision-adjustment',
                                'source' => $rbill['id']
                            ]; 
                        } else if($rbill['vat_amount'] - $bpobill->vat){
                            $rest_vat = $rbill['vat_amount'] - $bpobill->vat;
                            $rest_amount -= $rest_vat;
                            $rest_amount_vat -= $rest_vat;
                            $ait_entry_data[] = [
                                'cost_centre_id' => $rbill['cost_center_id'],
                                'chart_of_account_id' => accountDefaultSettings()['vat_payable'],
                                'debit' => 0,
                                'credit' => $rest_vat,
                                'narration' => 'AIT Provision Adjustment',
                                'type' => 'po-bill-ait-provision-adjustment',
                                'source' => $rbill['id']
                            ]; 
                        }
                    }

                    if($bpobill->tax > 0){
                        if($bpobill->tax > $rbill['tax_amount']){
                            $rest_tax = $bpobill->tax - $rbill['tax_amount'];
                            $rest_amount += $rest_tax;
                            $rest_amount_tax += $rest_tax;
                            $ait_entry_data[] = [
                                'cost_centre_id' => $rbill['cost_center_id'],
                                'chart_of_account_id' => accountDefaultSettings()['tax_payable'],
                                'debit' => $rest_tax,
                                'credit' => 0,
                                'narration' => 'AIT Provision Adjustment',
                                'type' => 'po-bill-ait-provision-adjustment',
                                'source' => $rbill['id']
                            ];
                        } else if($rbill['tax_amount'] - $bpobill->tax){
                            $rest_tax = $rbill['tax_amount'] - $bpobill->tax;
                            $rest_amount -= $rest_tax;
                            $rest_amount_tax -= $rest_tax;
                            $ait_entry_data[] = [
                                'cost_centre_id' => $rbill['cost_center_id'],
                                'chart_of_account_id' => accountDefaultSettings()['tax_payable'],
                                'debit' => 0,
                                'credit' => $rest_tax,
                                'narration' => 'AIT Provision Adjustment',
                                'type' => 'po-bill-ait-provision-adjustment',
                                'source' => $rbill['id']
                            ];
                        }
                    }

                    $ait_entry_data[] = [
                        'cost_centre_id' => $rbill['cost_center_id'],
                        'chart_of_account_id' => $ait_provision_payable_acc_id,
                        'debit' => $rest_amount < 0 ? -$rest_amount : 0,
                        'credit' => $rest_amount > 0 ? $rest_amount : 0,
                        'narration' => 'AIT Provision Adjustment',
                        'type' => 'po-bill-ait-provision-adjustment',
                        'source' => $rbill['id']
                    ]; 
                    
                    $ait_json_data = (object)[
                        'source_point' => 'SUPPLIER BILL',
                        'show_json_data' => 1,
                        'compliance' => $bpobill->compliance_status,
                        'details' => [
                            ['key'=> 'BILL NO.','value'=> $rbill['bill_no']],
                            ['key'=> 'PO REFERENCE NO','value'=> $rbill['po_no']],
                            ['key'=> 'SUPPLIER','value'=> ($supplier ? $supplier->sup_name : null)],
                            ['key'=> 'AMOUNT','value'=> 'BDT '.number_format($rbill['sub_total_amount'],2,'.',',')],
                            ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($rest_amount_vat,2,'.',',')],
                            ['key'=> 'Tax AMOUNT','value'=> 'BDT '.number_format($rest_amount_tax,2,'.',',')],
                            ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($rbill['bill_amount'],2,'.',',')],
                            ['key'=> 'DATE','value'=> date('d-M-y',strtotime($rbill['bill_date']))],
                        ],
                        'subject_id' => $rbill['id'],
                        'subject_type' => 'po-bill-ait-provision-adjustment',
                    ];
                }

                $journal = saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', $remarks, $ait_entry_data, $exchangeRateId, 0, 0, 0,getCostCentreCompany($rbill['cost_center_id']), $ait_json_data);
                //update supplier ledger as well
                if($journal['success'] == true){
                    $items = EntryItem::whereEntryId($journal['entry']->id)->get();
                    foreach($items as $item){
                        SupplierLedgers::create([
                            'supplier_id' => $supplier->sup_id,
                            'supplier_payment_id' => 0,
                            'date' => date('Y-m-d',strtotime($journal['entry']->date)),
                            'exchange_rate_id' => $exchangeRateId,
                            'opening_balance' => 0,
                            'debit' => $item->debit_credit == 'D' ? $item->amount : 0,
                            'credit' => $item->debit_credit == 'C' ? $item->amount : 0,
                            'closing_balance' => 0,
                            'payment_type' => 'cash',
                            'payment_details' => 'Advance AIT Provision',
                            'notes' => $journal['entry']->notes,
                            'bank_account_id' => 0,
                            'supplier_type' => 1,
                            'entry_id' => $journal['entry']->id,
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s'),
                            'coa_id' => $item->debit_credit == 'D' ? $item->chart_of_account_id : ($item->debit_credit == 'C' ? $item->chart_of_account_id : NULL)
                        ]);
                    }
                }
            }
        }
    }

    public function paymentJournal($request)
    {
        return Entry::with(['preparedBy','updatedBy','unit','items.costCentre','items.chartOfAccount.accountGroup','fiscalYear','exchangeRate'])
        ->whereIn('id',$request->entry_ids)->get();
    }
}
