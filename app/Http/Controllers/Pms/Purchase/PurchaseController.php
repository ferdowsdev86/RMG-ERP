<?php

namespace App\Http\Controllers\Pms\Purchase;

use App\User;
use Exception;
use Mpdf\Tag\A;
use PDF, DataTables;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\Hr\Department;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Category;
use Illuminate\Support\Facades\DB;
use App\Mail\Pms\PurchaseOrderMail;
use App\Models\Inventory\MrCatItem;
use App\Models\PmsModels\Suppliers;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Quotations;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use App\Models\PmsModels\Requisition;
use App\Http\Controllers\BaseController;
use App\Models\PmsModels\QuotationsItems;
use App\Models\PmsModels\RequisitionItem;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\PurchaseOrderAmend;
use App\Models\PmsModels\RequisitionTracking;
use App\Models\PmsModels\Rfp\RequestProposal;
use App\Models\PmsModels\SupplierPaymentTerm;
use App\Models\PmsModels\Accounts\CurrencyType;
use App\Models\PmsModels\Accounts\ExchangeRate;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\MconTrading\Product as MConProduct;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Rfp\RequestProposalDetails;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\PmsModels\Purchase\PurchaseOrderRequisition;
use App\Models\PmsModels\Rfp\RequestProposalDefineSupplier;

class PurchaseController extends BaseController
{

    public function __construct(PurchaseOrderAmend $poAmend)
    {
        $this->model = $poAmend;
            }
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['approval_date', 'approval_date', 'text-center'],
            ['reference_no', 'reference_no', 'text-center'],
            ['supplier', 'supplier', 'text-left'],
            ['project', 'project', 'text-left'],
            ['quotation_ref_no', 'quotation_ref_no', 'text-center'],
            ['requisition_no', 'requisition_no', 'text-center'],
            ['total_price', 'total_price', 'text-right'],
            ['vat', 'vat', 'text-right'],
            ['gross_price', 'gross_price', 'text-right'],
            ['amend_no', 'amend_no', 'text-right'],
            ['delivery_date', 'delivery_date', 'text-center'],
            ['created_by', 'created_by', 'text-center'],
            ['actions', 'actions', 'text-center','width:15%']
        );
    }

    public function audited_po(){
        $po_created_by_ids = DB::table('pms.purchase_orders')->groupBy('created_by')->pluck('created_by')->unique();
        $po_by_ids = User::whereIn('id', $po_created_by_ids)->orderBy('name')->get(['name', 'id']);
        $data = [
            'title' => 'PO Audit',
            'units' => Unit::select('hr_unit_short_name as name','hr_unit_id as id')->where('hr_unit_id', '<>', 5)->get(),
            'po_created_by_ids' => $po_by_ids
        ];
        return view('accounting.backend.pages.po.audited-po', compact('data'));
    }

    public function po_audit(){
        $po_created_by_ids = DB::table('pms.purchase_orders')->groupBy('created_by')->pluck('created_by')->unique();
        $po_by_ids = User::whereIn('id', $po_created_by_ids)->orderBy('name')->get(['name', 'id']);
        $data = [
            'title' => 'PO Audit',
            'units' => Unit::select('hr_unit_short_name as name','hr_unit_id as id')->where('hr_unit_id', '<>', 5)->get(),
            'po_created_by_ids' => $po_by_ids
        ];
        return view('accounting.backend.pages.po.audit', compact('data'));
    }

    public function audited_po_save(Request $req){
        $data = $req->all();
        // dd($data);
        foreach($data as $ftc){
            $compliance_status = $vat_compliance = 0;
            if(isset($ftc['compliance_status_selected']) && $ftc['compliance_status_selected']){
                $compliance_status = 1;
            } else if(isset($ftc['compliance_status'])){
                $compliance_status = $ftc['compliance_status'];
            }

            if(isset($ftc['vat_compliance'])){
                $vat_compliance = $ftc['vat_compliance'];
            }

            $po_bill_qry = DB::table('pms.billing_master')->where('po_id', $ftc['id'])->get();
            foreach($po_bill_qry as $po_bill_ftc){
                $po_info = DB::table('pms.purchase_orders')
                    ->where('id', $ftc['id'])->first();
                $sub_total_amount = $po_bill_ftc->sub_total_amount;
                $bill_tax = ($ftc['tax'] / $po_info->total_price) * $sub_total_amount;
                
                DB::table('pms.billing_master')
                ->where('id', $po_bill_ftc->id)
                ->update([
                    'tax_amount' => $bill_tax
                ]);

                DB::table('pms.supplier_payments')
                ->where('bm_id', $po_bill_ftc->id)
                ->update([
                    'tax_amount' => $bill_tax
                ]);
            }

            DB::table('pms.purchase_orders')
            ->where('id', $ftc['id'])
            ->update([
                "vat" => $ftc['vat'],
                "vat_percentage" => $ftc['vat_percentage'],
                "tax" => $ftc['tax'],
                "tax_percentage" => $ftc['tax_percentage'],
                "verify_status" => 1,
                "compliance_status" => $compliance_status,
                "vat_compliance" => $vat_compliance,
                "verify_by" => auth()->user()->id,
                "verify_at" => now(),
            ]);
        }

        return response()->json(['status' => 'success']);
    }

    public function po_audit_data(Request $e)
    {
        // DB::enableQueryLog();
        $qry = DB::table('pms.purchase_orders as po')
        ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'po.hr_unit_id')
        ->leftJoin('users as cr', 'cr.id', 'po.created_by')
        ->leftJoin('users as usr', 'usr.id', 'po.verify_by')
        ->leftJoin('pms.billing_master as bm', function ($join) {
            $join->on('bm.po_id', '=', 'po.id')
                ->whereIn('bm.status', [0, 1, 4]);
        })
        ->leftJoin('pms.goods_received_notes as grn', 'grn.purchase_order_id', 'po.id')
        ->leftJoin(DB::raw('(
            SELECT po_id, MAX(amend_no) as max_amend_no
            FROM pms.purchase_order_amends
            GROUP BY po_id
        ) as latest_amend'), 'latest_amend.po_id', '=', 'po.id')
        ->leftJoin('pms.purchase_order_amends as poa', function($join) {
            $join->on('poa.po_id', '=', 'po.id')
                ->on('poa.amend_no', '=', 'latest_amend.max_amend_no');
        })
        ->leftJoin('pms.purchase_order_items as poi', 'poi.po_id', '=', 'po.id')
        ->select(
            'po.id',
            'po.reference_no',
            DB::raw('COALESCE(poa.total_price, po.total_price) as total_price'),
            DB::raw('
                CASE 
                    WHEN po.vat_percentage THEN po.vat_percentage ELSE MIN(poi.vat_percentage)
                END as vat_percentage
            '),
            DB::raw('CASE WHEN MIN(poi.vat_percentage) = MAX(poi.vat_percentage) THEN true ELSE false END as is_all_vat_same'),
            // 'po.vat',
            DB::raw('COALESCE(poa.vat, po.vat) as vat'),
            'po.tax_percentage',
            'po.tax',
            'po.po_date',
            'po.verify_at',
            'po.compliance_status',
            'u.hr_unit_short_name as unit',
            'usr.name as verifiedby',
            'cr.name as createdBy',
            'bm.status as audit_stage',
            'bm.invoice_file',
            'bm.invoice_file as g_invoice',
            'bm.vat_file as g_vat',
            'grn.challan_file as g_challan',
            'po.bill_status',
            'po.vat_compliance'
        )
        ->when($e->unit_id, function($q) use ($e){
            $q->whereIn('po.hr_unit_id', $e->unit_id);
        })
        ->when($e->po_created_by, function($q) use ($e){
            $q->where('po.created_by', $e->po_created_by);
        })
        ->when($e->po_ref_no, function ($q) use ($e) {
            $q->where('po.reference_no', 'like', '%' . $e->po_ref_no . '%');
        })
        ->when($e->bill_no, function($q) use ($e){
            $q->where('bm.bill_no', $e->bill_no);
        })
        ->when($e->from_date, function($q) use ($e){
            $q->where('po.po_date', 'like', $e->from_date.'%');
        })
        ->whereIn('po.verify_status', [$e->audited])
        ->when($e->from_date && $e->to_date, function($q) use ($e) {
            $q->whereBetween(DB::raw('COALESCE(poa.created_at, po.po_date)'), [
                $e->from_date . ' 00:00:01',
                $e->to_date . ' 23:59:59'
            ]);
        })
        ->groupBy('po.id')
        ->orderBy('po.po_date', 'desc')
        ->orderBy('bm.status', 'desc');
        if($e->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($e->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $e->per_page;
        }
        // $qry->get();
        // dd(DB::getQueryLog());
        $qry = $qry->paginate($per_page);

        $poIds = $qry->pluck('id');
        $bills = DB::table("pms.billing_master")->select("po_id", "status as audit_stage", "invoice_file", "vat_file", "bill_amount", "sub_total_amount", "vat_amount", "tax_amount")->whereIn("po_id", $poIds)->get()->groupBy("po_id");

        $updatedData = $qry->getCollection()->map(function ($po) use ($bills) {
            $bill = $bills->get($po->id);
            if (!is_null($bill) && $bill->count() > 0) {
                $po->audit_stage = $bill->first()->audit_stage ?? null;
                $po->g_invoice = $bill->pluck('invoice_file') ?? null;
                $po->g_vat = $bill->pluck('vat_file') ?? null;
                $po->bill_amount = $bill->sum('bill_amount');
                $po->bill_vat_amount = $bill->sum('vat_amount');
                $po->bill_tax_amount = $bill->sum('tax_amount');
                $vat_comp = $po->vat_compliance == 1 ? $po->bill_vat_amount : 0;
                $po->payable = number_format($po->bill_amount - $vat_comp - $po->bill_tax_amount);
            }

            return $po;
        });

        $qry->setCollection($updatedData);
        
        return new QueryBuilderBaseDataTableCollection($qry);
    }

    public function index()
    {
        try {
            $title = 'Purchase Order';
            $purchaseOrderList = PurchaseOrder::with([
                'relQuotation.relSuppliers',
                'relGoodReceiveNote',
                'relQuotation.exchangeRate.currency',
                'relPoAttachment',
                'relSupplierPayments',
                'relPurchaseOrderItems',
                'project',
                'amends',
                'purchaseOrderRequisitions',
                'purchaseOrderRequisitions.requisition',
                'purchaseOrderRequisitions.requisition.parentRequisition',
                'relUsersList'
            ])
            ->whereHas('relQuotation', function($query){
                return $query->whereNotIn('type',['direct-purchase']);
            })
            // ->where(function($q){
            //     $q->where('is_payment_term_changed', 0)->where('new_payment_terms_status', 'approved');
            // })
            ->whereIn('is_send',['no','yes'])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            // dd($purchaseOrderList->latest()->first());
            $options = [
                'send-po-to-supplier' => auth()->user()->hasPermissionTo('send-po-to-supplier'),
                'po-cancel' => auth()->user()->hasPermissionTo('po-cancel'),
                // 'lock-terms' => auth()->user()->hasPermissionTo('lock-po-terms'),
            ];

            if (request()->ajax()) {
                return DataTables::of($purchaseOrderList)
                ->addIndexColumn()
                ->addColumn('approval_date', function($values){
                    return date('Y-m-d',strtotime($values->po_date));
                })
                ->filterColumn('approval_date', function ($query, $keyword) {
                    $query->where('po_date', 'LIKE', '%'.$keyword.'%');
                })
                ->addColumn('project', function($values){
                    return optional($values->project)->name;
                })
                ->filterColumn('project', function ($query, $keyword) {
                    $query->whereHas('project',function($q,$keyword){
                        $q->where('name', 'LIKE', '%'.$keyword.'%');
                    });

                })
                ->orderColumn('approval_date', function ($query, $order) {
                    return $query->orderBy('po_date', $order);
                })
                ->editColumn('reference_no', function($values){
                    return  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="text-primary font-weight-bold" style="text-decoration:none;" data-src="'.route('pms.purchase.order-list.show',$values->id).'">'.$values->reference_no.'</a>';
                })
                ->addColumn('supplier', function($values){
                    return  isset($values->relQuotation->relSuppliers) ? (isset($values->relQuotation->relSuppliers->sup_name) ? $values->relQuotation->relSuppliers->sup_name.' ('.$values->relQuotation->relSuppliers->sup_code.')' : '') : '';
                })
                ->filterColumn('supplier', function ($query, $keyword) {
                    return $query->whereHas('relQuotation.relSuppliers', function ($query) use($keyword) {
                        $query->where('sup_name', 'LIKE', '%'.$keyword.'%')
                              ->orWhere('sup_code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('supplier', function ($query, $order) {
                    return pleaseSortMe($query, $order, Quotations::select('mr_supplier.sup_name')
                        ->join('mr_supplier', 'mr_supplier.sup_id', '=', 'quotations.supplier_id')
                        ->whereColumn('quotations.id', 'purchase_orders.quotation_id')
                        ->take(1)
                    );
                })
                ->addColumn('quotation_ref_no', function($values){
                    return isset($values->relQuotation->reference_no)?$values->relQuotation->reference_no:'';
                })
                ->filterColumn('quotation_ref_no', function ($query, $keyword) {
                    return $query->whereHas('relQuotation', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                // multiple requisition 
                ->addColumn('requisition_no', function($values){
                    // $values->purchaseOrderRequisitions->parentRequisition->reference_no ?? $values->purchaseOrderRequisitions->reference_no;
                    // return collect($values->purchaseOrderRequisitions)->pluck('requisition.reference_no')->implode(', ');
                    return collect($values->purchaseOrderRequisitions)
                            ->pluck('requisition')
                            ->map(fn ($req) => $req->parentRequisition->reference_no ?? $req->reference_no)
                            ->implode(', ');
                })
                // ->filterColumn('requisition_no', function ($query, $keyword) {
                //     return $query->whereHas('purchaseOrderRequisitions', function ($query) use($keyword) {
                //         $query->whereHas('requisition', function ($query) use($keyword) {
                //             $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                //         });
                //     });
                // })
                ->filterColumn('requisition_no', function ($query, $keyword) {
                    $query->whereHas('purchaseOrderRequisitions.requisition', function ($q) use ($keyword) {
                        $q->where(function ($subQ) use ($keyword) {
                            // Match parent's reference_no if parent exists
                            $subQ->whereHas('parentRequisition', function ($parentQ) use ($keyword) {
                                $parentQ->where('reference_no', 'LIKE', "%{$keyword}%");
                            })
                            // OR match own reference_no (covers both no parent and fallback)
                            ->orWhere('reference_no', 'LIKE', "%{$keyword}%");
                        });
                    });
                })
                ->addColumn('amend_no', function($values){
                    $last_amend = '';
                    if(!$values->amends->isEmpty())
                    {
                        $amend = collect($values->amends)->where('lock_status',1)->sortByDesc('id');
                        $last_amend = $amend->count() > 0 ? $amend->first()->amend_no : null;
                    }
                    return $last_amend;
                })
                ->orderColumn('quotation_ref_no', function ($query, $order) {
                    return pleaseSortMe($query, $order, Quotations::select('quotations.reference_no')
                        ->whereColumn('quotations.id', 'purchase_orders.quotation_id')
                        ->take(1)
                    );
                })
                ->editColumn('total_price', function($values){
                    return ((isset($values->relQuotation->exchangeRate->currency->symbol)?$values->relQuotation->exchangeRate->currency->symbol:'').' '.systemMoneyFormat($values->total_price));
                })
                ->editColumn('vat', function($values){
                    return ((isset($values->relQuotation->exchangeRate->currency->symbol)?$values->relQuotation->exchangeRate->currency->symbol:'').' '.systemMoneyFormat($values->vat));
                })
                ->editColumn('gross_price', function($values){
                    return ((isset($values->relQuotation->exchangeRate->currency->symbol)?$values->relQuotation->exchangeRate->currency->symbol:'') .' '.systemMoneyFormat($values->gross_price));
                })
                ->addColumn('delivery_date', function($values){
                    return isset($values->relQuotation->reference_no)?$values->relQuotation->delivery_date:'';
                })
                ->filterColumn('delivery_date', function ($query, $keyword) {
                    return $query->whereHas('relQuotation', function ($query) use($keyword) {
                        $query->where('delivery_date', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('delivery_date', function ($query, $order) {
                    return pleaseSortMe($query, $order, Quotations::select('quotations.delivery_date')
                        ->whereColumn('quotations.id', 'purchase_orders.quotation_id')
                        ->take(1)
                    );
                })
                // create_by -> name
                ->addColumn('created_by', function($values){
                    return optional($values->relUsersList)->name ?? '';
                })
                ->filterColumn('created_by', function ($query, $keyword) {
                    return $query->whereHas('relUsersList', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('actions', function($values) use($options){
                    $actions = '';

                    if($values->is_closed == 0){
                        if($values->relGoodReceiveNote->count()==0 && $values->is_send=='no' && $values->has_amend == 0)
                        {
                            $actions .=' <a target="_blank" href="'.url('pms/purchase/edit',$values->id).'"  title="Purchase Order Edit" class="btn btn-xs btn-success m-1"><i class="fa fa-edit"></i></a>';
                        }
                        if($values->project_id)
                        {
                            if($options['send-po-to-supplier']){
                                if ($values->is_send=='no' && (($values->is_payment_term_changed == 1 && $values->new_payment_terms_status == 'approved') || $values->is_payment_term_changed == 0)) {
                                    $actions .= '<a data-src="'. route('pms.purchase.send.po.to.supplier', $values->id) .'" class="btn btn-xs btn-primary m-1" title="Send Purchase Order To Gate In" onclick="poActions($(this))"><i class="las la-paper-plane"></i></a>';
                                    $actions .=' <a target="_blank" href="'.url('pms/purchase/amend',$values->id).'"  title="Purchase Order Amend" class="btn btn-xs btn-dark m-1"><i class="fa fa-plus-circle"></i></a>';
                                } else if($values->is_payment_term_changed == 1 && $values->new_payment_terms_status == 'pending'){
                                    $actions .= '<a target="_blank" href="'.url('pms/purchase/edit',$values->id).'?npt=_t" class="btn btn-xs btn-warning m-1" title="New Payment Terms waiting for approval"><i class="las la-check-circle"></i></a>';
                                } else{
                                    $actions .= '<a class="btn btn-xs btn-success m-1" title="Purchase Order Already Sent To Supplier"><i class="las la-check-circle"></i></a>';
                                }
                            }
                        }else{
                            if($options['send-po-to-supplier']){
                                if ($values->is_send=='no' && (($values->is_payment_term_changed == 1 && $values->new_payment_terms_status == 'approved') || $values->is_payment_term_changed == 0)) {
                                    $actions .= '<a data-src="'. route('pms.purchase.send.po.to.supplier', $values->id) .'" class="btn btn-xs btn-primary m-1" title="Send Purchase Order To Gate In" onclick="poActions($(this))"><i class="las la-paper-plane"></i></a>';
                                } else if($values->is_payment_term_changed == 1 && $values->new_payment_terms_status == 'pending'){
                                    $actions .= '<a target="_blank" href="'.url('pms/purchase/edit',$values->id).'?npt=_t" class="btn btn-xs btn-warning m-1" title="New Payment Terms waiting for approval"><i class="las la-check-circle"></i></a>';
                                } else{
                                    $actions .= '<a class="btn btn-xs btn-success m-1" title="Purchase Order Already Sent To Supplier"><i class="las la-check-circle"></i></a>';
                                }
                            }
                        }

                        if ($values->is_send == 'no') {
                            if (is_null($values->purchase_order_terms)) {
                                $actions .= '<a data-id="'.$values->id.'" data-target="lock" href="javascript:void(0);" class="btn btn-xs btn-warning m-1 terms-lock" title="Lock Supplier Terms"><i class="las la-unlock"></i></a>';
                            } else {
                                $actions .= '<a data-id="'.$values->id.'" data-target="unlock" href="javascript:void(0);" class="btn btn-xs btn-success m-1 terms-lock" title="Lock Supplier Terms"><i class="las la-lock"></i></a>';
                            }
                        }


                        if($options['po-cancel'] && $values->is_send=='no' && $values->relGoodReceiveNote->count()==0){
                            $actions .= '<a data-src="'.route('pms.purchase.cancel.po', $values->id).'" class="btn btn-xs btn-danger deletePo m-1" title="Cancel Purchase Order" onclick="poActions($(this))"><i class="las la-times-circle"></i></a>';
                        }



                        /*
                        if ($values->relPoAttachment->count() <= 0 && $values->relSupplierPayments->whereIn('status',['approved','audited'])->count() <=0) {

                            $actions .= '<a href="'.route('pms.purchase.order-list.revise.po',$values->id).'" target="__blank" class="btn btn-xs btn-success m-1" title="Purchase Order Revise"><i class="las la-edit"></i></a>';
                        }
                        */
                    }

                    $actions .=' <a target="_blank" href="'.route('pms.billing-audit.po.invoice.print',$values->id).'"  title="Purchase Order Print View" class="btn btn-xs btn-warning m-1"><i class="las la-print"></i></a>';

                    $actions .=' <a target="_blank" href="'.route('pms.billing-audit.po.history',$values->id).'"  title="PO History" class="btn btn-xs btn-info m-1"><i class="las la-user-clock"></i></a>';
                    if($values->service_stage == 0 || $values->service_stage == 1)
                    {
                        $actions .=' <a href="javascript:void(0);" data-id="'.$values->id.'" data-po="'.$values->reference_no.'" data-status="'.$values->service_stage.'" title="Update Service Status" class="btn btn-xs btn-primary m-1 service_stage"><i class="fa fa-tasks"></i></a>';
                    }
                    
                    $actions .= ' <a href="/pms/quotation/cs-compare-view-pdf/'.$values->relQuotation->request_proposal_id.'" target="_blank" title="Comparative Statement" class="btn btn-xs btn-info m-1"><i class="las la-sync"></i></a>';

                    return $actions;

                })
                ->rawColumns(['reference_no','supplier','total_price','vat','gross_price', 'actions'])
                ->make(true);
            }

            return view('pms.backend.pages.purchase.order-list', ['title'=>$title,
                'headerColumns'=>$this->headerColumns()]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function amend($id)
    {
        $data["title"] = "PO Amend";
        $purchaseOrder = PurchaseOrder::with([
            'Unit',
            'relPurchaseOrderItems.relProduct.category.category',
            'relPurchaseOrderItems.relProduct.attributes.attributeOption.attribute',
            'relQuotation.relSuppliers',
            'purchaseOrderRequisitions','amends','project'
        ])->findOrFail($id);

        $amends = [];

        if($purchaseOrder->amends->isEmpty())
        {
            $amends[] = (Object)[
                'id' => null,
                'po_id' => $id,
                'amend_no' => 0,
                'lock_status' => 0,
                'total_price' => $purchaseOrder->total_price,
                'discount_percentage' => $purchaseOrder->discount_percentage,
                'discount' => $purchaseOrder->discount,
                'vat_percentage' => $purchaseOrder->vat_percentage,
                'vat' => $purchaseOrder->vat,
                'gross_price' => $purchaseOrder->gross_price,
                'amend_date' => date('Y-m-d',strtotime($purchaseOrder->po_date)),
                'approval_status' => 0,
                'remarks' => '',
                'products' => collect($purchaseOrder->relPurchaseOrderItems)->map(function($q) use ($id) {
                    return (Object)[
                        'id' => $q->id,
                        'po_amend_id' => null,
                        'po_id' => $id,
                        'product_id' => $q->product_id,
                        'product_unit_id' => $q->relProduct->product_unit_id,
                        'product_name' => $q->relProduct->name.(getProductAttributesFaster($q->relProduct)),
                        'unit_price' => $q->unit_price,
                        'qty' => $q->qty,
                        'sub_total_price' => $q->sub_total_price,
                        'discount_percentage' => $q->discount_percentage,
                        'discount' => $q->discount,
                        'vat_percentage' => $q->vat_percentage,
                        'vat' => $q->vat,
                        'total_price' => $q->total_price,
                        'inventory_account_id' => $q->inventory_account_id,
                        'cwip_asset_account_id' => $q->cwip_asset_account_id,
                        'coa_type' => $q->coa_type,
                    ];
                })->values()->all()
            ];
        }else{
            $amend_product = collect($purchaseOrder->relPurchaseOrderItems)->groupBy('po_amend_id');
            foreach ($purchaseOrder->amends as $key => $value) {
                $amends[] = (Object)[
                    'id' => $value->id,
                    'po_id' => $id,
                    'amend_no' => $value->amend_no,
                    'lock_status' => $value->lock_status,
                    'total_price' => $value->total_price,
                    'discount_percentage' => $value->discount_percentage,
                    'discount' => $value->discount,
                    'vat_percentage' => $value->vat_percentage,
                    'vat' => $value->vat,
                    'gross_price' => $value->gross_price,
                    'amend_date' => $value->amend_date,
                    'approval_status' => $value->approval_status,
                    'remarks' => $value->remarks,
                    'products' => collect($amend_product[$value->id])->map(function($q) use ($id) {
                        return (Object)[
                            'id' => $q->id,
                            'po_amend_id' => $q->po_amend_id,
                            'po_id' => $id,
                            'product_id' => $q->product_id,
                            'product_unit_id' => $q->relProduct->product_unit_id,
                            'product_name' => $q->relProduct->name.(getProductAttributesFaster($q->relProduct)),
                            'unit_price' => $q->unit_price,
                            'qty' => $q->qty,
                            'sub_total_price' => $q->sub_total_price,
                            'discount_percentage' => $q->discount_percentage,
                            'discount' => $q->discount,
                            'vat_percentage' => $q->vat_percentage,
                            'vat' => $q->vat,
                            'total_price' => $q->total_price,
                            'inventory_account_id' => $q->inventory_account_id,
                            'cwip_asset_account_id' => $q->cwip_asset_account_id,
                            'coa_type' => $q->coa_type,
                        ];
                    })->values()->all()
                ];
            }
        }

        $data['purchase_order'] = $purchaseOrder;
        $data['purchase_order_amends'] = $amends;
        $data['uoms'] = DB::table('pms.product_units')->pluck('unit_name','id')->toArray();

        return view('pms.backend.pages.purchase.amend', compact('data'));

    }

    public function amendUpdate(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $old_amends = PurchaseOrderAmend::where('po_id',$request->id)->pluck('id')->toArray();
            $new_amends = collect($request->amends)->pluck('id')->all();
            $removed_amends = array_diff($old_amends,$new_amends);
            $first_amend = array_key_first($request->amends);
            $last_amend = array_key_last($request->amends);
            foreach ($request->amends as $key => $amend) {
                $flag = false;
                if(!empty($amend['id']))
                {
                    $po_amend = PurchaseOrderAmend::findOrFail($amend['id']);
                    if($po_amend->lock_status != 1)
                    {
                        $po_amend->update(collect($amend)->only([
                            "po_id","amend_no","total_price","discount_percentage",
                            "discount","vat_percentage","vat", "gross_price","amend_date","remarks"
                        ])->merge(["lock_status" => $po_amend->lock_status != 1 ?  ($request->type == 2 ? 1 : 0) : $po_amend->lock_status,'updated_by' => auth()->user()->id])->all());
                    }else{
                        $flag = true;
                    }
                }else{
                    $po_amend = PurchaseOrderAmend::create(collect($amend)->only([
                        "po_id","amend_no","total_price","discount_percentage",
                        "discount","vat_percentage","vat", "gross_price","amend_date","remarks"
                    ])->merge(["lock_status" => $request->type == 2 ? 1 : 0,'created_by' => auth()->user()->id])->all());
                }
                if($first_amend == $key)
                {
                    PurchaseOrderItem::where('po_id',$request->id)->whereNull('po_amend_id')->update(['po_amend_id' => $po_amend->id]);
                    // $po_amend->approval_status = 5;
                    // $po_amend->save();
                }

                if(!$flag && $po_amend)
                {
                    if($last_amend == $key && $po_amend->lock_status == 1 && $po_amend->approval_status == 0)
                    {
                        $users = User::permission('PO Amend HOD Approve')->get();
                        if(!$users->isEmpty())
                        {
                            $history = [];
                            $history[] = (Object)[
                                'status' => '1',
                                'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                                'message' => 'Sent to approve',
                                'remarks' => '',
                                'notified' => implode(', ',collect($users)->pluck('name')->all()),
                                'date' => date('d-M-Y h:i:s A')
                            ];
                            $po_amend->hod_notifier = implode(',',collect($users)->pluck('id')->all());
                            $po_amend->approval_status = 1;
                            $po_amend->history = $history;
                            $po_amend->save();
                        }

                    }
                    $amend_old_products = PurchaseOrderItem::where('po_amend_id',$po_amend->id)->pluck('id')->toArray();
                    $amend_new_products = collect($amend['products'])->pluck('id')->all();
                    $removed_amend_products = array_diff($amend_old_products,$amend_new_products);
                    foreach ($amend['products'] as $product) {
                        if(!empty($product['product_id']))
                        {
                            $po_amend_item = PurchaseOrderItem::where(['product_id'=>$product['product_id'],'po_amend_id' => $po_amend->id])->first();
                            if($po_amend_item)
                            {
                                $po_amend_item->update(collect($product)->only([
                                    "po_id","product_id","unit_price","qty","sub_total_price","discount_percentage",
                                    "discount","vat_percentage","vat","total_price","inventory_account_id","cwip_asset_account_id","coa_type"
                                ])->merge(["po_amend_id" =>$po_amend->id])->all());
                            }else{
                                PurchaseOrderItem::create(collect($product)->only([
                                    "po_id","product_id","unit_price","qty","sub_total_price","discount_percentage",
                                    "discount","vat_percentage","vat","total_price","inventory_account_id","cwip_asset_account_id","coa_type"
                                ])->merge(["po_amend_id" =>$po_amend->id])->all());
                            }
                        }

                    }
                    if(count($removed_amend_products) > 0)
                    {
                        PurchaseOrderItem::whereIn('id',$removed_amend_products)->delete();
                    }


                }

            }

            if(count($removed_amends) > 0)
            {
                PurchaseOrderAmend::whereIn('id',$removed_amends)->delete();
            }
            $data['status'] = 'success';
            $data['message'] = 'Saved successfully';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function editModal($id)
    {
        $data["title"] = "PO Edit";
        $data['purchaseOrder'] = PurchaseOrder::with([
            'Unit',
            'relPurchaseOrderItems.relReceiveProduct',
            'relPurchaseOrderItems.relMaterial',
            'relPurchaseOrderItems.relProduct.category.category',
            'relPurchaseOrderItems.relProduct.productUnit',
            'relPurchaseOrderItems.relProduct.attributes.attributeOption.attribute',
            'relQuotation.relSuppliers',
            'purchaseOrderRequisitions'
        ])->findOrFail($id);

        $data['units'] = Unit::select('hr_unit_name', 'hr_unit_id')->where('hr_unit_id','<>',5)->get();
        $data['users'] = User::with('employee.department')->get();
        $data['requisition'] = Requisition::with('requisitionItems')->find($data['purchaseOrder']->purchaseOrderRequisitions[0]['requisition_id']);
        $data['chartOfAccountsOptions'] = chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers());

        return view('pms.backend.pages.purchase.edit-modal', $data);
    }

    public function edit($id)
    {
        $data["title"] = "PO Edit";
        $data['purchaseOrder'] = PurchaseOrder::with([
            'Unit',
            'bills',
            'relSupplierPayments',
            'relPurchaseOrderItems.relReceiveProduct',
            'relPurchaseOrderItems.relMaterial',
            'relPurchaseOrderItems.mconTradingItems',
            'relPurchaseOrderItems.relProduct.category.category',
            'relPurchaseOrderItems.relProduct.productUnit',
            'relPurchaseOrderItems.relProduct.attributes.attributeOption.attribute',
            'relQuotation.relSuppliers',
            'purchaseOrderRequisitions'
        ])->findOrFail($id);
        
        $data['payment_terms'] = collect($data['purchaseOrder']->relQuotation->paymentTerms);
        $data['supplier_payment_terms_id'] = $data['purchaseOrder']->relQuotation->supplier_payment_terms_id;
        $po_payments = collect($data['purchaseOrder']['relSupplierPayments'])->sum('paid_amount');
        $po_bills = count($data['purchaseOrder']['bills']);
        $data['terms_changable'] = 0;
        if($po_bills == 0 && $po_payments == 0){
            $data['terms_changable'] = 1;
        }

        $data['units'] = Unit::select('hr_unit_name', 'hr_unit_id')->where('hr_unit_id','<>',5)->get();
        $data['users'] = User::with('employee.department')->get();
        $data['requisition'] = Requisition::with('requisitionItems')->find($data['purchaseOrder']->purchaseOrderRequisitions[0]['requisition_id']);
        $data['chartOfAccountsOptions'] = chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers());

        return view('pms.backend.pages.purchase.edit', $data);

    }

    public function update(Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        
        try {
            $purchaseOrder = PurchaseOrder::with('purchaseOrderRequisitions.requisition.requisitionItems')->find($request->update_id);
            $is_payment_term_changed = 0;
            $new_payment_terms = [];
            $notified_to = $new_payment_terms_request_by = $new_payment_terms_requested_at = $new_payment_terms_id = $new_payment_terms_status = $new_payment_terms_approved_by = $new_payment_terms_approved_at = NULL;
            if($request->new_payment_terms_id){
                // dd(User::where('associate_id',auth()->user()->employee->reporting_to)->first());
                $is_payment_term_changed = 1;
                $new_payment_terms_id = $request->new_payment_terms_id;
                $notified_to_check = User::where('associate_id',auth()->user()->employee->reporting_to)->first();
                $notified_to = $notified_to_check ? $notified_to_check->id : NULL;
                // dd($notified_to);
                $new_payment_terms_status = 'pending';
                $new_payment_terms_request_by = auth()->user()->id;
                $new_payment_terms_requested_at = now();                
                $cq = SupplierPaymentTerm::with(['relPaymentTerm'])->where('id', $request->new_payment_terms_id)->orWhere('parent_id', $request->new_payment_terms_id)->get();
                foreach($cq as $ftc){
                    $notes = $ftc->relPaymentTerm->term . ' ('.$ftc->payment_percent;
                    if($ftc->type == 'paid'){
                        $notes .= ' Account Payee-cheque';
                    } else {
                        $notes .= ' Cash Cheque';
                    }
                    $notes .= ' in '.$ftc->day_duration.' Days)';
                    $new_payment_terms[] = [
                        'term' => $ftc->relPaymentTerm->term,
                        'parcent' => $ftc->payment_percent,
                        'duration' => $ftc->day_duration,                            
                        'supplier_payment_term_id' => $ftc->id,
                        'type' => $ftc->type,
                        'cheque_type' => $ftc->type == 'paid' ? 'Account Payee-cheque' : 'Cash Cheque',
                        'notes' => $notes, //makePaymentTermsString($ftc->id)
                    ];
                }
            }

            if(isset($request->new_payment_terms_status)){
                $new_payment_terms_status = $request->new_payment_terms_status;
                $new_payment_terms_approved_by = auth()->user()->id;
                $new_payment_terms_approved_at = now();
            }

            // dd($notified_to);
            $purchaseOrder->update([
                'hr_unit_id' => $request->hr_unit_id,
                'receiver_id' => $request->receiver_id,
                'remarks' => $request->remarks,
                'type' => $request->type,
                'updated_by' => auth()->user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
                'is_payment_term_changed' => $is_payment_term_changed,
                'notified_to' => $notified_to,
                'new_payment_terms_request_by' => $new_payment_terms_request_by,
                'new_payment_terms_requested_at' => $new_payment_terms_requested_at,
                'new_payment_terms' => json_encode($new_payment_terms),
                'new_payment_terms_id' => $new_payment_terms_id,
                'new_payment_terms_status' => $new_payment_terms_status,
                'new_payment_terms_approved_by' => $new_payment_terms_approved_by,
                'new_payment_terms_approved_at' => $new_payment_terms_approved_at
            ]);

            // dd($purchaseOrder);
            $productIds=collect($request->po_items)->pluck('product_id')->unique()->toArray();
            if($request->product_type != 3){
                $productData = Product::whereIn('id',$productIds)->pluck('expense_account_id','id')->toArray();
            }else{
                $productData = MrCatItem::whereIn('id',$productIds)->pluck('expense_account_id','id')->toArray();
            }
            $products = [];
            foreach ($request->po_items as $item) {
                if(isset($item['replace_product_id']) && !empty($item['replace_product_id']))
                {
                    $products[$item['product_id']] = [
                        'product_id' => $item['product_id'],
                        'replaced_product_id' => $item['replace_product_id']
                    ];
                    if($item['coa_type'] == 3){
                        if(isset($productData[$item['product_id']]) && !empty($productData[$item['product_id']])){
                            $po_items->service_account_id = $productData[$item['product_id']];
                        }else{
                            DB::rollback();
                            $data['message'] = 'Please kindly set expense ledger account head!';
                        }
                        $service_account_id = $productData[$item['product_id']];
                    }else{
                        $service_account_id = '';
                    }
                    PurchaseOrderItem::find($item['id'])->update([
                        'product_id' => $item['replace_product_id'],
                        'replaced_product_id' => $item['product_id'],
                        'coa_type' => $item['coa_type'],
                        'inventory_account_id' => $item['coa_type'] ==  1 ? $item['account_id'] : '',
                        'cwip_asset_account_id' => $item['coa_type'] ==  2 ? $item['account_id'] : '',
                        'service_account_id' => $service_account_id,
                    ]);
                }
            }
            foreach ($purchaseOrder->purchaseOrderRequisitions as $value) {
                foreach ($value->requisition->requisitionItems as $key => $item) {
                   if(isset($products[$item->product_id]))
                   {
                        RequisitionItem::find($item->id)->update([
                            'product_id' => $products[$item->product_id]['replaced_product_id'],
                            'replaced_product_id' => $products[$item->product_id]['product_id']
                        ]);
                   }
                }
            }
            if($purchaseOrder)
            {
                $data['status'] = 'success';
                $data['message'] = 'Updated successfully';
            }else{
                $data['message'] = 'Failed to update';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function searchProduct(Request $request){
        $response='';

        // if($request->type && $request->type == 5){
        //     $products = MConProduct::with([
        //         'category'
        //     ])->where('name', 'like', "%{$request->search_text}%")->get();
        // }

        $products = Product::with([
            'productUnit', 'category.category', 'attributes.attributeOption.attribute'
        ])
        ->where([['status', 'approved'],['is_final_asset', 0],['name','LIKE',"%{$request->search_text}%"]])
        ->get();

        $response .= '<ul>
        <li value="" data-uom="">Select Product</li>';

        if (!empty($products)) {
            foreach ($products as $data) {
                $response.= '<li data-uom="'.($data->productUnit ? $data->productUnit->unit_name : '').'" class="product_list" data-value="' . $data->id . '"
                data-sub-category-id="' . $data->category_id .'" data-category-id="' . $data->category->parent_id .'">'. $data->name . ' '.getProductAttributesFaster($data).'</li>';
            }
        }
        $response .= '</ul>';
        return $response;
    }

    public function sendPoToSupplier($id)
    {
        DB::beginTransaction();
        try {

            $purchaseOrder=PurchaseOrder::findOrFail($id);
            $purchaseOrder->is_send = 'yes';
            $purchaseOrder->send_to_gate_in = 2;
            $purchaseOrder->save();
            // dd($purchaseOrder->relQuotation->relSuppliers);
            // $data["email"] = $purchaseOrder->relQuotation->relSuppliers->email;
            $data["title"] = "Purchase Order Email";
            $data["reference_no"] = $purchaseOrder->reference_no;
            $data["purchaseOrder"] = $purchaseOrder;
            // dd($data);
            PurchaseOrderItem::where('po_id',$id)->update([
                'send_to_gate_in' => 1,
                'sent_by' => auth()->user()->id,
                'sent_time' => date('Y-m-d H:i:s'),
            ]);
            // $pdf = PDF::loadView('pms.backend.mail.purchase-order-mail', $data)->setOptions(['defaultFont' => 'sans-serif']);

            // Mail::send('pms.backend.mail.po_mail_body', $data, function ($message) use ($data, $pdf) {
            //     $message->to($data["email"], $data["email"])
            //     ->subject($data["title"])
            //     ->attachData($pdf->output(), $data["reference_no"].".pdf");
            // });

            // $pdf = outputMPDF('pms.backend.pages.billing.po-invoice-pdf', $data, $data["reference_no"], $data["reference_no"]);

            // Mail::send('pms.backend.mail.po_mail_body', $data, function ($message) use ($data, $pdf) {
            //     $message->to($data["email"], $data["email"])
            //     ->subject($data["title"])
            //     ->attachData($pdf, $data["reference_no"].".pdf");
            // });

            // $message = '<span class="notification-links" data-src="'.route('pms.purchase.order-list.show',$purchaseOrder->id).'?view" data-title="Purchase Order Details">Reference No:'.$purchaseOrder->reference_no.'. Waiting For Gate In.</span>';

            // CreateOrUpdateNotification('',getManagerInfo('Gate Permission',$purchaseOrder->hr_unit_id),$message,'unread','send-to-gate-manager');

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Purchase order has been successfully sent to supplier.'
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function show($id,Request $request)
    {
        $response = [];

        try{
            $amend_id = isset($request->amend_id) ? $request->amend_id : null;
            $modal = PurchaseOrder::with([
                'relQuotation.relSuppliers.SupplierRatings',
                'relQuotation.exchangeRate.currency',
                'relPurchaseOrderItems.relMaterial',
                'relPurchaseOrderItems.mconTradingItems',
                'relPurchaseOrderItems.relProduct.category.category',
                'relPurchaseOrderItems.relProduct.productUnit',
                'relPurchaseOrderItems.relProduct.attributes.attributeOption.attribute',
                'purchaseOrderRequisitions',
                'purchaseOrderRequisitions.requisition',
                'creator','amends'
            ])->findOrFail($id);
            $requisition = Requisition::with('requisitionItems')->find($modal->purchaseOrderRequisitions[0]['requisition_id']);

            $systemCurrency = systemCurrency();
            $currency = $modal->relQuotation->exchangeRate->currency->code;
            $exchangeRate = exchangeRate($modal->relQuotation->exchangeRate, $systemCurrency->id);
            $same = ($systemCurrency->id == $modal->relQuotation->exchangeRate->currency_id ? true : false);
            if ($modal) {

                $body = View::make('pms.backend.pages.purchase.show',[
                    'purchaseOrder' => $modal,
                    'systemCurrency' => $systemCurrency,
                    'currency' => $currency,
                    'exchangeRate' => $exchangeRate,
                    'same' => $same,
                    'requisition' => $requisition,
                    'amend_id' => $amend_id,
                    'without_price' => $request->has('without_price') && $request->without_price == 1 ? 1 : 0,
                ]);

                if (request()->has('view')) {
                    return $body->render();
                }
                $response['result'] = 'success';
                $response['body'] = $body->render();
                $response['message'] = 'Successfully Generated PO';
            }else{
                $response['result'] = 'error';
                $response['message'] = 'Purchase Order not found!!';
            }

        }catch(\Throwable $th){
            $response['result'] = 'error';
            $response['message'] = $th->getMessage();
        }

        if (request()->has('view')) {
            return $body->render();
        }else{
            return $response;
        }
    }

    public function workOrderCancel($id)
    {
        DB::beginTransaction();
        try {

            $purchaseOrder=PurchaseOrder::findOrFail($id);
            $purchaseOrder->is_send = 'halt';
            $purchaseOrder->save();

            // $data["email"] = $purchaseOrder->relQuotation->relSuppliers->email;
            // $data["title"] = "Purchase Order Email";
            // $data["reference_no"] = $purchaseOrder->reference_no;
            // $data["purchaseOrder"] = $purchaseOrder;

            // $pdf = outputMPDF('pms.backend.pages.billing.po-invoice-pdf', $data, $data["reference_no"], $data["reference_no"]);
            // Mail::send('pms.backend.mail.po_mail_body', $data, function ($message) use ($data, $pdf) {
            //     $message->to($data["email"], $data["email"])
            //     ->subject($data["title"])
            //     ->attachData($pdf, $data["reference_no"].".pdf");
            // });
            //Notification
            // $message = '<span class="notification-links" data-src="'.route('pms.purchase.order-list.show',$purchaseOrder->id).'?view" data-title="Purchase Order Details">Reference No:'.$purchaseOrder->reference_no.'. Waiting For Gate In.</span>';

            // CreateOrUpdateNotification('',getManagerInfo('Gate Permission',$purchaseOrder->hr_unit_id),$message,'unread','send-to-gate-manager');

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Purchase has been cancelled successfully."
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function cancelledList()
    {
        try {

            $title = 'Purchase Order Cancelled List';
            $purchaseOrderList= PurchaseOrder::with([
                'relQuotation.relSuppliers',
                'relGoodReceiveNote',
                'relQuotation.exchangeRate.currency','project'
            ])
            ->whereHas('relQuotation', function($query){
                return $query->whereNotIn('type',['direct-purchase']);
            })->where('is_send',['halt'])
            ->when(!datatableOrdering(), function($query){
                    return $query->orderby('id', 'desc');
            });

            $options = [
                'restore-po' => auth()->user()->hasPermissionTo('restore-po'),
            ];

            if (request()->ajax()) {
                return DataTables::of($purchaseOrderList)
                ->addIndexColumn()
                ->addColumn('approval_date', function($values){
                    return date('Y-m-d',strtotime($values->po_date));
                })
                ->filterColumn('approval_date', function ($query, $keyword) {
                    $query->where('po_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('approval_date', function ($query, $order) {
                    return $query->orderBy('po_date', $order);
                })
                ->editColumn('reference_no', function($values){
                    return  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="btn btn-link" data-src="'.route('pms.purchase.order-list.show',$values->id).'">'.$values->reference_no.'</a>';
                })
                ->addColumn('project', function($values){
                    return optional($values->project)->name;
                })
                ->filterColumn('project', function ($query, $keyword) {
                    $query->whereHas('project',function($q,$keyword){
                        $q->where('name', 'LIKE', '%'.$keyword.'%');
                    });

                })
                ->addColumn('supplier', function($values){
                    return  isset($values->relQuotation->relSuppliers) ? (isset($values->relQuotation->relSuppliers->sup_name) ? $values->relQuotation->relSuppliers->sup_name.' ('.$values->relQuotation->relSuppliers->sup_code.')' : '') : '';
                })
                ->filterColumn('supplier', function ($query, $keyword) {
                    return $query->whereHas('relQuotation.relSuppliers', function($query) use($keyword) {
                        return $query->where(function($query) use($keyword){
                            $query->where('sup_name', 'LIKE', '%'.$keyword.'%')
                                  ->orWhere('sup_code', 'LIKE', '%'.$keyword.'%');
                        });
                    });
                })
                ->orderColumn('supplier', function ($query, $order) {
                    return pleaseSortMe($query, $order, Quotations::select('mr_supplier.sup_name')
                        ->join('mr_supplier', 'mr_supplier.sup_id', '=', 'quotations.supplier_id')
                        ->whereColumn('quotations.id', 'purchase_orders.quotation_id')
                        ->take(1)
                    );
                })
                ->addColumn('quotation_ref_no', function($values){
                    return isset($values->relQuotation->reference_no)?$values->relQuotation->reference_no:'';
                })
                ->filterColumn('quotation_ref_no', function ($query, $keyword) {
                    return $query->whereHas('relQuotation', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('quotation_ref_no', function ($query, $order) {
                    return pleaseSortMe($query, $order, Quotations::select('quotations.reference_no')
                        ->whereColumn('quotations.id', 'purchase_orders.quotation_id')
                        ->take(1)
                    );
                })
                ->editColumn('total_price', function($values){
                    return ((isset($values->relQuotation->exchangeRate->currency->symbol)?$values->relQuotation->exchangeRate->currency->symbol:'').' '.systemMoneyFormat($values->total_price));
                })
                ->editColumn('vat', function($values){
                    return ((isset($values->relQuotation->exchangeRate->currency->symbol)?$values->relQuotation->exchangeRate->currency->symbol:'').' '.systemMoneyFormat($values->vat));
                })
                ->editColumn('gross_price', function($values){
                    return ((isset($values->relQuotation->exchangeRate->currency->symbol)?$values->relQuotation->exchangeRate->currency->symbol:'') .' '.systemMoneyFormat($values->gross_price));
                })
                ->addColumn('actions', function($values) use($options){
                    $actions = '';

                    if($values->relGoodReceiveNote->count()==0){
                        if ($options['restore-po']) {
                            $actions .= '<a data-src="'.route('pms.purchase.restore.po',$values->id).'" class="btn btn-xs btn-success restorePo m-1" title="Restore Purchase Order" onclick="poActions($(this))"><i class="las la-redo-alt"></i></a>';
                        }
                    }

                    $actions .=' <a target="_blank" href="'.route('pms.billing-audit.po.invoice.print',$values->id).'"  title="Purchase Order Print View" class="btn btn-xs btn-warning m-1"><i class="las la-print"></i></a>';

                    $actions .=' <a target="_blank" href="'.route('pms.billing-audit.po.history',$values->id).'"  title="PO History" class="btn btn-xs btn-info m-1"><i class="las la-user-clock"></i></a>';

                    return $actions;
                })
                ->rawColumns(['reference_no','supplier','total_price','vat','gross_price', 'actions'])
                ->make(true);
            }


            return view('pms.backend.pages.purchase.cancelled-list', ['title'=>$title,
                'headerColumns'=>$this->headerColumns()]);

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function workOrderRestore($id)
    {
        DB::beginTransaction();
        try {

            $purchaseOrder=PurchaseOrder::findOrFail($id);
            $purchaseOrder->is_send = 'no';
            $purchaseOrder->save();

            // $data["email"] = $purchaseOrder->relQuotation->relSuppliers->email;
            // $data["title"] = "Purchase Order Email";
            // $data["reference_no"] = $purchaseOrder->reference_no;
            // $data["purchaseOrder"] = $purchaseOrder;

            // $pdf = outputMPDF('pms.backend.pages.billing.po-invoice-pdf', $data, $data["reference_no"], $data["reference_no"]);
            // Mail::send('pms.backend.mail.po_mail_body', $data, function ($message) use ($data, $pdf) {
            //     $message->to($data["email"], $data["email"])
            //     ->subject($data["title"])
            //     ->attachData($pdf, $data["reference_no"].".pdf");
            // });
            //Notification
            // $message = '<span class="notification-links" data-src="'.route('pms.purchase.order-list.show',$purchaseOrder->id).'?view" data-title="Purchase Order Details">Reference No:'.$purchaseOrder->reference_no.'. Waiting For Gate In.</span>';

            // CreateOrUpdateNotification('',getManagerInfo('Gate Permission',$purchaseOrder->hr_unit_id),$message,'unread','send-to-gate-manager');

            DB::commit();
            return  response()->json([
                'success' => true,
                "message" => "Purchase Order has been restored successfully."
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return  response()->json([
                'success' => false,
                "message" => $th->getMessage()
            ]);
        }
    }

    public function revisePo($purchaseId)
    {
        $title = 'Purchase Order Revise';

        $purchaseOrder=PurchaseOrder::findOrFail($purchaseId);

        $quotation = Quotations::with([
            'relQuotationItems',
            'relRequestProposal.requestProposalRequisition'
        ])->where(['status'=>'active', 'is_approved'=>'approved','id'=>$purchaseOrder->quotation_id])->first();

        $uncommon = Category::whereHas('subCategory.products', function($query) use($quotation){
            return $query->whereIn('id', $quotation->relQuotationItems->pluck('product_id')->toArray());
        })->where('type', 'uncommon')->count();

        $requisitions = Requisition::with([
            'relUsersList.employee'
        ])
        ->whereHas('requestProposalRequisition.relRequestProposal.relQuotations', function($query) use($quotation){
            return $query->where('id', $quotation->id);
        })
        ->whereHas('items', function($query) use($quotation){
            return $query->whereIn('product_id', $quotation->relQuotationItems->where('is_approved', 'approved')->pluck('product_id')->toArray());
        })
        ->get();

        $unit_ids = $requisitions->pluck('hr_unit_id')->toArray();
        $department_ids = [];
        if($requisitions->count() > 0){
            foreach($requisitions as $key => $requisition){
                array_push($department_ids, $requisition->relUsersList->employee->as_department_id);
            }
        }

        try{

            $units = Unit::whereIn('hr_unit_id', $unit_ids)->get();
            $departments = Department::whereIn('hr_department_id', $department_ids)->get();

            $systemCurrency = systemCurrency();
            $currency = $quotation->exchangeRate->currency->code;
            $exchangeRate = exchangeRate($quotation->exchangeRate, $systemCurrency->id);
            $same = ($systemCurrency->id == $quotation->exchangeRate->currency_id ? true : false);

            return view('pms.backend.pages.purchase.revise-purchase-order',compact('title','quotation','units', 'departments', 'uncommon', 'systemCurrency', 'exchangeRate', 'currency', 'same','purchaseOrder'));

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }


    public function unitWiseRequisition($unitId,$quotationId)
    {
        try{

            $productIds = QuotationsItems::where('quotation_id', $quotationId)
            ->pluck('product_id')->toArray();

            $array1 = Requisition::where([
                'hr_unit_id' => $unitId,
                'is_po_generate' => 'no',
                'is_send_to_rfp' => 'yes',
                'delivery_status' => 'rfp',
                'approved_id' => 1,
                'status' => 1,
            ])
            ->whereHas('requisitionItems', function($query) use($productIds) {
                return $query->where('is_send','yes')
                ->where('po_generate','yes')
                ->whereIn('product_id',$productIds);
            })
            ->whereHas('requestProposalRequisition.relRequestProposal.relQuotations', function($query) use($quotationId){
                return $query->where('id', $quotationId);
            })
            ->when(request()->get('uncommon') > 0, function($query){
                return $query->whereHas('relUsersList.employee', function($query){
                    return $query->where('as_department_id', request()->get('hr_department_id'));
                });
            })
            ->pluck('id')->toArray();

            $array2 = Requisition::where([
                'hr_unit_id' =>$unitId,
                'approved_id' => 1,
                'status' => 1,
                'is_po_generate' => 'yes',
                'is_send_to_rfp' => 'yes',
                'request_status' => 'send_rfp',
                'delivery_status' => 'partial-delivered',
            ])
            ->whereHas('requisitionItems', function($query) use($productIds) {
                return $query->where('is_send','yes')
                ->where('po_generate','yes')
                ->whereIn('product_id',$productIds);
            })
            ->whereHas('requestProposalRequisition.relRequestProposal.relQuotations', function($query) use($quotationId){
                return $query->where('id', $quotationId);
            })
            ->when(request()->get('uncommon') > 0, function($query){
                return $query->whereHas('relUsersList.employee', function($query){
                    return $query->where('as_department_id', request()->get('hr_department_id'));
                });
            })
            ->pluck('id')->toArray();

            $array = array_unique(array_merge($array1, $array2));

            return Requisition::whereIn('id',$array)->get(['id','reference_no']);

        }catch(\Throwable $th){
            return response()->json($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function requisitionWiseItemsQty(Request $request)
    {
        try{

            $items = QuotationsItems::where('quotation_id', $request->quotationId)->get();
            $data = [];
            if(isset($items[0])){
                foreach($items as $key => $item){
                    $qty = RequisitionItem::whereIn('requisition_id',$request->requisitionId)
                    ->where('product_id', $item->product_id)
                    ->where('is_send','yes')
                    ->where('po_generate','yes')
                    ->sum('qty');

                    $deliveryQty = RequisitionItem::whereIn('requisition_id',$request->requisitionId)
                    ->where('product_id', $item->product_id)
                    ->where('is_send','yes')
                    ->where('po_generate','yes')
                    ->sum('delivery_qty');

                    $data[$item->id] = ($deliveryQty>0)?$qty-$deliveryQty:$qty;
                }
            }

            return $data;
        }catch(\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function revisePoUpdate(Request $request, $purchaseOrderId)
    {
        $this->validate($request, [
            'quotation_id' => ['required'],
            'po_qty' => ['required'],
            'requisition_id' => ['required'],
            'hr_unit_id' => ['required'],
        ]);

        $filterPoQty = array_diff($request->po_qty, [0]);
        $collectProductId = array_keys($filterPoQty);

        if(array_sum($filterPoQty)<=0){
            return $this->backWithError('Please po qty can not be 0');
        }

        $modal = Quotations::where('id',$request->quotation_id)->first();

        // $prefix = 'PO-'.date('y', strtotime(date('Y-m-d'))).'-'.unitName($request->hr_unit_id)->hr_unit_short_name.'-';
        // $refNo = uniqueCode(16,$prefix,'purchase_orders','id');

        DB::beginTransaction();

        try{

            $po_data =PurchaseOrder::findOrFail($purchaseOrderId);
            $po_data->hr_unit_id = $request->hr_unit_id;
            $po_data->po_date = date('Y-m-d',strtotime($request->po_date));
            $po_data->remarks = $request->remarks;
            $po_data->revise_count = $po_data->revise_count+1;
            $po_data->save();

            $poSubTotal = 0;
            $poVat = 0;
            $poGrossTotal = 0;

            $items = QuotationsItems::where('quotation_id', $modal->id)->whereIn('product_id',$collectProductId)->where('is_approved', 'approved')->get();

            //delete purchase order items
            $po_data->relPurchaseOrderItems()->delete();

            foreach($items as $key => $values){

                $discounted = ($values->discount > 0 ? ($values->unit_price*($values->discount/100)) : 0);
                $unit_price = ($values->unit_price-$discounted);

                $poQty = $filterPoQty[$values->product_id];
                $subTotal = $unit_price*$poQty;
                $poSubTotal += $subTotal;

                $vatAmount = ($values->vat_percentage > 0 && $subTotal > 0 ? ($subTotal*($values->vat_percentage/100)) : 0);
                $poVat += $vatAmount;

                $grossTotal = ($subTotal+$vatAmount);
                $poGrossTotal += $grossTotal;

                $po_items = new PurchaseOrderItem();
                $po_items->po_id = $po_data->id;
                $po_items->product_id = $values->product_id;
                $po_items->unit_price = $unit_price;
                $po_items->qty = $poQty;
                $po_items->sub_total_price = $subTotal;
                $po_items->discount_percentage = 0;
                $po_items->discount = 0;
                $po_items->vat_percentage = $values->vat_percentage;
                $po_items->vat = $vatAmount;
                $po_items->total_price = $grossTotal;
                $po_items->save();

                //update latest product price
                latestProductPriceUpdate($values->product_id, $unit_price);
            }

            //Update Purcahse Order
            PurchaseOrder::where('id',$po_data->id)->update([
                'total_price' => $poSubTotal,
                'discount' => 0,
                'vat' => $poVat,
                'gross_price' => $poGrossTotal,
            ]);

            // if($modal->relSupplierPaymentTerm->type == 'paid'){
            //     //Add Supplier Pyaments
            //     $duration_date = $modal->relSupplierPaymentTerm->day_duration;
            //     $pay_date = date('Y-m-d h:i:s', strtotime('+'.$duration_date.' day', strtotime($po_data->po_date)));
            //     //Payment date based on advance & due
            //     $pay_amount =  ($modal->relSupplierPaymentTerm->payment_percent > 0 && $poGrossTotal > 0 ? ($modal->relSupplierPaymentTerm->payment_percent * $poGrossTotal)/100 : 0);
            //     if($pay_amount > 0){
            //         $supplier_payment = SupplierPayment::where(['supplier_id'=>$modal->supplier_id,'purchase_order_id'=>$po_data->id])->first();
            //         $supplier_payment->transection_date = date('Y-m-d h:i:s');
            //         $supplier_payment->transection_type = 'purchase';
            //         $supplier_payment->pay_amount = $pay_amount;
            //         $supplier_payment->pay_date = $pay_date;
            //         $supplier_payment->bill_type = 'po-advance';
            //         $supplier_payment->save();
            //         //Notification send to accounts
            //         $message = '<span class="notification-links"  data-title="Purchase Order Details">Reference No:'.$po_data->reference_no.'. A PO (revised) has been submitted with an advance amount of TK '.$supplier_payment->pay_amount.'</span>';

            //         CreateOrUpdateNotification('',getManagerInfo('Accounts'),$message,'unread','send-to-accounts','');
            //     }
            // }

            //Update requisition
           RequisitionItem::whereIn('requisition_id', $request->requisition_id)
            ->whereIn('product_id', $collectProductId)
            ->where('is_send','yes')
            ->where('po_generate','no')
            ->update(['po_generate'=>'yes']);

            PurchaseOrderRequisition::where(['purchase_order_id' => $po_data->id])->delete();

            if(isset($request->requisition_id[0])){

                foreach($request->requisition_id as $key => $requisition_id){
                    PurchaseOrderRequisition::updateOrCreate([
                        'purchase_order_id' => $po_data->id,
                        'requisition_id' => $requisition_id,
                    ],[
                        'hr_department_id' => isset($request->hr_department_id) ? $request->hr_department_id : 0,
                    ]);
                    //Requisition tracking with requisiton id
                    RequisitionTracking::storeRequisitionTracking($requisition_id,'PO-Issue');

                    //Notification generate
                    $requisitionUser=Requisition::where('id',$requisition_id)->first();

                    $message = '<span class="notification-links"  data-title="Purchase Order Details">PO Reference No #'.$po_data->reference_no.'. A PO has been Issued (revised) against your requisition #'.$requisitionUser->reference_no.'</span>';
                    CreateOrUpdateNotification('',$requisitionUser->author_id,$message,'unread','requisition','');
                }
            }

            $array = [];

            //PO Generate Equally distribute
            if(isset($request->product_id[0])){
                foreach($request->product_id as $key => $product_id){

                    $requisition_qty = (isset($request->requisition_qty[$product_id]) ? $request->requisition_qty[$product_id] : 0);
                    $po_qty = (isset($request->po_qty[$product_id]) ? $request->po_qty[$product_id] : 0);
                    $percentage = ($requisition_qty > 0 && $po_qty > 0 ? (($po_qty/$requisition_qty)*100) : 0);

                    if(isset($request->requisition_id[0])){
                        foreach($request->requisition_id as $key => $requisition_id){

                            $requisitionItems = RequisitionItem::where('requisition_id', $requisition_id)->where('product_id', $product_id)->get();

                            if(isset($requisitionItems[0])){
                                foreach($requisitionItems as $key => $requisitionItem){
                                    if($po_qty>0){
                                        $this_po_qty = round(($percentage > 0 ? ($requisitionItem->qty*($percentage/100)) : 0));
                                        $this_po_qty = ($this_po_qty > $po_qty ? $po_qty : $this_po_qty);

                                        $requisitionItem->purchase_qty = $this_po_qty;
                                        $requisitionItem->save();

                                        $po_qty = ($po_qty - $this_po_qty);
                                    }
                                }
                            }
                        }

                        if($po_qty>0){
                            $requisitionItem = RequisitionItem::where('requisition_id', $requisition_id)->where('product_id', $product_id)->first();
                            $requisitionItem->purchase_qty = ($requisitionItem->purchase_qty+round($po_qty));
                            $requisitionItem->save();

                        }
                    }
                }
            }

            DB::commit();

            return $this->redirectBackWithSuccess('Purchase Order has been revised successfully!','pms.purchase.order-index');

        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
        return back();
    }

    public function amend_list()
    {
        if(auth()->user()->can('PO Amend Approve'))
        {
            $title = "PO Amend Approval List";
            return view('pms.backend.pages.purchase.amend-approve-list',compact('title'));
        }
    }

    public function amend_list_data(Request $request)
    {
        if($request->ajax()){
            if (!empty($request->po_no)) {
                $this->model->setPoNo($request->po_no);
            }
            if (!empty($request->amend_no)) {
                $this->model->setAmendNo($request->amend_no);
            }

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $action = '';
                $no++;
                $row = [];

                if(!auth()->user()->hasRole('Super Admin') && auth()->user()->can('PO Amend Management Approve') && $value->approval_status == 4)
                {
                    $row[] = '<div class="custom-control custom-checkbox">
                        <input type="checkbox" value="'.($value->id).'"
                        class="custom-control-input select_data" data-index="'.$no.'" onchange="select_single_item()" id="checkbox'.$value->id.'">
                        <label class="custom-control-label" for="checkbox'.$value->id.'"></label>
                    </div>';
                }elseif(!auth()->user()->hasRole('Super Admin') && auth()->user()->can('PO Amend HOD Approve') && $value->approval_status == 1){
                        $row[] = '<div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="'.($value->id).'"
                                    class="custom-control-input select_data" data-index="'.$no.'" onchange="select_single_item()" id="checkbox'.$value->id.'">
                                    <label class="custom-control-label" for="checkbox'.$value->id.'"></label>
                                </div>';
                }elseif(auth()->user()->hasRole('Super Admin')){
                    $row[] = '<div class="custom-control custom-checkbox">
                    <input type="checkbox" value="'.($value->id).'"
                    class="custom-control-input select_data" data-index="'.$no.'" onchange="select_single_item()" id="checkbox'.$value->id.'">
                    <label class="custom-control-label" for="checkbox'.$value->id.'"></label>
                </div>';
                }else{
                    $row[] = '';
                }


                $row[] = $no;
                $row[] = optional($value->po->unit)->hr_unit_short_name;
                $row[] =  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold text-primary"
                data-src="'.url('/pms/purchase/order-list/'.$value->po_id.'/show?amend_id='.$value->id).'">'.optional($value->po)->reference_no.'</a>';
                $row[] = optional($value->po->project)->name;
                $row[] = $value->amend_no;
                $row[] = $value->amend_date ? date('d-M-y', strtotime($value->amend_date)) : '';
                $row[] = $value->gross_price;
                $row[] = optional($value->creator)->name;
                if(auth()->user()->hasRole('Super Admin'))
                {
                    if($value->approval_status == 1)
                    {
                        $row[] = 'Send to Approve';
                    }elseif($value->approval_status == 4){
                        $row[] = 'HOD approved and send to management approve';
                    }elseif($value->approval_status == 3){
                        $row[] = 'Rejected By HOD';
                    }elseif($value->approval_status == 5){
                        $row[] = 'Management Approved';
                    }elseif($value->approval_status == 6){
                        $row[] = 'Rejected By Management';
                    }else{
                        $row[] = 'Pending';
                    }
                }elseif(!auth()->user()->can('PO Amend Management Approve') && !auth()->user()->can('PO Amend HOD Approve'))
                {
                    if($value->approval_status == 1)
                    {
                        $row[] = 'Send to Approve';
                    }elseif($value->approval_status == 4){
                        $row[] = 'Approved';
                    }elseif($value->approval_status == 3){
                        $row[] = 'Rejected By HOD';
                    }elseif($value->approval_status == 5){
                        $row[] = 'Approved';
                    }elseif($value->approval_status == 6){
                        $row[] = 'Rejected By Management';
                    }else{
                        $row[] = 'Pending';
                    }
                }

                // $row[] = $value->hod_approved_by ? optional($value->hod)->name :  '';
                // $row[] = $value->mngmt_approved_by ? optional($value->management)->name :  '';
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
    }

    public function updateStatus(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $total_bill = count($request->ids);
            $updated_bill = 0;
            $amends = PurchaseOrderAmend::whereIn('id',$request->ids)->get();

            foreach ($amends as $amend) {
                $history = $amend->history ? $amend->history : [];
                if(auth()->user()->can('PO Amend Management Approve'))
                {
                    $approval_status = $request->approval_status == 1 ? 5 : 6;
                    $history[] = (Object)[
                        'status' => $approval_status,
                        'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                        'message' => $approval_status == 5 ? 'Approved by Management' : 'Rejected by Management',
                        'remarks' => '',
                        'notified' => '',
                        'date' => date('d-M-Y h:i:s A')
                    ];
                    $updateArray = ['approval_status' => $approval_status,'mngmt_approved_by'=>auth()->user()->id,'mngmt_approved_date'=> date('Y-m-d H:i:s'),'history'=>$history];

                }elseif(!auth()->user()->hasRole('Super Admin') && auth()->user()->can('PO Amend HOD Approve'))
                {
                    if($amend->gross_price > 50000)
                    {
                        $approval_status = $request->approval_status == 1 ? 4 : 3;
                    }else{
                        $approval_status = $request->approval_status == 1 ? 5 : 3;
                    }

                    $users = User::permission('PO Amend Management Approve')->get();
                    if(!$users->isEmpty())
                    {
                        $history[] = (Object)[
                            'status' => $approval_status,
                            'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                            'message' => in_array($approval_status,[4,5]) ? ($amend->gross_price > 50000 ? 'Sent for management approva;' : 'Approved') : 'Rejected by HOD',
                            'remarks' => '',
                            'notified' => $approval_status == 4 ? implode(', ',collect($users)->pluck('name')->all()) : '',
                            'date' => date('d-M-Y h:i:s A')
                        ];
                    }
                    $updateArray = ['approval_status' => $approval_status,'hod_approved_by'=>auth()->user()->id,'hod_approved_date'=> date('Y-m-d H:i:s'),'history'=>$history];
                }

                $updated = PurchaseOrderAmend::find($amend->id)->update($updateArray);
                if($updated)
                {
                    $updated_bill++;
                }
            }
            if($total_bill == $updated_bill)
            {
                $data['status'] = 'success';
                $data['message'] = $request->approval_status == 1 ? 'All Bills Approved' : 'All Bills Rejected';
            }else{
                $data['message'] = 'Failed';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getPoSupplierTerms($poId)
    {
        return DB::table("pms.purchase_orders as po")->select("po.id as po_id", "po.reference_no as po","po.purchase_order_terms as locked_terms", "s.term_condition as original_terms")
            ->leftJoin('pms.quotations as q',  'q.id', 'po.quotation_id')
            ->leftJoin('mr_supplier as s',  's.sup_id', 'q.supplier_id')
            ->where('po.id', $poId)
            ->get();
    }

    public function postPoSupplierTerms(Request $request, $poId)
    {
        try {
            DB::table("pms.purchase_orders as po")->where('po.id', $poId)->update(['purchase_order_terms' => $request->term_condition]);

            return response()->json(['status'=> 'success', 'message' => 'Supplier Terms Locked!'], 200);
        } catch (Exception $ex) {
            return response()->json(['status'=> 'error', 'message' => 'Unable to Lock!'], 400);
        }
        
    }
}
