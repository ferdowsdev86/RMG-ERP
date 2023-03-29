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
use App\Models\PmsModels\PurchaseReturn;
use App\Models\PmsModels\PurchaseReturnGateOut;
use Illuminate\Support\Facades\Mail;
use DB,Auth;

class GateOutController extends Controller
{
    public function show($po_id)
    {
        try{
            $purchaseOrder = PurchaseOrder::findOrFail($po_id);
            $products = PurchaseReturn::whereHas('relGoodsReceivedItems.relGoodsReceivedNote', function($query) use($purchaseOrder){
                return $query->where('purchase_order_id', $purchaseOrder->id);
            })
            ->whereIn('status', ['return', 'return-change'])
            ->where('code', request()->get('code'))
            ->get();
            $available = 0;
            if(isset($products[0])){
                foreach($products as $key => $product){
                    $available += ($product->return_qty-$product->gateOuts->sum('qty'));
                }
            }

            if($available == 0){
                return $this->urlRedirectBack("No Item available to gate out!", 'pms/grn/po-list', 'error');
            }


            $prefix = 'GO-'.date('y', strtotime(date('Y-m-d'))).'-'.($purchaseOrder->Unit->hr_unit_short_name).'-';
            $batch = uniqueCode(18,$prefix,'pms.purchase_return_gate_outs','id');

            $data = [
                'title' => 'Gate Out',
                'purchaseOrder' => $purchaseOrder,
                'products' => $products,
                'batch' => $batch
            ];

            return view('pms.backend.pages.grn.gate-out', $data);

        }catch (Exception $e){
            DB::rollback();
            return $this->backWithError($e->getMessage());
        }
    }

    public function update(Request $request, $po_id)
    {
        $purchaseOrder = PurchaseOrder::findOrFail($po_id);
        $products = PurchaseReturn::whereHas('relGoodsReceivedItems.relGoodsReceivedNote', function($query) use($purchaseOrder){
            return $query->where('purchase_order_id', $purchaseOrder->id);
        })
        ->whereIn('status', ['return', 'return-change'])
        ->get();

        $count = 0;
        if(isset($products[0])){
            foreach($products as $key => $product){
                if(array_key_exists($product->id, isset($request->gate_out_qty) && is_array($request->gate_out_qty) ? $request->gate_out_qty : [])){
                    $available = ($product->return_qty-(isset($product->getOuts[0]) ? $product->getOuts->sum('qty') : 0));
                    if($available > 0){
                        PurchaseReturnGateOut::create([
                            'purchase_return_id' => $product->id,
                            'batch' => $request->batch,
                            'date' => date('Y-m-d'),
                            'qty' => $request->gate_out_qty[$product->id],
                        ]);
                        $count++;
                    }
                }
            }
        }

        if($count > 0){
            return $this->urlRedirectBack('Gate out process hase been done successfully.', 'pms/grn/po-list', 'success');
        }

        return $this->backWithSuccess('Something Went Wrong!');
    }
}
