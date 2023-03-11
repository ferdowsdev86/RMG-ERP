<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Product;
use App\Models\FixedAssets\AssetCostingEntry;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\RequisitionDelivery;
use App\Models\PmsModels\RequisitionDeliveryItem;

use App, DB;
use Illuminate\Support\Facades\Auth;

class AssetCostingEntriesController extends Controller
{
    public function index()
    {
        $title = 'Asset Costing Entries';
        try {
            $data = [
                'title' => $title,
                'purchaseOrders' => PurchaseOrder::where('is_closed', 0)
                ->where(function($query){
                    return $query->whereHas('relPurchaseOrderItems.relProduct.category', function($query){
                        return $query->where('is_cwip', 1);
                    })
                    ->orWhereHas('purchaseOrderRequisitions.requisition.projectTask');
                })
                ->doesntHave('purchaseOrderRequisitions.requisition.relRequisitionDelivery.relDeliveryItems.batches')
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.assetCostingEntries.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        if(request()->get('action') == 'deliveries'){
            $data = [
                'deliveries' => RequisitionDelivery::whereHas('relRequisition.purchaseOrders', function($query){
                    return $query->where('purchase_order_id', request()->get('purchase_order_id'));
                })
                ->where(function($query){
                    return $query->whereHas('relDeliveryItems.product.category', function($query){
                        return $query->where('is_cwip', 1);
                    })
                    ->orWhereHas('relRequisition.projectTask');
                })
                ->doesntHave('relDeliveryItems.batches')
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.assetCostingEntries.deliveries', $data);
        }elseif(request()->get('action') == 'costs'){
            $purchaseOrder = PurchaseOrder::with([
                'relPurchaseOrderItems',
                'relQuotation.exchangeRate.currency'
            ])
            ->find(request()->get('purchase_order_id'));
            $data = [
                'purchase_order_id' => request()->get('purchase_order_id'),
                'purchaseOrder' => $purchaseOrder,
                'requisition_delivery_id' => request()->get('requisition_delivery_id'),
                'items' => RequisitionDeliveryItem::with([
                    'relRequisitionDelivery',
                    'product.productUnit',
                    'product.attributes.attributeOption.attribute'
                ])
                ->where(function($query){
                    return $query->whereHas('product.category', function($query){
                        return $query->where('is_cwip', 1);
                    })
                    ->orWhereHas('relRequisitionDelivery.relRequisition.projectTask');
                })
                ->doesntHave('batches')
                ->where('requisition_delivery_id', request()->get('requisition_delivery_id'))
                ->whereIn('product_id', isset($purchaseOrder->id) ? $purchaseOrder->relPurchaseOrderItems->pluck('product_id')->toArray() : [])
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.assetCostingEntries.costs', $data);
        }elseif(request()->get('action') == 'cost-details'){
            $data = [
                'costs' => AssetCostingEntry::with([
                    'creator'
                ])
                ->where('po_id', request()->get('purchase_order_id'))
                ->where('product_id', request()->get('product_id'))
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.assetCostingEntries.cost-details', $data);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_order_id' => 'required',
            'products' => 'required',
            'products.*' => 'required',
            'costs' => 'required',
            'costs.*' => 'required',
            'date' => 'required',
            'date.*' => 'required',
            'time' => 'required',
            'time.*' => 'required',
        ]);

        $total = 0;
        foreach($request->products as $key => $requisition_delivery_item_id){
            $total += $request->costs[$requisition_delivery_item_id];
        }

        if($total <= 0){
            return $this->backWithError("Please enter some cost amounts.");
        }

        DB::beginTransaction();
        try{

            $purchaseOrder = PurchaseOrder::find($request->purchase_order_id);

            $ledgerEntries = [];
            foreach($request->products as $key => $requisition_delivery_item_id){
                if($request->costs[$requisition_delivery_item_id] > 0){
                    $item = RequisitionDeliveryItem::findOrFail($requisition_delivery_item_id);
                    $cost = AssetCostingEntry::create([
                        'purchase_order_id' => $request->purchase_order_id,
                        'requisition_delivery_item_id' => $item->id,
                        'date' => $request->date[$requisition_delivery_item_id],
                        'time' => $request->time[$requisition_delivery_item_id],
                        'cost' => $request->costs[$requisition_delivery_item_id],
                        'details' => $request->details[$requisition_delivery_item_id],
                        'attachments' => $request->hasFile('attachments.'.$requisition_delivery_item_id) ? $this->fileUpload($request->file('attachments.'.$requisition_delivery_item_id), 'upload/asset-cost-entries') : '',
                    ]);

                    $accountDefaultSettings = accountDefaultSettings();

                    array_push($ledgerEntries, [
                        'cost_centre_id' => 2,
                        'chart_of_account_id' => (isset($item->product->inventory_account_id) && $item->product->inventory_account_id > 0 ? $item->product->inventory_account_id : $accountDefaultSettings['inventory_account_id']),
                        'debit' => $request->costs[$requisition_delivery_item_id],
                        'credit' => 0,
                        'narration' => 'Asset Cost Entry :: CWIP Debit',
                    ]);

                    $credit_account = $request->chart_of_account_id;
                    if($request->payment_type == 'cash'){
                        $credit_account = $accountDefaultSettings['cash_in_hand_account'];
                    }elseif($request->payment_type == 'cheque'){
                        $bankAccount = BankAccount::find($request->bank_account_id);
                        if(isset($bankAccount->chart_of_account_id) && $bankAccount->chart_of_account_id > 0){
                            $credit_account = $bankAccount->chart_of_account_id;
                        }else{
                            $credit_account = $accountDefaultSettings['bank_account'];
                        }
                    }

                    array_push($ledgerEntries, [
                        'cost_centre_id' => 2,
                        'chart_of_account_id' => $credit_account,
                        'debit' => 0,
                        'credit' => $request->costs[$requisition_delivery_item_id],
                        'narration' => 'Asset Cost Entry :: '.ucwords(str_replace('-', ' ', $request->payment_type)).' Credit',
                    ]);
                }
            }

            if(isset($ledgerEntries[0])){
                $entry = saveLedgerEntries(4, date('Y-m-d H:i:s'), 1, '', 'Asset Cost Entry', $ledgerEntries, $purchaseOrder->relQuotation->exchangeRate->id);
                savePOEntry($entry, $request->purchase_order_id, 'asset-cost-entry');
            }

            DB::commit();
            return $this->backWithSuccess("Asset Costing Entries has been saved successfully.");
        }catch(\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {
        $requisitionDeliveryItem = RequisitionDeliveryItem::with([
            'product'
        ])->findOrFail($id);
        $costs = AssetCostingEntry::with([
            'creator'
        ])
        ->where('requisition_delivery_item_id', $requisitionDeliveryItem->id)
        ->get();
        return response()->json([
            'title' => 'Asset Costing Details for Delivery #'.$requisitionDeliveryItem->reference_no.', Item #'.$requisitionDeliveryItem->product->name.' '.getProductAttributesFaster($requisitionDeliveryItem->product),
            'body' => view('accounting.backend.pages.fixedAssets.assetCostingEntries.cost-details', compact('costs'))->render()
        ]);
    }
}
