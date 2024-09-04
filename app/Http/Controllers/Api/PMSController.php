<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use Illuminate\Http\Request;
use DB;

class PMSController extends Controller
{
    public function internalJobOrder(Request $request) {
        $includeUsers = includeUsers();
    
        // Build the query
        $query = DB::table('pms.purchase_orders as po')
            ->select(
                DB::raw('CAST(po.id AS CHAR) as id'),
                'po.po_date',
                DB::raw('TRIM(BOTH \'\' FROM po.reference_no) as reference_no'),
                DB::raw('CAST(po.total_price AS CHAR) as total_price'),
                DB::raw('CAST(po.vat AS CHAR) as vat'),
                DB::raw('CAST(po.gross_price AS CHAR) as gross_price'),
                DB::raw('CAST(po.is_service AS CHAR) as is_service')
            )
            ->leftJoin('pms.quotations as q', 'po.quotation_id', 'q.id')
            ->where('q.type', 'direct-purchase');
    
        // Apply authorization filters based on user roles
        if (!auth()->user()->hasRole('Super Admin')) {
            if (auth()->user()->hasRole('Department-Head') || auth()->user()->hasRole('Purchase-Department')) {
                $query->where(function($q) use ($includeUsers) {
                    $q->where('po.created_by', auth()->user()->id)
                      ->orWhereIn('po.created_by', $includeUsers);
                });
            } elseif (auth()->user()->hasRole('Employee')) {
                $query->where('po.created_by', auth()->user()->id);
            }
        }
    
        // Paginate the results
        $perPage = $request->input('per_page', 20);
        $data = $query->paginate($perPage);
    
        // Map the data to the desired format
        $data->getCollection()->transform(function ($item) {
            return [
                'id' => (string) $item->id,
                'po_date' => (string) $item->po_date,
                'reference_no' => (string) $item->reference_no,
                'total_price' => (string) $item->total_price,
                'vat' => (string) $item->vat,
                'gross_price' => (string) $item->gross_price,
                'is_service' => (string) $item->is_service,
            ];
        });
    
        // Return the paginated data as a JSON response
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
