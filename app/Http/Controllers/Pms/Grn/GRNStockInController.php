<?php

namespace App\Http\Controllers\Pms\Grn;

use Carbon\Carbon;
use DB, Auth, DataTables;
use Illuminate\Http\Request;
use App\Models\PmsModels\Product;
use App\Models\MconTrading\Product as MConItem;
use App\Models\Inventory\MrCatItem;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Warehouses;
use Illuminate\Support\Facades\Mail;
use App\Models\PmsModels\Requisition;
use App\Models\PmsModels\QuotationsItems;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\PurchaseOrderAmend;
use App\Models\FixedAssets\FixedAssetHistory;
use App\Models\FixedAssets\FixedAssetLocation;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Models\PmsModels\InventoryModels\InventoryActionControl;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\Hr\Unit;
use App\Models\BillTracking\BillReceive;
use App\Services\Finance\FinanceService;

class GRNStockInController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['PO_reference', 'PO_reference', 'text-left'],
            ['gate_in_reference', 'gate_in_reference', 'text-left'],
            ['gate_in_date', 'gate_in_date', 'text-center'],
            ['gate_in_qty', 'gate_in_qty', 'text-right'],
            ['approved_qty', 'approved_qty', 'text-right'],
            ['return_qty', 'return_qty', 'text-right'],
            ['replace_qty', 'replace_qty', 'text-right'],
            ['received_status', 'received_status', 'text-center'],
            ['GRN', 'GRN','text-center'],
        );
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            if (request()->ajax()) {
                $userUnits = auth()->user()->priorities->pluck('hr_unit_id')->toArray();
                $items = GoodsReceivedNote::with([
                    'relPurchaseOrder',
                    'relGoodsReceivedItems.relGoodsReceivedItemStockIn'
                ])
                // ->whereHas('relPurchaseOrder', function($query){
                //     return $query->where('is_send', 'yes');
                // })
                // ->when(isset(auth()->user()->employee->as_unit_id), function($query) use($userUnits){
                //     return $query->whereHas('relPurchaseOrder', function($query) use($userUnits){
                //         return $query->whereIn('hr_unit_id', $userUnits);
                //     });
                // })
                ->whereHas('relGoodsReceivedItems.relGoodsReceivedItemStockIn', function($query){
                    return $query->where('is_grn_complete', 'no')
                                 ->where('received_qty', '>', 0);
                })
                ->when(!datatableOrdering(), function($query){
                    return $query->orderby('updated_at', 'desc');
                });

                $options = [
                    'grn-stock-in-list'=>auth()->user()->hasPermissionTo('grn-stock-in-list'),
                ];

                return DataTables::of($items)
                    ->addIndexColumn()
                    ->addColumn('PO_reference', function($grn){
                        return '<a href="javascript:void(0)" class="btn btn-link btn-xs" onclick="purchaseOrderDetails($(this))" data-src="'.route('pms.purchase.order-list.show', (isset($grn->relPurchaseOrder->id) ? $grn->relPurchaseOrder->id : 0)).'" data-title="Purchase Order Details">'.(isset($grn->relPurchaseOrder->reference_no) ? $grn->relPurchaseOrder->reference_no : '').'
                                        </a>';
                    })
                    ->filterColumn('PO_reference', function ($query, $keyword) {
                        return $query->whereHas('relPurchaseOrder', function ($query) use($keyword) {
                            $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('PO_reference', function ($query, $order) {
                        return pleaseSortMe($query, $order, PurchaseOrder::select('purchase_orders.reference_no')
                            ->whereColumn('purchase_orders.id', 'goods_received_notes.purchase_order_id')
                        );
                    })
                    ->addColumn('gate_in_reference', function($grn){
                        return '<a href="javascript:void(0)" class="btn btn-link btn-xs" onclick="showQCEPODetails($(this))" data-src="'.route('pms.grn.grn-process.show',$grn->id).'" data-title="Gate-In Details">'.$grn->reference_no.'
                                        </a>';
                    })
                    ->filterColumn('gate_in_reference', function ($query, $keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('gate_in_reference', function ($query, $order) {
                        return $query->orderBy('reference_no', $order);
                    })
                    ->addColumn('gate_in_date', function($grn){
                        return date('d-M-Y h:i:s A', strtotime($grn->created_at));
                    })
                    ->filterColumn('gate_in_date', function ($query, $keyword) {
                        $query->where('created_at', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('gate_in_date', function ($query, $order) {
                        return $query->orderBy('created_at', $order);
                    })
                    ->addColumn('gate_in_qty', function($grn){
                        return $grn->relGoodsReceivedItems->sum('qty');
                    })
                    ->addColumn('approved_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','approved')->sum('received_qty');
                    })
                    ->addColumn('return_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('qty')-$grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('received_qty');
                    })
                    ->addColumn('replace_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('qty')-$grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('received_qty');
                    })
                    ->editColumn('received_status', function($grn){
                        if($grn->received_status == 'partial'){
                            return '<a class="btn btn-warning btn-xs">Partial Received</a>';
                        }elseif($grn->received_status == 'full'){
                            return '<a class="btn btn-success btn-xs">Full Received</a>';
                        }else{
                            return '<a class="btn btn-dark btn-xs">'.ucwords($grn->received_status).'</a>';
                        }
                    })
                    ->addColumn('GRN', function($grn) use($options){
                        if($grn->relGoodsReceivedItems()->whereHas('relGoodsReceivedItemStockIn', function($query){
                            return $query->where('is_grn_complete','no')->where('received_qty','>', 0);
                        })->count()>0){
                            if ($options) {
                               return '<a href="'.route('pms.grn.stock.in.list', $grn->id).'" class="btn btn-success btn-xs">GRN</a>';
                            }
                        }
                    })
                    ->rawColumns(['PO_reference', 'gate_in_reference', 'received_status', 'GRN'])
                    ->make(true);
            }

            return view('pms.backend.pages.grn-stock-in.qce-list', [
                'title' => "GRN Waiting List",
                'headerColumns' => $this->headerColumns(),
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function grnHeaderColumns($value='')
    {
        return [
            ['SL', 'SL'],
            ['PO_reference', 'PO_reference', 'text-center'],
            ['GRN_reference', 'GRN_reference', 'text-center'],
            ['gate_in_reference', 'gate_in_reference', 'text-center'],
            ['grn_date', 'grn_date', 'text-center'],
            ['gate_in_qty', 'gate_in_qty', 'text-right'],
            ['approved_qty', 'approved_qty', 'text-right'],
            ['return_qty', 'return_qty', 'text-right'],
            ['replace_qty', 'replace_qty', 'text-right'],
            ['received_status', 'received_status', 'text-center'],
            ['slip', 'slip','text-center'],
            ['challan_file', 'challan_file','text-center'],
            // ['journal', 'journal','text-center'],
            ['action', 'action', 'text-center']
        ];

    }

    public function grnList()
    {
        try {
            if (request()->ajax()) {
                $userUnits = auth()->user()->priorities->pluck('hr_unit_id')->toArray();
                $items = GoodsReceivedNote::with([
                    'relPurchaseOrder',
                    'relGoodsReceivedItems',
                    'relGoodsReceivedItems.relGoodsReceivedItemStockIn'
                ])
                ->whereHas('relPurchaseOrder', function($query){
                    return $query->where('is_send', 'yes');
                })
                // ->when(isset(auth()->user()->employee->as_unit_id), function($query) use($userUnits){
                //     return $query->whereHas('relPurchaseOrder', function($query) use($userUnits){
                //         return $query->whereIn('hr_unit_id', $userUnits);
                //     });
                // })
                ->whereHas('relGoodsReceivedItems.relGoodsReceivedItemStockIn', function($query){
                    return $query->where('is_grn_complete', 'yes');
                })
                ->whereHas('relPurchaseOrder.purchaseOrderRequisitions.requisition.requisitionItems.product', function($query){
                    return $query->where('is_service', 0);
                })
                ->when(!datatableOrdering(), function($query){
                    return $query->orderby('updated_at', 'desc');
                });

                return DataTables::of($items)
                    ->addIndexColumn()
                    ->addColumn('PO_reference', function($grn){
                        return '<a href="javascript:void(0)" class="btn btn-link" onclick="purchaseOrderDetails($(this))" data-src="'.route('pms.purchase.order-list.show', (isset($grn->relPurchaseOrder->id) ? $grn->relPurchaseOrder->id : 0)).'" data-title="Purchase Order Details">'.(isset($grn->relPurchaseOrder->reference_no) ? $grn->relPurchaseOrder->reference_no : '').'
                                        </a>';
                    })
                    ->filterColumn('PO_reference', function ($query, $keyword) {
                        return $query->whereHas('relPurchaseOrder', function ($query) use($keyword) {
                            $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('PO_reference', function ($query, $order) {
                        return pleaseSortMe($query, $order, PurchaseOrder::select('purchase_orders.reference_no')
                            ->whereColumn('purchase_orders.id', 'goods_received_notes.purchase_order_id')
                        );
                    })
                    ->addColumn('GRN_reference', function($grn){
                        return '<a class="text-success" href="'.url('pms/grn-slip/'.$grn->id).'" target="_blank">'.$grn->grn_reference_no.'</a>';
                    })
                    ->filterColumn('GRN_reference', function ($query, $keyword) {
                        return $query->where('grn_reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('GRN_reference', function ($query, $order) {
                        return $query->orderby('grn_reference_no', $order);
                    })
                    ->addColumn('gate_in_reference', function($grn){
                        return '<a href="javascript:void(0)" class="btn btn-link" onclick="showGRNPODetails($(this))" data-src="'.route('pms.grn.grn-process.show',$grn->id).'" data-title="Gate-In Details">'.$grn->reference_no.'
                                        </a>';
                    })
                    ->filterColumn('gate_in_reference', function ($query, $keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('gate_in_reference', function ($query, $order) {
                        return $query->orderBy('reference_no', $order);
                    })
                    ->addColumn('grn_date', function($grn){
                        return date('Y-M-d', strtotime($grn->grn_date));
                    })
                    ->filterColumn('grn_date', function ($query, $keyword) {
                        $query->where('created_date', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('grn_date', function ($query, $order) {
                        return $query->orderBy('created_date', $order);
                    })
                    ->addColumn('gate_in_qty', function($grn){
                        return $grn->relGoodsReceivedItems->sum('qty');
                    })
                    ->addColumn('approved_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','approved')->sum('received_qty');
                    })
                    ->addColumn('return_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('qty')-$grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('received_qty');
                    })
                    ->addColumn('replace_qty', function($grn){
                        return $grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('qty')-$grn->relGoodsReceivedItems->where('quality_ensure','return-change')->sum('received_qty');
                    })
                    ->editColumn('received_status', function($grn){
                        if($grn->received_status == 'partial'){
                            return '<a class="btn btn-warning btn-xs">Partial Received</a>';
                        }elseif($grn->received_status == 'full'){
                            return '<a class="btn btn-success btn-xs">Full Received</a>';
                        }else{
                            return '<a class="btn btn-dark btn-xs">'.ucwords($grn->received_status).'</a>';
                        }
                    })
                    ->addColumn('slip', function($grn){
                        return '<a class="btn btn-success btn-xs" href="'.url('pms/grn-slip/'.$grn->id).'" target="_blank"><i class="la la-print"></i></a>';
                    })
                    ->addColumn('journal', function($grn){
                        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Finance'))
                        {
                            return '<a class="btn btn-primary btn-xs" href="javascript:void(0);" onclick="getGrnItem('.$grn->id.')" ><i class="fa fa-file"></i></a>';
                        }
                        return null;
                    })
                    ->addColumn('action', function($grn){
                        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
                        {
                            return '<a class="btn btn-warning btn-xs" href="javascript:void(0);" onclick="uploadChallan('.$grn->id.')" ><i class="fa fa-cloud-upload"></i></a>';
                        }
                        return null;
                    })
                    ->addColumn('challan_file', function($grn){
                        if($grn->challan_file)
                        {
                            return '<a class="btn btn-success btn-xs" target="_blank" href="'.asset($grn->challan_file).'" ><i class="fa fa-file-o"></i></a>';
                        }
                        return null;
                    })
                    ->rawColumns(['PO_reference', 'GRN_reference', 'gate_in_reference', 'received_status', 'slip','journal','action','challan_file'])
                    ->make(true);
            }

            return view('pms.backend.pages.grn-stock-in.grn-list', [
                'title' => "GRN List",
                'headerColumns' => $this->grnHeaderColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function grnStockInList($id)
    {
        $title = "GRN Stock In List";

        try {

            $grn = GoodsReceivedNote::with([
                'relPurchaseOrder.relQuotation.exchangeRate.currency'
            ])->find($id);
            $goodsReceiveItems = GoodsReceivedItem::where('goods_received_note_id', $id)
                ->pluck('id')
                ->all();

            $grn_stock_in_lists = GoodsReceivedItemStockIn::with([
                'relGoodsReceivedItems.relGoodsReceivedNote',
                'relGoodsReceivedItems.relMaterial',
                'relGoodsReceivedItems.mconTradingItem',
                'relGoodsReceivedItems.relProduct.productUnit',
                'relGoodsReceivedItems.relProduct.category.category',
                'relGoodsReceivedItems.relProduct.attributes.attributeOption.attribute'
            ])
            ->whereIn('goods_received_item_id', $goodsReceiveItems)
            ->where('is_grn_complete', 'no')
            ->where('received_qty', '>', 0)
            ->orderby('goods_received_item_id', 'desc')
            ->get();

            $fromDateTime = Carbon::parse($grn->created_at);
            $toDateTime = Carbon::parse(Carbon::now());
            $diff = $toDateTime->diffInHours($fromDateTime);

            if($diff <= 72)
            {
                $warehouse_ids = Auth::user()->relUsersWarehouse->pluck('id')->all();

                $purchaseOrder = PurchaseOrder::with(['purchaseOrderRequisitions' ])->find($grn->purchase_order_id);

                $requisition = Requisition::with('requisitionItems')->find($purchaseOrder->purchaseOrderRequisitions[0]['requisition_id']);
                if (count($warehouse_ids) > 0) {
                    if($requisition->type == 5){
                        $warehouses = DB::table('mcontrading.warehouses')->select('name', 'id')->get();
                    } else {
                        $warehouses = Warehouses::whereIn('id', $warehouse_ids)->select('name', 'id')->get();
                    }
                } else {
                    if($requisition->type == 5){
                        $warehouses = DB::table('mcontrading.warehouses')->select('name', 'id')->get();
                    } else {
                        $warehouses = Warehouses::select('name', 'id')->get();
                    }                    
                }

                return view('pms.backend.pages.grn-stock-in.grn-stock-in-list', compact('grn_stock_in_lists', 'title', 'warehouses', 'id', 'grn','requisition'));
            }else{
                $message = 'The Goods Received Note (GRN) time has expired. GRNs must be completed within 72 hours. The gate-in time was on '.date('d-M-Y h:i:s A',strtotime($grn->created_at));
                return $this->backWithError($message);
            }
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function grn_item($id)
    {
        $data['status'] = 'error';
        try {
            $grn = GoodsReceivedNote::with('relGoodsReceivedItems.relGoodsReceivedItemStockIn')->find($id);

            $item_id = $grn->relGoodsReceivedItems[0]->relGoodsReceivedItemStockIn[0]->id;

            $entry = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e','ei.entry_id','e.id')
            ->where([['ei.type','grn'],['ei.source',$item_id]])
            ->select('e.id','e.code')
            ->first();

            if($entry)
            {
                $data['status'] = 'success';
                $data['value'] = $entry;
            }else{
                $data['message'] = 'No journal data found!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
    //    dd($data);
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'challan_file' => 'mimes:jpeg,jpg,png,gif,pdf|required',
        ]);
        // dd($request->all());
        DB::beginTransaction();
        $grn = GoodsReceivedNote::with('relPurchaseOrder.relQuotation')->find($request->goods_received_note_id);
        $is_material = $request->is_material;
        try {
            $purchase_order_id = [];
            $stockIns = [];
            $credit = 0;
            foreach ($request->id as $key => $value) {
                $model = GoodsReceivedItemStockIn::where('id', $key)->where('is_grn_complete', 'no')->first();

                $purchaseOrder = PurchaseOrder::with(['purchaseOrderRequisitions' ])->find($model->purchase_order_id);
                $requisition = Requisition::with('requisitionItems')->find( $purchaseOrder->purchaseOrderRequisitions[0]['requisition_id']);

                if ($request->warehouse_id[$key]) {
                    if($requisition->type == 5){
                        $wareHouse = DB::table('mcontrading.warehouses')->where('id', $request->warehouse_id[$key])->first();
                    } else {
                        $wareHouse = Warehouses::findOrFail($request->warehouse_id[$key]);
                    }
                }

                if (count((array)$model) > 0) {
                    if($is_material == 1)
                    {
                        $product = MrCatItem::findOrFail($model->relGoodsReceivedItems->product_id);
                    }else{
                        if($requisition->type == 5){
                            $product = MConItem::findOrFail($model->relGoodsReceivedItems->product_id);
                        } else {
                            $product = Product::findOrFail($model->relGoodsReceivedItems->product_id);
                        }
                    }

                    new InventoryActionControl($product, $wareHouse, $model->total_amount, $model->received_qty, 'active', $model->relGoodsReceivedItems->relGoodsReceivedNote->grn_reference_no,$is_material,'');

                    $model->is_grn_complete = 'yes';
                    $model->warehouse_id = $wareHouse->id;
                    $model->transport_cost = $request->transport_cost[$key] ?? 0;
                    $model->total_amount =  $model->total_amount + $model->transport_cost;
                    if($is_material != 1)
                    {
                        $project = false;
                        if(isset($grn->relPurchaseOrder->purchaseOrderRequisitions[0])){
                            foreach ($grn->relPurchaseOrder->purchaseOrderRequisitions as $key => $por) {
                                if($por->requisition->requisitionItems->where('product_id', $model->relGoodsReceivedItems->product_id)->count() > 0){
                                    if(isset($por->requisition->projectTask->id)){
                                        $project = true;
                                    }
                                }
                            }
                        }

                        if($model->relGoodsReceivedItems->relProduct->category->is_fixed_asset == 1 || $model->relGoodsReceivedItems->relProduct->category->is_cwip == 1 || $project){
                            if($requisition->type == 5){
                                $category_id = $model->relGoodsReceivedItems->mconTradingItem->category->id;
                            } else {
                                $category_id = $model->relGoodsReceivedItems->relProduct->category->parent_id;
                            }
                            $fixedAssetLocation = \App\Models\FixedAssets\FixedAssetLocation::where([
                                'unit_id' => $model->relPurchaseOrder->hr_unit_id,
                                'category_id' => $category_id,
                            ])->first();
                            $model->fixed_asset_location_id = (isset($fixedAssetLocation->id) ? $fixedAssetLocation->id : 0);
                        }
                    }


                    $model->save();

                    $credit += $model->total_amount;

                    array_push($stockIns, $model->id);
                    array_push($purchase_order_id, $model->purchase_order_id);
                } else {
                    return $this->backWithError('Data not found.!!');
                }
            }

            // $goodsReceivedNote = GoodsReceivedNote::where('id', $request->goods_received_note_id)->first();
            if ($request->hasFile('challan_file')) {
                if (!empty($grn->challan_file)) {
                    unlink(public_path($grn->challan_file));
                }
                $grnItems = DB::table('pms.goods_received_items as gri')
                ->join('pms.goods_received_items_stock_in as grn','gri.id','grn.goods_received_item_id')
                ->where('gri.goods_received_note_id',$grn->id)
                ->get();
                $grn->gross_price = collect($grnItems)->sum('total_amount');
                $grn->transport_cost = collect($grnItems)->sum('transport_cost');
                $grn->grn_status = 1;
                $grn->grn_by = auth()->user()->id;
                $grn->grn_date = date('Y-m-d H:i:s');
                $grn->challan_file = $this->fileUpload($request->file('challan_file'), 'upload/grn/challan-file');
                $grn->save();

                if($grn->po_amend_id)
                {
                    PurchaseOrderAmend::findOrFail($grn->po_amend_id)->update(['grn_status' => 1]);
                }
            }

            // dd($stockIns,$grn,$request->all());
            $entry = $this->runLedgerQueries($stockIns, $grn);

            if($entry['success'] == true)
            {
                if(isset($purchase_order_id[0]) && $entry['success']){
                    foreach($purchase_order_id as $key => $po_id){
                        $purchaseOrder = PurchaseOrder::with('relQuotation')->findOrFail($po_id);
                        // $purchaseOrder->is_send = 'yes';
                        // $purchaseOrder->save();
                        \App\Models\PmsModels\Purchase\PurchaseOrderEntry::updateOrCreate([
                            'supplier_id' =>  $purchaseOrder->relQuotation->supplier_id,
                            'purchase_order_id' => $po_id,
                            'type' => 'grn',
                            'entry_id' => $entry['entry']->id,
                        ],[
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }

                if(isset($stockIns[0]) && $is_material != 1){
                    $project = isset($grn->relPurchaseOrder->purchaseOrderRequisitions[0]->requisition->projectTask->id);
                    foreach($stockIns as $key => $stock_in_id){
                        $stockIn = GoodsReceivedItemStockIn::where('id', $stock_in_id)->where('is_grn_complete', 'yes')->first();
                        $capitalize = true;
                        if($requisition->type <> 5){
                            if($project){
                                if($stockIn->relGoodsReceivedItems->relProduct->category->is_cwip == 1){
                                    $capitalize = false;
                                }
                            }else{
                                if($stockIn->relGoodsReceivedItems->relProduct->category->is_fixed_asset == 0){
                                    $capitalize = false;
                                }
                            }    
                        }
                        

                        // return [
                        //     'project' => $project,
                        //     'is_cwip' => ($stockIn->relGoodsReceivedItems->relProduct->category->is_cwip == 1),
                        //     'is_fixed_asset' => ($stockIn->relGoodsReceivedItems->relProduct->category->is_fixed_asset == 1),
                        //     'capitalize' => $capitalize,
                        // ];

                        if($requisition->type <> 5 && $capitalize && $stockIn->received_qty > 0){
                            $batch = FixedAssetBatch::create([
                                'goods_received_items_stock_in_id' => $stockIn->id,
                                'batch' => uniqueCodeWithoutPrefix(8, 'pms.fixed_asset_batches', 'batch'),

                                'depreciation_method_id' => $stockIn->relGoodsReceivedItems->relProduct->depreciation_method_id,
                                'base_rate' => $stockIn->relGoodsReceivedItems->relProduct->base_rate,
                                'rate_multiplier' => $stockIn->relGoodsReceivedItems->relProduct->rate_multiplier,
                                'depreciation_rate' => $stockIn->relGoodsReceivedItems->relProduct->depreciation_rate,
                                'is_yearly' => $stockIn->relGoodsReceivedItems->relProduct->is_yearly,
                                'years' => $stockIn->relGoodsReceivedItems->relProduct->years,
                                'is_onetime' => $stockIn->relGoodsReceivedItems->relProduct->is_onetime,
                                'depreciation_start_date' => date('Y-m-d', strtotime($stockIn->updated_at)),
                            ]);
                            if($batch){
                                for($i=1;$i<=$stockIn->received_qty;$i++){
                                    FixedAssetBatchItem::create([
                                        'fixed_asset_batch_id' => $batch->id,
                                        'asset_code' => $batch->batch.'-'.$i,
                                    ]);
                                }
                            }
                        }
                    }
                }

                //saveSupplierLedger($goodsReceivedNote->relPurchaseOrder->relQuotation->supplier_id, date('Y-m-d'), 0, $credit, '', '', 'Supplier Liability Against GRN');

                //Notification
                $message = '<span class="notification-links" data-src="' . route('pms.purchase.order-list.show', $grn->purchase_order_id) . '?view" data-title="Purchase Order Details">Reference No:' . $grn->relPurchaseOrder->reference_no . '. Waiting for the Billing.</span>';

                CreateOrUpdateNotification('', getManagerInfo('Purchase-Department'), $message, 'unread', 'send-to-billing', '');

                DB::commit();
            }else{
                DB::rollback();
                return $this->backWithError('Failed to create journal!');
            }

            return redirect('pms/supplier/rating/' . $grn->relPurchaseOrder->relQuotation->supplier_id . '/' . $grn->id . '?table=goods_received_notes&field=' . $grn->id . '&type=grn')->with(['message' => 'GRN Successful', 'alert-type' => 'success']);
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function runLedgerQueries($ids, $grn)
    {
        $exchange_rate_id = $grn->relPurchaseOrder->relQuotation->exchange_rate_id;
        $stockIns = GoodsReceivedItemStockIn::whereIn('id', $ids)->where('is_grn_complete', 'yes')->get();
        $items = [];
        if(isset($stockIns[0])){
            foreach($stockIns as $key => $item){
                $cost_centre_id = $item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->cost_centre_id;

                $debit_account = accountDefaultSettings()['inventory_account'];
                if(isset($item->relGoodsReceivedItems->relProduct->id)){
                    if($item->relGoodsReceivedItems->relProduct->is_service == 1){
                        $debit_account = accountDefaultSettings()['cogs_account'];
                        if($item->relGoodsReceivedItems->relProduct->cogs_account_id > 0){
                            $debit_account = $item->relGoodsReceivedItems->relProduct->cogs_account_id;
                        }
                    }else{
                        // dd($item,$item->relGoodsReceivedItems);
                        $po_item = PurchaseOrderItem::where(['po_id' => $item->purchase_order_id,
                        'product_id' => $item->relGoodsReceivedItems->product_id])->first();
                        if($po_item->coa_type == 1)
                        {
                            $debit_account = $po_item->inventory_account_id;
                        }else {
                            $debit_account = $po_item->cwip_asset_account_id;
                        }
                        if(!$debit_account)
                        {
                            if($item->relGoodsReceivedItems->relProduct->inventory_account_id > 0){
                                $debit_account = $item->relGoodsReceivedItems->relProduct->inventory_account_id;
                            }
                        }
                    }
                }

                array_push($items, [
                    'cost_centre_id' => $cost_centre_id,
                    'chart_of_account_id' => $debit_account,
                    'debit' => $item->total_amount,
                    'credit' => 0,
                    'narration' => 'GRN :: Inventory Debit',
                    'type' => 'grn',
                    'source' => $item->id
                ]);

                array_push($items, [
                    'cost_centre_id' => $cost_centre_id,
                    // 'chart_of_account_id' => (isset($item->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id) && $item->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id > 0 ? $item->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id : accountDefaultSettings()['supplier_payable_account']),
                    'chart_of_account_id' => accountDefaultSettings()['grir_account'],
                    'debit' => 0,
                    'credit' => $item->total_amount,
                    'narration' => 'GRN :: GR/IR Credit',
                    'type' => 'grn',
                    'source' => $item->id
                ]);

                // array_push($items, [
                //     'cost_centre_id' => 2,
                //     'chart_of_account_id' => (isset($item->relPurchaseOrder->relQuotation->relSuppliers->payable_discount_id) && $item->relPurchaseOrder->relQuotation->relSuppliers->payable_discount_id > 0 ? $item->relPurchaseOrder->relQuotation->relSuppliers->payable_discount_id : accountDefaultSettings()['supplier_payable_discount_account']),
                //     'debit' => $item->discount,
                //     'credit' => 0,
                //     'narration' => 'GRN :: Supplier Discount Payable Debit',
                // ]);

            }
        }
        $json_data = (object)[
            'subject_id' => $grn->id,
            'subject_type' => 'pms_grn',
            'source_point' => 'pms_grn',
        ];

        $journal = saveLedgerEntries(5, $grn->grn_date, 1, '', 'GRN', $items, $exchange_rate_id, 0, 0, 0,
        getCostCentreCompany($grn->relPurchaseOrder->cost_centre_id),$json_data);

        if($journal['success'] == true){
            $supplier = $grn->relPurchaseOrder->relQuotation;
            if(isset($supplier->supplier_id) && $supplier->supplier_id != 12){
                $supplier_ledger = (object)[
                    'supplier_id' => $supplier->supplier_id,
                    'date' => date('Y-m-d', strtotime($grn->grn_date)),
                    'debit' => 0,
                    'credit' => $journal['entry']->credit,
                    'payment_type' => NULL,
                    'payment_details' => 'GRN Initiate',
                    'notes' => "GRN NO :: ".$grn->grn_reference_no,
                    'bank_account_id' => 0,
                    'supplier_payment_id' => 0,
                    'exchange_rate_id' => $exchange_rate_id,
                    'supplier_type'=> 2,
                    'entry_id' => $journal['entry']->id
                ];
                $this->financeService->saveSupplierLedger($supplier_ledger, 2);
            }
        }

        return $journal;
    }

    public function grnSlip($id)
    {
        try {
            $title = "GRN Slip";
            $note = GoodsReceivedNote::findOrFail($id);
            $items = GoodsReceivedItem::where('goods_received_note_id', $note->id)
                ->whereHas('relGoodsReceivedItemStockIn', function ($query) {
                    return $query->where('is_grn_complete', 'yes');
                })->get();

            $data = [
                'title' => $title,
                'note' => $note,
                'items' => $items
            ];

            return viewMPDF('pms.backend.pages.grn-stock-in.grn-slip-pdf', $data, $title, $title);

            //return view('pms.backend.pages.grn-stock-in.grn-slip', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function uploadChallan(Request $request)
    {
        $data['status'] = 'error';
        try {
            $grn = GoodsReceivedNote::findOrFail($request->grn_id);
            if ($request->hasFile('challan_file')) {
                if (!empty($grn->challan_file)) {
                    unlink(public_path($grn->challan_file));
                }
                $grn->challan_file = $this->fileUpload($request->file('challan_file'), 'upload/grn/challan-file');
                if($grn->update())
                {
                    $data['status'] = 'success';
                    $data['message'] = 'Challan File Uploaded';
                }else{
                    $data['message'] = 'Failed To Upload Challan File';
                }
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
