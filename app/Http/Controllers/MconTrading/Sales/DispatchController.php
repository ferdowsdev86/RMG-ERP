<?php

namespace App\Http\Controllers\MconTrading\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Carbon\Carbon;
use App\Models\MconTrading\SalesChallan;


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
    public function customerReceivable(){

         return view('mcontrading.sales.customer_receivable');
    }
    public function customerReceivableList(Request $request)
    {
        $data['type'] = 'error';
        try {
            $query = DB::table('mcontrading.customers as c')
                ->leftJoin('mcontrading.sales_challan as sc', 'sc.customer_id', '=', 'c.id')
                ->select(
                    'c.id',
                    'c.name',
                    'c.code',
                    'c.mobile_no',
                    'c.address',
                    'c.email',
                    DB::raw('SUM(sc.total_amount) as total_amount'),
                    DB::raw('SUM(sc.vat_amount) as vat_amount'),
                    DB::raw('SUM(sc.discount_amount) as discount_amount'),
                    DB::raw('SUM(sc.net_amount) as net_amount'),
                )
                ->groupBy('c.id')
                ->when($request->filled('search'), function ($q) use ($request) {
                    $searchValue = "%{$request->search}%";
                    $q->where(function ($q) use ($searchValue) {
                        $q->where('c.mobile_no', 'like', $searchValue)
                        ->orWhere('c.code', 'like', $searchValue)
                        ->orWhere('c.name', 'like', $searchValue)
                        ->orWhere('c.email', 'like', $searchValue);
                    });
                })
                ->when($request->filled('filter'), function ($q) use ($request) {
                    $filter = json_decode($request->filter, true);
                    if ($filter) {
                        foreach ($filter as $name => $value) {
                            $value = trim($value);
                            if (!empty($value)) {
                                switch ($name) {
                                    case 'name':
                                        $q->where('c.name', 'like', "%{$value}%");
                                        break;
                                    case 'code':
                                        $q->where('c.code', 'like', "%{$value}%");
                                        break;

                                    case 'mobile_no':
                                        $q->where('c.mobile_no', 'like', "%{$value}%");
                                        break;
                                    default:
                                        break;
                                }
                            }
                        }
                    }
                })
                ->when($request->filled('orderBy'), function ($q) use ($request) {
                    $q->orderBy($request->get('orderBy'), $request->get('orderDir', 'asc'));
                }, function ($q) {
                    $q->orderByDesc('c.id');
                });


                if ($request->per_page == 'All' && $query->count() > 0) {
                    $per_page = $query->count();
                } else if ($request->per_page == 'All' && $query->count() == 0) {
                    $per_page = 1;
                } else {
                    $per_page = $request->per_page;
                }
                $results = $query->paginate($per_page);
                return new QueryBuilderBaseDataTableCollection($results);

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
    public function receiveInvoiceList($id)
    {
        $data['type'] = 'error';
        try {
            $challanList = SalesChallan::select('id', 'challan_code', 'challan_date', 'total_amount', 'vat_amount', 'discount_amount', 'net_amount')
                ->where('customer_id', $id)
                ->get();
                
            $challanList['aging'] = DB::table('mcontrading.sales_challan as sc')
                        ->selectRaw("
                            SUM(CASE 
                                WHEN DATEDIFF(CURDATE(), sc.challan_date) BETWEEN 0 AND 29 THEN sc.net_amount 
                                ELSE 0 END) AS current_balance,
                            
                            SUM(CASE 
                                WHEN DATEDIFF(CURDATE(), sc.challan_date) BETWEEN 30 AND 60 THEN sc.net_amount 
                                ELSE 0 END) AS balance_30_60,

                            SUM(CASE 
                                WHEN DATEDIFF(CURDATE(), sc.challan_date) BETWEEN 61 AND 180 THEN sc.net_amount 
                                ELSE 0 END) AS balance_61_180,

                            SUM(CASE 
                                WHEN DATEDIFF(CURDATE(), sc.challan_date) BETWEEN 181 AND 360 THEN sc.net_amount 
                                ELSE 0 END) AS balance_181_360,

                            SUM(CASE 
                                WHEN DATEDIFF(CURDATE(), sc.challan_date) > 360 THEN sc.net_amount 
                                ELSE 0 END) AS balance_361
                        ")
                        ->where('sc.customer_id', $id)
                        ->first();

            $data['type'] = 'success';
            $data['values'] = $challanList;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
