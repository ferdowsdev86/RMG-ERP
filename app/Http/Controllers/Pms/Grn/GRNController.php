<?php

namespace App\Http\Controllers\Pms\Grn;

use DB, Auth, DataTables;
use Illuminate\Http\Request;
use App\Models\PmsModels\Product;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Warehouses;
use Illuminate\Support\Facades\Mail;
use App\Models\PmsModels\Requisition;
use App\Models\PmsModels\PurchaseReturn;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\PurchaseReturnGateOut;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Models\PmsModels\Purchase\PurchaseOrderRequisition;
use App\Models\PmsModels\InventoryModels\InventoryActionControl;
use App\Models\PmsModels\PurchaseOrderAmend;

class GRNController extends Controller
{
    public function headerColumns($value='')
    {
        $array = array(
            ['SL', 'SL'],
            ['unit', 'unit', 'text-center'],
            ['PO_reference', 'PO_reference', 'text-center'],
            ['PO_date', 'PO_date', 'text-center'],
            ['challan', 'challan', 'text-center'],
            ['gate_in_reference', 'gate_in_reference', 'text-center'],
            ['gate_in_date', 'gate_in_date', 'text-center'],
            ['challan_qty', 'challan_qty', 'text-right'],
            ['received_qty', 'received_qty', 'text-right'],
            ['received_status', 'received_status','text-center'],
            ['received_by', 'received_by','text-center'],
        );

        if(auth()->user()->hasPermissionTo('quality-ensure')){
            array_push($array, ['quality_ensure', 'quality_ensure']);
        }

        return $array;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    $title = "Gate-In List";
    $from_date = $request->filled('from_date') ? $request->input('from_date') : '';
    $to_date = $request->filled('to_date') ? $request->input('to_date') : '';
    $received_status = $request->filled('received_status') ? $request->input('received_status') : '';

    try {
        if ($request->ajax()) {
            $gateIns = GoodsReceivedNote::with([
                'relPurchaseOrder.relPurchaseOrderItems','relPurchaseOrder.unit',
                'relGoodsReceivedItems','relUsersList'
            ])
            ->whereHas('relPurchaseOrder.purchaseOrderRequisitions.requisition.requisitionItems', function($query) {
                $query->where('is_service', 0);
            })
            ->when(!auth()->user()->hasRole('Gate Permission'), function($query) {
                $query->whereHas('relPurchaseOrder.purchaseOrderRequisitions', function($query) {
                    $query->whereIn('hr_department_id', auth()->user()->priorities->pluck('hr_department_id')->toArray())
                        ->orWhere('hr_department_id', 0);
                });
            })
            // ->when(auth()->user()->hasRole('Gate Permission'), function($query) {
            //     $query->whereHas('relPurchaseOrder', function($query){
            //         $query->whereIn('hr_unit_id', auth()->user()->priorities->pluck('hr_unit_id')->toArray());
            //     });
            // })
            ->when(!empty($from_date), function($query) use($from_date) {
                $query->whereDate('received_date', '>=', $from_date);
            })
            ->when(!empty($to_date), function($query) use($to_date) {
                $query->whereDate('received_date', '<=', $to_date);
            })
            ->when(!empty($received_status), function($query) use($received_status) {
                $query->where('received_status', $received_status);
            })
            ->when(!datatableOrdering(), function($query) {
                $query->orderBy('created_at', 'desc');
            });

            return Datatables::of($gateIns)
                ->addIndexColumn()
                ->addColumn('PO_reference', function($grn) {
                    return '<a href="javascript:void(0)" class="btn btn-link btn-xs" onclick="purchaseOrderDetails($(this))" data-src="'.route('pms.purchase.order-list.show', [$grn->relPurchaseOrder->id, 'without_price' => 1]).'" data-title="Purchase Order Details">'.$grn->relPurchaseOrder->reference_no.'</a>';
                })
                ->filterColumn('PO_reference', function ($query, $keyword) {
                    $query->whereHas('relPurchaseOrder', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orWhere('reference_no', 'LIKE', '%'.$keyword.'%');
                })
                ->addColumn('unit', function($grn) {
                    return $grn->relPurchaseOrder->unit->hr_unit_short_name;
                })
                ->filterColumn('unit', function ($query, $keyword) {
                    $query->whereHas('relPurchaseOrder.unit', function ($query) use($keyword) {
                        $query->where(function($u){
                            $u->where('hr_unit_short_name', 'LIKE', '%'.$keyword.'%')->orWhere('hr_unit_name', 'LIKE', '%'.$keyword.'%');
                        });
                    });

                })
                ->orderColumn('PO_reference', function ($query, $order) {
                    return pleaseSortMe($query, $order, PurchaseOrder::select('purchase_orders.reference_no')
                        ->whereColumn('purchase_orders.id', 'goods_received_notes.purchase_order_id')
                    );
                })
                ->addColumn('PO_date', function($grn) {
                    return date('Y-m-d', strtotime($grn->relPurchaseOrder->po_date));
                })
                ->filterColumn('PO_date', function ($query, $keyword) {
                    $query->whereHas('relPurchaseOrder', function ($query) use($keyword) {
                        $query->where('po_date', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('PO_reference', function ($query, $order) {
                    return pleaseSortMe($query, $order, PurchaseOrder::select('purchase_orders.po_date')
                        ->whereColumn('purchase_orders.id', 'goods_received_notes.purchase_order_id')
                        ->take(1)
                    );
                })
                ->addColumn('gate_in_reference', function($grn) {
                    return '<div style="width: 100%">
                                <div style="width: 90%;float: left;clear:right">
                                    <a href="javascript:void(0)" class="text-primary" style="text-decoration:none;" onclick="showGateInPODetails($(this))" data-src="'.route('pms.grn.grn-process.show',[$grn->id, 'without_price' => 1]).'" data-title="Gate In Details">'.$grn->reference_no.'</a>
                                </div>
                                <div style="width: 10%;float: left;clear:right">
                                    <a class="btn btn-primary btn-xs" href="'. url('pms/grn/gate-in-slip/'.$grn->purchase_order_id.'?grn='.$grn->id) .'" target="_blank" style="margin-top: 7.5px"><i class="la la-print"></i></a>
                                </div>
                            </div>';
                })
                ->filterColumn('gate_in_reference', function ($query, $keyword) {
                    $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('gate_in_reference', function ($query, $order) {
                    return $query->orderBy('reference_no', $order);
                })
                ->addColumn('gate_in_date', function($grn) {
                    return date('d-M-Y h:i:s A', strtotime($grn->created_at));
                })
                ->filterColumn('gate_in_date', function ($query, $keyword) {
                    $query->where('created_at', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('gate_in_date', function ($query, $order) {
                    return $query->orderBy('created_at', $order);
                })
                ->addColumn('challan_qty', function($grn) {
                    return $grn->relGoodsReceivedItems->sum('challan_qty');
                })
                ->addColumn('received_qty', function($grn) {
                    return $grn->relGoodsReceivedItems->sum('qty');
                })
                ->editColumn('received_status', function($grn) {
                    if($grn->received_status == 'partial'){
                        return '<a class="btn btn-warning btn-xs">Partial</a>';
                    } elseif($grn->received_status == 'full'){
                        return '<a class="btn btn-success btn-xs">Full</a>';
                    } else {
                        return '<a class="btn btn-dark btn-xs">'.ucwords($grn->received_status).'</a>';
                    }
                })
                ->addColumn('received_by', function($grn) {
                    return $grn->relUsersList->name ?? '';
                })
                ->filterColumn('received_by', function ($query, $keyword) {
                    $query->whereHas('relUsersList', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('quality_ensure', function($grn) {
                    if($grn->relGoodsReceivedItems()->whereIn('quality_ensure',['pending'])->count() > 0) {
                        if(auth()->user()->hasPermissionTo('quality-ensure')) {
                            return '<a href="'.route('pms.quality.ensure.check',$grn->id).'" title="Quality Ensure" class="btn btn-success btn-xs"><i class="las la-check-circle"> '. __('Quality Ensure').'</i></a>';
                        }
                    } else {
                        if(!isSupplierRating('goods_received_notes',$grn->id, 'qc') && in_array((isset($grn->relPurchaseOrder->relQuotation->type) ? $grn->relPurchaseOrder->relQuotation->type : ''), ['manual','online'])) {
                            return '<a href="'.url('pms/supplier/rating/'.$grn->relPurchaseOrder->relQuotation->supplier_id.'/'.$grn->id).'?table=goods_received_notes&field='.$grn->id.'&type=qc" class="btn btn-info btn-xs">Ratings</a>';
                        }
                    }
                })
                ->rawColumns(['PO_reference', 'gate_in_reference', 'received_status', 'quality_ensure'])
                ->toJson();
        }

        return view('pms.backend.pages.grn.index', [
            'title' => $title,
            'from_date' => $from_date,
            'to_date' => $to_date,
            'received_status' => $received_status,
            'headerColumns' => $this->headerColumns()
        ]);
    } catch (\Throwable $th) {
        return $this->backWithError($th->getMessage());
    }
    }

    public function grnProcessSearch(Request $request)
    {
        $response = [];

        $from_date=date('Y-m-d', strtotime($request->from_date));
        $to_date=date('Y-m-d', strtotime($request->to_date));
        $received_status=$request->received_status;

        $purchaseOrder=PurchaseOrder::with('relPurchaseOrderItems','relGoodReceiveNote','relGoodReceiveNote.relGoodsReceivedItems')
            ->where('is_send','yes')
            ->whereHas('relGoodReceiveNote',function ($query){
               return $query->whereRaw('purchase_orders.id=goods_received_notes.purchase_order_id');
            })
            ->when(!auth()->user()->hasRole('Gate Permission'), function($query){
                return $query->when(auth()->user()->hasRole('Department-Head'), function($query){
                    return $query->whereHas('purchaseOrderRequisitions', function($query){
                        return $query->where('hr_department_id', auth()->user()->employee->as_department_id);
                    });
                })
                ->when(!auth()->user()->hasRole('Department-Head'), function($query){
                    return $query->whereHas('purchaseOrderRequisitions', function($query){
                        return $query->where('hr_department_id', 0);
                    });
                });
            })
            ->when(auth()->user()->hasRole('Gate Permission'), function($query){
                return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
            })
            ->when(isset($received_status), function($query) use($received_status){
                    return $query->whereHas('relGoodReceiveNote', function($query) use($received_status){
                        return $query->where('received_status', $received_status);
                    });
            })
            ->whereDate('po_date', '>=', $from_date)
            ->whereDate('po_date', '<=', $to_date)
            ->orderBy('id','desc')
            ->paginate(30);

        try {
            if(count($purchaseOrder)>0)
            {
                $body = \Illuminate\Support\Facades\View::make('pms.backend.pages.grn.grn-list-search',
                    ['purchaseOrder'=> $purchaseOrder,'received_status'=>$received_status]);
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
    public function poListIndex()
    {
        try{

            // $title="(Gate-In) Purchase Order List";
            // $data = PurchaseOrder::with('relPurchaseOrderItems','relGoodReceiveNote','relGoodReceiveNote.relGoodsReceivedItems')
            //     ->when(request()->has('from_date') && request()->has('to_date'), function($query){
            //         return $query->where(\DB::raw('substr(`po_date`, 1, 10)'), '>=', date('Y-m-d', strtotime(request()->get('from_date'))));
            //     })
            //     ->when(request()->has('to_date'), function($query){
            //         return $query->where(\DB::raw('substr(`po_date`, 1, 10)'), '<=', date('Y-m-d', strtotime(request()->get('to_date'))));
            //     })
            //     ->when(isset(auth()->user()->employee->as_unit_id), function($query){
            //         return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
            //     })
            //     ->where('is_send','yes')
            //     ->orderBy('id','desc')
            //     ->paginate(30);

            // if (count($data)>0){
            //     calculateGrnQtyAgainstPurchaseOrder($data);
            // }
            // return view('pms.backend.pages.grn.po-index',compact('title','data'));

            $title="Gate In/Out";

            return view('pms.backend.pages.grn.scan',compact('title'));

        }catch(\Throwable $th){
            return $this->backWithWarning($th->getMessage());
        }
    }

    public function scan(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'po_reference' => 'required'
        ]);

        if($request->type == "in"){
            $order = PurchaseOrder::with('amends')->where([['reference_no', $request->po_reference],['is_service','<>',1]])
            ->first();
            if(isset($order->id)){
                if(!$order->amends->isEmpty())
                {
                    $last_amend = collect($order->amends)->sortByDesc('amend_no')->first();
                    if($last_amend->lock_status == 1 && $last_amend->approval_status == 5)
                    {
                        if($last_amend->gate_in_status != 2)
                        {
                            return redirect('pms/grn/grn-list/create/'.$order->id);
                        }else{
                            return $this->backWithError('The purchase last amend '.$last_amend->amend_no.' gate in fully complete');
                        }
                    }else{
                        return $this->backWithError('The purchase last amend '.$last_amend->amend_no.' not approved');
                    }
                }else{
                    if($order->is_send == 'yes')
                    {
                        return redirect('pms/grn/grn-list/create/'.$order->id);
                    }else{
                        return $this->backWithError('The purchase has not yet been sent for gate entry. Please contact the responsible person to ensure it is dispatched!');
                    }
                }

            }
            return $this->backWithError('Purchase order not found!');
        }else{
            $order = PurchaseOrder::whereHas('relGoodReceiveNote.relGoodsReceivedItems.relPurchaseOrderReturns', function($query) use($request){
                return $query->where('code', $request->po_reference);
            })->first();
            if(isset($order->id)){
                return redirect('pms/grn/gate-out/'.$order->id.'?code='.$request->po_reference);
            }
            return $this->backWithError('Return/Replace Data not found!');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        try{

            $po = PurchaseOrder::with('amends')->findOrFail($id);

            if($po->project_id && !$po->amends->isEmpty())
            {
                $last_amend = collect($po->amends)->sortByDesc('amend_no')->first();
                if($last_amend->lock_status != 1 && $last_amend->approval_status != 5)
                {
                    return $this->backWithError("No Available Data Found!");
                }
                $purchaseOrder = PurchaseOrder::with([
                    'Unit','relGoodReceiveNote',
                    'relPurchaseOrderItems.relReceiveProduct',
                    'relPurchaseOrderItems.relMaterial',
                    'relPurchaseOrderItems.relProduct.category.category',
                    'relPurchaseOrderItems.relProduct.productUnit',
                    'relPurchaseOrderItems.relProduct.attributes.attributeOption.attribute',
                    'relQuotation.relSuppliers',
                    'purchaseOrderRequisitions','amends',
                    'relPurchaseOrderItems.mconTradingItems'
                ])->findOrFail($id);
            }else{
                $last_amend = [];
                if($po->is_send != 'yes' && !in_array($po->send_to_gate_in,[1,2]))
                {
                    return $this->backWithError("No Available Data Found!");
                }
                $purchaseOrder = PurchaseOrder::with([
                    'Unit','relGoodReceiveNote',
                    'relPurchaseOrderItems.relReceiveProduct',
                    'relPurchaseOrderItems.relMaterial',
                    'relPurchaseOrderItems.relProduct.category.category',
                    'relPurchaseOrderItems.relProduct.productUnit',
                    'relPurchaseOrderItems.relProduct.attributes.attributeOption.attribute',
                    'relQuotation.relSuppliers',
                    'purchaseOrderRequisitions','amends',
                    'relPurchaseOrderItems.mconTradingItems'
                ])->findOrFail($id);

            }
            // ->whereHas('purchaseOrderRequisitions.requisition.requisitionItems.product', function($query){
            //     return $query->where('is_service', 0);
            // })
            // ->orWhereHas('purchaseOrderRequisitions.requisition.requisitionItems.material', function($query){
            //     return $query->where('is_service', 0);
            // })
            // ->where([
            //     'id' => $id,
            //     'is_send' => 'yes'
            // ])
            // ->whereIn('send_to_gate_in',[1,2])
            // ->first();

            if(!isset($purchaseOrder->id)){
                return $this->backWithError("No Available Data Found!");
            }

            if( $purchaseOrder->type == 2)
            {
                return $this->backWithError("Service IJO/PO is restricted from gate entry");
            }

            $requisition = Requisition::with('requisitionItems')->find( $purchaseOrder->purchaseOrderRequisitions[0]['requisition_id']);
            if (count($purchaseOrder->relGoodReceiveNote)>0){
                if($last_amend)
                {
                    $grnQty = $purchaseOrder->relPurchaseOrderItems->where('po_amend_id',$last_amend->id)->each(function ($item,$i)use($purchaseOrder,$last_amend){
                        $purchaseOrder->relGoodReceiveNote->where('po_amend_id',$last_amend->id)->each(function ($grnItem, $k)use($item){
                            $item['grn_qty']+= $grnItem->relGoodsReceivedItems->where('product_id',$item->product_id)->sum('qty') > 0 ? $grnItem->relGoodsReceivedItems->where('product_id',$item->product_id)->sum('qty') : $grnItem->relGoodsReceivedItems->where('product_id',$item->product_id)->sum('challan_qty');
                        });
                    });
                }else{
                    $grnQty = $purchaseOrder->relPurchaseOrderItems->each(function ($item,$i)use($purchaseOrder){
                        $purchaseOrder->relGoodReceiveNote->each(function ($grnItem, $k)use($item){
                            $item['grn_qty']+= $grnItem->relGoodsReceivedItems->where('product_id',$item->product_id)->sum('qty') > 0 ? $grnItem->relGoodsReceivedItems->where('product_id',$item->product_id)->sum('qty') : $grnItem->relGoodsReceivedItems->where('product_id',$item->product_id)->sum('challan_qty');
                        });
                    });
                }

            }

            //return $purchaseOrder;
            $gateOuts = PurchaseReturn::with([
                'gateOuts',
                'relGoodsReceivedItems.relGoodsReceivedNote',
            ])
            ->whereHas('relGoodsReceivedItems.relGoodsReceivedNote', function($query) use($purchaseOrder){
                return $query->where('purchase_order_id', $purchaseOrder->id);
            })
            ->where('status', 'return-change')
            ->get();

            $available = 0;
            if(isset($gateOuts[0])){
                foreach($gateOuts as $key => $gateOut){
                    $available += ($gateOut->gateOuts->sum('qty')-$gateOut->received_qty);
                }
            }

            if($available <= 0){
                $result = $this->checkOrderQtyAndReceiveQty($purchaseOrder);
                if ($result==-1){
                    return $this->backWithWarning('Received qty can not be greater than purchase order qty');
                }elseif ($result==0){
                    return $this->backWithWarning('Total Product (s) Already Received');
                }
            }

            $title = "Gate-In Recieve";
            $replacements = [
                'MBM-2' => 'MBM2',
                'CEW-1' => 'CEW1',
                'FCL-1' => 'FCL1',
                'FCL-2' => 'FCL2',
                'CEW-2' => 'CEW2'
            ];
            $prefix = 'GATE-IN-'.date('y', strtotime(date('Y-m-d'))).'-'.(str_replace(array_keys($replacements), array_values($replacements), $purchaseOrder->Unit->hr_unit_short_name)).'-';

            return view('pms.backend.pages.grn.create',compact('title','purchaseOrder','prefix', 'gateOuts','requisition','last_amend'));

        }catch(Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function checkOrderQtyAndReceiveQty($purchaseOrder){
        $totalReceiveQty=0;
        foreach ($purchaseOrder->relGoodReceiveNote as $grn){
            $totalReceiveQty+=$grn->relGoodsReceivedItems->sum('qty');
        }
        $totalOrderQty=$purchaseOrder->relPurchaseOrderItems->sum('qty');
        return ($totalOrderQty<=>$totalReceiveQty);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(DB::table('pms.goods_received_notes')->where('purchase_order_id', $request->purchase_order_id)->where('challan', $request->challan)->exists()){
            return $this->backWithWarning('Challan no already in use for this order, try again with different challan no.');
        }
        // dd($request->all());
        $this->validate($request, [
            // 'received_date' => 'required|date',
            // 'reference_no'  => "required|unique:pms.goods_received_notes|max:100",
            'challan'  => "required|max:100",
            'delivery_by'  => "nullable|max:200",
            'note'  => "nullable|max:500",
            'total_price'  => "required",
            'gross_price'  => "required",
            // 'challan_file' => 'image|mimes:jpeg,jpg,png,gif,pdf|nullable|max:5048',
        ]);

        if(!isset($request->product_id[0])){
            $this->validate($request, [
                'replace_qty' => 'required',
                'replace_qty.*' => 'required',
            ]);
        }
        $purchaseOrder=PurchaseOrder::findOrFail($request->purchase_order_id);
        // return $purchaseOrder;
        DB::beginTransaction();
        try{
            $prefix = $request->prefix;

            $refNo = uniqueCode(23,$prefix,'pms.goods_received_notes','id');

            if(GoodsReceivedNote::where('reference_no',$refNo)->exists())
            {
                $ref_no = explode('-',$refNo);
                $refNo = $ref_no[0].'-'.$ref_no[1].'-'.$ref_no[2].'-'.$ref_no[3].'-'.($ref_no+1);
            }
            $challanFile='';
            if ($request->hasFile('challan_file')){
                $challanFile=$this->fileUpload($request->file('challan_file'),'upload/grn/challan-file');
            }

            $gprefix='GRN-'.date('y', strtotime(date('Y-m-d'))).'-'.explode('-',$refNo)[3].'-';
            $grnReferenceNo=uniqueCode(20,$gprefix,'pms.goods_received_notes','id');
            if(isset($request->product_id[0])){
                foreach ($request->product_id as $key=>$productId){
                    if ($request->qty[$productId]!=0) {
                        // $sub_total = number_format($request->unit_price[$productId] * $request->qty[$productId],4,'.','');
                        // $discount_percentage = $request->discount_percentage[$productId];
                        // $discount = $sub_total * ($discount_percentage > 0 ? $discount_percentage/100 : 0);
                        // $vat_percentage = $request->vat_percentage[$productId];
                        // $vat = ($sub_total - $discount) * ($vat_percentage > 0 ? $vat_percentage/100 : 0);
                        $sub_total = 0;
                        $discount_percentage = $request->discount_percentage[$productId];
                        $discount = 0;
                        $vat_percentage = $request->vat_percentage[$productId];
                        $vat = $vat_percentage > 0 ? 0 : $request->vat;
                        $goodsReceiveItems[] = [
                            'goods_received_note_id' => '',
                            'product_id' => $productId,
                            'unit_amount' => $request->unit_price[$productId],
                            'challan_qty' => $request->qty[$productId],
                            'qty' => 0,
                            'sub_total' => $sub_total,
                            'discount_percentage' => $discount_percentage,
                            'discount' => $discount,
                            'vat_percentage' => $vat_percentage,
                            'vat' => $vat,
                            'total_amount' => number_format(($sub_total - $discount) + $vat,2,'.',''),
                        ];
                    }
                }
            }

            $total_price = collect($goodsReceiveItems)->sum('sub_total');
            $discount = collect($goodsReceiveItems)->sum('discount');
            $vat = collect($goodsReceiveItems)->sum('vat');
            $gross_price = collect($goodsReceiveItems)->sum('total_amount');

            // dd($goodsReceiveItems,$total_price,$discount,$vat,$gross_price);
            $goodsReceivedNote=GoodsReceivedNote::create(
                [
                    'purchase_order_id'=>$request->purchase_order_id,
                    'po_amend_id' => isset($request->po_amend_id) ? $request->po_amend_id : null,
                    'reference_no'=>$refNo,
                    'grn_reference_no'=>$grnReferenceNo,
                    'challan'=>$request->challan,
                    'challan_file'=>$challanFile,
                    'total_price'=>$total_price,
                    'discount'=>$discount,
                    'vat'=> $vat,
                    'gross_price'=>$gross_price,
                    'received_date'=>date('Y-m-d H:i:s'),
                    'delivery_by'=>$request->delivery_by,
                    'receive_by'=>auth()->user()->id,
                    'note '=>$request->note,
                    'created_by'=>auth()->user()->id,
                ]
            );
            // dd($goodsReceivedNote->id);
            $goodsReceiveItems = collect($goodsReceiveItems)->map(function($q) use ($goodsReceivedNote){
                $q['goods_received_note_id'] = $goodsReceivedNote->id;
                return $q;
            })->all();
            // dd($goodsReceiveItems);

            if(isset($request->replace_qty) && is_array($request->replace_qty) && count($request->replace_qty) > 0){
                foreach($request->replace_qty as $purchase_return_id => $replace_qty){
                    if($replace_qty > 0){
                        $purchaseReturn = PurchaseReturn::find($purchase_return_id);
                        $goodsReceiveItems[] = [
                            'goods_received_note_id' => $goodsReceivedNote->id,
                            'product_id' => $purchaseReturn->relGoodsReceivedItems->product_id,
                            'unit_amount' => 0,
                            'qty' => $replace_qty,
                            'sub_total' => 0,
                            'discount_percentage' => 0,
                            'discount' => 0,
                            'vat_percentage' => 0,
                            'vat' => 0,
                            'total_amount' => 0,
                        ];
                    }
                }
            }

            GoodsReceivedItem::insert($goodsReceiveItems);

            if($request->po_amend_id)
            {
                $amend_product_gate_in_qty = DB::table('pms.goods_received_items as gri')
                ->join('pms.goods_received_notes as grn','gri.goods_received_note_id','grn.id')
                ->where('grn.po_amend_id',$request->po_amend_id)
                ->sum('gri.challan_qty');
                $po_amend = PurchaseOrderAmend::with('products')->findOrFail($request->po_amend_id);
                $po_amend->update(['gate_in_status' =>  $amend_product_gate_in_qty == collect($po_amend->products)->sum('qty') ? 2 : 1]);
            }

            if(isset($request->replace_qty) && is_array($request->replace_qty) && count($request->replace_qty) > 0){
                foreach($request->replace_qty as $purchase_return_id => $replace_qty){
                    if($replace_qty > 0){
                        $purchaseReturn = PurchaseReturn::find($purchase_return_id);
                        $purchaseReturn->received_qty = ($purchaseReturn->received_qty+$replace_qty);
                        $purchaseReturn->save();
                    }
                }
            }else{
                $result = $this->changeReceiveStatus($request,$goodsReceivedNote);

                if ($result === false){
                    return $this->backWithWarning('Received qty greater than purchase order qty');
                }
            }

            $message = '<span class="notification-links" data-src="'.route('pms.grn.grn-process.show',$goodsReceivedNote->id).'?view" data-title="Gate-In Details">Reference No:'.$goodsReceivedNote->reference_no.'. Waiting for the Quality Ensure.</span>';

            $storeManager = getManagerInfo('Store-Manager',$purchaseOrder->hr_unit_id);
            if($storeManager > 0){
                CreateOrUpdateNotification('',$storeManager, $message,'unread','send-to-store','');
            }

            $departmentHead = getDepartmentHeadInfo($purchaseOrder->hr_unit_id, $purchaseOrder->purchaseOrderRequisitions[0]->hr_department_id);
            if($departmentHead > 0){
                CreateOrUpdateNotification('',$departmentHead, $message,'unread','send-to-department-head','');
            }


            DB::commit();
            return  redirect()->to('pms/grn/grn-process')->with("Successfully Gate In. Gate In No $goodsReceivedNote->reference_no");

            // $this->redirectBackWithSuccess('Successfully Gate In By Gate Manager.','pms.grn.grn.process');

        }catch (Exception $e){
            DB::rollback();
            return $this->backWithError($e->getMessage());
        }

    }

    public function changeReceiveStatus($request,$goodsReceivedNote){

        $purchaseOrder=PurchaseOrder::with('relPurchaseOrderItems')->findOrFail($request->purchase_order_id);

        $totalOrderQty=$purchaseOrder->relPurchaseOrderItems->sum('qty');

        $grns = GoodsReceivedNote::with('relGoodsReceivedItems')
            ->whereIn('purchase_order_id',[$request->purchase_order_id])->get();

        $totalReceiveQty=0;
        foreach ($grns as $grn){
            $totalReceiveQty+=$grn->relGoodsReceivedItems->sum('qty');
        }

        if ($totalOrderQty<$totalReceiveQty){
            return false;
        }

        if ($totalOrderQty==$totalReceiveQty){
            $goodsReceivedNote->update(['received_status'=>'full']);
            return true;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $response=[];

        try{

            $modal = GoodsReceivedNote::with([
                'relPurchaseOrder.relQuotation.relSuppliers.SupplierRatings',
                'relPurchaseOrder.relQuotation.exchangeRate.currency',
                'relPurchaseOrder.unit','relUsersList',
                'relGoodsReceivedItems.relProduct.productUnit',
                'relGoodsReceivedItems.relProduct.category.category',
                'relGoodsReceivedItems.relProduct.attributes.attributeOption.attribute',
            ])->findOrFail($id);

            $requisitionId = optional($modal->relPurchaseOrder->purchaseOrderRequisitions->first())->requisition_id;

            $get_requisition = $requisitionId
                ? Requisition::with('requisitionItems')->find($requisitionId)
                : null;

            if ($modal) {
                $body = \Illuminate\Support\Facades\View::make('pms.backend.pages.grn.show',
                    [
                        'grn'=> $modal,
                        'requisition' => $get_requisition,
                        'without_price' => request()->has('without_price') && request()->without_price == 1 ? 1 : 0
                    ]);
                $contents = $body->render();

                if(request()->has('view')){
                    return $contents;
                }

                $response['result'] = 'success';
                $response['body'] = $contents;
                $response['message'] = 'Successfully Generated PO';
            }else{
                $response['result'] = 'error';
                $response['message'] = 'GRN not found!!';
            }

        }catch(\Throwable $th){
            $response['result'] = 'error';
            $response['message'] = $th->getMessage();
        }

        return $response;
    }

    public function purchaseOrderListAgainstGrnHeaderColumns($value='')
    {
        return array(
            ['SL', 'SL', 'text-center'],
            ['PO_date', 'PO_date', 'text-center'],
            ['supplier', 'supplier', 'text-center'],
            ['reference', 'reference', 'text-center'],
            ['PO_qty', 'PO_qty', 'text-right'],
            ['gate_in_qty', 'gate_in_qty', 'text-right'],
            ['receive_status', 'receive_status', 'text-center'],
            ['options', 'options', 'text-center'],
        );
    }

    public function purchaseOrderListAgainstGrn(){
        try{
            $purchaseOrdersAgainstGrn = PurchaseOrder::with([
                'relPurchaseOrderItems',
                'relGoodReceiveNote.relGoodsReceivedItems',
                'relQuotation.relSuppliers'
            ])
            ->where('is_send','yes')
            ->whereHas('relGoodReceiveNote',function ($query){
                $query->whereRaw('purchase_orders.id=goods_received_notes.purchase_order_id');
            })
            ->when(isset(auth()->user()->employee->as_unit_id), function($query){
                return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
            })
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return DataTables::of($purchaseOrdersAgainstGrn)
                    ->addIndexColumn()
                    ->addColumn('PO_date', function($po){
                        return isset($po->po_date) ? date('Y-m-d', strtotime($po->po_date)) : '';
                    })
                    ->filterColumn('PO_date', function ($query, $keyword) {
                        return $query->where('po_date', 'LIKE', '%'.$keyword.'%');
                    })
                    ->addColumn('supplier', function($po){
                        return isset($po->relQuotation->relSuppliers->sup_name)?$po->relQuotation->relSuppliers->sup_name.' ('.$po->relQuotation->relSuppliers->sup_code.')':'';
                    })
                    ->filterColumn('supplier', function ($query, $keyword) {
                        return $query->whereHas('relQuotation.relSuppliers', function($query) use($keyword){
                            return $query->where(function($query) use($keyword){
                                return $query->where('sup_name', 'LIKE', '%'.$keyword.'%')
                                             ->orWhere('sup_code', 'LIKE', '%'.$keyword.'%');
                            });
                        });
                    })
                    ->addColumn('reference', function($po){
                        return '<a href="javascript:void(0)" class="btn btn-link" onclick="showPODetails($(this))" data-src="'.route('pms.purchase.order-list.show',[$po->id, 'without_price' => 1]).'">'.$po->reference_no.'</a>';
                    })
                    ->filterColumn('reference', function ($query, $keyword) {
                        return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->addColumn('PO_qty', function($po){
                        return $po->relPurchaseOrderItems->sum('qty');
                    })
                    ->addColumn('gate_in_qty', function($po){
                        if (isset($po->relGoodReceiveNote[0])){
                            $po->relGoodReceiveNote->each(function ($item,$i){
                                $item['grn_qty']= $item->relGoodsReceivedItems->sum('qty');
                            });
                            return $po->relGoodReceiveNote->sum('grn_qty');
                        }
                    })
                    ->addColumn('receive_status', function($po){
                        $total_grn_qty = 0;
                        if (isset($po->relGoodReceiveNote[0])){
                            $po->relGoodReceiveNote->each(function ($item,$i){
                                $item['grn_qty']= $item->relGoodsReceivedItems->sum('qty');
                            });
                            $total_grn_qty = $po->relGoodReceiveNote->sum('grn_qty');
                        }
                        if($po->relPurchaseOrderItems->sum('qty') == $total_grn_qty){
                            return '<button class="btn btn-success btn-xs">Full Received</button>';
                        }else{
                            return '<button class="btn btn-warning btn-xs">Partial Received</button>';
                        }
                    })
                    ->addColumn('options', function($po){
                        return '<a href="'.route('pms.grn.grn-process.index').''.'?po_id='.$po->id.'" target="_blank" class="btn btn-xs btn-success" data-toggle="tooltip" title="Click here to Grn List" > Gate-In('.$po->relGoodReceiveNote->count().') </a>
                            <a class="btn btn-primary btn-xs" href="'. url('pms/grn/gate-in-slip/'.$po->id) .'" target="_blank"><i class="la la-print"></i></a>';
                    })
                    ->rawColumns(['reference','receive_status','options'])
                    ->toJson();
            }

            return view('pms.backend.pages.grn.po-list-against-grn',[
                'title' => "Purchase Order List Against GRN",
                'headerColumns' => $this->purchaseOrderListAgainstGrnHeaderColumns()
            ]);
        }catch(\Throwable $th){
            return $this->backWithWarning($th->getMessage());
        }
    }
}
