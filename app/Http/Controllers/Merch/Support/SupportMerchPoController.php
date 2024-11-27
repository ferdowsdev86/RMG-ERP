<?php

namespace App\Http\Controllers\Merch\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Resources\Json\JsonResource;

class SupportMerchPoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\Response, Illuminate\Contracts\View\Factory|Illuminate\View\View
     */
    public function index()
    {
        return view('merch.support.merch-po-check');
    }

    public function getPo(Request $request)
    {
        try {
            if (!request()->has('po_id')) {
                throw new UserDisplayableException("PO no required");
            }

            $data = DB::table("mr_purchase_order as po")
                ->select('po.po_no', 'po.ref_po_no', 'po.po_qty', 'po.po_ex_fty', 'o.order_code')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'po.mr_order_entry_order_id')
                ->where('po_no', request()->po_id)
                ->orWhere('ref_po_no', request()->po_id)->get();

            return response()->json($data, 200);
        } catch (\Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error']);
        }
    }
}
