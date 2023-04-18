<?php

namespace App\Http\Controllers\Pms\Grn;

use App\Http\Controllers\Controller;
use App\Models\PmsModels\InventoryModels\InventoryActionControl;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Warehouses;
use Illuminate\Http\Request;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Models\FixedAssets\FixedAssetLocation;
use App\Models\FixedAssets\FixedAssetHistory;
use Illuminate\Support\Facades\Mail;
use DB, Auth, DataTables;

class GRNStockInController extends Controller
{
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
                ->whereHas('relPurchaseOrder', function($query){
                    return $query->where('is_send', 'yes');
                })
                ->when(isset(auth()->user()->employee->as_unit_id), function($query) use($userUnits){
                    return $query->whereHas('relPurchaseOrder', function($query) use($userUnits){
                        return $query->whereIn('hr_unit_id', $userUnits);
                    });
                })
                ->whereHas('relGoodsReceivedItems.relGoodsReceivedItemStockIn', function($query){
                    return $query->where('is_grn_complete', 'no')
                                 ->where('received_qty', '>', 0);
                })
                ->when(!datatableOrdering(), function($query){
                    return $query->orderby('updated_at', 'desc');
            });

                $options=[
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
                        return date('Y-m-d', strtotime($grn->received_date));
                    })
                    ->filterColumn('gate_in_date', function ($query, $keyword) {
                        $query->where('received_date', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('gate_in_date', function ($query, $order) {
                        return $query->orderBy('received_date', $order);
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
        return array(
            ['SL', 'SL'],
            ['PO_reference', 'PO_reference', 'text-center'],
            ['gate_in_reference', 'gate_in_reference', 'text-center'],
            ['gate_in_date', 'gate_in_date', 'text-center'],
            ['gate_in_qty', 'gate_in_qty', 'text-right'],
            ['approved_qty', 'approved_qty', 'text-right'],
            ['return_qty', 'return_qty', 'text-right'],
            ['replace_qty', 'replace_qty', 'text-right'],
            ['received_status', 'received_status', 'text-center'],
            ['slip', 'slip','text-center'],
        );
    }

    public function grnList()
    {
        try {
            if (request()->ajax()) {
                $userUnits = auth()->user()->priorities->pluck('hr_unit_id')->toArray();
                $items = GoodsReceivedNote::with([
                    'relPurchaseOrder',
                    'relGoodsReceivedItems.relGoodsReceivedItemStockIn'
                ])
                ->whereHas('relPurchaseOrder', function($query){
                    return $query->where('is_send', 'yes');
                })
                ->when(isset(auth()->user()->employee->as_unit_id), function($query) use($userUnits){
                    return $query->whereHas('relPurchaseOrder', function($query) use($userUnits){
                        return $query->whereIn('hr_unit_id', $userUnits);
                    });
                })
                ->whereHas('relGoodsReceivedItems.relGoodsReceivedItemStockIn', function($query){
                    return $query->where('is_grn_complete', 'yes');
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
                    ->addColumn('gate_in_date', function($grn){
                        return date('Y-m-d', strtotime($grn->received_date));
                    })
                    ->filterColumn('gate_in_date', function ($query, $keyword) {
                        $query->where('received_date', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('gate_in_date', function ($query, $order) {
                        return $query->orderBy('received_date', $order);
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
                    ->rawColumns(['PO_reference', 'gate_in_reference', 'received_status', 'slip'])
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
                'relGoodsReceivedItems.relProduct.productUnit',
                'relGoodsReceivedItems.relProduct.category.category',
                'relGoodsReceivedItems.relProduct.attributes.attributeOption.attribute',
            ])
            ->whereIn('goods_received_item_id', $goodsReceiveItems)
            ->where('is_grn_complete', 'no')
            ->where('received_qty', '>', 0)
            ->orderby('goods_received_item_id', 'desc')
            ->get();

            $warehouse_ids = Auth::user()->relUsersWarehouse->pluck('id')->all();

            if (count($warehouse_ids) > 0) {
                $warehouses = Warehouses::whereIn('id', $warehouse_ids)->select('name', 'id')->get();
            } else {
                $warehouses = Warehouses::select('name', 'id')->get();
            }

            return view('pms.backend.pages.grn-stock-in.grn-stock-in-list', compact('grn_stock_in_lists', 'title', 'warehouses', 'id', 'grn'));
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

    public function store(Request $request)
    {
        $request->validate([
            'challan_file' => 'image|mimes:jpeg,jpg,png,gif,pdf|nullable|max:5048',
        ]);

         DB::beginTransaction();
         $grn = GoodsReceivedNote::find($request->goods_received_note_id);

         try {
            $purchase_order_id = [];
            $stockIns = [];
            $credit = 0;
            foreach ($request->id as $key => $value) {

                if ($request->warehouse_id[$key]) {
                    $wareHouse = Warehouses::findOrFail($request->warehouse_id[$key]);
                }

                $model = GoodsReceivedItemStockIn::where('id', $key)->where('is_grn_complete', 'no')->first();

                if (count((array)$model) > 0) {
                    $product = Product::findOrFail($model->relGoodsReceivedItems->product_id);
                    new InventoryActionControl($product, $wareHouse, $model->total_amount, $model->received_qty, 'active', $model->relGoodsReceivedItems->relGoodsReceivedNote->grn_reference_no);

                    $model->is_grn_complete = 'yes';
                    $model->warehouse_id = $wareHouse->id;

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
                        $fixedAssetLocation = \App\Models\FixedAssets\FixedAssetLocation::where([
                            'unit_id' => $model->relPurchaseOrder->hr_unit_id,
                            'category_id' => $model->relGoodsReceivedItems->relProduct->category->parent_id,
                        ])->first();
                        $model->fixed_asset_location_id = (isset($fixedAssetLocation->id) ? $fixedAssetLocation->id : 0);
                    }

                    $model->save();

                    $credit += $model->total_amount;

                    array_push($stockIns, $model->id);
                    array_push($purchase_order_id, $model->purchase_order_id);
                } else {
                    return $this->backWithError('Data not found.!!');
                }
            }

            $goodsReceivedNote = GoodsReceivedNote::where('id', $request->goods_received_note_id)->first();
            if ($request->hasFile('challan_file')) {
                if (!empty($goodsReceivedNote->challan_file)) {
                    unlink(public_path($goodsReceivedNote->challan_file));
                }

                $goodsReceivedNote->challan_file = $this->fileUpload($request->file('challan_file'), 'upload/grn/challan-file');
                $goodsReceivedNote->save();
            }


            $entry = $this->runLedgerQueries($stockIns, $grn);

            if(isset($purchase_order_id[0]) && $entry['success']){
                foreach($purchase_order_id as $key => $po_id){
                    \App\Models\PmsModels\Purchase\PurchaseOrderEntry::updateOrCreate([
                        'purchase_order_id' => $po_id,
                        'type' => 'grn',
                        'entry_id' => $entry['entry']->id,
                    ],[
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }
            }

            //saveSupplierLedger($goodsReceivedNote->relPurchaseOrder->relQuotation->supplier_id, date('Y-m-d'), 0, $credit, '', '', 'Supplier Liability Against GRN');

            //Notification
            $message = '<span class="notification-links" data-src="' . route('pms.purchase.order-list.show', $goodsReceivedNote->purchase_order_id) . '?view" data-title="Purchase Order Details">Reference No:' . $goodsReceivedNote->relPurchaseOrder->reference_no . '. Waiting for the Billing.</span>';

            CreateOrUpdateNotification('', getManagerInfo('Purchase-Department'), $message, 'unread', 'send-to-billing', '');

            DB::commit();

            return redirect('pms/supplier/rating/' . $goodsReceivedNote->relPurchaseOrder->relQuotation->supplier_id . '/' . $goodsReceivedNote->id . '?table=goods_received_notes&field=' . $goodsReceivedNote->id . '&type=grn')->with(['message' => 'GRN Successful', 'alert-type' => 'success']);
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function runLedgerQueries($ids, $grn)
    {
        try {
            $product_units = DB::table("pms.product_units")->pluck('unit_name','id');
            $cost_centers = DB::table("pms.cost_centres")->pluck('code','id');
            $hr_departments = DB::table("hr_department")->pluck('hr_department_name','hr_department_id');
            $stockIns = GoodsReceivedItemStockIn::with(['relGoodsReceivedItems','relWarehouse','relGoodsReceivedItems.relProduct.attributes.attributeOption.attribute'])->whereIn('id', $ids)->where('is_grn_complete', 'yes')->get();

            $items = [];
            $oracle_items = [];
            if(isset($stockIns[0])){
                foreach($stockIns as $key => $item){


                    $requisitions = $item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->purchaseOrderRequisitions;

                    $account_code = DB::table('pms.chart_of_accounts')->where('id',((isset($item->relGoodsReceivedItems->relProduct->inventory_account_id) && $item->relGoodsReceivedItems->relProduct->inventory_account_id > 0 ? $item->relGoodsReceivedItems->relProduct->inventory_account_id : accountDefaultSettings()['inventory_account'])))->value('code');
                    if(collect($requisitions)->count() > 0)
                    {
                        foreach ($requisitions as $requisition) {

                            $department_id = $requisition->requisition->relUsersList->employee->as_department_id;

                            $requisition_data = $requisition->requisition;

                            $requisition_item = collect($requisition->requisition->requisitionItems)->where('product_id',$item->relGoodsReceivedItems->product_id)->first();
                            if(!empty($requisition_item) && $requisition_item->qc_qty > 0){
                                $oracle_items[] = [
                                    'grn_id' => $grn->id,
                                    'unit' => $item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->unit->hr_unit_short_name == 'CEIL' ? 'CEG' : $item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->unit->hr_unit_short_name,
                                    'indent_no' => $requisition_data->reference_no,
                                    'item_name' => (isset($item->relGoodsReceivedItems->relProduct->name)?$item->relGoodsReceivedItems->relProduct->name:'').' '.getProductAttributesFaster($item->relGoodsReceivedItems->relProduct),
                                    'indent_quantity' => $requisition_item->purchase_qty ?? 0,
                                    'qty_unit' => isset($requisition_item->product) ? (isset($product_units[$requisition_item->product->product_unit_id]) ? $product_units[$requisition_item->product->product_unit_id] : '') : '',
                                    'receive_quantity' => $requisition_item->qc_qty ?? 0,
                                    'supplier' => $item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->relQuotation->relSuppliers->name,
                                    'challan_number' => $grn->challan,
                                    'challan_date' => $grn->received_date,
                                    'grn' => $grn->grn_reference_no,
                                    'input_date' => date('Y-m-d'),
                                    'entry_by' => auth()->user()->name,
                                    'purchase_order_number' => $item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->reference_no,
                                    'purchase_order_master_id' => $grn->purchase_order_id,
                                    'ap_status' => 'A',
                                    'po_rate' => $item->unit_amount,
                                    'po_amount' => $item->total_amount,
                                    'item_code' => $requisition_item->product->sku ?? '',
                                    'head_code' => $account_code,
                                    'item_type' => 'PARCH',
                                    'cost_center_code' => isset($cost_centers[$item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->cost_centre_id]) ? $cost_centers[$item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->cost_centre_id] : '',
                                    'bill_date' => '',
                                    'bill_number' => '',
                                    'department_name' => isset($hr_departments[$department_id]) ? $hr_departments[$department_id] : '',
                                    'supplier_code' => $item->relGoodsReceivedItems->relGoodsReceivedNote->relPurchaseOrder->relQuotation->relSuppliers->code,
                                ];
                            }
                        }
                    }

                    array_push($items, [
                        'cost_centre_id' => 2,
                        'chart_of_account_id' => (isset($item->relGoodsReceivedItems->relProduct->inventory_account_id) && $item->relGoodsReceivedItems->relProduct->inventory_account_id > 0 ? $item->relGoodsReceivedItems->relProduct->inventory_account_id : accountDefaultSettings()['inventory_account']),
                        'debit' => $item->total_amount-$item->discount,
                        'credit' => 0,
                        'narration' => 'GRN :: Inventory Debit',
                    ]);

                    array_push($items, [
                        'cost_centre_id' => 2,
                        // 'chart_of_account_id' => (isset($item->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id) && $item->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id > 0 ? $item->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id : accountDefaultSettings()['supplier_payable_account']),
                        'chart_of_account_id' => accountDefaultSettings()['grir_account'],
                        'debit' => 0,
                        'credit' => $item->total_amount,
                        'narration' => 'GRN :: GR/IR Credit',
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

            // dd($oracle_items);
            $oracleDB = oracle_db();
            foreach ($oracle_items as $value) {

                $oracleDB->table('purhase_payable_erp')->insert($value);
            }
            return saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'GRN', $items, $grn->relPurchaseOrder->relQuotation->exchange_rate_id);
        } catch (\Throwable $th) {
           dd($th->getMessage());
        }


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
}
