<?php

namespace App\Http\Controllers\Pms;

use App\User;
use App\Http\Requests;
use App\Models\Hr\Unit;
use App,DB,PDF,DataTables;
use Illuminate\Http\Request;
use App\Models\Hr\Department;
use App\Models\MyProject\Project;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Category;
use App\Models\Merch\Supplier;
use App\Models\PmsModels\Suppliers;
use App\Http\Controllers\Controller;
use App\Models\Inventory\MrCatItem;
use App\Models\PmsModels\Quotations;
use Illuminate\Support\Facades\Auth;
use App\Models\PmsModels\Requisition;
use App\Models\MyProject\FundReference;
use App\Models\PmsModels\QuotationsItems;
use App\Models\PmsModels\RequisitionItem;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\Accounts\Currency;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\RequisitionTracking;
use App\Models\PmsModels\Rfp\RequestProposal;
use App\Models\PmsModels\SupplierPaymentTerm;
use App\Models\PmsModels\Accounts\CurrencyType;
use App\Models\PmsModels\Accounts\ExchangeRate;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderAppend;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Rfp\RequestProposalDetails;
use App\Models\PmsModels\Purchase\PurchaseOrderRequisition;
use App\Models\PmsModels\Rfp\RequestProposalDefineSupplier;

class QuotationController extends Controller
{

    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }
    public function quotationHeaderColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['request_proposal', 'request_proposal', 'text-center','width:15%'],
            ['quotation_date', 'quotation_date', 'text-center'],
            ['reference_no', 'reference_no', 'text-center'],
            ['supplier', 'supplier', 'text-left'],
            ['currency', 'currency', 'text-center'],
            ['total_price', 'total_price', 'text-right'],
            ['discount', 'discount', 'text-right'],
            ['vat', 'vat', 'text-right'],
            ['gross_price', 'gross_price', 'text-right'],
            ['status', 'status', 'text-center'],
            // ['type', 'type', 'text-center'],
            ['actions', 'actions', 'text-center']
        );
    }
    public function index()
    {
        $title='Quotations List';
        try {

            $quotations = Quotations::with([
                'relRequestProposal',
                'relSuppliers',
                'exchangeRate.currency'
            ])
            ->whereNotIn('type', ['direct-purchase'])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return DataTables::of($quotations)
                ->addIndexColumn()
                ->addColumn('request_proposal', function($values){
                    return '<a href="javascript:void(0)" onclick="openRequestProposalModal('.$values->request_proposal_id.')"  class="btn btn-link">'.$values->relRequestProposal->reference_no.'</a>';
                })
                ->filterColumn('request_proposal', function ($query, $keyword) {
                    return $query->whereHas('relRequestProposal', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('request_proposal', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('request_proposals.reference_no')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })
                ->editColumn('quotation_date', function($values){
                    return date('Y-m-d',strtotime($values->quotation_date));
                })
                ->filterColumn('quotation_date', function ($query, $keyword) {
                    $query->where('quotation_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('quotation_date', function ($query, $order) {
                    return $query->orderBy('quotation_date', $order);
                })
                ->editColumn('reference_no', function($values){
                    return '<a href="javascript:void(0)" onclick="openModal('.$values->id.')"  class="btn btn-link">'.$values->reference_no.'</a>';
                })
                ->addColumn('supplier', function($values){
                    return  $values->relSuppliers->sup_name.' ('.$values->relSuppliers->sup_code.')';
                })
                ->filterColumn('supplier', function ($query, $keyword) {
                    return $query->whereHas('relSuppliers', function ($query) use($keyword) {
                        $query->where('sup_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('supplier', function ($query, $order) {
                    return pleaseSortMe($query, $order, Supplier::select('sup_name')
                        ->whereColumn('sup_id', 'quotations.supplier_id')
                        ->take(1)
                    );
                })
                ->addColumn('currency', function($values){
                    return  isset($values->exchangeRate->currency->code)?$values->exchangeRate->currency->code:'';
                })
                ->filterColumn('currency', function ($query, $keyword) {
                    return $query->whereHas('exchangeRate.currency', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('currency', function ($query, $order) {
                    return pleaseSortMe($query, $order, ExchangeRate::select('currencies.code')
                        ->join('currencies', 'currencies.id', '=', 'exchange_rates.currency_id')
                        ->whereColumn('exchange_rates.id', 'quotations.exchange_rate_id')
                        ->take(1)
                    );
                })
                // ->editColumn('total_price', function($values){
                //     return  number_format($values->total_price,2);
                // })
                // ->editColumn('gross_price', function($values){
                //     return  number_format($values->gross_price,2);
                // })
                ->editColumn('status', function($values){
                    $button = '';
                    if($values->is_approved == 'halt')
                    {
                        if($values->tpm_user_id && $values->management_remarks && $values->pm_approved == 1)
                        {
                            $button = "<button class='btn btn-sm btn-danger'  data-toggle='tooltip' data-placement='top' title=''
                            data-original-title='".$values->management_remarks."'>Returned By Management</button>";
                        }elseif($values->tpm_user_id && $values->pm_approved == 1)
                        {
                            $button = "<button class='btn btn-sm btn-danger'  data-toggle='tooltip' data-placement='top'>Returned By Management</button>";
                        }elseif (empty($values->tpm_user_id) && $values->pm_approved == 2) {
                            $button = "<button class='btn btn-sm btn-danger'  data-toggle='tooltip' data-placement='top' title=''
                            data-original-title='".$values->remarks."'>Returned</button>";
                        }
                    }else{
                        $button = ucfirst($values->is_approved);
                    }
                    return  $button;
                })
                ->editColumn('type', function($values){
                    return  ucfirst($values->type);
                })
                ->addColumn('actions', function($values){
                    $actions = '';
                    if(in_array($values->is_approved,["pending","halt"])){
                        $actions .= "<a href='".url('pms/quotation/edit/'.$values->id)."' class='btn btn-xs btn-primary mr-2' title='Edit'><i class='las la-edit'></i></a>";
                    }
                    $actions .='<a href="javascript:void(0)" onclick="openModal('.$values->id.')"  class="btn btn-xs btn-info mr-2" title="View"><i class="las la-eye"></i></a>';

                    // if(in_array($values->is_approved,["pre-processing","pending"])){
                    //     $actions .= '<a onclick="sendToManagement('.$values->id.')" class="btn btn-xs btn-success" title="Send to Management"><i class="fa fa-paper-plane"></i></a>';
                    // }


                 return $actions;
             })
                ->rawColumns(['request_proposal','reference_no', 'actions','status'])
                ->make(true);
            }

            return view('pms.backend.pages.quotation.index', [
                'title' =>$title,
                'headerColumns' => $this->quotationHeaderColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function edit($id)
    {
        $title = "Quotation Edit";
        $quotation = Quotations::with([
            'relSuppliers.SupplierRatings',
            'relSupplierPaymentTerm',
            'relRequestProposal.createdBy',
            'exchangeRate.currency',
            'relQuotationItems.relProduct.productUnit',
            'relQuotationItems.relProduct.category.category',
            'relQuotationItems.relProduct.attributes.attributeOption.attribute',
            'relQuotationItems.relMaterial',
            'relQuotationItems.mconTradingItems'
        ])->where('id',$id)->first();

        if($quotation && in_array($quotation->is_approved,["pre-processing","pending","halt"]))
        {
            $currencies = Currency::get();
            try {
                return view('pms.backend.pages.quotation.edit', compact('quotation', 'title', 'currencies'));
            }catch (\Throwable $th){
                return $this->backWithError($th->getMessage());
            }
        }else{
            return $this->backWithError('Quotation already sent for approval');
        }
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'currency_id' => ['required'],
            'quotation_date' => ['required', 'date'],
            // 'reference_no' => 'required|max:15|unique:pms.quotations',
            "supplier_id"    => "required",
            "supplier_id.*"  => "exists:mr_supplier,sup_id",
            "request_proposal_id"    => "required",
            "request_proposal_id.*"  => "exists:pms.request_proposals,id",
            'sum_of_subtoal' => 'required',
            'discount' => 'nullable',
            'vat' => 'nullable',
            'gross_price' => 'required',
            'type' => 'required|in:online,manual',
        ]);

        $type=$request->type;
        $modal=Quotations::where([
            'supplier_id'=>$request->supplier_id,
            'request_proposal_id'=>$request->request_proposal_id,
            'type'=>$type
        ])->first();

        if(!empty($modal)){
            return $this->backWithError('Already generate a quotation using this supplier!!');
        }

        DB::beginTransaction();
        try {
            $prefix = $request->prefix;

            $refNo =  uniqueCode(16,$prefix,'pms.quotations','id');

            if(Quotations::where('reference_no',$refNo)->exists())
            {
                $ref_no = explode('-',$refNo);
                $refNo = $ref_no[0].'-'.$ref_no[1].'-'.$ref_no[2].'-'.($ref_no+1);
            }

            $quotationFilePath='';
            if ($request->hasFile('quotation_file'))
            {
                $quotationFilePath=$this->fileUpload($request->file('quotation_file'),'upload/quotation/pdf-file');
            }

            $quotation=Quotations::create([
                'supplier_id'=>$request->supplier_id,
                'request_proposal_id'=>$request->request_proposal_id,
                'reference_no'=>$refNo,
                'quotation_date'=>date('Y-m-d',strtotime($request->quotation_date)),
                'exchange_rate_id'=>getExchangeRates($request->currency_id)['rate']->id,
                'total_price'=>$request->sum_of_subtoal,
                'discount'=>$request->discount,
                'vat'=>$request->vat==null?0:$request->vat,
                'tax_percentage'=> $request->tax_percentage == 'on' ? $request->tax : '',
                'tax' => $request->tax_amount,
                'gross_price'=>$request->gross_price,
                'status'=>'active',
                'type'=>$type,
                'quotation_file'=>$quotationFilePath
            ]);

            foreach ($request->product_id as $i=>$product_id){
                $quotationItemsInput[]=[
                    'quotation_id'=>$quotation->id,
                    'product_id'=>$product_id,
                    'unit_price'=>$request->unit_price[$product_id],
                    'qty'=>$request->qty[$product_id],
                    'sub_total_price'=>$request->sub_total_price[$product_id],
                    'discount'=>$request->item_discount_percent[$product_id]==null?0:$request->item_discount_percent[$product_id],
                    'discount_amount'=>$request->item_discount_amount[$product_id],

                    'vat_percentage' => isset($request->form_data[$product_id]['vat_percentage']) && $request->form_data[$product_id]['vat_percentage'] == 'on' ? $request->product_vat[$product_id] : 0,
                    'vat' => $request->sub_total_vat_price[$product_id],

                    // 'vat_percentage'=>$request->product_vat[$product_id],
                    // 'vat'=>$request->sub_total_vat_price[$product_id],
                    'total_price'=>($request->sub_total_price[$product_id]-$request->item_discount_amount[$product_id])+$request->sub_total_vat_price[$product_id],
                    'created_at'=>date('Y-m-d h:i:s'),
                    'product_type' => $request->product_type[$product_id] ?? 1,
                ];
            }
            // dd($quotationItemsInput);

            //Quotation items insert.
            QuotationsItems::insert($quotationItemsInput);

            if (!is_null($request->payment_term_id)) {
                $this->storeSupplierPaymentTerm($quotation->id, $request);
            }

            DB::commit();
            return $this->backWithSuccess('Quotation Generated Successfully');
        }
        catch (Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function update(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $quotation = Quotations::find($request->quotation_id);
            $quotationFilePath=$quotation->quotation_file;
            if ($request->hasFile('quotation_file'))
            {
                $quotationFilePath=$this->fileUpload($request->file('quotation_file'),'upload/quotation/pdf-file');
            }
            $quotation->update([
                "total_price" => $request->sum_of_subtoal,
                "discount" => $request->discount,
                "vat" => $request->vat,
                'tax_percentage'=> $request->tax_percentage == 'on' ? $request->tax : '',
                'tax' => $request->tax_amount,
                "gross_price" => $request->gross_price,
                'updated_by' => auth()->user()->id,
                'quotation_file'=>$quotationFilePath
            ]);
            if(count($request->form_data) > 0)
            {
                foreach ($request->form_data as $key => $value) {
                    QuotationsItems::find($value['id'])->update([
                        'unit_price' => $value['unit_price'],
                        'qty' => $value['qty'],
                        'sub_total_price' => $value['sub_total_price'],
                        'discount' => $value['item_discount_percent'],
                        'discount_amount' => $value['item_discount_amount'],
                        'vat_percentage' => isset($value['vat_percentage']) && $value['vat_percentage'] == 'on' ? $value['product_vat'] : 0,
                        'vat' => $value['sub_total_vat_price'],
                        'total_price' => ($value['sub_total_price'] - ($value['item_discount_amount'] ?? 0)) + ($value['sub_total_vat_price'] ?? 0),
                    ]);
                }
            }
            if($quotation)
            {
                $data['status'] = 'success';
                $data['message'] = "Quotation data updated";
            }else{
                $data['message'] = "Failed to update";
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function estimateHeaderColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['request_proposal', 'request_proposal', 'text-center','width:15%'],
            ['quotation_date', 'quotation_date', 'text-center'],
            ['reference_no', 'reference_no', 'text-center'],
            ['supplier', 'supplier', 'text-left'],
            ['currency', 'currency', 'text-center'],
            // ['total_price', 'total_price', 'text-right'],
            // ['discount', 'discount', 'text-right'],
            // ['vat', 'vat', 'text-right'],
            // ['gross_price', 'gross_price', 'text-right'],
            // ['status', 'status', 'text-center'],
            // ['type', 'type', 'text-center'],
            ['actions', 'actions', 'text-center']
        );
    }

    public function estimate()
    {
        $title='Estimate List';
        try {

            $quotations = Quotations::with([
                'relRequestProposal',
                'relSuppliers',
                'exchangeRate.currency'
            ])
            ->where('type','direct-purchase')
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return DataTables::of($quotations)
                ->addIndexColumn()
                ->addColumn('request_proposal', function($values){
                   return '<a href="javascript:void(0)" onclick="openRequestProposalModal('.$values->request_proposal_id.')"  class="btn btn-link">'.$values->relRequestProposal->reference_no.'</a>';
               })
                ->filterColumn('request_proposal', function ($query, $keyword) {
                    return $query->whereHas('relRequestProposal', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('request_proposal', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('request_proposals.reference_no')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })
                ->editColumn('quotation_date', function($values){
                    return date('Y-m-d', strtotime($values->quotation_date));
                })
                ->filterColumn('quotation_date', function ($query, $keyword) {
                    $query->where('quotation_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('quotation_date', function ($query, $order) {
                    return $query->orderBy('quotation_date', $order);
                })
                ->editColumn('reference_no', function($values){
                    return '<a href="javascript:void(0)" onclick="openModal('.$values->id.')"  class="btn btn-link">'.$values->reference_no.'</a>';
                })
                ->addColumn('supplier', function($values){
                    return  $values->relSuppliers->sup_name.' ('.$values->relSuppliers->sup_code.')';
                })
                ->filterColumn('supplier', function ($query, $keyword) {
                    return $query->whereHas('relSuppliers', function ($query) use($keyword) {
                        $query->where('sup_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('supplier', function ($query, $order) {
                    return pleaseSortMe($query, $order, Supplier::select('sup_name')
                        ->whereColumn('sup_id', 'quotations.supplier_id')
                        ->take(1)
                    );
                })
                ->addColumn('currency', function($values){
                    return  isset($values->exchangeRate->currency->code)?$values->exchangeRate->currency->code:'';
                })
                ->filterColumn('currency', function ($query, $keyword) {
                    return $query->whereHas('exchangeRate.currency', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('currency', function ($query, $order) {
                    return pleaseSortMe($query, $order, ExchangeRate::select('currencies.code')
                        ->join('currencies', 'currencies.id', '=', 'exchange_rates.currency_id')
                        ->whereColumn('exchange_rates.id', 'quotations.exchange_rate_id')
                        ->take(1)
                    );
                })
                // ->editColumn('total_price', function($values){
                //     return  number_format($values->total_price,2);
                // })
                // ->editColumn('gross_price', function($values){
                //     return  number_format($values->gross_price,2);
                // })
                ->editColumn('status', function($values){
                    return  ucfirst($values->status);
                })
                ->editColumn('type', function($values){
                    return  ucfirst($values->type);
                })
                ->addColumn('actions', function($values){
                    $actions = '';
                    $actions .='<a href="javascript:void(0)" onclick="openModal('.$values->id.')"  class="btn btn-xs btn-info"><i class="las la-eye"></i></a>';

                    if($values->is_approved == "pre-processing"){

                     $actions .= '<a onclick="sendToManagement('.$values->id.')" class="btn btn-xs btn-success"><i class="las la-check"></i>&nbsp;Send to Management</a>';
                 }
                 return $actions;
             })
                ->rawColumns(['request_proposal','reference_no', 'actions'])
                ->make(true);
            }

            return view('pms.backend.pages.quotation.estimate_index', [
                'title' =>$title,
                'headerColumns' => $this->estimateHeaderColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function sendToManagement($quotation_id)
    {
        if(auth()->user()->hasRole('Purchase-Department')){
            $quotation = Quotations::findOrFail($quotation_id);
            $quotation->is_approved = 'processing';
            $quotation->save();

            $message= '<span class="notification-links" data-src="'.route('pms.quotation.quotations.cs.proposal.details',$quotation->request_proposal_id).'" data-ttile="Request Proposal Details">Reference No:'.$quotation->relRequestProposal->reference_no.'.Watting for Management approval.</span>';
            CreateOrUpdateNotification('',getManagerInfo('Management'), $message,'unread','send-to-manager','');

            return $this->redirectBackWithSuccess('Successfully send to Management.','pms.estimate.index');
        }

        return $this->backWithError("Sorry! You don't have the access to to this.");
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function analysisIndexHeaderColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['request_proposal', 'request_proposal', 'text-center'],
            ['requisitions', 'requisitions', 'text-center'],
            // ['products', 'products', 'text-center'],
            ['suppliers', 'suppliers', 'text-left'],
            ['status', 'suppliers', 'text-center'],
            ['options', 'options', 'text-center'],
        );
    }

    public function analysisIndex(){
        try {
            $quotations = Quotations::with([
                'relRequestProposal.requestProposalDetails.product.attributes.attributeOption.attribute',
                'relRequestProposal.requestProposalRequisition.relRequisition',
                'relSelfQuotationSupplierByProposalId.relSuppliers'
            ])
            ->where('status','active')
            ->whereDoesntHave('relSelfQuotationSupplierByProposalId', function($query){
                return $query->whereIn('is_approved', ['approved']);
            })
            ->when(auth()->user()->hasRole('Purchase-Department'), function($query){
                return $query->whereIn('is_approved', ['pending', 'pre-processing', 'processing','halt']);
            })
            ->when(auth()->user()->hasRole('Purchase-Employee'), function($query){
                return $query->whereIn('is_approved', ['pending', 'pre-processing', 'processing','halt']);
            })
            ->groupBy('request_proposal_id')
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });
            if (request()->ajax()) {
                return DataTables::of($quotations)
                ->addIndexColumn()
                ->addColumn('request_proposal', function($quotation){
                    return '<a href="javascript:void(0)" onclick="openModal('.$quotation->relRequestProposal->id.')"  class="btn btn-link">'.$quotation->relRequestProposal->reference_no.'</a>';
                })
                ->filterColumn('request_proposal', function ($query, $keyword) {
                    return $query->whereHas('relRequestProposal', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('request_proposal', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('request_proposals.reference_no')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })

                ->addColumn('requisitions', function($quotation){
                    $requisitions = '';

                    if($quotation->relRequestProposal->requestProposalRequisition->count() > 0){
                        foreach($quotation->relRequestProposal->requestProposalRequisition as $key => $requisition){
                            $requisitions .= ($key > 0 ? ', ' : '').'<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$requisition->relRequisition->id).'" class="text-primary requisition m-1 rounded showRequistionDetails" onclick="requistionDetails($(this))">'. $requisition->relRequisition->reference_no .'</a>';
                        }
                    }

                    return $requisitions;
                })
                ->filterColumn('requisitions', function ($query, $keyword) {
                    $query->whereHas('relRequestProposal.requestProposalRequisition.relRequisition', function($query) use($keyword){
                        return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('requisitions', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('requisitions.reference_no')
                        ->join('requisitions', 'requisitions.id', '=', 'request_proposal_requisitions.requisition_id')
                        ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })

                // ->addColumn('products', function($quotation){
                //     $products = '';
                //     $sl = 0;
                //     if($quotation->relRequestProposal->requestProposalDetails->count() > 0){
                //         foreach($quotation->relRequestProposal->requestProposalDetails as $key => $product){
                //             if(isset($product->product->id)){
                //                 $sl++;
                //                 $products .= ($sl > 1 ? ', ' : '').$product->product->name.' '.getProductAttributesFaster($product->product);
                //             }
                //         }
                //     }

                //     return $products;
                // })
                // ->filterColumn('products', function ($query, $keyword) {
                //     return $query->where(function($query) use($keyword){
                //         return $query->where(function($query) use($keyword){
                //             return  $query->whereHas('relRequestProposal.requestProposalDetails.product', function($query) use($keyword){
                //                 return $query->where('name', 'LIKE', '%'.$keyword.'%');
                //             });
                //         })
                //          ->orWhere(function($query) use($keyword){
                //             return $query->whereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption', function ($query) use($keyword) {
                //                 $query->where('name', 'LIKE', '%'.$keyword.'%');
                //             })
                //             ->orWhereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption.attribute', function ($query) use($keyword) {
                //                 $query->where('name', 'LIKE', '%'.$keyword.'%');
                //             });
                //          });
                //     });

                // })
                // ->orderColumn('products', function ($query, $order) {
                //     return pleaseSortMe($query, $order, RequestProposal::select('products.name')
                //         ->join('products', 'products.id', '=', 'request_proposal_details.product_id')
                //         ->join('request_proposal_details', 'request_proposal_details.request_proposal_id', '=', 'request_proposals.id')
                //         ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                //         ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                //         ->take(1)
                //     );
                // })

                ->addColumn('status', function($quotation){
                    $status = '';
                    $quotaions = collect($quotation->relSelfQuotationSupplierByProposalId)->where('is_approved','halt');
                    if($quotaions->count() > 0)
                    {
                        $management_remarks = $quotaions->whereNotNull('management_remarks')->count() > 0 ? $quotaions->whereNotNull('management_remarks')->first()->management_remarks : '';
                        $manager_remarks = $quotaions->whereNotNull('remarks')->count() > 0 ? $quotaions->whereNotNull('remarks')->first()->remarks : '';
                        $status = "<button type='button' class='btn btn-xs btn-danger' data-toggle='tooltip' data-placement='top' title=''
                        data-original-title='".($management_remarks ?? $manager_remarks)."'>".($quotaions->whereNotNull('tpm_user_id')->count() > 0 ? 'Returned By Management' : 'Returned')."</button>";
                    }elseif(collect($quotation->relSelfQuotationSupplierByProposalId)->where('is_approved','processing')->count() > 0){
                        $status = "<button type='button' class='btn btn-xs btn-primary'>Sent For Approval</button>";
                    }elseif (collect($quotation->relSelfQuotationSupplierByProposalId)->where('is_approved','approved')->count() > 0) {
                        $status = "<button type='button' class='btn btn-xs btn-success'>Approved</button>";
                    }else{
                        $status = "<button type='button' class='btn btn-xs btn-warning'>Draft</button>";
                    }
                    return $status;
                })
                ->addColumn('suppliers', function($quotation){
                    $suppliers = '';
                    foreach(collect($quotation->relSelfQuotationSupplierByProposalId) as $key => $supplier){
                        if(isset($supplier->relSuppliers->sup_id)){
                            $suppliers .= '<table class="table table-sm table-bordered">
                            <tbody>
                            <tr>
                            <td><b>Quotation No: </b>'.$supplier->reference_no.'</td>
                            </tr>
                            <tr>
                            <td><b>Supplier: </b>'.$supplier->relSuppliers->sup_name.'</td>
                            </tr>
                            </tbody>
                            </table>';
                        }
                    }
                    return $suppliers;
                })
                ->filterColumn('suppliers', function ($query, $keyword) {
                    return $query->whereHas('relSelfQuotationSupplierByProposalId', function ($query) use($keyword){
                        return $query->whereIn('is_approved', (auth()->user()->hasRole('Purchase-Department') ? ['pending', 'pre-processing'] : ['pending', 'pre-processing']));
                    })
                    ->whereHas('relSelfQuotationSupplierByProposalId.relSuppliers', function ($query) use($keyword){
                        return $query->where(function($query) use($keyword){
                            return $query->where('sup_name', 'LIKE', '%'.$keyword.'%');
                        });
                    });
                })
                ->orderColumn('suppliers', function ($query, $order) {
                    return pleaseSortMe($query, $order, Supplier::select('sup_name')
                        ->whereColumn('sup_id', 'quotations.supplier_id')
                        ->take(1)
                    );
                })
                ->addColumn('options', function($quotation){
                    $options = '';
                    if(collect($quotation->relSelfQuotationSupplierByProposalId)->whereIn('is_approved', (auth()->user()->hasRole('Purchase-Department') ? ['processing', 'approved'] : ['processing', 'approved']))->count() == 0){
                        $options .= '<a href="'.route('pms.quotation.quotations.cs.compare.list', $quotation->request_proposal_id).'"  title="Compare Process Analysis"  class="btn btn-success btn-xs"><i class="las la-list"></i></a>';
                    }

                    $options .= '<a target="_blank" href="'.route('pms.quotation.cs.history',$quotation->request_proposal_id).'" class="btn btn-warning btn-xs ml-1" title="CS History"><i class="las la-history"></i></a>';

                    return $options;
                })
                ->rawColumns(['request_proposal', 'requisitions', 'suppliers', 'options','status'])
                ->toJson();
            }

            return view('pms.backend.pages.quotation.analysis-index', [
                'title' => 'Quotations Analysis',
                'headerColumns' => $this->analysisIndexHeaderColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function quotationItems($quotation_id){
        $title = "Quotation wise items";
        $quotations = Quotations::with([
            'relSuppliers.SupplierRatings',
            'relSupplierPaymentTerm',
            'relRequestProposal.createdBy',
            'exchangeRate.currency',
            'relQuotationItems.relProduct.productUnit',
            'relQuotationItems.relProduct.category.category',
            'relQuotationItems.relProduct.attributes.attributeOption.attribute',
            'relQuotationItems.relMaterial',
            'relQuotationItems.mconTradingItems',
        ])->where('id',$quotation_id)->where('status','active')->first();
        $systemCurrency = systemCurrency();
        $exchangeRate = exchangeRate($quotations->exchangeRate, $systemCurrency->id);
        $same = ($quotations->exchangeRate->currency_id == $systemCurrency->id ? true : false);
        $approved = request()->has('approved');
        try {
            return view('pms.backend.pages.quotation.item-show', compact('quotations', 'title', 'systemCurrency', 'exchangeRate', 'same', 'approved'));
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

     /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
     public function quotationGenerate($proposal_id){
        $title = 'Quotation Generate';

        $requestProposal = RequestProposal::where('id',$proposal_id)
        ->with([
            'requestProposalRequisition.relRequisition.Unit',
            'defineToSupplier.supplier.suppleierCurrencies',
            'createdBy',
            'requestProposalDetails.product.category.category',
            'requestProposalDetails.product.productUnit',
            'requestProposalDetails.product.attributes.attributeOption.attribute',
            'requestProposalDetails.material',
            'requestProposalDetails.mcontradingitems',
        ])
        ->first();
        $replacements = [
            'MBM-2' => 'MBM2',
            'CEW-1' => 'CEW1',
            'FCL-1' => 'FCL1',
            'FCL-2' => 'FCL2',
            'CEW-2' => 'CEW2'
        ];
        $clue = 'GRP';
        $units = \App\Models\Hr\Unit::whereIn('hr_unit_id', $requestProposal->requestProposalRequisition->pluck('relRequisition.hr_unit_id'))->get();
        if($units->count() == 1){
            $clue = $units[0]->hr_unit_short_name;
        }

        $prefix = 'QG-'.date('y', strtotime(date('Y-m-d'))).'-'.(str_replace(array_keys($replacements), array_values($replacements), $clue)).'-';
        // $refNo = uniqueCode(15,$prefix,'pms.quotations','id');
        try {

            $supplierPaymentTerms = supplierPaymentTerm();
            $quotationSupplier = Quotations::where('request_proposal_id', $proposal_id)->select('supplier_id')->get();

            $quotationSupplierArray = array();
            foreach($quotationSupplier as $values){
                array_push($quotationSupplierArray,$values->supplier_id);
            }

            if($requestProposal->defineToSupplier->whereNotIn('supplier_id', $quotationSupplierArray)->count() <= 0){
                return redirect('pms/rfp/request-proposal');
            }

            $currencyTypes = CurrencyType::whereHas('currencies.suppliers', function($query) use($requestProposal, $quotationSupplierArray){
                return $query->whereIn('supplier_id', $requestProposal->defineToSupplier->whereNotIn('supplier_id', $quotationSupplierArray)->pluck('supplier_id')->toArray());
            })->get();

            return view('pms.backend.pages.quotation.create', compact('title','requestProposal','prefix','supplierPaymentTerms','quotationSupplierArray', 'currencyTypes'));

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function storeSupplierPaymentTerm($quotationId,$request){
     SupplierPaymentTerm::create(
        [
            'quotation_id'=>$quotationId,
            'supplier_id'=>$request->supplier_id,
            'payment_term_id'=>$request->payment_term_id,
            'payment_percent'=>$request->payment_percent??0,
            'remarks'=>$request->remarks,
        ]
    );
 }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function compareGridView($request_proposal_id)
    {
        try {

            $title='Quotations Compare Analysis';
            $quotations=Quotations::where('status','active')
            ->where('is_approved','pending')
            ->where('request_proposal_id',$request_proposal_id)
            ->orderby('gross_price','asc')
            ->get();

            return view('pms.backend.pages.quotation._compare2', compact('title','quotations'));

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function compareListView($request_proposal_id)
    {
        try {
            $title = 'Quotations Compare Analysis';
            $quotations = Quotations::where('status','active')
            ->with([
                'exchangeRate.currency',
                'relRequestProposal.createdBy',
                'relRequestProposal.requestProposalRequisition.relRequisition',
                'relSuppliers.relPaymentTerms',
                'relSuppliers.SupplierRatings',
                'exchangeRate.currency',
                'relQuotationItems.relProduct.productUnit',
                'relQuotationItems.relProduct.category.category',
                'relQuotationItems.relProduct.attributes.attributeOption.attribute',
                'relQuotationItems.relMaterial',
                'relQuotationItems.mconTradingItems',
            ])
            ->whereIn('is_approved', (auth()->user()->hasRole('Purchase-Department') ? ['pending', 'pre-processing','halt'] : ['pending', 'pre-processing','halt']))
            ->where('request_proposal_id',$request_proposal_id)
            ->orderby('gross_price','asc')
            ->get();

            $project_id = isset(collect($quotations)->first()->relRequestProposal->requestProposalRequisition[0]) ?
            collect($quotations)->first()->relRequestProposal->requestProposalRequisition[0]->relRequisition->project_id : 0;

            $systemCurrency = systemCurrency();
            if (isset($quotations[0])) {
                return view('pms.backend.pages.quotation._compare', compact('title','quotations', 'systemCurrency','project_id'));
            }
            return back();
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function compareStore(Request $request){

        if(isset($request->quotation_id[0])){
            foreach($request->quotation_id as $key => $quotation_id){
                if(empty($request->supplier_payment_terms_id[$quotation_id])){
                    return response()->json([
                        'success' => false,
                        'message' => "Please choose Supplier Payment Term for the selected quotations",
                    ]);
                }

                if(empty($request->delivery_date[$quotation_id])){
                    return response()->json([
                        'success' => false,
                        'message' => "Please enter Delivery date for the selected quotations",
                    ]);
                }
            }
        }else{
            return response()->json([
                'success' => false,
                'message' => "Please choose at leat one quotation to send to the Management.",
            ]);
        }

        DB::beginTransaction();
        try {
            $project_manager_id = '';
            if(!empty($request->project_id) && $request->project_id > 0)
            {
                $project = Project::find($request->project_id);
                $project_manager_id = $project ? $project->assign_to : '';
            }

            foreach ($request->quotation_id as $key=>$quotation_id){
                $modal=Quotations::where([
                    'id' => $quotation_id,
                    'request_proposal_id' => $request->request_proposal_id
                ])
                ->whereIn('is_approved', (auth()->user()->hasRole('Purchase-Department') ? ['pending', 'pre-processing','halt'] : ['pending', 'pre-processing','halt']))
                ->first();

                if(isset($modal)){
                    // $modal->is_approved = (auth()->user()->hasRole('Purchase-Employee') ? 'pre-processing' : 'processing' );

                    //Niamat :: start 
                    $payment_terms = [];
                    $cq = SupplierPaymentTerm::with(['relPaymentTerm'])->where('id', $request->supplier_payment_terms_id[$quotation_id])->orWhere('parent_id', $request->supplier_payment_terms_id[$quotation_id])->get();
                    foreach($cq as $ftc){
                        $payment_terms[] = [
                            'term' => $ftc->relPaymentTerm->term,
                            'parcent' => $ftc->payment_percent,
                            'duration' => $ftc->day_duration,                            
                            'supplier_payment_term_id' => $ftc->id,
                            'type' => $ftc->type,
                            'cheque_type' => $ftc->type == 'paid' ? 'Account Payee-cheque' : 'Cash Cheque',
                            'notes' => makePaymentTermsString($ftc->id)
                        ];
                    }
                    // return $payment_terms;

                    $modal->is_approved = 'processing';
                    $modal->note = $request->note[$quotation_id];
                    $modal->delivery_date = $request->delivery_date[$quotation_id];
                    $modal->supplier_payment_terms_id=$request->supplier_payment_terms_id[$quotation_id];
                    $modal->pm_user_id = $project_manager_id;
                    $modal->pm_approved = $project_manager_id ? 0 : 1;
                    $modal->remarks = '';
                    $modal->management_remarks = '';
                    $modal->payment_terms = json_encode($payment_terms);
                    $modal->save();
                }
            }
            if($project_manager_id)
            {
                $message = '<span class="notification-links" data-src="'.url('pms/quotation/cs-compare-view-notification/'.$request->request_proposal_id).'" data-title="Quotation CS">Reference No:'.$modal->reference_no.'. Watting for Project Manager Approval.</span>';
                CreateOrUpdateNotification('',$project_manager_id, $message,'unread','send-to-manager','');
            }else{
                //Notification
                if(auth()->user()->hasRole('Purchase-Employee')){
                    $message = '<span class="notification-links" data-src="'.url('pms/quotation/cs-compare-view-notification/'.$request->request_proposal_id).'" data-title="Quotation CS">Reference No:'.$modal->reference_no.'. Watting for Purchase Approval.</span>';
                    CreateOrUpdateNotification('',getManagerInfo('Purchase-Department'), $message,'unread','send-to-purchase-department','');
                }else{
                    $message = '<span class="notification-links" data-src="'.url('pms/quotation/cs-compare-view-notification/'.$request->request_proposal_id).'" data-title="Quotation CS">Reference No:'.$modal->reference_no.'. Watting for Management Approval.</span>';
                    CreateOrUpdateNotification('',getManagerInfo('Management'), $message,'unread','send-to-manager','');
                }
            }
            DB::commit();
            session()->flash('alert-type','success');
            session()->flash('message','Successfully Send for approval');
            return response()->json([
                'success' => true,
                'url' => route('pms.quotation.quotations.cs.analysis'),
            ]);

        }catch (Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ]);
        }
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function approvalHeaderColumns($value='')
    {
        if(auth()->user()->hasRole('Top Management') || auth()->user()->hasRole('Super Admin'))
        {
            return array(
                ['SL', 'SL'],
                ['request_proposal', 'request_proposal', 'text-center'],
                ['requisitions', 'requisitions', 'text-center'],
                ['project', 'project', 'text-center'],
                ['supplier', 'supplier', 'text-left'],
                ['approved_by', 'approved_by', 'text-center'],
                ['status', 'status', 'text-center'],
                ['actions', 'actions', 'text-center action']
            );
        }else{
            return array(
                ['SL', 'SL'],
                ['request_proposal', 'request_proposal', 'text-center'],
                ['requisitions', 'requisitions', 'text-center'],
                ['project', 'project', 'text-center'],
                ['supplier', 'supplier', 'text-left'],
                ['sent_by', 'sent_by', 'text-center'],
                ['status', 'status', 'text-center'],
                ['actions', 'actions', 'text-center action']
            );
        }
    }

    public function approvalList()
    {
        $title = 'Quotations Request For Approved';

        try {
            $quotations = Quotations::with([
                // 'relQuotationItems',
                'relRequestProposal.relQuotations',
                'relRequestProposal.requestProposalRequisition.relRequisition.project',
                'relSuppliers',
                'exchangeRate.currency',
                'relSelfQuotationSupplierByProposalId.relSuppliers','project_manager','creator'
            ])
            ->where([
                'status' => 'active',
                'is_po_generate' => 'no',
            ]);
            if (auth()->user()->hasRole('PM')) {
                $quotations->where([
                    ['pm_user_id', auth()->user()->id],
                    ['pm_approved', 0]
                ])
                ->whereDoesntHave('relRequestProposal.relQuotations', function($query) {
                    return $query->where('pm_approved', 1);
                })
                ->whereNotIn('type', ['direct-purchase'])
                ->when(!datatableOrdering(), function($query){
                    return $query->orderBy('id', 'desc');
                })
                ->groupBy('request_proposal_id');
                // ->havingRaw('SUM(pm_approved) = 0');

                // dd($quotations->get());
            }elseif(auth()->user()->hasRole('Top Management') || auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Department-Head'))
            {
                $quotations->where([['is_approved', 'processing'],['pm_approved',1]])
                ->whereDoesntHave('relRequestProposal.relQuotations', function($query){
                    return $query->where('is_approved', 'approved');
                })
                ->whereNotIn('type', ['direct-purchase'])
                ->when(!datatableOrdering(), function($query){
                    return $query->orderby('id', 'desc');
                })
                ->groupBy('request_proposal_id');
            }


            $approvalRange = Auth::user()->relApprovalRange;

            if (request()->ajax()) {
                if(auth()->user()->hasRole('Top Management') || auth()->user()->hasRole('Super Admin'))
                {
                    return DataTables::of($quotations)
                    ->addIndexColumn()
                    ->addColumn('project', function($values){
                        return isset($values->relRequestProposal->requestProposalRequisition[0]->relRequisition->project) ? $values->relRequestProposal->requestProposalRequisition[0]->relRequisition->project->name : "";
                    })
                    ->filterColumn('project', function ($query, $keyword) {
                        return $query->whereHas('relRequestProposal.requestProposalRequisition.relRequisition.project', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('approved_by', function($values){
                        return optional($values->project_manager)->name;
                    })
                    ->filterColumn('approved_by', function ($query, $keyword) {
                        return $query->whereHas('project_manager', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('request_proposal', function($values){
                        return '<a href="javascript:void(0)" class="btn btn-link" onclick="requestProposalDetails('.$values->relRequestProposal->id.')">'.(isset($values->relRequestProposal->reference_no)?$values->relRequestProposal->reference_no:'').'</a>';
                    })
                    ->filterColumn('request_proposal', function ($query, $keyword) {
                        return $query->whereHas('relRequestProposal', function ($query) use($keyword) {
                            $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('request_proposal', function ($query, $order) {
                        return pleaseSortMe($query, $order, RequestProposal::select('request_proposals.reference_no')
                            ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                            ->take(1)
                        );
                    })

                    ->addColumn('requisitions', function($quotation){
                        $requisitions = '';

                        if($quotation->relRequestProposal->requestProposalRequisition->count() > 0){
                            foreach($quotation->relRequestProposal->requestProposalRequisition as $key => $requisition){
                                $requisitions .= ($key > 0 ? ', ' : '').'<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$requisition->relRequisition->id).'" class="text-primary requisition m-1 rounded showRequistionDetails" onclick="requistionDetails($(this))">'. $requisition->relRequisition->reference_no .'</a>';
                            }
                        }

                        return $requisitions;
                    })
                    ->filterColumn('requisitions', function ($query, $keyword) {
                        $query->whereHas('relRequestProposal.requestProposalRequisition.relRequisition', function($query) use($keyword){
                            return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('requisitions', function ($query, $order) {
                        return pleaseSortMe($query, $order, RequestProposal::select('requisitions.reference_no')
                            ->join('requisitions', 'requisitions.id', '=', 'request_proposal_requisitions.requisition_id')
                            ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                            ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                            ->take(1)
                        );
                    })

                    // ->addColumn('products', function($quotation){
                    //     $products = '';
                    //     $sl = 0;
                    //     if($quotation->relRequestProposal->requestProposalDetails->count() > 0){
                    //         foreach($quotation->relRequestProposal->requestProposalDetails as $key => $product){
                    //             if(isset($product->product->name)){
                    //                 $sl++;
                    //                 $products .= ($sl > 1 ? ', ' : '').$product->product->name.' '.getProductAttributesFaster($product->product);
                    //             }
                    //         }
                    //     }

                    //     return $products;
                    // })
                    // ->filterColumn('products', function ($query, $keyword) {
                    //     return $query->where(function($query) use($keyword){
                    //         return $query->where(function($query) use($keyword){
                    //             return  $query->whereHas('relRequestProposal.requestProposalDetails.product', function($query) use($keyword){
                    //                 return $query->where('name', 'LIKE', '%'.$keyword.'%');
                    //             });
                    //         })
                    //          ->orWhere(function($query) use($keyword){
                    //             return $query->whereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption', function ($query) use($keyword) {
                    //                 $query->where('name', 'LIKE', '%'.$keyword.'%');
                    //             })
                    //             ->orWhereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption.attribute', function ($query) use($keyword) {
                    //                 $query->where('name', 'LIKE', '%'.$keyword.'%');
                    //             });
                    //          });
                    //     });

                    // })
                    // ->orderColumn('products', function ($query, $order) {
                    //     return pleaseSortMe($query, $order, RequestProposal::select('products.name')
                    //         ->join('products', 'products.id', '=', 'request_proposal_details.product_id')
                    //         ->join('request_proposal_details', 'request_proposal_details.request_proposal_id', '=', 'request_proposals.id')
                    //         ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                    //         ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                    //         ->take(1)
                    //     );
                    // })


                    ->addColumn('supplier', function($values){
                        $data = '';
                        if ($values->relSelfQuotationSupplierByProposalId) {
                            foreach ($values->relSelfQuotationSupplierByProposalId->whereNotIn('is_approved',['pending','approved','halt']) as $supplier) {
                                if(isset($supplier->relSuppliers->sup_name)){
                                    $data .= '<button class="btn btn-sm btn-xs m-1 '.($supplier->is_approved=='halt'?' btn-warning':'btn-success').'">'.$supplier->relSuppliers->sup_name.'</button>';
                                }
                            }
                        }

                        return $data;
                    })
                    ->filterColumn('supplier', function ($query, $keyword) {
                        return $query->whereHas('relSuppliers', function ($query) use($keyword) {
                            $query->where('sup_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('supplier', function ($query, $order) {
                        return pleaseSortMe($query, $order, Supplier::select('sup_name')
                            ->whereColumn('sup_id', 'quotations.supplier_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('status', function($values){
                        $status = '';
                        $approvedCount = Quotations::where('request_proposal_id', $values->request_proposal_id)->where('is_approved','approved')->count();
                        if($approvedCount > 0) {
                            $status.='<a class="btn btn-xs btn-success">Approved ('.$approvedCount.' Supplier)</a>';
                        }else{
                            $status.='<a class="btn btn-xs btn-warning">Waiting for Approval</a>';
                        }

                        return $status;
                    })
                    ->addColumn('actions', function($values) use($approvalRange){
                        $actions = '';
                        $count = 0;
                        if(isset($approvalRange[0])){
                            foreach ($approvalRange as $range){
                                if ($range->min_amount <= $values->relQuotationItems->sum('total_price') && $range->max_amount >= $values->relQuotationItems->sum('total_price')){
                                    $count++;
                                }
                            }

                            if($count >= 0){
                                if ($values->relSelfQuotationSupplierByProposalId->whereIn('is_approved', ['approved','halt'])->count() == 0) {
                                    $actions.='<a href="'.route('pms.quotation.quotations.cs.compare.view',['id'=>$values->request_proposal_id,'slug'=>'list']).'?type=rfp"  title="Compare Process Analysis"  class="btn btn-success btn-xs"><i class="las la-list"></i></a>';
                                }
                            }else{
                                $actions.='<a title="Out of Approval Range"  class="btn btn-danger btn-xs"><i class="las la-ban"></i></a>';
                            }
                        }else{
                            if ($values->relSelfQuotationSupplierByProposalId->whereIn('is_approved', ['approved','halt'])->count() == 0) {
                                $actions.='<a href="'.route('pms.quotation.quotations.cs.compare.view',['id'=>$values->request_proposal_id,'slug'=>'list']).'?type=rfp"  title="Compare Process Analysis"  class="btn btn-success btn-xs"><i class="las la-list"></i></a>';
                            }
                        }

                        $actions.='<a target="_blank" href="'.route('pms.quotation.cs.history',$values->request_proposal_id).'" class="btn btn-warning btn-xs ml-1" title="CS History"><i class="las la-history"></i></a>';

                        return $actions;
                    })
                    ->rawColumns(['request_proposal', 'requisitions', 'supplier', 'status', 'actions'])
                    ->make(true);
                }else{
                    return DataTables::of($quotations)
                    ->addIndexColumn()
                    ->addColumn('request_proposal', function($values){
                        return '<a href="javascript:void(0)" class="btn btn-link" onclick="requestProposalDetails('.$values->relRequestProposal->id.')">'.(isset($values->relRequestProposal->reference_no)?$values->relRequestProposal->reference_no:'').'</a>';
                    })
                    ->filterColumn('request_proposal', function ($query, $keyword) {
                        return $query->whereHas('relRequestProposal', function ($query) use($keyword) {
                            $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('project', function($values){
                        return isset($values->relRequestProposal->requestProposalRequisition[0]->relRequisition->project) ? $values->relRequestProposal->requestProposalRequisition[0]->relRequisition->project->name : "";
                    })
                    ->filterColumn('project', function ($query, $keyword) {
                        return $query->whereHas('relRequestProposal.requestProposalRequisition.relRequisition.project', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('sent_by', function($values){
                        return optional($values->creator)->name;
                    })
                    ->filterColumn('sent_by', function ($query, $keyword) {
                        return $query->whereHas('creator', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('request_proposal', function ($query, $order) {
                        return pleaseSortMe($query, $order, RequestProposal::select('request_proposals.reference_no')
                            ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                            ->take(1)
                        );
                    })

                    ->addColumn('requisitions', function($quotation){
                        $requisitions = '';

                        if($quotation->relRequestProposal->requestProposalRequisition->count() > 0){
                            foreach($quotation->relRequestProposal->requestProposalRequisition as $key => $requisition){
                                $requisitions .= ($key > 0 ? ', ' : '').'<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$requisition->relRequisition->id).'" class="text-primary requisition m-1 rounded showRequistionDetails" onclick="requistionDetails($(this))">'. $requisition->relRequisition->reference_no .'</a>';
                            }
                        }

                        return $requisitions;
                    })
                    ->filterColumn('requisitions', function ($query, $keyword) {
                        $query->whereHas('relRequestProposal.requestProposalRequisition.relRequisition', function($query) use($keyword){
                            return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('requisitions', function ($query, $order) {
                        return pleaseSortMe($query, $order, RequestProposal::select('requisitions.reference_no')
                            ->join('requisitions', 'requisitions.id', '=', 'request_proposal_requisitions.requisition_id')
                            ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                            ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                            ->take(1)
                        );
                    })

                    // ->addColumn('products', function($quotation){
                    //     $products = '';
                    //     $sl = 0;
                    //     if($quotation->relRequestProposal->requestProposalDetails->count() > 0){
                    //         foreach($quotation->relRequestProposal->requestProposalDetails as $key => $product){
                    //             if(isset($product->product->name)){
                    //                 $sl++;
                    //                 $products .= ($sl > 1 ? ', ' : '').$product->product->name.' '.getProductAttributesFaster($product->product);
                    //             }
                    //         }
                    //     }

                    //     return $products;
                    // })
                    // ->filterColumn('products', function ($query, $keyword) {
                    //     return $query->where(function($query) use($keyword){
                    //         return $query->where(function($query) use($keyword){
                    //             return  $query->whereHas('relRequestProposal.requestProposalDetails.product', function($query) use($keyword){
                    //                 return $query->where('name', 'LIKE', '%'.$keyword.'%');
                    //             });
                    //         })
                    //          ->orWhere(function($query) use($keyword){
                    //             return $query->whereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption', function ($query) use($keyword) {
                    //                 $query->where('name', 'LIKE', '%'.$keyword.'%');
                    //             })
                    //             ->orWhereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption.attribute', function ($query) use($keyword) {
                    //                 $query->where('name', 'LIKE', '%'.$keyword.'%');
                    //             });
                    //          });
                    //     });

                    // })
                    // ->orderColumn('products', function ($query, $order) {
                    //     return pleaseSortMe($query, $order, RequestProposal::select('products.name')
                    //         ->join('products', 'products.id', '=', 'request_proposal_details.product_id')
                    //         ->join('request_proposal_details', 'request_proposal_details.request_proposal_id', '=', 'request_proposals.id')
                    //         ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                    //         ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                    //         ->take(1)
                    //     );
                    // })


                    ->addColumn('supplier', function($values){
                        $data = '';
                        if ($values->relSelfQuotationSupplierByProposalId) {
                            foreach ($values->relSelfQuotationSupplierByProposalId->whereNotIn('is_approved',['pending','approved','halt']) as $supplier) {
                                if(isset($supplier->relSuppliers->sup_name)){
                                    $data .= '<button class="btn btn-sm btn-xs m-1 '.($supplier->is_approved=='halt'?' btn-warning':'btn-success').'">'.$supplier->relSuppliers->sup_name.'</button>';
                                }
                            }
                        }

                        return $data;
                    })
                    ->filterColumn('supplier', function ($query, $keyword) {
                        return $query->whereHas('relSuppliers', function ($query) use($keyword) {
                            $query->where('sup_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('supplier', function ($query, $order) {
                        return pleaseSortMe($query, $order, Supplier::select('sup_name')
                            ->whereColumn('sup_id', 'quotations.supplier_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('status', function($values){
                        $status = '';
                        $approvedCount = Quotations::where('request_proposal_id', $values->request_proposal_id)->where('is_approved','approved')->count();
                        if($approvedCount > 0) {
                            $status.='<a class="btn btn-xs btn-success">Approved ('.$approvedCount.' Supplier)</a>';
                        }else{
                            $status.='<a class="btn btn-xs btn-warning">Waiting for Approval</a>';
                        }

                        return $status;
                    })
                    ->addColumn('actions', function($values) use($approvalRange){
                        $actions = '';
                        $count = 0;
                        if(isset($approvalRange[0])){
                            foreach ($approvalRange as $range){
                                if ($range->min_amount <= $values->relQuotationItems->sum('total_price') && $range->max_amount >= $values->relQuotationItems->sum('total_price')){
                                    $count++;
                                }
                            }

                            if($count >= 0){
                                if ($values->relSelfQuotationSupplierByProposalId->whereIn('is_approved', ['approved','halt'])->count() == 0) {
                                    $actions.='<a href="'.route('pms.quotation.quotations.cs.compare.view',['id'=>$values->request_proposal_id,'slug'=>'list']).'?type=rfp"  title="Compare Process Analysis"  class="btn btn-success btn-xs"><i class="las la-list"></i></a>';
                                }
                            }else{
                                $actions.='<a title="Out of Approval Range"  class="btn btn-danger btn-xs"><i class="las la-ban"></i></a>';
                            }
                        }else{
                            if ($values->relSelfQuotationSupplierByProposalId->whereIn('is_approved', ['approved','halt'])->count() == 0) {
                                $actions.='<a href="'.route('pms.quotation.quotations.cs.compare.view',['id'=>$values->request_proposal_id,'slug'=>'list']).'?type=rfp"  title="Compare Process Analysis"  class="btn btn-success btn-xs"><i class="las la-list"></i></a>';
                            }
                        }

                        $actions.='<a target="_blank" href="'.route('pms.quotation.cs.history',$values->request_proposal_id).'" class="btn btn-warning btn-xs ml-1" title="CS History"><i class="las la-history"></i></a>';

                        return $actions;
                    })
                    ->rawColumns(['request_proposal', 'requisitions', 'supplier', 'status', 'actions'])
                    ->make(true);
                }
            }

            return view('pms.backend.pages.quotation.approval-index', [
                'title' => $title,
                'headerColumns' => $this->approvalHeaderColumns()
            ]);

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function estimateApprovalList()
    {
        $title = 'Estimate Request For Approved';

        try {
            $quotations = Quotations::with([
                'relQuotationItems',
                'relRequestProposal',
                'relSuppliers',
                'exchangeRate.currency',
                'relSelfQuotationSupplierByProposalId.relSuppliers'
            ])
            ->where([
                'status' => 'active',
                'is_po_generate' => 'no',
            ])
            ->where('is_approved','processing')
            ->where('type','direct-purchase');

            $approvalRange = Auth::user()->relApprovalRange;

            if (request()->ajax()) {
                $options = [
                    'Management' => auth()->user()->hasRole('Management'),
                ];
                return DataTables::of($quotations)
                ->addIndexColumn()
                ->addColumn('request_proposal', function($values){
                    return '<a href="javascript:void(0)" class="btn btn-link" onclick="requestProposalDetails('.$values->relRequestProposal->id.')">'.(isset($values->relRequestProposal->reference_no)?$values->relRequestProposal->reference_no:'').'</a>';
                })
                ->filterColumn('request_proposal', function ($query, $keyword) {
                    return $query->whereHas('relRequestProposal', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('request_proposal', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('request_proposals.reference_no')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })

                ->addColumn('requisitions', function($quotation){
                    $requisitions = '';

                    if($quotation->relRequestProposal->requestProposalRequisition->count() > 0){
                        foreach($quotation->relRequestProposal->requestProposalRequisition as $key => $requisition){
                            $requisitions .= ($key > 0 ? ', ' : '').'<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$requisition->relRequisition->id).'" class="text-primary requisition m-1 rounded showRequistionDetails" onclick="requistionDetails($(this))">'. $requisition->relRequisition->reference_no .'</a>';
                        }
                    }

                    return $requisitions;
                })
                ->filterColumn('requisitions', function ($query, $keyword) {
                    $query->whereHas('relRequestProposal.requestProposalRequisition.relRequisition', function($query) use($keyword){
                        return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('requisitions', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('requisitions.reference_no')
                        ->join('requisitions', 'requisitions.id', '=', 'request_proposal_requisitions.requisition_id')
                        ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })

                ->addColumn('products', function($quotation){
                    $products = '';
                    $sl = 0;
                    if($quotation->relRequestProposal->requestProposalDetails->count() > 0){
                        foreach($quotation->relRequestProposal->requestProposalDetails as $key => $product){
                            if(isset($product->product->name)){
                                $sl++;
                                $products .= ($sl > 1 ? ', ' : '').$product->product->name.' '.getProductAttributesFaster($product->product);
                            }
                        }
                    }

                    return $products;
                })
                ->filterColumn('products', function ($query, $keyword) {
                    return $query->where(function($query) use($keyword){
                        return $query->where(function($query) use($keyword){
                            return  $query->whereHas('relRequestProposal.requestProposalDetails.product', function($query) use($keyword){
                                return $query->where('name', 'LIKE', '%'.$keyword.'%');
                            });
                        })
                         ->orWhere(function($query) use($keyword){
                            return $query->whereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption', function ($query) use($keyword) {
                                $query->where('name', 'LIKE', '%'.$keyword.'%');
                            })
                            ->orWhereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption.attribute', function ($query) use($keyword) {
                                $query->where('name', 'LIKE', '%'.$keyword.'%');
                            });
                         });
                    });

                })
                ->orderColumn('products', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('products.name')
                        ->join('products', 'products.id', '=', 'request_proposal_details.product_id')
                        ->join('request_proposal_details', 'request_proposal_details.request_proposal_id', '=', 'request_proposals.id')
                        ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })

                ->addColumn('supplier', function($values){
                    $data = '';
                    if ($values->relSelfQuotationSupplierByProposalId) {
                        foreach ($values->relSelfQuotationSupplierByProposalId->whereNotIn('is_approved',['pending','approved','halt']) as $supplier) {
                            $data.='<button class="btn btn-sm btn-xs mr-1 '.($supplier->is_approved=='halt'?' btn-warning':'btn-success').'">'.$supplier->relSuppliers->sup_name.'</button>';
                        }
                    }

                    return $data;
                })
                ->filterColumn('supplier', function ($query, $keyword) {
                    return $query->whereHas('relSuppliers', function ($query) use($keyword) {
                        $query->where('sup_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('supplier', function ($query, $order) {
                    return pleaseSortMe($query, $order, Supplier::select('sup_name')
                        ->whereColumn('sup_id', 'quotations.supplier_id')
                        ->take(1)
                    );
                })
                ->addColumn('status', function($values){
                    $status = '';
                    $approvedCount = Quotations::where('request_proposal_id',$values->request_proposal_id)->where('is_approved','approved')->count();
                    if($approvedCount > 0) {
                        $status.='<a class="btn btn-xs btn-success">Approved Once</a>';
                    }else{
                        $status.='<a class="btn btn-xs btn-warning">Waiting for Approval</a>';
                    }
                    return $status;
                })
                ->addColumn('actions', function($values) use($approvalRange, $options){
                    $actions = '';
                    $count = 0;
                    if(isset($approvalRange[0])){
                        foreach ($approvalRange as $range){
                            if ($range->min_amount <= $values->relQuotationItems->sum('total_price') && $range->max_amount >= $values->relQuotationItems->sum('total_price')){
                                $count++;
                            }
                        }

                        if($count >= 0){
                            if ($options['Management']) {
                                $actions.='<a href="'.route('pms.quotation.quotations.cs.compare.view',['id'=>$values->request_proposal_id,'slug'=>'list']).'?type=direct-purchase"  title="Compare Process Analysis"  class="btn btn-success btn-xs"><i class="las la-list"></i></a>';
                            }
                        }else{
                            $actions.='<a title="Out of Approval Range"  class="btn btn-danger btn-xs"><i class="las la-ban"></i></a>';
                        }
                    }else{
                        if ($options['Management']) {
                            $actions.='<a href="'.route('pms.quotation.quotations.cs.compare.view',['id'=>$values->request_proposal_id,'slug'=>'list']).'?type=direct-purchase"  title="Compare Process Analysis"  class="btn btn-success btn-xs"><i class="las la-list"></i></a>';
                        }
                    }

                    $actions.='<a target="__blank" href="'.route('pms.quotation.cs.history',$values->request_proposal_id).'" class="btn btn-warning btn-xs ml-1" title=" CS History"><i class="las la-history"></i></a>';

                    return $actions;
                })
                ->rawColumns(['request_proposal','supplier','status','actions', 'requisitions', 'products'])
                ->make(true);
            }

            return view('pms.backend.pages.quotation.estimate-index', ['title'=>$title,'headerColumns'=>$this->approvalHeaderColumns()]);

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function compareView($id,$slug){
        $title = 'Quotations Compare Analysis';
        $requestProposalId = $id;
        try {
            $quotations = Quotations::with([
                'relRequestProposal.createdBy',
                'relRequestProposal.requestProposalRequisition.relRequisition',
                'relSuppliers.SupplierRatings',
                'exchangeRate.currency',
                'relSuppliers',
                'relQuotationItems.relProduct.category.category',
                'relQuotationItems.relProduct.productUnit',
                'relQuotationItems.relProduct.attributes.attributeOption.attribute',
                'relQuotationItems.relMaterial',
                'relQuotationItems.mconTradingItems',
                'project_manager'
            ])
            ->where([
                'status' => 'active',
                'request_proposal_id' => $id
            ])
            ->whereIn('is_approved',['processing','halt'])
            ->orderby('gross_price','asc')
            ->get();
            $systemCurrency = systemCurrency();
            $project_id = isset(collect($quotations)->first()->relRequestProposal->requestProposalRequisition[0]) ?
            collect($quotations)->first()->relRequestProposal->requestProposalRequisition[0]->relRequisition->project_id : '';
            $project = $project_id ? Project::find($project_id) : null;
            $limit_count = collect($quotations)->where('gross_price','<=',50000)->count();

            // if($slug == 'list'){
                return view('pms.backend.pages.quotation._compare_view_list', compact('title','quotations','requestProposalId', 'systemCurrency','project','project_id','limit_count'));
            // }else{
            //     return view('pms.backend.pages.quotation._compare_view_grid', compact('title','quotations','requestProposalId','project'));
            // }
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function compareViewNotification($id){
        try {
            $quotations = Quotations::with([
                'relRequestProposal.createdBy',
                'relSuppliers.SupplierRatings',
                'exchangeRate.currency',
                'relQuotationItems.relProduct.productUnit',
                'relQuotationItems.relProduct.category.category',
                'relQuotationItems.relProduct.attributes.attributeOption.attribute',
            ])->where([
                'status' => 'active',
                'request_proposal_id' => $id
            ])
            ->whereNotIn('is_approved',['pending'])
            ->orderby('gross_price','asc')->get();

            $systemCurrency = systemCurrency();

            return view('pms.backend.pages.quotation._compare_view_list_notification', compact('quotations', 'systemCurrency'));
        }catch (\Throwable $th){
            return $th->getMessage();
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function compareViewPdfView($id){
        try {
            $quotations = Quotations::with([
                'relRequestProposal.createdBy',
                'relSuppliers.SupplierRatings',
                'exchangeRate.currency',
                'relQuotationItems.relProduct.productUnit',
                'relQuotationItems.relProduct.category.category',
                'relQuotationItems.relProduct.attributes.attributeOption.attribute',
                'relQuotationItems.mconTradingItems'
            ])->where([
                'status' => 'active',
                'request_proposal_id' => $id
            ])
            ->whereNotIn('is_approved',['pending'])
            ->orderby('gross_price','asc')->get();

            $requisition = RequestProposal::with(['requestProposalRequisition.relRequisition'])->find($id);

            $systemCurrency = systemCurrency();
            $title="CS View";
            $purchaseOrderId=$id;

            if(request()->has('downloadpdf')){
                return viewMPDF('pms.backend.pages.quotation.compare_view_list_pdf_download', [
                    'title' => $title,
                    'quotations' => $quotations,
                    'requisition' => $requisition,
                    'systemCurrency' => $systemCurrency,
                ], $title, $title, 'a3','L');
            }

            return view('pms.backend.pages.quotation.compare_view_list_pdf', compact('quotations', 'systemCurrency','title','purchaseOrderId', 'requisition'));
        }catch (\Throwable $th){
            return $th->getMessage();
        }
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function approved(Request $request){

        DB::beginTransaction();
        try {
            $proposal = RequestProposal::with([
                'requestProposalDetails', 'relQuotations'
            ])
            ->findOrFail($request->request_proposal_id);
            if($request->project_id && auth()->user()->hasRole('PM') && $request->limit_count <= 0)
            {
                $approved = Quotations::whereIn('id',collect($proposal->relQuotations)->pluck('id')->all())->update(['pm_approved'=>1,'pm_approved_date'=>date('Y-m-d H:i:s')]);
                DB::commit();
                if($approved)
                {
                    foreach ($request->quotation as $key => $value) {
                        Quotations::find($value['id'])->update(['remarks'=>$value['remarks']]);
                    }
                    $message= '<span class="notification-links" data-src="'.url('pms/quotation/cs-compare-view/'.$proposal->id.'/list?type=rfp').'" data-ttile="Request Proposal Details">Reference No:'.$proposal->reference_no.'.Watting for Management approval.</span>';
                    $users = User::role('Top Management')->get();

                    foreach ($users as $key => $user) {
                        CreateOrUpdateNotification('',$user->id, $message,'unread','send-to-management','');
                    }

                    session()->flash('alert-type', 'success');
                    session()->flash('message', 'CS approved successfully.');
                    return response()->json([
                        'success' => true,
                        'url' => route('pms.quotation.approval.list')
                        // 'url' => (isset($proposal->relQuotations[0]->type) && $proposal->relQuotations[0]->type == 'direct-purchase' ? route('pms.quotation.quotations.estimate.reject.list') : route('pms.quotation.approval.list'))
                    ]);
                }else{
                    session()->flash('alert-type', 'error');
                    session()->flash('message', 'Failed to approve');
                    return response()->json([
                        'success' => true,
                        'url' => route('pms.quotation.approval.list')
                        // 'url' => (isset($proposal->relQuotations[0]->type) && $proposal->relQuotations[0]->type == 'direct-purchase' ? route('pms.quotation.quotations.estimate.reject.list') : route('pms.quotation.approval.list'))
                    ]);
                }

            }else{
                if($proposal->requestProposalDetails->count() > (isset($request->item_radios) && is_array($request->item_radios) ? count($request->item_radios) : 0)){
                    return response()->json([
                        'success' => false,
                        'message' => "Please Choose All ".$proposal->requestProposalDetails->count()." Products"
                    ]);
                }
                $quotationItems = QuotationsItems::with([
                    'relQuotation'
                ])
                ->whereIn('id', $request->item_radios)
                ->get();
                $quotations = [];
                $references = [];
                if($quotationItems->count() > 0){
                    foreach($quotationItems as $key => $quotationItem){
                        $quotationItem->is_approved = 'approved';
                        $quotationItem->save();

                        $quotationItem->relQuotation->is_approved = 'approved';
                        if($request->project_id && auth()->user()->hasRole('PM') && $request->limit_count >= 1)
                        {
                            $quotationItem->relQuotation->pm_approved = 1;
                            $quotationItem->relQuotation->pm_approved_date = date('Y-m-d H:i:s');
                        }
                        if(auth()->user()->hasRole('Top Management'))
                        {
                            $quotationItem->relQuotation->management_remarks = auth()->user()->id;
                            $quotationItem->relQuotation->management_remarks = isset($request->remarks[$quotationItem->quotation_id]) ? $request->remarks[$quotationItem->quotation_id] : '';
                            $quotationItem->relQuotation->tpm_approved_date = date('Y-m-d H:i:s');
                        }else{
                            $quotationItem->relQuotation->remarks = isset($request->remarks[$quotationItem->quotation_id]) ? $request->remarks[$quotationItem->quotation_id] : '';
                        }
                        $quotationItem->relQuotation->save();
                        array_push($references, $quotationItem->relQuotation->reference_no);
                        array_push($quotations, $quotationItem->relQuotation->id);
                    }
                }

                $quotations = Quotations::whereIn('id', $quotations)
                ->where('type', 'direct-purchase')
                ->get();
                if(isset($quotations[0])){
                    foreach($quotations as $key => $quotation){
                        $purchaseOrder = $this->directPurchaseStore($quotation);
                        if($purchaseOrder){
                            $message = '<span class="notification-links" data-src="'.route('pms.purchase.order-list.show',$purchaseOrder->id).'?view" data-title="Purchase Order Details">Reference No:'.$purchaseOrder->reference_no.'. Request for cash approved.</span>';
                            CreateOrUpdateNotification('',getManagerInfo('Accounts'),$message,'unread','send-to-accounts','');
                        }
                    }
                }
                if($proposal->created_by)
                {
                    $message = '<span class="notification-links" data-src="'.url('pms/quotation/generate-po-list').'" data-title="Quotation CS">References ('.implode(', ', $references).') Approved.</span>';
                    CreateOrUpdateNotification('',$proposal->created_by,$message,'unread','sent-to-purchase','');
                }
                $message = '<span class="notification-links" data-src="'.url('pms/quotation/cs-compare-view-notification/'.$request->request_proposal_id).'" data-title="Quotation CS">References ('.implode(', ', $references).') Approved By Management.</span>';
                CreateOrUpdateNotification('',getManagerInfo('Purchase-Department'),$message,'unread','sent-to-purchase','');
                DB::commit();
                session()->flash('alert-type', 'success');
                session()->flash('message', 'CS approved successfully.');
                return response()->json([
                    'success' => true,
                    'url' => route('pms.quotation.approval.list')
                    // 'url' => (isset($proposal->relQuotations[0]->type) && $proposal->relQuotations[0]->type == 'direct-purchase' ? route('pms.quotation.quotations.estimate.reject.list') : route('pms.quotation.approval.list'))
                ]);
            }


        }catch (Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function rejectAll(Request $request)
    {

        $type = $request->type;
        $id   = $request->request_proposal_id;
        $data['status'] ='error';
        DB::beginTransaction();
        try {

            if(auth()->user()->hasRole('PM'))
            {
                $quotation = Quotations::where('request_proposal_id',$id)
                ->where('is_po_generate','no')
                ->whereNotIn('is_approved',['pending'])
                ->when($type == 'direct-purchase', function($query){
                    return $query->where('type','direct-purchase');
                })
                ->when($type != 'direct-purchase', function($query){
                    return $query->whereNotIn('type',['direct-purchase']);
                })->update([
                    'is_approved' => 'halt',
                    'pm_approved' => 2,
                    'remarks' => isset($request->remarks[$request->quotaion_radios]) ? $request->remarks[$request->quotaion_radios] : ''
                ]);
            }else{
                $quotation = Quotations::where('request_proposal_id',$id)
                ->where('is_po_generate','no')
                ->whereNotIn('is_approved',['pending'])
                ->when($type == 'direct-purchase', function($query){
                    return $query->where('type','direct-purchase');
                })
                ->when($type != 'direct-purchase', function($query){
                    return $query->whereNotIn('type',['direct-purchase']);
                })->update([
                        'is_approved' => 'halt',
                        // 'pm_approved' => 2,
                        'tpm_user_id' => auth()->user()->id,
                        'tpm_approved_date' => date('Y-m-d H:i:s'),
                        'management_remarks' => isset($request->remarks[$request->quotaion_radios]) ? $request->remarks[$request->quotaion_radios] : ''
                    ]);

            }
            if($quotation)
            {
                $data['status'] = 'success';
                $data['message'] = 'Successfully Rejected!';
                // $proposal = RequestProposal::findOrFail($id);
                // $message = '<span class="notification-links" data-src="'.url('pms/quotation/cs-compare-view-notification/'.$id).'" data-title="Quotation CS">Reference No:'.$proposal->reference_no.'. Rejected All By Management.</span>';
                // CreateOrUpdateNotification('',getManagerInfo('Purchase-Department'),$message,'unread','sent-to-purchase','');
            }else{
                $data['message'] = 'Failed to update Reject status!';
            }
            DB::commit();
        //     if ($type == 'direct-purchase') {
        //       return $this->redirectBackWithSuccess('Successfully Rejected!!','pms.quotation.approval.list');
        //     }

        //  return $this->redirectBackWithSuccess('Successfully Rejected!!','pms.quotation.approval.list');

     }catch (\Throwable $th){
        DB::rollback();
        $data['message'] = $th->getMessage();
    }
    return response()->json($data);
}

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function directPurchaseStore($quotation)
    {
        $requisition = isset($quotation->relRequestProposal->requestProposalRequisition[0])?$quotation->relRequestProposal->requestProposalRequisition[0]->relRequisition:false;

        if($requisition){

            $prefix = 'IJO-'.date('y', strtotime(date('Y-m-d'))).'-'.unitName($requisition->hr_unit_id)->hr_unit_short_name.'-';
            $refNo = uniqueCode(17,$prefix,'pms.purchase_orders','id');

            $po_data = new PurchaseOrder();
            $po_data->quotation_id = $quotation->id;
            $po_data->hr_unit_id = $requisition->hr_unit_id;
            $po_data->reference_no = $refNo;
            $po_data->po_date = date('Y-m-d h:i:s');
            $po_data->remarks = $quotation->remarks;
            $po_data->save();

            $poSubTotal = 0;
            $poVat = 0;
            $poGrossTotal = 0;

            $collectProductId = [];
            if($quotation->relQuotationItems->where('is_approved', 'approved')->count() > 0){
                foreach($quotation->relQuotationItems->where('is_approved', 'approved') as $key => $values){
                    $discount = ($values->discount > 0 ? $values->unit_price*($values->discount/100) : 0);
                    $unit_price = systemDoubleValue($values->unit_price-$discount);

                    $poQty = $values->qty;
                    $subTotal = $unit_price*$poQty;
                    $poSubTotal += $subTotal;

                    $vatAmount = systemDoubleValue($values->vat_percentage > 0 ? $subTotal*($values->vat_percentage/100) : 0);
                    $poVat += $vatAmount;

                    $grossTotal = systemDoubleValue($subTotal+$vatAmount);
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

                    array_push($collectProductId,$values->product_id);
                }
            }

            //Update Purcahse Order
            $po_data->update([
                'total_price' => $poSubTotal,
                'discount' => 0,
                'vat' => $poVat,
                'gross_price' => $poGrossTotal,
            ]);

            if($quotation->relSupplierPaymentTerm->type == 'paid'){
                //Add Supplier Pyaments
                $pay_amount = ($quotation->relSupplierPaymentTerm->payment_percent > 0 ? ($poGrossTotal*($quotation->relSupplierPaymentTerm->payment_percent/100)) : 0);
                if($pay_amount > 0){
                    $duration_date = $quotation->relSupplierPaymentTerm->day_duration;
                    $pay_date=date('Y-m-d h:i:s', strtotime('+'.$duration_date.' day', strtotime($po_data->po_date)));
                    //Payment date based on advance & due
                    $supplier_payment = new SupplierPayment();
                    $supplier_payment->supplier_id = $quotation->supplier_id;
                    $supplier_payment->purchase_order_id = $po_data->id;
                    $supplier_payment->transection_date = date('Y-m-d h:i:s');
                    $supplier_payment->transection_type = 'purchase';
                    $supplier_payment->exchange_rate_id = $quotation->exchange_rate_id;
                    $supplier_payment->bill_number = $po_data->reference_no;
                    $supplier_payment->pay_amount = $pay_amount;
                    $supplier_payment->pay_date = $pay_date;
                    $supplier_payment->bill_type = 'po-advance';
                    $supplier_payment->save();

                    //Notification send to accounts
                    $message = '<span class="notification-links"  data-title="Purchase Order Details">Reference No:'.$po_data->reference_no.'. A PO has been submitted with an advance amount of TK '.$supplier_payment->pay_amount.'</span>';

                    CreateOrUpdateNotification('',getManagerInfo('Accounts'),$message,'unread','send-to-accounts','');
                }
            }

            //Update requisition
            $requisition->items()->whereIn('product_id', $collectProductId)->where('is_send','yes')
            ->where('po_generate','no')
            ->update(['po_generate'=>'yes']);
            //update quotation
            $quotation->update(['is_po_generate'=>'yes']);

            $uncommon = Category::doesntHave('category')->where('type', 'uncommon')
            ->whereHas('subCategory.products', function($query) use($requisition){
                return $query->where('id', $requisition->items->pluck('product_id')->toArray());
            })->count();

            PurchaseOrderRequisition::updateOrCreate([
                'purchase_order_id' => $po_data->id,
                'requisition_id' => $requisition->id,
            ],[
                'hr_department_id' => $uncommon > 0 ? $requisition->relUsersList->employee->as_department_id : 0,
            ]);

            //Requisition tracking with requisiton id
            RequisitionTracking::storeRequisitionTracking($requisition->id,'PO-Issue');

            return $po_data;
        }

        return false;

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function toggleQuotationStatus(Request $request){
        $quotation = Quotations::where('id',$request->id)->first();

        if(isset($quotation->id)){
            $newStatus = $request->status;
            $newText = $newStatus == 'approved' ? 'Approved' : (($newStatus == 'halt')? 'Halt' : 'Pending');
            $update = $quotation->update(['is_approved' => $newStatus,'updated_at' => date('Y-m-d H:i:s'),'updated_by' => Auth::user()->id]);
            if($update){
                return response()->json([
                    'success' => true,
                    'new_text' => $newText,
                    'message' => 'Data has been updated!'
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'Something Went Wrong!'
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'Data not found!'
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function haltStatus(Request $request){
        $quotation = Quotations::findOrFail($request->id);
        try{
            $quotation->update([
                'remarks' => $request->remarks,
                'is_approved' => 'halt',
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => Auth::user()->id
            ]);
            return $this->backWithSuccess('Quotation Successfully Halt!!');
        }catch (\Throwable $th){

            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function search(Request $request)
    {
        $response = [];

        $from_date=date('Y-m-d',strtotime($request->from_date));
        $to_date=date('Y-m-d',strtotime($request->to_date));

        $is_approved=$request->is_approved;
        $is_po_generate=$request->is_po_generate;

        $datas = Quotations::whereDate('quotation_date', '>=', $from_date)
        ->whereDate('quotation_date', '<=', $to_date)
        ->when($is_approved, function($query) use($is_approved){
            return $query->where('is_approved',$is_approved);
        })
        ->when($is_po_generate, function($query) use($is_po_generate){
            return $query->where('is_po_generate',$is_po_generate);
        })
        ->where('status','active')
        ->where('type','!=','direct-purchase')
        ->orderBy('id','desc')
        ->paginate(100);

        $quotationList = [];
        foreach ($datas as $data){
            foreach (Auth::user()->relApprovalRange as $range){
                if ($range->min_amount <= $data->relQuotationItems->sum('total_price') && $range->max_amount >= $data->relQuotationItems->sum('total_price')){
                    $quotationList[] = $data;
                }
            }
        }
        $quotationList = $this->paginate($quotationList, 100);

        try {
            if(count($quotationList)>0)
            {
                $body = \Illuminate\Support\Facades\View::make('pms.backend.pages.quotation._quotation-list-search',
                    ['quotationList'=> $quotationList]);
                $contents = $body->render();

                $response['result'] = 'success';
                $response['body'] = $contents;
            }else{

                $response['result'] = 'error';
                $response['message'] = 'Data not found.!!';
            }

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }

        return $response;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function gpListHeaderColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['date', 'quotation_date', 'text-center'],
            ['delivery_date', 'delivery_date', 'text-center'],
            ['request_proposal', 'request_proposal', 'text-center'],
            ['requisitions', 'requisitions', 'text-center'],
            // ['products', 'products', 'text-center'],
            ['reference_no', 'reference_no'],
            ['supplier', 'supplier', 'text-left'],
            ['actions', 'actions', 'text-center action']
        );
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function generatePoList()
    {
        $title = 'Quotations Approved List';

        try {

            $quotationList = Quotations::with([
                'relRequestProposal',
                'relSuppliers',
                'relSelfQuotationSupplierByProposalId.relSuppliers',
                'exchangeRate.currency'
            ])
            ->where([
                'status' => 'active',
                'is_approved' => 'approved',
                'is_po_generate' => 'no'
            ])
            ->whereNotIn('type',['direct-purchase'])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            $options = [
                'quotation-halt' => auth()->user()->hasPermissionTo('quotation-halt'),
                'generate-po' => auth()->user()->hasPermissionTo('generate-po')
            ];

            if (request()->ajax()) {
                return DataTables::of($quotationList)
                ->addIndexColumn()
                ->addColumn('date', function($values){
                    return date('Y-m-d', strtotime($values->quotation_date));
                })
                ->filterColumn('date', function ($query, $keyword) {
                    return $query->where('quotation_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('date', function ($query, $order) {
                    return $query->orderBy('quotation_date', $order);
                })
                ->addColumn('delivery_date', function($values){
                    return !empty($values->delivery_date) ? date('Y-m-d',strtotime($values->delivery_date)):'';
                })
                ->filterColumn('delivery_date', function ($query, $keyword) {
                    return $query->where('delivery_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('delivery_date', function ($query, $order) {
                    return $query->orderBy('delivery_date', $order);
                })
                ->addColumn('request_proposal', function($values){
                    return '<a href="javascript:void(0)" class="btn btn-link" onclick="requestProposalDetails('.$values->relRequestProposal->id.')">'.(isset($values->relRequestProposal->reference_no)?$values->relRequestProposal->reference_no:'').'</a>';
                })
                ->filterColumn('request_proposal', function ($query, $keyword) {
                    return $query->whereHas('relRequestProposal', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('request_proposal', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('request_proposals.reference_no')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })

                ->addColumn('requisitions', function($quotation){
                    $requisitions = '';

                    if($quotation->relRequestProposal->requestProposalRequisition->count() > 0){
                        foreach($quotation->relRequestProposal->requestProposalRequisition as $key => $requisition){
                            $requisitions .= ($key > 0 ? ', ' : '').'<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$requisition->relRequisition->id).'" class="text-primary requisition m-1 rounded showRequistionDetails" onclick="requistionDetails($(this))">'. $requisition->relRequisition->reference_no .'</a>';
                        }
                    }

                    return $requisitions;
                })
                ->filterColumn('requisitions', function ($query, $keyword) {
                    $query->whereHas('relRequestProposal.requestProposalRequisition.relRequisition', function($query) use($keyword){
                        return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('requisitions', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('requisitions.reference_no')
                        ->join('requisitions', 'requisitions.id', '=', 'request_proposal_requisitions.requisition_id')
                        ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })

                // ->addColumn('products', function($quotation){
                //     $products = '';
                //     if($quotation->relRequestProposal->requestProposalDetails->count() > 0){
                //         foreach($quotation->relRequestProposal->requestProposalDetails as $key => $product){
                //             $products .= ($key > 0 ? ', ' : '').$product->product->name.' '.getProductAttributesFaster($product->product);
                //         }
                //     }

                //     return $products;
                // })
                // ->filterColumn('products', function ($query, $keyword) {
                //     return $query->where(function($query) use($keyword){
                //         return $query->where(function($query) use($keyword){
                //             return  $query->whereHas('relRequestProposal.requestProposalDetails.product', function($query) use($keyword){
                //                 return $query->where('name', 'LIKE', '%'.$keyword.'%');
                //             });
                //         })
                //          ->orWhere(function($query) use($keyword){
                //             return $query->whereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption', function ($query) use($keyword) {
                //                 $query->where('name', 'LIKE', '%'.$keyword.'%');
                //             })
                //             ->orWhereHas('relRequestProposal.requestProposalDetails.product.attributes.attributeOption.attribute', function ($query) use($keyword) {
                //                 $query->where('name', 'LIKE', '%'.$keyword.'%');
                //             });
                //          });
                //     });

                // })
                // ->orderColumn('products', function ($query, $order) {
                //     return pleaseSortMe($query, $order, RequestProposal::select('products.name')
                //         ->join('products', 'products.id', '=', 'request_proposal_details.product_id')
                //         ->join('request_proposal_details', 'request_proposal_details.request_proposal_id', '=', 'request_proposals.id')
                //         ->join('request_proposal_requisitions', 'request_proposal_requisitions.request_proposal_id', '=', 'request_proposals.id')
                //         ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                //         ->take(1)
                //     );
                // })

                ->addColumn('reference_no', function($values){
                    return '<a href="javascript:void(0)" onclick="openModal('.$values->id.')"  class="btn btn-link">'.$values->reference_no.'</a>';
                })
                ->filterColumn('reference_no', function ($query, $keyword) {
                    return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                })
                // ->addColumn('supplier', function($values){
                //     return '<button class="btn btn-sm btn-xs mr-1 '.($values->is_approved=='halt'?' btn-warning':'btn-success').'">'.$values->relSuppliers->sup_name.' ('.$values->relSuppliers->sup_code.')</button>';
                // })
                ->addColumn('supplier', function($values) {
                    // Safely get supplier if exists
                    $supplier = $values->relSuppliers;

                    if (!$supplier) {
                        return '<span class="text-danger text-center" style="font-weight: 700;"><i class="las la-exclamation-triangle"></i> No supplier</span>';
                    }

                    $btnClass = $values->is_approved == 'halt' ? 'btn-warning' : 'btn-success';

                    return '<button class="btn btn-sm btn-xs mr-1 ' . $btnClass . '">
                                ' . e($supplier->sup_name) . '
                            </button>';
                })
                ->filterColumn('supplier', function ($query, $keyword) {
                    return $query->whereHas('relSuppliers', function ($query) use($keyword) {
                        $query->where('sup_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('supplier', function ($query, $order) {
                    return pleaseSortMe($query, $order, Supplier::select('sup_name')
                        ->whereColumn('sup_id', 'quotations.supplier_id')
                        ->take(1)
                    );
                })
                ->addColumn('actions', function($values) use($options){
                    $actions = '';

                    $actions.='<div class="btn-group"><button class="btn dropdown-toggle" data-toggle="dropdown"><span id="statusName'.$values->id.'">'.ucfirst($values->is_approved).'</span></button><ul class="dropdown-menu">';

                    $actions.='<li><a href="javascript:void(0)" onclick="openModal('.$values->id.')">Show</a></li>';

                    if ($values->is_approved === 'approved') {
                        if ($options['quotation-halt']) {
                         $actions.='<li><a class="requisitionApprovedBtn" onclick="requisitionApprovedBtn($(this))" data-id="'.$values->id.'" data-status="halt">Halt</a></li>';
                     }

                     if ($options['generate-po']) {
                         $actions.='<li><a href="'.route('pms.quotation.generate.po.process',$values->id).'">Generate PO</a></li>';
                         if ($values->relPurchaseOrder) {

                           $actions.='<li><a class="completeQuotation" onclick="completeQuotation($(this))" data-id="'.$values->id.'" data-status="completeQuotation">Complete</a></li>';
                       }
                     }
                 }

                 $actions.='<li><a target="__blank" href="'.url('pms/quotation/cs-compare-view-pdf/'.$values->request_proposal_id).'" data-title="Quotation CS">CS View</a></li>';

                 $actions.='<li><a target="__blank" href="'.route('pms.quotation.cs.history',$values->request_proposal_id).'" data-title="Quotation CS">CS History</a></li>';

                 $actions.='</ul></div>';

                 return $actions;
             })
                ->rawColumns(['request_proposal', 'requisitions', 'supplier', 'reference_no', 'actions'])
                ->make(true);
            }

            return view('pms.backend.pages.quotation.generate-po-list', ['title'=>$title,'headerColumns'=>$this->gpListHeaderColumns()]);

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function quotationRejectList()
    {
        $title = 'Quotations Rejected List';

        try {

            $quotationList = Quotations::with([
                'relRequestProposal',
                'relSelfQuotationSupplierByProposalId.relSuppliers',
                'relSuppliers'
            ])
            ->where([
                'status' => 'active', 'is_approved'=>'halt', 'is_po_generate'=>'no'
            ])
            ->where('type','!=','direct-purchase')
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            })
            ->groupBy('request_proposal_id');

            if (request()->ajax()) {
                $options = [
                    'quotation-halt' => auth()->user()->hasPermissionTo('quotation-halt')
                ];

                return DataTables::of($quotationList)
                ->addIndexColumn()
                ->addColumn('date', function($values){
                    return date('Y-m-d', strtotime($values->quotation_date));
                })
                ->filterColumn('date', function ($query, $keyword) {
                    return $query->where('quotation_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('date', function ($query, $order) {
                    return $query->orderBy('quotation_date', $order);
                })
                ->addColumn('delivery_date', function($values){
                    return !empty($values->delivery_date) ? date('Y-m-d',strtotime($values->delivery_date)):'';
                })
                ->filterColumn('delivery_date', function ($query, $keyword) {
                    return $query->where('delivery_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('delivery_date', function ($query, $order) {
                    return $query->orderBy('delivery_date', $order);
                })
                ->addColumn('request_proposal', function($values){
                    return '<a href="javascript:void(0)" class="btn btn-link" onclick="requestProposalDetails('.$values->relRequestProposal->id.')">'.(isset($values->relRequestProposal->reference_no)?$values->relRequestProposal->reference_no:'').'</a>';
                })
                ->filterColumn('request_proposal', function ($query, $keyword) {
                    return $query->whereHas('relRequestProposal', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('request_proposal', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('request_proposals.reference_no')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })
                ->addColumn('reference_no', function($values){
                    return '<a href="javascript:void(0)" onclick="openModal('.$values->id.')"  class="btn btn-link">'.$values->reference_no.'</a>';
                })
                ->filterColumn('reference_no', function ($query, $keyword) {
                    return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                })
                ->addColumn('supplier', function($values){
                    $data = '';
                    if ($values->relSelfQuotationSupplierByProposalId) {
                        foreach ($values->relSelfQuotationSupplierByProposalId->where('is_approved','halt') as $supplier) {

                            $data.='<button class="btn btn-sm btn-xs mr-1 '.($supplier->is_approved=='halt'?' btn-warning':'btn-success').'">'.$supplier->relSuppliers->sup_name.'</button>';
                        }
                    }

                    return $data;
                })
                ->filterColumn('supplier', function ($query, $keyword) {
                    return $query->whereHas('relSuppliers', function ($query) use($keyword) {
                        $query->where('sup_name', 'LIKE', '%'.$keyword.'%')->orWhere('sup_code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('supplier', function ($query, $order) {
                    return pleaseSortMe($query, $order, Supplier::select('sup_name')
                        ->whereColumn('sup_id', 'quotations.supplier_id')
                        ->take(1)
                    );
                })
                ->addColumn('actions', function($values) use($options){
                    $actions = '';

                    $actions.='<div class="btn-group"><button class="btn dropdown-toggle" data-toggle="dropdown"><span id="statusName'.$values->id.'">'.ucfirst($values->is_approved).'</span></button><ul class="dropdown-menu">';

                    $actions.='<li><a target="__blank" href="'.url('pms/quotation/cs-compare-view-pdf/'.$values->request_proposal_id).'" data-title="Quotation CS">CS View</a></li>';

                    $actions.='<li><a target="__blank" href="'.route('pms.quotation.cs.history',$values->request_proposal_id).'" data-title="Quotation CS">CS History</a></li>';

                    $actions.='</ul></div>';

                    if ($options['quotation-halt']) {
                        $actions.='<a href="'.route('pms.quotation.quotations.cs.compare.view',['id'=>$values->relRequestProposal->id,'slug'=>'list']).'?type=rfp"  title="Compare Process Analysis" class="btn btn-success btn-xs"><i class="las la-list"></i></a>';
                    }

                    return $actions;
                })
                ->rawColumns(['request_proposal','supplier','reference_no','actions'])
                ->make(true);
            }

            return view('pms.backend.pages.quotation.rejected-list', ['title'=>$title,'headerColumns'=>$this->gpListHeaderColumns()]);

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function estimateRejectList()
    {
        $title = 'Estimate Rejected List';

        try {
            $quotationList = Quotations::with([
                'relQuotationItems.relProduct',
                'relQuotationItems.relMaterial',
                'relRequestProposal',
                'relSuppliers',
                'exchangeRate.currency',
                'relSelfQuotationSupplierByProposalId.relSuppliers'
            ])
            ->where([
                'status'=>'active',
                'is_approved'=>'halt',
                'is_po_generate'=>'no'
            ])
            ->where('type','direct-purchase')
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                $options = [
                    'quotation-halt' => auth()->user()->hasPermissionTo('quotation-halt')
                ];

                return DataTables::of($quotationList)
                ->addIndexColumn()
                ->addColumn('date', function($values){
                    return date('Y-m-d', strtotime($values->quotation_date));
                })
                ->filterColumn('date', function ($query, $keyword) {
                    $query->where('quotation_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('date', function ($query, $order) {
                    return $query->orderBy('quotation_date', $order);
                })
                ->addColumn('delivery_date', function($values){
                    return !empty($values->delivery_date) ? date('Y-m-d',strtotime($values->delivery_date)):'';
                })
                ->filterColumn('delivery_date', function ($query, $keyword) {
                    $query->where('delivery_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('delivery_date', function ($query, $order) {
                    return $query->orderBy('delivery_date', $order);
                })
                ->addColumn('request_proposal', function($values){
                    return '<a href="javascript:void(0)" class="btn btn-link" onclick="requestProposalDetails('.$values->relRequestProposal->id.')">'.(isset($values->relRequestProposal->reference_no)?$values->relRequestProposal->reference_no:'').'</a>';
                })
                ->filterColumn('request_proposal', function ($query, $keyword) {
                    return $query->whereHas('relRequestProposal', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('request_proposal', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequestProposal::select('request_proposals.reference_no')
                        ->whereColumn('request_proposals.id', 'quotations.request_proposal_id')
                        ->take(1)
                    );
                })
                ->addColumn('reference_no', function($values){
                    return '<a href="javascript:void(0)" onclick="openModal('.$values->id.')"  class="btn btn-link">'.$values->reference_no.'</a>';
                })
                ->filterColumn('reference_no', function($query, $keyword){
                    return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');;
                })
                ->addColumn('supplier', function($values){
                    $data = '';
                    if ($values->relSelfQuotationSupplierByProposalId) {
                        foreach ($values->relSelfQuotationSupplierByProposalId->where('is_approved','halt') as $supplier) {
                            $data.='<button class="btn btn-sm btn-xs mr-1 '.($supplier->is_approved=='halt'?' btn-warning':'btn-success').'">'.$supplier->relSuppliers->sup_name.' ('.$supplier->relSuppliers->sup_code.')</button>';
                        }
                    }
                    return $data;
                })
                ->filterColumn('supplier', function ($query, $keyword) {
                    return $query->whereHas('relSuppliers', function ($query) use($keyword) {
                        $query->where('sup_name', 'LIKE', '%'.$keyword.'%')->orWhere('sup_code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('supplier', function ($query, $order) {
                    return pleaseSortMe($query, $order, Supplier::select('sup_name')
                        ->whereColumn('sup_id', 'quotations.supplier_id')
                        ->take(1)
                    );
                })
                ->addColumn('actions', function($values) use($options){
                    $actions = '';
                    if ($values->relSelfQuotationSupplierByProposalId->whereIn('is_approved', ['approved'])->count() == 0) {
                        $actions.='<div class="btn-group"><button class="btn dropdown-toggle" data-toggle="dropdown"><span id="statusName'.$values->id.'">'.ucfirst($values->is_approved).'</span></button><ul class="dropdown-menu">';

                        $actions.='<li><a target="__blank" href="'.url('pms/quotation/cs-compare-view-pdf/'.$values->request_proposal_id).'" data-title="Quotation CS">CS View</a></li>';

                        $actions.='<li><a target="__blank" href="'.route('pms.quotation.cs.history',$values->request_proposal_id).'" data-title="Quotation CS">CS History</a></li>';

                        $actions.='</ul></div>';

                        if ($options['quotation-halt']) {
                            $actions.='<a href="'.route('pms.quotation.quotations.cs.compare.view',['id'=>$values->relRequestProposal->id,'slug'=>'list']).'?type=rfp"  title="Compare Process Analysis" class="btn btn-success btn-xs"><i class="las la-list"></i></a>';
                        }
                    }
                    return $actions;
                })
                ->rawColumns(['request_proposal','supplier','reference_no','actions'])
                ->make(true);
            }

            return view('pms.backend.pages.quotation.estimate-rejected-list', ['title'=>$title,'headerColumns'=>$this->gpListHeaderColumns()]);

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function generatePoProcess($id)
    {
        $title = 'Generate Purchase Order';
        $quotation = Quotations::with([
            'relQuotationItems.relProduct',
            'relQuotationItems.relMaterial',
            'relQuotationItems.mconTradingItems',
            'relRequestProposal.requestProposalRequisition.relRequisition',
            'relSuppliers'
        ])->where(['status'=>'active', 'is_approved'=>'approved',
         'is_po_generate'=>'no'])->findOrFail($id);
        
        // $paymentTermsId = $quotation->supplier_payment_terms_id;
        // $collection = collect($quotation->paymentTerms);
        // $paymentTerms = $collection->filter(function ($item) use ($paymentTermsId) {
        //     return $item['id'] == $paymentTermsId || $item['parent_id'] == $paymentTermsId; // Apply 'or' condition
        // });
        // return $paymentTerms;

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

        $project_id = isset($quotation->relRequestProposal->requestProposalRequisition[0]) ?
        $quotation->relRequestProposal->requestProposalRequisition[0]->relRequisition->project_id : '';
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
            $chartOfAccountsOptions = chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers());
            // $units = collect(unit_by_id())->where('hr_unit_id','<>',5)->all();
            $users = User::with('employee.department')->get();
            $fund_references = FundReference::get();
            $countProductDoesntHaveCoa = 0;
            // dd($quotation->relQuotationItems);
            foreach ($quotation->relQuotationItems as $key => $item) {
                $account_id = $coa_type = $item['expense_account_id'] = "";
                if($item->product_type == 1){
                    $account_id = $item->relProduct->inventory_account_id > 0  ? $item->relProduct->inventory_account_id : ($item->relProduct->cwip_asset_account_id > 0 ? $item->relProduct->cwip_asset_account_id : ($item->relProduct->expense_account_id > 0 ? $item->relProduct->expense_account_id : null));
                    $coa_type = $item->relProduct->inventory_account_id > 0 || $item->relProduct->expense_account_id > 0  ? 1 : ($item->relProduct->cwip_asset_account_id > 0 ? 2 : 1);
                    $item['expense_account_id'] = $item->relProduct->expense_account_id;
                }elseif($item->product_type == 2){
                    $account_id = $item->relMaterial->inventory_account_id > 0  ? $item->relMaterial->inventory_account_id : null;
                    $coa_type = 1;
                    $item['expense_account_id'] = $item->relMaterial->expense_account_id;
                }

                $item['account_id'] = $account_id;
                $item['coa_type'] = $coa_type;
                $item['bg_color'] = '#fff';
                if(empty($account_id))
                {
                    $countProductDoesntHaveCoa++;
                    $item['bg_color'] = '#ffd5d5';
                }
            }

            return view('pms.backend.pages.quotation.generate-po-process',compact('title','quotation','units', 'departments', 'uncommon', 'systemCurrency',
             'exchangeRate', 'currency', 'same','chartOfAccountsOptions','units','users','project_id','fund_references','countProductDoesntHaveCoa'));

        }catch(\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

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
                ->where('po_generate','no')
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
                'is_po_generate' => 'no',
                'is_send_to_rfp' => 'yes',
                'request_status' => 'send_rfp',
                'delivery_status' => 'partial-delivered',
            ])
            ->whereHas('requisitionItems', function($query) use($productIds) {
                return $query->where('is_send','yes')
                ->where('po_generate','no')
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

    public function getCostCentres(Request $request)
    {
        $requisitions = Requisition::with([
            'relUsersList.employee'
        ])
        ->whereIn('id', $request->requisitions)
        ->get();
        $departments = [];
        if(isset($requisitions[0])){
            foreach($requisitions as $key => $requisition){
                array_push($departments, $requisition->relUsersList->employee->as_department_id);
            }
        }

        $costCentres = CostCentre::with([
            'company'
        ])
        ->where('hr_unit_id', $request->hr_unit_id)
        ->whereIn('hr_department_id', $departments)
        ->get();

        $centres = '';
        if(isset($costCentres[0])){
            foreach($costCentres as $key => $costCentre){
                $centres .= '<option value="'.$costCentre->id.'">['.$costCentre->code.'] '.$costCentre->name.' ('.$costCentre->company->name.')</option>';
            }
        }

        return $centres;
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
                    ->where('po_generate','no')
                    ->sum('qty');

                    $deliveryQty = RequisitionItem::whereIn('requisition_id',$request->requisitionId)
                    ->where('product_id', $item->product_id)
                    ->where('is_send','yes')
                    ->where('po_generate','no')
                    ->sum('delivery_qty');

                    $data[$item->id] = ($deliveryQty>0)?$qty-$deliveryQty:$qty;
                }
            }

            return $data;
        }catch(\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    private function generateShortName($string) {
        $words = explode(' ', $string);
        $acronym = '';
        foreach ($words as $word) {
            $acronym .= $word[0];
        }
        return $acronym;
    }

    private function generatePoRefNo($project_data)
    {
        $project_po = PurchaseOrder::where('project_id',$project_data->project_id)->orderByDesc('id')->first();
        if($project_po)
        {
            $reference_no = explode('/',$project_po->reference_no);
            $po_ref_last_no = end($reference_no);
            if($project_data->fr_sname)
            {
                $refNo = $project_data->unit.'/'.str_replace(' ','_',$project_data->project_shortname).'/'.$project_data->fr_sname.'/'.explode(' ',$project_data->supplier)[0].'/'.date('y').'/'.str_pad(($po_ref_last_no+1), 2, '0', STR_PAD_LEFT);
            }else{
                $refNo = $project_data->unit.'/'.str_replace(' ','_',$project_data->project_shortname).'/'.explode(' ',$project_data->supplier)[0].'/'.date('y').'/'.str_pad(($po_ref_last_no+1), 2, '0', STR_PAD_LEFT);
            }

        }else{
            if($project_data->fr_sname)
            {
                $refNo = $project_data->unit.'/'.str_replace(' ','_',$project_data->project_shortname).'/'.$project_data->fr_sname.'/'.explode(' ',$project_data->supplier)[0].'/'.date('y').'/01';
            }else{
                $refNo = $project_data->unit.'/'.str_replace(' ','_',$project_data->project_shortname).'/'.explode(' ',$project_data->supplier)[0].'/'.date('y').'/01';
            }
        }
        if(!PurchaseOrder::where('reference_no',$refNo)->exists())
        {
            return $refNo;
        }else{
            return $this->generatePoRefNo($project_data);
        }
    }

    public function generatePoStore(Request $request){
        // dd($request->all());
        $this->validate($request, [
            'quotation_id' => ['required'],
            'po_qty' => ['required'],
            'requisition_id' => ['required'],
            'hr_unit_id' => ['required'],
            'cost_centre_id' => ['required'],
        ]);

        $filterPoQty = array_diff($request->po_qty, [0]);
        $collectProductId = array_keys($filterPoQty);
        if(array_sum($filterPoQty)<=0){
            return $this->backWithError('Please po qty can not be 0');
        }

        $modal = Quotations::with('relSuppliers')->where('id',$request->quotation_id)->first();
        // dd($modal->payment_terms);
        $paymentTermsId = $modal->supplier_payment_terms_id;
        $collection = collect($modal->paymentTerms);
        $paymentTerms = [];
        if($modal->payment_terms){
            $modal_payment_terms = json_decode($modal->payment_terms);
            foreach($modal_payment_terms as $modal_payment_term){
                $paymentTerms[] = (object) [
                    'day_duration' => $modal_payment_term->duration,
                    'payment_percent' => $modal_payment_term->parcent,
                    'type' => @$modal_payment_term->type ? $modal_payment_term->type : 'paid'
                ];
            }
        } else {
            $paymentTerms = $collection->filter(function ($item) use ($paymentTermsId) {
                return $item['id'] == $paymentTermsId || $item['parent_id'] == $paymentTermsId; // Apply 'or' condition
            });    
        }        
        // return $paymentTerms;

        $prefix = 'PO-'.date('y', strtotime(date('Y-m-d'))).'-'.unitName($request->hr_unit_id)->hr_unit_short_name.'-';
        if(!empty($request->project_id))
        {
            $project = Project::find($request->project_id);
            $fund_reference = $request->fr_id ? FundReference::find($request->fr_id) : null;
            $project_data = (Object)[
                'project_id' => $request->project_id,
                'project_shortname' => $project->short_name,
                'fr_sname'      => $fund_reference ? $fund_reference->fr_sname : null,
                'unit'       => unitName($request->hr_unit_id)->hr_unit_short_name,
                'supplier'   => $modal->relSuppliers->sup_name,
            ];
            $refNo = $this->generatePoRefNo($project_data);
        }else{
            $refNo = uniqueCode(16,$prefix,'pms.purchase_orders','id');
        }

        DB::beginTransaction();
        try{
            // dd($request->all());
            $po_data = new PurchaseOrder();
            $po_data->quotation_id = $modal->id;
            $po_data->tax_percentage = $modal->tax_percentage;
            $po_data->tax = $modal->tax;
            $po_data->hr_unit_id = $request->hr_unit_id;
            $po_data->receiver_id = $request->receiver_id;
            $po_data->project_id = $request->project_id ?? null;
            $po_data->fr_id = $request->fr_id ?? null;
            $po_data->reference_no = $refNo;
            $po_data->po_date = date('Y-m-d',strtotime($request->po_date));
            $po_data->remarks = $request->remarks;
            $po_data->cost_centre_id = $request->cost_centre_id;
            $po_data->type = $request->type;
            $po_data->save();

            if(isset($request->append_key)){
                for($i = 0; $i < count($request->append_key); $i++){
                    if(isset($request->append_key[$i])){
                        $po_append = new PurchaseOrderAppend;
                        $po_append->po_id = $po_data->id;
                        $po_append->append_no = $request->append_key[$i];
                        $po_append->amount = $request->append_amount[$i];
                        $po_append->save();    
                    }
                }
            }

            $poSubTotal = 0;
            $poVat = 0;
            $poGrossTotal = 0;
            if($po_data)
            {
                $modal->update(['is_po_generate' => 'yes']);
                $items = QuotationsItems::where('quotation_id', $modal->id)->whereIn('product_id',$collectProductId)->where('is_approved', 'approved')->get();
                $product_types = $items->pluck('product_type')->unique()->toArray();
                if(in_array(1, $product_types)){
                    $productData = Product::whereIn('id',$items->pluck('product_id')->unique()->toArray())->pluck('expense_account_id','id')->toArray();
                }else{
                    $productData = MrCatItem::whereIn('id',$items->pluck('product_id')->unique()->toArray())->pluck('expense_account_id','id')->toArray();
                }

                foreach($items as $key => $values){

                    $discounted = ($values->discount > 0 ? ($values->unit_price*($values->discount/100)) : 0);
                    $unit_price = ($values->unit_price-$discounted);

                    $poQty = $filterPoQty[$values->product_id];
                    $subTotal = $unit_price*$poQty;
                    $poSubTotal += $subTotal;

                    $vatAmount = ($values->vat_percentage > 0 && $subTotal > 0 ? ($subTotal*($values->vat_percentage/100)) : $values->vat);
                    $poVat += $vatAmount;

                    $grossTotal = ($subTotal+$vatAmount);
                    $poGrossTotal += $grossTotal;
                    if(!empty($request->coa_type[$values->product_id]) && !empty($request->account_id[$values->product_id]))
                    {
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
                        $po_items->coa_type = isset($request->coa_type[$values->product_id]) ? $request->coa_type[$values->product_id] : 1;
                        $po_items->inventory_account_id = $po_items->coa_type ==  1 ? $request->account_id[$values->product_id] : '';
                        $po_items->cwip_asset_account_id = $po_items->coa_type ==  2 ? $request->account_id[$values->product_id] : '';
                        if($po_items->coa_type == 3){
                            if(isset($productData[$values->product_id]) && !empty($productData[$values->product_id])){
                                $po_items->service_account_id = $productData[$values->product_id];
                            }else{
                                DB::rollback();
                                return $this->backWithError('Please kindly set expense ledger account head!');
                            }
                            $po_items->service_account_id = $productData[$values->product_id];
                        }else{
                            $po_items->service_account_id = '';
                        }

                        // $po_items->service_account_id = $po_items->coa_type ==  3 ? $productData[$values->product_id] : '';
                        $po_items->save();
                    }else{
                        return $this->backWithError('Please kindly set ledger account head!');
                    }

                    //update latest product price
                    // latestProductPriceUpdate($values->product_id, $unit_price);
                }

                //Update Purcahse Order
                PurchaseOrder::where('id', $po_data->id)->update([
                    'total_price' => PurchaseOrderItem::where('po_id', $po_data->id)->sum('sub_total_price'),
                    'discount' => 0,
                    'vat' => PurchaseOrderItem::where('po_id', $po_data->id)->sum('vat'),
                    'vat_percentage' => PurchaseOrderItem::where('po_id', $po_data->id)->first()->vat_percentage,
                    'gross_price' => PurchaseOrderItem::where('po_id', $po_data->id)->sum('total_price'),
                ]);
                
                // if(isset($modal->relSupplierPaymentTerm->type) == 'paid'){
                    //Add Supplier Pyaments
                    if(count($paymentTerms) > 0){
                        foreach($paymentTerms as $paymentTerm){
                            // if($paymentTerm->type == 'paid'){
                                $duration_date = $paymentTerm->day_duration;
                                $pay_date = date('Y-m-d h:i:s', strtotime('+'.$duration_date.' day', strtotime($po_data->po_date)));
                                //Payment date based on advance & due
                                $pay_amount =  ($paymentTerm->payment_percent > 0 && $poGrossTotal > 0 ? ($paymentTerm->payment_percent * $poGrossTotal)/100 : 0);
                                if($pay_amount > 0){
                                    $supplier_payment = new SupplierPayment();
                                    $supplier_payment->supplier_id = $modal->supplier_id;
                                    $supplier_payment->purchase_order_id = $po_data->id;
                                    $supplier_payment->transection_date = date('Y-m-d h:i:s');
                                    $supplier_payment->transection_type = 'purchase';
                                    $supplier_payment->exchange_rate_id = $modal->exchange_rate_id;
                                    $supplier_payment->bill_number = $po_data->reference_no;
                                    $supplier_payment->sub_total_amount = $pay_amount;
                                    $supplier_payment->vat_amount = 0;
                                    $supplier_payment->tax_amount = 0;
                                    $supplier_payment->total_amount = $pay_amount;
                                    $supplier_payment->pay_amount = $pay_amount;
                                    $supplier_payment->pay_date = $pay_date;
                                    $supplier_payment->bill_type = 'po-advance';
                                    $supplier_payment->save();

                                    //Notification send to accounts
                                    $message = '<span class="notification-links"  data-title="Purchase Order Details">Reference No:'.$po_data->reference_no.'. A PO has been submitted with an advance amount of TK '.$supplier_payment->pay_amount.'</span>';
                                    CreateOrUpdateNotification('',getManagerInfo('Accounts'),$message,'unread','send-to-accounts','');
                                }    
                            // }
                        }
                    }
                // }

                //Update requisition
                RequisitionItem::whereIn('requisition_id', $request->requisition_id)
                ->whereIn('product_id', $collectProductId)
                ->where('is_send','yes')
                ->where('po_generate','no')
                ->update(['po_generate'=>'yes']);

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
                        $message = '<span class="notification-links"  data-title="Purchase Order Details">PO Reference No #'.$po_data->reference_no.'. A PO has been Issued against your requisition #'.$requisitionUser->reference_no.'</span>';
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
                return $this->redirectBackWithSuccess('Purchase Order has been generated successfully!','pms.purchase.order-index');
            }else{
                DB::rollback();
                return $this->backWithError('Failed to generate PO');
            }

        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
        return back();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function completeQuotation(Request $request)
    {
        $response=[];
        $data=Quotations::where('id',$request->quotation_id)->first();
        //Start transaction
        DB::beginTransaction();
        try {
            if(!empty($data))
            {
                $data->is_po_generate = 'yes';
                $data->save();
                //Commit data
                DB::commit();

                $response['result'] = 'success';
                $response['message'] = 'Successfully Complete This Quotation!!';
            }else{
                $response['result'] = 'error';
                $response['message'] = 'Data not found.!!';
            }

        }catch (\Throwable $th){
            //If process has any problem then rollback the data
            DB::rollback();
            $response['result'] = 'error';
            $response['message'] = $th->getMessage();
        }
        return $response;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function proposalDetailsView($id)
    {
        $title = 'Requests Proposal Details';

        try {
            $requestProposal = RequestProposal::with([
                'defineToSupplier',
                'requestProposalDetails.product.category.category',
                'requestProposalDetails.product.productUnit',
                'requestProposalDetails.product.attributes.attributeOption.attribute',
                'createdBy'
            ])->findOrFail($id);

            return view('pms.backend.pages.rfp.request-proposal-details', compact('title','requestProposal'));
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function csHistory($id)
    {
        try{

            $title = "CS History";
            $proposals = RequestProposal::with('relQuotations')->where('id',$id)->orderby('id','desc')->first();

            if (count($proposals->relQuotations)>0) {
                $purchase = $proposals->relQuotations()->with('relPurchaseOrder')->first();
            }

            $purchaseOrder = isset($purchase)?(!empty($purchase->relPurchaseOrder)?$purchase->relPurchaseOrder:''):'';

            if (!empty($purchaseOrder)) {
                $billManage = PurchaseOrder::with([
                    'relGoodReceiveNote',
                    'relGoodsReceivedItemStockIn',
                    'relQuotation.relSuppliers',
                    'relQuotation.exchangeRate.currency',
                    'relPurchaseOrderItems',
                    'relPoAttachment'
                ])
                ->where('is_send','yes')
                ->whereHas('relGoodReceiveNote',function ($query){
                    $query->whereRaw('purchase_orders.id=goods_received_notes.purchase_order_id');
                })
                ->whereHas('relGoodsReceivedItemStockIn', function($query){
                    return $query->where('is_grn_complete','yes')->where('total_amount', '>', 0);
                })
                ->where('id',$purchaseOrder->id)
                ->first();
            }else{
                $billManage='';
            }

            return view('pms.backend.pages.rfp.rfp-history',compact('title','purchaseOrder','proposals','billManage'));
        }catch(\Throwable $th){
            return $this->backWithWarning($th->getMessage());
        }
    }

}
