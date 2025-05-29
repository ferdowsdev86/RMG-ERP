<?php

namespace App\Http\Controllers\MconTrading\Sales;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\MconTrading\Product;
use App\Models\MconTrading\Sales;
use App\Models\MconTrading\SalesChallan;
use App\Models\MconTrading\SalesChallanDetails;
use App\Models\MconTrading\SalesPo;
use App\Models\MconTrading\SalesPoDetails;
use App\Packages\QueryExtra\QueryExtra;
use Facade\FlareClient\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PurchaseOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response`
     */
    public function index(Request $request)
    {
        $data = [];

         return view('mcontrading.sales.index', compact('data'));
       
    }
    public function dataList(Request $request)
    {
        $query = DB::table("mcontrading.sales_po as sp")
                ->leftJoin('mcontrading.customers as c', 'sp.customer_id', '=', 'c.id')
                ->leftJoin('pms.warehouses as w', 'sp.warehouse_id', '=', 'w.id')
                ->leftJoin('users as u', 'sp.created_by', '=', 'u.id')
                ->select(
                    "sp.*",
                    'c.name as customer_name',
                    'w.name as warehouse_name',
                    'u.name as created_by',
                    DB::raw("DATE_FORMAT(sp.created_at, '%d %M %Y %H:%i %p') as created_at"),
                    DB::raw("DATE_FORMAT(sp.po_date, '%d %M %Y') as po_date")
                )
                ->where('w.unit_id', 20)
                // ->where('sp.approval_status', 1)
                ->when($request->filled('search'), function ($q) use ($request) {
                    $searchValue = "%{$request->search}%";
                    $q->where(function ($q) use ($searchValue) {
                        $q->where('sp.po_code', 'like', $searchValue)
                        ->orWhere('c.name', 'like', $searchValue)
                        ->orWhere('w.name', 'like', $searchValue)
                        ->orWhere('u.name', 'like', $searchValue);
                    });
                })

                ->when($request->filled('orderBy'), function ($q) use ($request) {
                    $q->orderBy($request->get('orderBy'), $request->get('orderDir', 'asc'));
                }, function ($q) {
                    $q->orderByDesc('sp.id');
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
    }

    public function dispatchIndex(Request $request)
    {
        $data = [];

         return view('mcontrading.sales.dispatch', compact('data'));
       
    }

    public function dispatchDataList(Request $request)
    {

        $query = DB::table("mcontrading.sales_po as sp")
                ->leftJoin('mcontrading.customers as c', 'sp.customer_id', '=', 'c.id')
                ->leftJoin('pms.warehouses as w', 'sp.warehouse_id', '=', 'w.id')
                ->leftJoin('users as u', 'sp.created_by', '=', 'u.id')
                ->select(
                    "sp.*",
                    'c.name as customer_name',
                    'w.name as warehouse_name',
                    'u.name as created_by',
                    DB::raw("(sp.total_po_qty - sp.total_dispatch_qty) as remaining_qty"),
                    DB::raw("DATE_FORMAT(sp.created_at, '%d %M %Y %H:%i %p') as created_at"),
                    DB::raw("DATE_FORMAT(sp.po_date, '%d %M %Y') as po_date")
                )
                ->where('w.unit_id', 20) 
                ->whereNotIn('sp.status', [3])
                ->where('sp.approval_status', 1 )
                ->when($request->filled('search'), function ($q) use ($request) {
                    $searchValue = "%{$request->search}%";
                    $q->where(function ($q) use ($searchValue) {
                        $q->where('sp.po_code', 'like', $searchValue)
                        ->orWhere('c.name', 'like', $searchValue)
                        ->orWhere('w.name', 'like', $searchValue)
                        ->orWhere('u.name', 'like', $searchValue);
                    });
                })

                ->when($request->filled('orderBy'), function ($q) use ($request) {
                    $q->orderBy($request->get('orderBy'), $request->get('orderDir', 'asc'));
                }, function ($q) {
                    $q->orderByDesc('sp.id');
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
    }

    public function challanIndex(Request $request)
    {
        $data = [];

         return view('mcontrading.sales.challan', compact('data'));
       
    }

    public function challanDataList(Request $request)
    {
        $query = DB::table("mcontrading.sales_challan as ch")
            ->leftJoin('mcontrading.sales_po as sp', 'ch.po_id', '=', 'sp.id')
            ->leftJoin('mcontrading.customers as c', 'ch.customer_id', '=', 'c.id')
            ->leftJoin('pms.warehouses as w', 'ch.warehouse_id', '=', 'w.id')
            ->leftJoin('users as u', 'ch.created_by', '=', 'u.id')
            ->select(
                "ch.*",
                'sp.po_code','sp.total_po_qty',
                'c.name as customer_name',
                'w.name as warehouse_name',
                'u.name as created_by',
                DB::raw("DATE_FORMAT(ch.created_at, '%d %M %Y %H:%i %p') as created_at"),
                DB::raw("DATE_FORMAT(ch.challan_date, '%d %M %Y') as challan_date")
            )
            ->where('w.unit_id', 20) 
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('ch.challan_code', 'like', $searchValue)
                    ->orWhere('sp.po_code', 'like', $searchValue)
                    ->orWhere('c.name', 'like', $searchValue)
                    ->orWhere('w.name', 'like', $searchValue)
                    ->orWhere('u.name', 'like', $searchValue);
                });
            })

            ->when($request->filled('orderBy'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir', 'asc'));
            }, function ($q) {
                $q->orderByDesc('ch.id');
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
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['warehouse_list'] = DB::table('pms.warehouses')
            ->select('id', 'code', 'name')
            ->where('unit_id', 20)
            ->get();

        $data['customers'] = DB::table('mcontrading.customers')
            ->select('id','name','mobile_no')
            ->get();

        $data['categoriesList'] = DB::table('pms.categories')
            ->select('id','name')
            ->where('unit_id', 20)
            // ->where('type', 'type')
            ->get();

        return view('mcontrading.sales.po_create', compact('data'));
    }

    public function productFilter(Request $request)
    {
        $data['type'] = 'error';
        if(empty($request->warehouse_id)) {
            $data['message'] = 'No products found in this warehouse.';
        }
        try {
            $rawProducts = DB::table('pms.inventory_details as pid')
                ->leftJoin('pms.products as p', 'p.id', '=', 'pid.product_id')
                ->leftJoin('pms.product_units as pu', 'p.product_unit_id', '=', 'pu.id')
                ->where('p.sku', 'like', 'MTL%')
                ->where('pid.rem_qty', '>', 0)
                ->where('pid.warehouse_id', $request->warehouse_id)
                ->select('p.id','p.category_id','p.product_unit_id','pu.unit_name','p.sku','p.name','pid.unit_price', 'pid.cost_price','pid.sales_margin','pid.rem_qty','pid.product_id')
                ->orderBy('pid.product_id')
                ->get();
            if(count($rawProducts) == 0){
                $data['message'] = 'No products found in this warehouse.';
            }else {
                $data['productsList'] = $rawProducts->groupBy('product_id')->map(function ($items, $product_id) {
                    return [
                        'id' => $product_id,
                        'sku' => $items->first()->sku,
                        'name' => $items->first()->name,
                        'category_id' => $items->first()->category_id,
                        'product_unit_id' => $items->first()->product_unit_id,
                        'unit_name' => $items->first()->unit_name,
                        'min_avg_price' => number_format($items->avg('unit_price'), 2),
                        'cost_price' => number_format($items->avg('cost_price'), 2),
                        'unit_price' => number_format($items->avg('unit_price'), 2),
                        'sales_margin' => number_format($items->avg('sales_margin'), 2),
                        'rem_qty' => $items->sum('rem_qty'),
                        'details' => $items->groupBy('unit_price','sales_margin')->map(function ($d) {
                            return [
                                'qty' => $d->sum('rem_qty'), 
                                'sales_margin' => $d->first()->sales_margin,
                                'unit_price' => $d->first()->unit_price
                            ];
                        })->values()
                    ];
                })->values();
                $data['type'] = 'success';
            }
            
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'po_date' => 'required|date',
            'customer_id' => 'required|integer',
            'warehouse_id' => 'required|integer',
            'total_amount' => 'required|numeric',
            'vat_amount' => 'nullable|numeric',
            'discount_amount' => 'nullable|numeric',
            'net_amount' => 'required|numeric',
        ]);
        // dd($request->all());
        DB::beginTransaction();
        try {
            $po = SalesPo::create([
                'po_code' => $this->poCodeGenerator(),
                'po_date' => $request->po_date,
                'customer_id' => $request->customer_id,
                'warehouse_id' => $request->warehouse_id,
                'unit_id' =>  auth()->user()->employee->as_unit_id,
                'total_po_qty' => collect($request->products)->sum('po_qty'),
                'total_amount'=> $request->total_amount,
                'po_status' => 0,
                'vat_amount' => $request->vat_amount,
                'discount_amount' => $request->discount_amount,
                'net_amount' => $request->net_amount,
                'created_by'  => auth()->user()->id,
            ]);

            $poDetails = [];

            foreach ($request->products as $value) {
                $uPrice = str_replace(',', '', $value['unit_price']);
                $poDetails[] = [
                    'po_id' => $po->id,
                    'date' => $request->po_date,
                    'product_id' => $value['id'],
                    'category_id' => $value['category_id'],
                    'uom_id' => $value['uom_id'],
                    'unit_price' => $uPrice,  
                    'po_qty' => $value['po_qty'],
                    'price_segment' => $value['sales_margin'] ?? null,
                    'total_price' => ($uPrice*$value['po_qty']) ?? 0,
                    'unit_cost_price' => $value['cost_price'] ?? 0,
                    'avg_unit_price' => $value['avg_unit_price'] ?? 0,
                    'avg_unit_cost_price' => $value['avg_unit_cost_price'] ?? 0,
                    'vat_amount' => $value['vat_amount'] ?? 0,
                    'discount_amount' => $value['discount_amount'] ?? 0,
                    'created_by' => auth()->user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            SalesPoDetails::insert($poDetails);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Purchase Order Saved Successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }


    public function challanStore(Request $request)
    {
       // $validated = $request->validate([
       //      'po_date'         => 'required|date',
       //      'customer_id'     => 'required|integer',
       //      'warehouse_id'    => 'required|integer',
       //      'total_amount'    => 'required|numeric',
       //      'vat_amount'      => 'nullable|numeric',
       //      'discount_amount' => 'nullable|numeric',
       //      'net_amount'      => 'required|numeric',
       //  ]);
        // dd($request->all());
        DB::beginTransaction();
        $products = collect($request->data);
        $validated = $request->fields;
        $id = $validated['id'];
        if($request->dispatch_type == 1){
            $sumRemQty = $products->flatMap(function ($item) {
                return collect($item['data'] ?? [])->pluck('rem_qty');
            })->sum();
        }else{
            $sumRemQty = $products->sum('remaining_qty');
        }
        if($sumRemQty == 0){
            return response()->json([
                'status'  => 'error',
                'message' => 'Dispatch Qty can not be 0',
            ], 500);
        }

        try {
            // dd($request->all());
            $po = SalesPo::whereNotIn('status', [3])->findOrFail($id);
            $challan = SalesChallan::create([
                'challan_code'     => $this->challanCodeGenerator(),
                'po_id'            => $po->id,
                'challan_date'     => $validated['po_date'],
                'customer_id'      => $validated['customer_id'],
                'warehouse_id'     => $validated['warehouse_id'],
                'unit_id'          => auth()->user()->employee->as_unit_id,
                'total_ch_qty'     => $sumRemQty,
                'total_amount'     => $validated['total_amount'],
                'vat_amount'       => $validated['vat_amount'] ?? 0,
                'discount_amount'  => $validated['discount_amount'] ?? 0,
                'net_amount'       => $validated['net_amount'],
                'delivery_address' => $validated['delivery_address'],
                'remarks'          => $validated['remarks'],
                'created_by'       => auth()->id(),
            ]);

            $poDetails = [];
            $updateInvDetails = [];
            foreach ($products as $product) {
                if($request->dispatch_type == 1){
                    $remQty = collect($product['data'] ?? [])->sum('rem_qty')??0;
                    if($remQty == 0){
                        continue;
                    }
                    foreach ($product['data'] as $key => $value) {
                        $updateInvDetails[] =
                        [
                            'data' => [
                                'rem_qty' =>  $value['stock_qty'] - $value['rem_qty']
                            ],
                            'keyval' => $value['id']
                        ];
                    }
                    
                }else{
                    $remQty = $product['remaining_qty'];
                }
                
                $lastDispatchQty = max(0, $product['po_qty'] - $remQty - $product['dispatch_qty']);

                if ($remQty > 0.0001) {
                    $poDetails[] = [
                        'challan_id'          => $challan->id,
                        'po_id'               => $po->id,
                        'po_detail_id'        => $product['id'],
                        'date'                => $validated['po_date'],
                        'product_id'          => $product['product_id'],
                        'category_id'         => $product['category_id'],
                        'uom_id'              => $product['uom_id'],
                        'unit_price'          => $product['unit_price'],
                        'ch_qty'              => $remQty,
                        'total_price'         => $product['unit_price'] * $remQty,
                        'unit_cost_price'     => $product['unit_cost_price'] ?? 0,
                        'avg_unit_price'      => $product['avg_unit_price'] ?? 0,
                        'avg_unit_cost_price' => $product['avg_unit_cost_price'] ?? 0,
                        'vat_amount'          => $product['vat_amount'] ?? 0,
                        'discount_amount'     => $product['discount_amount'] ?? 0,
                        'price_segment'       => $product['price_segment'] ?? null,
                        'created_by'          => auth()->id(),
                        'created_at'          => now(),
                    ];

                    SalesPoDetails::where('id', $product['id'])->update([
                        'dispatch_qty' => $remQty + $product['dispatch_qty'],
                        'status'       => $lastDispatchQty > 0 ? 2 : 3,
                    ]);
                }
            }

            SalesChallanDetails::insert($poDetails);
            // update inv details
            if(count($updateInvDetails) > 0) {
                if(count($updateInvDetails) > 0){
                    (new QueryExtra)
                    ->table('pms.inventory_details')
                    ->whereKey('id')
                    ->bulkup($updateInvDetails);
                }
            }

            $thisChQty = $sumRemQty;
            $newTotalDispatchQty = max(0, $po['total_po_qty'] - $thisChQty - $po['total_dispatch_qty']);

            $po->update([
                'total_dispatch_qty' => $thisChQty + $po['total_dispatch_qty'],
                'status'             => $newTotalDispatchQty > 0 ? 2 : 3,
            ]);

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Challan saved successfully!']);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }

    }

    public function poInfo($id) 
    {
        $data = SalesPo::leftJoin('mcontrading.customers as c', 'c.id', '=', 'mcontrading.sales_po.customer_id')
                ->select('mcontrading.sales_po.*', 'mcontrading.sales_po.po_date as po_create_date', 'mcontrading.sales_po.id', 'c.name as customer_name', 'c.address as delivery_address',
                    DB::raw("'' as remarks"),
                    DB::raw("CONCAT_WS('<br>',
                            IF(NULLIF(c.phone, '') IS NOT NULL, CONCAT('<strong>Phone:</strong> ', c.phone), NULL),
                            IF(NULLIF(c.mobile_no, '') IS NOT NULL, CONCAT('<strong>Mobile:</strong> ', c.mobile_no), NULL),
                            IF(NULLIF(c.email, '') IS NOT NULL, CONCAT('<strong>Email:</strong> ', c.email), NULL),
                            IF(NULLIF(c.address, '') IS NOT NULL, CONCAT('<strong>Address:</strong> ', c.address), NULL)
                        ) as address")
                 )
                ->whereNotIn('mcontrading.sales_po.status', [3])->where('mcontrading.sales_po.id', $id)->first();
        $data['products'] = DB::table('mcontrading.sales_po_details as pd')->whereNotIn('pd.status', [3])->where('pd.po_id', $id)
                            ->select('pd.*','p.category_id','p.product_unit_id','pu.unit_name','p.sku','p.name',
                                DB::raw("(pd.po_qty - pd.dispatch_qty) as remaining_qty")
                            )
                            ->leftJoin('pms.products as p', 'p.id', '=', 'pd.product_id')
                            ->leftJoin('pms.product_units as pu', 'p.product_unit_id', '=', 'pu.id')
                            ->get();

        // $data['warehouse_list'] = DB::table('pms.warehouses')
        //     ->select('id', 'code', 'name')
        //     ->where('unit_id', 20)
        //     ->get();

        // $data['customers'] = DB::table('mcontrading.customers')
        //     ->select('id','name','mobile_no')
        //     ->get();

        // $data['categoriesList'] = DB::table('pms.categories')
        //     ->select('id','name')
        //     ->get();
        
        // $data['productsList'] = DB::table('pms.products as p')->leftJoin('pms.product_units as pu', 'p.product_unit_id', '=', 'pu.id')
        //                         ->select('p.id','p.category_id','p.product_unit_id','pu.unit_name','p.sku','p.name', 'p.unit_price','p.tax')
        //     ->get();

         return response()->json($data);
    }

    function poCodeGenerator(): string {
        $toDays = date('Y-m-d');
        $lastPo = SalesPo::where('unit_id', auth()->user()->employee->as_unit_id)
        ->where('po_date', $toDays)->orderBy('id', 'desc')->first();
        if (!$lastPo) {
            $poCode = (int)(date('y') . date('m') . date('d') . '0001');
        } else {
            $poCode = $lastPo->po_code + 1;
        }
        return $poCode;
    }
     function challanCodeGenerator(): string {
        $toDays = date('Y-m-d');
        $lastPo = SalesChallan::where('unit_id', auth()->user()->employee->as_unit_id)
        ->where('challan_date', $toDays)->orderBy('id', 'desc')->first();
        if (!$lastPo) {
            $poCode = (int)(date('y') . date('m') . date('d') . '0001');
        } else {
            $poCode = $lastPo->challan_code + 1;
        }
        return $poCode;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data['type'] = 'error';
        try {
            $data['poInfo'] = DB::table('mcontrading.sales_po as po')->where('po.id', $id)->first();
            $data['poDetails'] = DB::table('mcontrading.sales_po_details as pd')
                ->select('pd.id','pd.unit_price', 'pd.po_qty', 'pd.total_price', 'p.name as product_name', 'c.name as category_name', 'pu.unit_name')
                ->leftJoin('pms.products as p', 'pd.product_id', 'p.id')
                ->leftJoin('pms.product_units as pu', 'p.product_unit_id', '=', 'pu.id')
                ->leftJoin('pms.categories as c', 'p.category_id', 'c.id')
                ->where('pd.po_id', $id)
                ->get();
            // dd($poDetails);
            $data['type'] = 'success';
            $data['values'] = $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function approvalPending(Request $request)
    {
        $data = [];

        return view('mcontrading.sales.approval-pending-list', compact('data'));
    }

    public function approvalPendingDataList(Request $request) {
        $query = DB::table("mcontrading.sales_po as sp")
                ->leftJoin('mcontrading.customers as c', 'sp.customer_id', '=', 'c.id')
                ->leftJoin('pms.warehouses as w', 'sp.warehouse_id', '=', 'w.id')
                ->leftJoin('users as u', 'sp.created_by', '=', 'u.id')
                ->select(
                    "sp.*",
                    'c.name as customer_name',
                    'w.name as warehouse_name',
                    'u.name as created_by',
                    DB::raw("DATE_FORMAT(sp.created_at, '%d %M %Y %H:%i %p') as created_at"),
                    DB::raw("DATE_FORMAT(sp.po_date, '%d %M %Y') as po_date")
                )
                ->where('w.unit_id', 20)
                ->where('sp.approval_status', 0)

                ->when($request->filled('search'), function ($q) use ($request) {
                    $searchValue = "%{$request->search}%";
                    $q->where(function ($q) use ($searchValue) {
                        $q->where('sp.po_code', 'like', $searchValue)
                        ->orWhere('c.name', 'like', $searchValue)
                        ->orWhere('w.name', 'like', $searchValue)
                        ->orWhere('u.name', 'like', $searchValue);
                    });
                })

                ->when($request->filled('orderBy'), function ($q) use ($request) {
                    $q->orderBy($request->get('orderBy'), $request->get('orderDir', 'asc'));
                }, function ($q) {
                    $q->orderByDesc('sp.id');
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
    }

    public function poApproved(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            DB::table('mcontrading.sales_po')
                ->where('id', $request->po_id['id'])
                ->update([
                    'total_po_qty' => $request->po_id['total_po_qty'] ?? 0, 
                    'total_amount' => $request->po_id['total_amount'] ?? 0, 
                    'vat_amount' => $request->po_id['vat_amount'] ?? 0, 
                    'discount_amount' => $request->po_id['discount_amount'] ?? 0, 
                    'net_amount' => $request->po_id['net_amount'] ?? 0, 
                    'approval_status' => 1, 
                    'updated_by' => auth()->user()->id,
                    'updated_at' => now()
                ]);
            foreach ($request->po_details as $value) {
                DB::table('mcontrading.sales_po_details')
                    ->where('id', $value['id']) 
                    ->update([
                        'unit_price' => $value['unit_price'],  
                        'po_qty' => $value['po_qty'],
                        'total_price' => ($value['unit_price'] * $value['po_qty']) ?? 0,
                        'updated_by' => auth()->user()->id,
                        'updated_at' => now(),
                    ]);
            }

             DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Approved Purchase Order';
        } catch (\Exception $e) {
             DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);       
    }

    public function challanDetail($id)
    {
        $data['type'] = 'error';
        try {
            $challanDetails = DB::table('mcontrading.sales_challan_details as cd')
                ->select('cd.ch_qty','p.name as product_name', 'c.name as category_name', 'pu.unit_name')
                ->leftJoin('pms.products as p', 'cd.product_id', 'p.id')
                ->leftJoin('pms.product_units as pu', 'p.product_unit_id', '=', 'pu.id')
                ->leftJoin('pms.categories as c', 'p.category_id', 'c.id')
                ->where('cd.challan_id', $id)
                ->get();
            // dd($poDetails);
            $data['type'] = 'success';
            $data['values'] = $challanDetails;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
