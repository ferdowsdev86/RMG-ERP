<?php

namespace App\Http\Controllers\MconTrading\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class DispatchController extends Controller
{
    public function barcodeDispatch(Request $request)
    {
        $data['type'] = 'error';
        try {
            $queryInvDetails = DB::table('pms.inventory_details as pid')
                ->select('pid.id', 'pid.product_id', 'pid.barcode', 'pid.rem_qty as stock_qty', 'pid.rem_qty', 'p.name','pu.unit_name')
                ->leftJoin('pms.products as p', 'pid.product_id', 'p.id')
                ->leftJoin('pms.product_units as pu', 'p.product_unit_id', '=', 'pu.id')
                ->where('pid.barcode', $request->product_no)
                ->whereIn('pid.product_id', $request->product_ids);
            if(count($request->barcodes) > 0){
                $queryInvDetails->whereNotIn('pid.barcode', $request->barcodes);
            }
            $getInvDetails = $queryInvDetails->first();
            if($getInvDetails == null){
                $data['message'] = $request->product_no.' this barcode no product found!';
            }else {    
                $data['type'] = 'success';
                $data['message'] = 'Successfully added product';
                $data['value'] = $getInvDetails;
            }
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
