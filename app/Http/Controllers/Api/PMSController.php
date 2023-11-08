<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use Illuminate\Http\Request;
use DB;

class PMSController extends Controller
{
    public function internalJobOrder(){
        $includeUsers = includeUsers();
        $data = DB::table('pms.purchase_orders as po')
            ->select(
                'po.id',
                'po.po_date',
                'po.reference_no',
                'po.total_price',
                'po.vat',
                'po.gross_price',
                'po.is_service',
            )
            ->leftJoin('pms.quotations as q','po.quotation_id','q.id')
            ->where('q.type','direct-purchase')
            ->where(function($q)  use ($includeUsers){
                if(!auth()->user()->hasRole('Super Admin'))
                {
                    if(auth()->user()->hasRole('Department-Head') || auth()->user()->hasRole('Purchase-Department'))
                    {
                        $q->where('po.created_by',auth()->user()->id)->orWhereIn('po.created_by',$includeUsers);
                    }elseif (auth()->user()->hasRole('Employee')) {
                        $q->where('po.created_by',auth()->user()->id);
                    }
                }
    
            })
            ->get();
        return response()->json($data);
    }

    public function IJOEdit($id){
        $data = PurchaseOrder::with([
            'relPurchaseOrderItems.relProduct.productUnit'
        ])->find($id);
        return response()->json($data);
    }

    public function IJOUpdate(Request $request)
    {   
        // return response()->json($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $purchaseOrder = PurchaseOrder::find($request->update_id);
            $purchaseOrder->update([
                'total_price' => $request->sum_of_subtotal,
                'discount_percentage' => $request->discount_percent,
                'discount' => $request->discount,
                'vat' =>  $request->vat,
                'gross_price' => $request->gross_price
            ]);
            if($purchaseOrder)
            {
                foreach ($request->po_items as $key => $value) {
                    $po_item = PurchaseOrderItem::find($value['id']);
                    if($po_item)
                    {
                        $po_item->update([
                            'unit_price' => $value['unit_price'],
                            'qty' => $value['qty'],
                            'sub_total_price' => $value['sub_total_price'],
                            'discount_percentage' => $value['item_discount_percent'],
                            'discount' => $value['item_discount_amount'],
                            'vat_percentage' => $value['product_vat'],
                            'vat' => $value['sub_total_vat_price'],
                            'total_price' => $value['sub_total_price'] + ($value['sub_total_vat_price'] ?? 0)
                        ]);
                    }
                }
                $data['status'] = 'success';
                $data['message'] = 'Job Order Has Been Saved!';
            }else{
                $data['message'] = 'Failed To Save Data';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
